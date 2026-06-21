<?php

namespace App\Contracts\Repositories;

use App\Models\Cart;

interface CartRepositoryInterface extends BaseRepositoryInterface
{
    public function findOrCreate(?int $userId, ?string $sessionId): Cart;
    public function addItem(Cart $cart, int $productId, ?int $variantId, int $quantity, float $price): void;
    public function updateItem(Cart $cart, int $itemId, int $quantity): void;
    public function removeItem(Cart $cart, int $itemId): void;
    public function clear(Cart $cart): void;
    public function mergeGuestCart(string $sessionId, int $userId): void;
}