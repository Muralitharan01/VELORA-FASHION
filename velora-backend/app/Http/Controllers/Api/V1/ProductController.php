<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Contracts\Repositories\ProductRepositoryInterface;
use App\Contracts\Repositories\CategoryRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct(
        private ProductRepositoryInterface $productRepository,
        private CategoryRepositoryInterface $categoryRepository
    ) {
    }

    public function index(Request $request): JsonResponse
    {
        $products = $this->productRepository->paginate($request->all());
        return response()->json($products);
    }

    public function show(string $slug): JsonResponse
    {
        $product = $this->productRepository->findBySlug($slug);

        if (!$product) {
            return response()->json(['message' => 'Product not found.'], 404);
        }

        $this->productRepository->incrementViewCount($product);
        $related = $this->productRepository->getRelated($product);

        return response()->json([
            'product' => $product,
            'related' => $related,
        ]);
    }

    public function featured(): JsonResponse
    {
        return response()->json($this->productRepository->getFeatured());
    }

    public function newArrivals(): JsonResponse
    {
        return response()->json($this->productRepository->getNewArrivals());
    }

    public function trending(): JsonResponse
    {
        return response()->json($this->productRepository->getTrending());
    }

    public function bestSellers(): JsonResponse
    {
        return response()->json($this->productRepository->getBestSellers());
    }
}