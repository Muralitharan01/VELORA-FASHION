<?php

namespace App\Repositories;

use App\Contracts\Repositories\ReviewRepositoryInterface;
use App\Models\Review;
use Illuminate\Pagination\LengthAwarePaginator;

class ReviewRepository extends BaseRepository implements ReviewRepositoryInterface
{
    public function __construct(Review $model)
    {
        parent::__construct($model);
    }

    public function getForProduct(int $productId, int $perPage = 10): LengthAwarePaginator
    {
        return Review::with(['user', 'images'])
            ->where('product_id', $productId)
            ->where('is_approved', true)
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    public function create(array $data): Review
    {
        return Review::create($data);
    }

    public function approve(Review $review): Review
    {
        $review->update(['is_approved' => true]);
        return $review;
    }

    public function addAdminReply(Review $review, string $reply): Review
    {
        $review->update(['admin_reply' => $reply]);
        return $review;
    }

    public function getPendingReviews(int $perPage = 20): LengthAwarePaginator
    {
        return Review::with(['user', 'product'])
            ->where('is_approved', false)
            ->latest()
            ->paginate($perPage);
    }
}