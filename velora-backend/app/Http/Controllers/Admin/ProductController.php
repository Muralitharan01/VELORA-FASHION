<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Contracts\Repositories\ProductRepositoryInterface;
use App\Services\ProductService;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct(
        private ProductRepositoryInterface $productRepository,
        private ProductService $productService
    ) {
    }

    public function index(Request $request): JsonResponse
    {
        return response()->json($this->productRepository->paginate($request->all(), 20));
    }

    public function show(Product $product): JsonResponse
    {
        return response()->json($product->load(['category', 'images', 'variants', 'specifications']));
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|integer|exists:categories,id',
            'sub_category_id' => 'nullable|integer|exists:categories,id',
            'brand' => 'nullable|string|max:100',
            'short_description' => 'nullable|string|max:500',
            'description' => 'nullable|string',
            'mrp' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0|lte:mrp',
            'stock' => 'required|integer|min:0',
            'weight' => 'nullable|numeric',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'is_new_arrival' => 'boolean',
            'is_trending' => 'boolean',
            'is_best_seller' => 'boolean',
            'offer_badge' => 'nullable|string|max:50',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'images.*' => 'nullable|image|max:5120',
            'variants' => 'nullable|array',
            'specifications' => 'nullable|array',
        ]);

        $validated['images'] = $request->file('images') ?? [];
        $product = $this->productService->createProduct($validated);

        return response()->json($product, 201);
    }

    public function update(Request $request, Product $product): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'category_id' => 'sometimes|integer|exists:categories,id',
            'mrp' => 'sometimes|numeric|min:0',
            'selling_price' => 'sometimes|numeric|min:0',
            'stock' => 'sometimes|integer|min:0',
            'is_active' => 'sometimes|boolean',
            'is_featured' => 'sometimes|boolean',
            'images.*' => 'nullable|image|max:5120',
        ]);

        $validated['images'] = $request->file('images') ?? [];
        $product = $this->productService->updateProduct($product, $validated);

        return response()->json($product);
    }

    public function destroy(Product $product): JsonResponse
    {
        $this->productRepository->delete($product);
        return response()->json(['message' => 'Product deleted.']);
    }

    public function reorderImages(Request $request, Product $product): JsonResponse
    {
        $request->validate(['order' => 'required|array']);
        $this->productService->reorderImages($product, $request->order);
        return response()->json(['message' => 'Images reordered.']);
    }
}