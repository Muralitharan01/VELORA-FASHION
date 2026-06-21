<?php

namespace App\Repositories;

use App\Contracts\Repositories\CategoryRepositoryInterface;
use App\Models\Category;
use Illuminate\Database\Eloquent\Collection;

class CategoryRepository extends BaseRepository implements CategoryRepositoryInterface
{
    public function __construct(Category $model)
    {
        parent::__construct($model);
    }

    public function findBySlug(string $slug): ?Category
    {
        return Category::where('slug', $slug)->active()->first();
    }

    public function getActiveParents(): Collection
    {
        return Category::with('children')
            ->parents()
            ->active()
            ->orderBy('sort_order')
            ->get();
    }

    public function getHierarchy(): Collection
    {
        return Category::with(['children' => function ($q) {
            $q->active()->orderBy('sort_order');
        }])->parents()->active()->orderBy('sort_order')->get();
    }

    public function create(array $data): Category
    {
        return Category::create($data);
    }

    public function update(Category $category, array $data): Category
    {
        $category->update($data);
        return $category->fresh();
    }

    public function delete(Category $category): bool
    {
        return $category->delete();
    }
}