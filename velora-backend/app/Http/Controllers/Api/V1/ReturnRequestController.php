<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\ReturnRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ReturnRequestController extends Controller
{
    /**
     * Display a listing of return/exchange requests.
     */
    public function index(Request $request): JsonResponse
    {
        $requests = $request->user()->returnRequests()->with(['order', 'orderItem'])->latest()->get();
        return response()->json($requests);
    }

    /**
     * Store a new return/exchange request.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'order_item_id' => 'nullable|exists:order_items,id',
            'type' => 'required|string|in:return,exchange',
            'reason' => 'required|string|min:10',
        ]);

        $user = $request->user();

        // Retrieve order and authorize
        $order = Order::where('id', $validated['order_id'])
            ->where('user_id', $user->id)
            ->first();

        if (!$order) {
            return response()->json(['message' => 'Order not found.'], 404);
        }

        // Return/Exchange can only be made on delivered orders
        if ($order->status !== 'delivered') {
            throw ValidationException::withMessages([
                'order_id' => ['Return/Exchange requests are only allowed for delivered orders.'],
            ]);
        }

        // Check if a return request already exists for this order/item
        $existsQuery = ReturnRequest::where('order_id', $order->id);
        if ($validated['order_item_id']) {
            $existsQuery->where('order_item_id', $validated['order_item_id']);
        }
        
        if ($existsQuery->exists()) {
            throw ValidationException::withMessages([
                'order_id' => ['A return or exchange request has already been submitted for this order/item.'],
            ]);
        }

        // Create return request
        $returnRequest = ReturnRequest::create([
            'order_id' => $order->id,
            'order_item_id' => $validated['order_item_id'] ?? null,
            'user_id' => $user->id,
            'type' => $validated['type'],
            'reason' => $validated['reason'],
            'status' => 'pending',
        ]);

        return response()->json([
            'message' => 'Return request submitted successfully.',
            'return_request' => $returnRequest
        ], 201);
    }
}
