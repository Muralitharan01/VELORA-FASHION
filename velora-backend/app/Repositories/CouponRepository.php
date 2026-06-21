<?php

namespace App\Repositories;

use App\Contracts\Repositories\CouponRepositoryInterface;
use App\Models\Coupon;
use App\Models\CouponUsage;

class CouponRepository extends BaseRepository implements CouponRepositoryInterface
{
    public function __construct(Coupon $model)
    {
        parent::__construct($model);
    }

    public function findByCode(string $code): ?Coupon
    {
        return Coupon::where('code', strtoupper($code))->first();
    }

    public function recordUsage(int $couponId, int $userId, int $orderId, float $discount): void
    {
        CouponUsage::create([
            'coupon_id' => $couponId,
            'user_id' => $userId,
            'order_id' => $orderId,
            'discount_applied' => $discount,
        ]);

        Coupon::where('id', $couponId)->increment('usage_count');
    }

    public function getUserUsageCount(int $couponId, int $userId): int
    {
        return CouponUsage::where('coupon_id', $couponId)->where('user_id', $userId)->count();
    }
}