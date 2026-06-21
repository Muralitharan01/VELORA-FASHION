<?php

namespace App\Services;

use App\Contracts\Repositories\CartRepositoryInterface;
use App\Contracts\Repositories\CouponRepositoryInterface;
use App\Contracts\Repositories\OrderRepositoryInterface;
use App\Models\Order;
use App\Models\User;
use App\Jobs\SendWhatsAppMessage;
use App\Jobs\SendOrderEmail;
use Illuminate\Support\Facades\DB;

class OrderService
{
    public function __construct(
        private OrderRepositoryInterface $orderRepository,
        private CartRepositoryInterface $cartRepository,
        private CouponRepositoryInterface $couponRepository
    ) {
    }

    public function createFromCart(User $user, array $data): Order
    {
        return DB::transaction(function () use ($user, $data) {
            $cart = $this->cartRepository->findOrCreate($user->id, null);
            $cart->load(['items.product', 'items.variant']);

            if ($cart->items->isEmpty()) {
                throw new \Exception('Cart is empty.');
            }

            $subtotal = 0;
            $orderItems = [];

            foreach ($cart->items as $cartItem) {
                $price = $cartItem->price;
                $subtotal += $price * $cartItem->quantity;

                $orderItems[] = [
                    'product_id' => $cartItem->product_id,
                    'variant_id' => $cartItem->variant_id,
                    'product_name' => $cartItem->product->name,
                    'product_sku' => $cartItem->product->sku,
                    'variant_details' => $cartItem->variant ? ($cartItem->variant->size . ' / ' . $cartItem->variant->color) : null,
                    'thumbnail' => $cartItem->product->thumbnail,
                    'mrp' => $cartItem->product->mrp,
                    'price' => $price,
                    'quantity' => $cartItem->quantity,
                    'total' => $price * $cartItem->quantity,
                ];
            }

            $couponDiscount = 0;
            $couponId = null;

            if (!empty($data['coupon_code'])) {
                $coupon = $this->couponRepository->findByCode($data['coupon_code']);
                if ($coupon && $coupon->isValid() && $subtotal >= $coupon->min_purchase) {
                    $couponId = $coupon->id;
                    $couponDiscount = $coupon->type === 'percentage'
                        ? min($subtotal * ($coupon->value / 100), $coupon->max_discount ?? PHP_FLOAT_MAX)
                        : $coupon->value;
                }
            }

            $shippingCharge = $subtotal >= 499 ? 0 : 49;
            $total = $subtotal - $couponDiscount + $shippingCharge;

            $order = $this->orderRepository->create([
                'order_number' => Order::generateOrderNumber(),
                'user_id' => $user->id,
                'coupon_id' => $couponId,
                'shipping_address' => $data['shipping_address'],
                'payment_method' => $data['payment_method'],
                'subtotal' => $subtotal,
                'coupon_discount' => $couponDiscount,
                'shipping_charge' => $shippingCharge,
                'total' => $total,
                'notes' => $data['notes'] ?? null,
            ]);

            $order->items()->createMany($orderItems);

            $this->orderRepository->updateStatus($order, 'pending', 'Order placed successfully.', $user->name);

            if ($couponId) {
                $this->couponRepository->recordUsage($couponId, $user->id, $order->id, $couponDiscount);
            }

            $this->cartRepository->clear($cart);

            SendOrderEmail::dispatch($order, 'order_confirmed');
            SendWhatsAppMessage::dispatch($order, 'order_confirmed');

            return $order->load(['items', 'timelines']);
        });
    }

    public function updateStatus(Order $order, string $status, string $comment = '', string $adminName = 'Admin'): Order
    {
        $order = $this->orderRepository->updateStatus($order, $status, $comment, $adminName);
        SendWhatsAppMessage::dispatch($order, $status);
        return $order;
    }
}