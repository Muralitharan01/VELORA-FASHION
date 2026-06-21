<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Contracts\Repositories\ReviewRepositoryInterface;
use App\Contracts\Repositories\ProductRepositoryInterface;
use App\Models\Review;
use App\Models\ReviewImage;
use App\Services\ImageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function __construct(
        private ReviewRepositoryInterface $reviewRepository,
        private ProductRepositoryInterface $productRepository,
        private ImageService $imageService
    ) {
    }

    public function index(int $productId): JsonResponse
    {
        return response()->json($this->reviewRepository->getForProduct($productId));
    }

    public function store(Request $request, int $productId): JsonResponse
    {
        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'title' => 'nullable|string|max:100',
            'body' => 'required|string|max:2000',
            'images.*' => 'nullable|image|max:5120',
        ]);

        $review = $this->reviewRepository->create([
            'product_id' => $productId,
            'user_id' => $request->user()->id,
            'rating' => $validated['rating'],
            'title' => $validated['title'] ?? null,
            'body' => $validated['body'],
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $this->imageService->store($image, 'reviews');
                ReviewImage::create(['review_id' => $review->id, 'path' => $path]);
            }
        }

        $product = \App\Models\Product::find($productId);
        if ($product) {
            $this->productRepository->updateRating($product);
        }

        return response()->json(['message' => 'Review submitted for approval.', 'review' => $review], 201);
    }
}