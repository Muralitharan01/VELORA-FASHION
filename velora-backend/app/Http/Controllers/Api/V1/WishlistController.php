<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Contracts\Repositories\WishlistRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function __construct(private WishlistRepositoryInterface $wishlistRepository)
    {
    }

    public function index(Request $request): JsonResponse
    {
        return response()->json($this->wishlistRepository->getForUser($request->user()->id));
    }

    public function toggle(Request $request): JsonResponse
    {
        $request->validate(['product_id' => 'required|integer|exists:products,id']);

        $added = $this->wishlistRepository->toggle($request->user()->id, $request->product_id);

        return response()->json([
            'message' => $added ? 'Added to wishlist.' : 'Removed from wishlist.',
            'wishlisted' => $added,
        ]);
    }
}