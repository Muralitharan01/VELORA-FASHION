<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    private string $baseUrl;
    private string $accessToken;
    private string $phoneNumberId;

    public function __construct()
    {
        $this->baseUrl = config('whatsapp.base_url');
        $this->accessToken = config('whatsapp.access_token');
        $this->phoneNumberId = config('whatsapp.phone_number_id');
    }

    public function sendOrderNotification(Order $order, string $event): void
    {
        $phone = data_get($order->shipping_address, 'phone');
        if (!$phone) return;

        $template = $this->getTemplate($event);
        if (!$template) return;

        $this->sendTemplateMessage($phone, $template['name'], $template['parameters']($order));
    }

    private function sendTemplateMessage(string $phone, string $templateName, array $parameters): void
    {
        $phone = '91' . preg_replace('/[^0-9]/', '', $phone);

        $response = Http::withToken($this->accessToken)
            ->post("{$this->baseUrl}/{$this->phoneNumberId}/messages", [
                'messaging_product' => 'whatsapp',
                'to' => $phone,
                'type' => 'template',
                'template' => [
                    'name' => $templateName,
                    'language' => ['code' => 'en'],
                    'components' => [
                        [
                            'type' => 'body',
                            'parameters' => $parameters,
                        ]
                    ],
                ],
            ]);

        if (!$response->successful()) {
            Log::error('WhatsApp notification failed', [
                'phone' => $phone,
                'template' => $templateName,
                'response' => $response->json(),
            ]);
        }
    }

    private function getTemplate(string $event): ?array
    {
        $templates = [
            'order_confirmed' => [
                'name' => 'velora_order_confirmed',
                'parameters' => fn (Order $o) => [
                    ['type' => 'text', 'text' => data_get($o->shipping_address, 'full_name')],
                    ['type' => 'text', 'text' => $o->order_number],
                    ['type' => 'text', 'text' => '₹' . number_format($o->total, 2)],
                ],
            ],
            'shipped' => [
                'name' => 'velora_order_shipped',
                'parameters' => fn (Order $o) => [
                    ['type' => 'text', 'text' => data_get($o->shipping_address, 'full_name')],
                    ['type' => 'text', 'text' => $o->order_number],
                    ['type' => 'text', 'text' => $o->awb_code ?? 'N/A'],
                    ['type' => 'text', 'text' => $o->courier_name ?? 'N/A'],
                ],
            ],
            'delivered' => [
                'name' => 'velora_order_delivered',
                'parameters' => fn (Order $o) => [
                    ['type' => 'text', 'text' => data_get($o->shipping_address, 'full_name')],
                    ['type' => 'text', 'text' => $o->order_number],
                ],
            ],
            'cancelled' => [
                'name' => 'velora_order_cancelled',
                'parameters' => fn (Order $o) => [
                    ['type' => 'text', 'text' => data_get($o->shipping_address, 'full_name')],
                    ['type' => 'text', 'text' => $o->order_number],
                ],
            ],
        ];

        return $templates[$event] ?? null;
    }
}