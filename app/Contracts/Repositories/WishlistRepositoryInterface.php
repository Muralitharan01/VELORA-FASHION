<?php

namespace App\Contracts\Repositories;

use Illuminate\Database\Eloquent\Collection;

interface WishlistRepositoryInterface
{
    public function getForUser(int $userId): Collection;
    public function toggle(int $userId, int $productId): bool;
    public function isWishlisted(int $userId, int $productId): bool;
    public function removeAll(int $userId): void;
}