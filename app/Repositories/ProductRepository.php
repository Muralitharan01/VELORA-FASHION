<?php

namespace App\Repositories;

use App\Contracts\Repositories\ProductRepositoryInterface;
use App\Models\Product;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class ProductRepository extends BaseRepository implements ProductRepositoryInterface
{
    public function __construct(Product $model)
    {
        parent::__construct($model);
    }

    public function findBySlug(string $slug): ?Product
    {
        return Product::with(['category', 'images', 'variants', 'specifications'])
            ->where('slug', $slug)
            ->active()
            ->first();
    }

    public function paginate(array $filters, int $perPage = 20): LengthAwarePaginator
    {
        $query = Product::with(['category', 'images'])->active();

        if (!empty($filters['category_id'])) {
            $categoryIds = $this->getCategoryAndChildrenIds((int)$filters['category_id']);
            $query->whereIn('category_id', $categoryIds);
        }

        if (!empty($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('name', 'like', "%{$filters['search']}%")
                  ->orWhere('sku', 'like', "%{$filters['search']}%");
            });
        }

        if (!empty($filters['min_price'])) {
            $query->where('selling_price', '>=', $filters['min_price']);
        }

        if (!empty($filters['max_price'])) {
            $query->where('selling_price', '<=', $filters['max_price']);
        }

        if (!empty($filters['sizes'])) {
            $query->whereHas('variants', function ($q) use ($filters) {
                $q->whereIn('size', $filters['sizes']);
            });
        }

        $sortColumn = match($filters['sort'] ?? 'latest') {
            'price_asc' => 'selling_price',
            'price_desc' => 'selling_price',
            'popular' => 'view_count',
            'rating' => 'rating_average',
            default => 'created_at',
        };

        $sortDirection = ($filters['sort'] ?? '') === 'price_asc' ? 'asc' : 'desc';

        return $query->orderBy($sortColumn, $sortDirection)->paginate($perPage);
    }

    public function getFeatured(int $limit = 8): Collection
    {
        return Product::with(['images'])->featured()->latest()->limit($limit)->get();
    }

    public function getNewArrivals(int $limit = 8): Collection
    {
        return Product::with(['images'])->newArrivals()->latest()->limit($limit)->get();
    }

    public function getTrending(int $limit = 8): Collection
    {
        return Product::with(['images'])->trending()->latest()->limit($limit)->get();
    }

    public function getBestSellers(int $limit = 8): Collection
    {
        return Product::with(['images'])->bestSellers()->latest()->limit($limit)->get();
    }

    public function getRelated(Product $product, int $limit = 6): Collection
    {
        return Product::with(['images'])
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->active()
            ->latest()
            ->limit($limit)
            ->get();
    }

    public function create(array $data): Product
    {
        return Product::create($data);
    }

    public function update(Product $product, array $data): Product
    {
        $product->update($data);
        return $product->fresh();
    }

    public function delete(Product $product): bool
    {
        return $product->delete();
    }

    public function incrementViewCount(Product $product): void
    {
        $product->increment('view_count');
    }

    public function updateRating(Product $product): void
    {
        $avg = $product->reviews()->avg('rating') ?? 0;
        $count = $product->reviews()->count();
        $product->update(['rating_average' => $avg, 'rating_count' => $count]);
    }

    private function getCategoryAndChildrenIds(int $categoryId): array
    {
        $ids = [$categoryId];
        $category = \App\Models\Category::with('children')->find($categoryId);
        if ($category && $category->children) {
            foreach ($category->children as $child) {
                $ids = array_merge($ids, $this->getCategoryAndChildrenIds($child->id));
            }
        }
        return array_unique($ids);
    }
}