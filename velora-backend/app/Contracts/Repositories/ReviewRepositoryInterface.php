<?php

namespace App\Contracts\Repositories;

use App\Models\Review;
use Illuminate\Pagination\LengthAwarePaginator;

interface ReviewRepositoryInterface
{
    public function getForProduct(int $productId, int $perPage = 10): LengthAwarePaginator;
    public function create(array $data): Review;
    public function approve(Review $review): Review;
    public function addAdminReply(Review $review, string $reply): Review;
    public function getPendingReviews(int $perPage = 20): LengthAwarePaginator;
}