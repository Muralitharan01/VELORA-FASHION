<?php

namespace App\Services;

use App\Contracts\Repositories\CouponRepositoryInterface;
use App\Models\Coupon;

class CouponService
{
    public function __construct(private CouponRepositoryInterface $couponRepository)
    {
    }

    public function validate(string $code, float $cartTotal, int $userId): array
    {
        $coupon = $this->couponRepository->findByCode($code);

        if (!$coupon) {
            return ['valid' => false, 'message' => 'Invalid coupon code.'];
        }

        if (!$coupon->isValid()) {
            return ['valid' => false, 'message' => 'This coupon has expired or is no longer active.'];
        }

        if ($cartTotal < $coupon->min_purchase) {
            return ['valid' => false, 'message' => "Minimum purchase of ₹{$coupon->min_purchase} required."];
        }

        $userUsage = $this->couponRepository->getUserUsageCount($coupon->id, $userId);
        if ($userUsage >= $coupon->per_user_limit) {
            return ['valid' => false, 'message' => 'You have already used this coupon.'];
        }

        $discount = $coupon->type === 'percentage'
            ? min($cartTotal * ($coupon->value / 100), $coupon->max_discount ?? PHP_FLOAT_MAX)
            : min($coupon->value, $cartTotal);

        return [
            'valid' => true,
            'coupon' => $coupon,
            'discount' => round($discount, 2),
            'message' => 'Coupon applied successfully!',
        ];
    }
}