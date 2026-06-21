<?php

namespace App\Repositories;

use App\Contracts\Repositories\WishlistRepositoryInterface;
use App\Models\Wishlist;
use Illuminate\Database\Eloquent\Collection;

class WishlistRepository extends BaseRepository implements WishlistRepositoryInterface
{
    public function __construct(Wishlist $model)
    {
        parent::__construct($model);
    }

    public function getForUser(int $userId): Collection
    {
        return Wishlist::with(['product.images'])->where('user_id', $userId)->latest()->get();
    }

    public function toggle(int $userId, int $productId): bool
    {
        $existing = Wishlist::where('user_id', $userId)->where('product_id', $productId)->first();

        if ($existing) {
            $existing->delete();
            return false;
        }

        Wishlist::create(['user_id' => $userId, 'product_id' => $productId]);
        return true;
    }

    public function isWishlisted(int $userId, int $productId): bool
    {
        return Wishlist::where('user_id', $userId)->where('product_id', $productId)->exists();
    }

    public function removeAll(int $userId): void
    {
        Wishlist::where('user_id', $userId)->delete();
    }
}