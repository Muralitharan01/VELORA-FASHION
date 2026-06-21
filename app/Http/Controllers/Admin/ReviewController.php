<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Contracts\Repositories\ReviewRepositoryInterface;
use App\Contracts\Repositories\ProductRepositoryInterface;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function __construct(
        private ReviewRepositoryInterface $reviewRepository,
        private ProductRepositoryInterface $productRepository
    ) {
    }

    public function index(Request $request): JsonResponse
    {
        return response()->json($this->reviewRepository->getPendingReviews());
    }

    public function approve(Review $review): JsonResponse
    {
        $review = $this->reviewRepository->approve($review);

        $product = Product::find($review->product_id);
        if ($product) {
            $this->productRepository->updateRating($product);
        }

        return response()->json(['message' => 'Review approved.', 'review' => $review]);
    }

    public function reply(Request $request, Review $review): JsonResponse
    {
        $request->validate(['reply' => 'required|string|max:1000']);
        $review = $this->reviewRepository->addAdminReply($review, $request->reply);
        return response()->json($review);
    }
}