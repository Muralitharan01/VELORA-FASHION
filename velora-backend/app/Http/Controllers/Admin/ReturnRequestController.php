<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ReturnRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReturnRequestController extends Controller
{
    /**
     * Display a listing of return/exchange requests for admin.
     */
    public function index(): JsonResponse
    {
        $requests = ReturnRequest::with(['user', 'order', 'orderItem'])
            ->latest()
            ->paginate(15);
            
        return response()->json($requests);
    }

    /**
     * Update the status of a return request.
     */
    public function updateStatus(Request $request, ReturnRequest $returnRequest): JsonResponse
    {
        $validated = $request->validate([
            'status' => 'required|string|in:pending,approved,rejected,completed',
            'admin_notes' => 'nullable|string',
        ]);

        $returnRequest->update($validated);

        // If the return request is marked completed, we can optionally update the order status
        if ($validated['status'] === 'completed') {
            $order = $returnRequest->order;
            
            // If it is a full return (no specific order_item_id) or all items are returned, update order status
            if (!$returnRequest->order_item_id) {
                $order->update([
                    'status' => $returnRequest->type === 'return' ? 'returned' : 'confirmed',
                    'payment_status' => $returnRequest->type === 'return' ? 'refunded' : $order->payment_status
                ]);
            }
        }

        return response()->json([
            'message' => 'Return request status updated successfully.',
            'return_request' => $returnRequest->load(['user', 'order', 'orderItem'])
        ]);
    }
}
