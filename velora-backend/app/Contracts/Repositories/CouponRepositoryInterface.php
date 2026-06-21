<?php

namespace App\Contracts\Repositories;

use App\Models\Coupon;

interface CouponRepositoryInterface
{
    public function findByCode(string $code): ?Coupon;
    public function recordUsage(int $couponId, int $userId, int $orderId, float $discount): void;
    public function getUserUsageCount(int $couponId, int $userId): int;
}