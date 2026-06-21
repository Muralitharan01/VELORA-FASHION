<?php

namespace App\Contracts\Repositories;

use App\Models\Product;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface ProductRepositoryInterface
{
    public function findBySlug(string $slug): ?Product;
    public function paginate(array $filters, int $perPage = 20): LengthAwarePaginator;
    public function getFeatured(int $limit = 8): Collection;
    public function getNewArrivals(int $limit = 8): Collection;
    public function getTrending(int $limit = 8): Collection;
    public function getBestSellers(int $limit = 8): Collection;
    public function getRelated(Product $product, int $limit = 6): Collection;
    public function create(array $data): Product;
    public function update(Product $product, array $data): Product;
    public function delete(Product $product): bool;
    public function incrementViewCount(Product $product): void;
    public function updateRating(Product $product): void;
}