<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Contracts\Repositories\OrderRepositoryInterface;
use App\Services\OrderService;
use App\Services\ShiprocketService;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(
        private OrderRepositoryInterface $orderRepository,
        private OrderService $orderService,
        private ShiprocketService $shiprocketService
    ) {
    }

    public function index(Request $request): JsonResponse
    {
        $query = Order::with(['user', 'items'])->latest();

        if ($request->status) {
            $query->where('status', $request->status);
        }

        return response()->json($query->paginate(20));
    }

    public function show(Order $order): JsonResponse
    {
        return response()->json($order->load(['user', 'items.product', 'timelines', 'payment']));
    }

    public function updateStatus(Request $request, Order $order): JsonResponse
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,packed,shipped,out_for_delivery,delivered,returned,refunded,cancelled',
            'comment' => 'nullable|string|max:500',
        ]);

        $order = $this->orderService->updateStatus(
            $order,
            $validated['status'],
            $validated['comment'] ?? '',
            auth()->user()->name
        );

        return response()->json($order);
    }

    public function pushToShiprocket(Order $order): JsonResponse
    {
        $result = $this->shiprocketService->createOrder($order);
        return response()->json(['message' => 'Order pushed to Shiprocket.', 'data' => $result]);
    }
}