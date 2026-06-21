<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Contracts\Repositories\CartRepositoryInterface;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(private CartRepositoryInterface $cartRepository)
    {
    }

    public function index(Request $request): JsonResponse
    {
        $cart = $this->cartRepository->findOrCreate(
            $request->user()?->id,
            $request->session_id
        );

        return response()->json($cart->load(['items.product.images', 'items.variant']));
    }

    public function add(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'variant_id' => 'nullable|integer|exists:product_variants,id',
            'quantity' => 'required|integer|min:1|max:10',
        ]);

        $product = Product::findOrFail($validated['product_id']);

        $cart = $this->cartRepository->findOrCreate(
            $request->user()?->id,
            $request->session_id
        );

        $this->cartRepository->addItem(
            $cart,
            $product->id,
            $validated['variant_id'] ?? null,
            $validated['quantity'],
            $product->selling_price
        );

        return response()->json($cart->fresh(['items.product.images', 'items.variant']));
    }

    public function update(Request $request, int $itemId): JsonResponse
    {
        $validated = $request->validate(['quantity' => 'required|integer|min:1|max:10']);

        $cart = $this->cartRepository->findOrCreate(
            $request->user()?->id,
            $request->session_id
        );

        $this->cartRepository->updateItem($cart, $itemId, $validated['quantity']);

        return response()->json($cart->fresh(['items.product.images', 'items.variant']));
    }

    public function remove(Request $request, int $itemId): JsonResponse
    {
        $cart = $this->cartRepository->findOrCreate(
            $request->user()?->id,
            $request->session_id
        );

        $this->cartRepository->removeItem($cart, $itemId);

        return response()->json($cart->fresh(['items.product.images', 'items.variant']));
    }

    public function clear(Request $request): JsonResponse
    {
        $cart = $this->cartRepository->findOrCreate(
            $request->user()?->id,
            $request->session_id
        );

        $this->cartRepository->clear($cart);

        return response()->json(['message' => 'Cart cleared.']);
    }

    public function sync(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'items' => 'required|array',
            'items.*.product_id' => 'required|integer|exists:products,id',
            'items.*.variant_id' => 'nullable|integer|exists:product_variants,id',
            'items.*.quantity' => 'required|integer|min:1|max:10',
        ]);

        $cart = $this->cartRepository->findOrCreate(
            $request->user()?->id,
            $request->session_id
        );

        foreach ($validated['items'] as $item) {
            $product = Product::findOrFail($item['product_id']);
            $this->cartRepository->addItem(
                $cart,
                $item['product_id'],
                $item['variant_id'] ?? null,
                $item['quantity'],
                $product->selling_price
            );
        }

        return response()->json($cart->fresh(['items.product.images', 'items.variant']));
    }
}