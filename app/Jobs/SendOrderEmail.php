<?php

namespace App\Jobs;

use App\Models\Order;
use App\Mail\OrderConfirmedMail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendOrderEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public function __construct(
        public readonly Order $order,
        public readonly string $type
    ) {
    }

    public function handle(): void
    {
        if (!$this->order->user?->email) return;

        $mailable = match ($this->type) {
            'order_confirmed' => new OrderConfirmedMail($this->order),
            default => null,
        };

        if ($mailable) {
            Mail::to($this->order->user->email)->send($mailable);
        }
    }
}