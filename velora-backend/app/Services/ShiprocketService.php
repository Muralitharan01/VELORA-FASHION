<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ShiprocketService
{
    private string $baseUrl;
    private string $email;
    private string $password;

    public function __construct()
    {
        $this->baseUrl = config('shiprocket.base_url');
        $this->email = config('shiprocket.email');
        $this->password = config('shiprocket.password');
    }

    private function getToken(): string
    {
        return Cache::remember('shiprocket_token', 3600 * 9, function () {
            $response = Http::post("{$this->baseUrl}/auth/login", [
                'email' => $this->email,
                'password' => $this->password,
            ]);

            if (!$response->successful()) {
                throw new \Exception('Shiprocket authentication failed.');
            }

            return $response->json('token');
        });
    }

    public function createOrder(Order $order): array
    {
        $address = $order->shipping_address;
        $items = $order->items->map(fn ($item) => [
            'name' => $item->product_name,
            'sku' => $item->product_sku,
            'units' => $item->quantity,
            'selling_price' => $item->price,
        ])->toArray();

        $response = Http::withToken($this->getToken())
            ->post("{$this->baseUrl}/orders/create/adhoc", [
                'order_id' => $order->order_number,
                'order_date' => $order->created_at->format('Y-m-d H:i'),
                'pickup_location' => 'Primary',
                'billing_customer_name' => $address['full_name'],
                'billing_address' => $address['address_line1'],
                'billing_city' => $address['city'],
                'billing_pincode' => $address['pincode'],
                'billing_state' => $address['state'],
                'billing_country' => $address['country'] ?? 'India',
                'billing_email' => $order->user->email ?? '',
                'billing_phone' => $address['phone'],
                'shipping_is_billing' => true,
                'order_items' => $items,
                'payment_method' => $order->payment_method === 'cod' ? 'COD' : 'Prepaid',
                'sub_total' => $order->subtotal,
                'length' => 10,
                'breadth' => 10,
                'height' => 5,
                'weight' => 0.5,
            ]);

        if (!$response->successful()) {
            Log::error('Shiprocket order creation failed', ['response' => $response->json()]);
            throw new \Exception('Failed to create Shiprocket shipment.');
        }

        $data = $response->json();
        $order->update([
            'shiprocket_order_id' => $data['order_id'] ?? null,
            'shiprocket_shipment_id' => $data['shipment_id'] ?? null,
        ]);

        return $data;
    }

    public function trackShipment(string $awbCode): array
    {
        $response = Http::withToken($this->getToken())
            ->get("{$this->baseUrl}/courier/track/awb/{$awbCode}");

        return $response->json() ?? [];
    }
}