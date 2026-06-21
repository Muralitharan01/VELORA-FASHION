<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\Http;

class RazorpayService
{
    private string $keyId;
    private string $keySecret;

    public function __construct()
    {
        $this->keyId = config('razorpay.key_id');
        $this->keySecret = config('razorpay.key_secret');
    }

    public function createOrder(Order $order): array
    {
        $response = Http::withBasicAuth($this->keyId, $this->keySecret)
            ->post('https://api.razorpay.com/v1/orders', [
                'amount' => (int) ($order->total * 100),
                'currency' => 'INR',
                'receipt' => $order->order_number,
                'notes' => ['order_id' => $order->id],
            ]);

        if (!$response->successful()) {
            throw new \Exception('Failed to create Razorpay order.');
        }

        $data = $response->json();

        Payment::updateOrCreate(
            ['order_id' => $order->id],
            [
                'razorpay_order_id' => $data['id'],
                'method' => 'razorpay',
                'status' => 'pending',
                'amount' => $order->total,
                'currency' => 'INR',
            ]
        );

        return $data;
    }

    public function verifyPayment(string $orderId, string $paymentId, string $signature): bool
    {
        $expectedSignature = hash_hmac('sha256', $orderId . '|' . $paymentId, $this->keySecret);
        return hash_equals($expectedSignature, $signature);
    }

    public function handlePaymentSuccess(Order $order, array $paymentData): void
    {
        $order->payment()->update([
            'razorpay_payment_id' => $paymentData['razorpay_payment_id'],
            'razorpay_signature' => $paymentData['razorpay_signature'],
            'status' => 'paid',
            'gateway_response' => $paymentData,
        ]);

        $order->update(['payment_status' => 'paid', 'status' => 'confirmed']);
    }
}