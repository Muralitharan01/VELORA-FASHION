<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Contracts\Repositories\OrderRepositoryInterface;
use App\Services\OrderService;
use App\Services\RazorpayService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(
        private OrderService $orderService,
        private OrderRepositoryInterface $orderRepository,
        private RazorpayService $razorpayService
    ) {
    }

    public function index(Request $request): JsonResponse
    {
        $orders = $this->orderRepository->getForUser($request->user()->id);
        return response()->json($orders);
    }

    public function show(string $orderNumber): JsonResponse
    {
        $order = $this->orderRepository->findByOrderNumber($orderNumber);

        if (!$order || $order->user_id !== auth()->id()) {
            return response()->json(['message' => 'Order not found.'], 404);
        }

        return response()->json($order);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'shipping_address' => 'required|array',
            'shipping_address.full_name' => 'required|string',
            'shipping_address.phone' => 'required|string',
            'shipping_address.address_line1' => 'required|string',
            'shipping_address.city' => 'required|string',
            'shipping_address.state' => 'required|string',
            'shipping_address.pincode' => 'required|string',
            'payment_method' => 'required|in:razorpay,cod',
            'coupon_code' => 'nullable|string',
            'notes' => 'nullable|string|max:500',
        ]);

        $order = $this->orderService->createFromCart($request->user(), $validated);

        if ($validated['payment_method'] === 'razorpay') {
            $razorpayOrder = $this->razorpayService->createOrder($order);
            return response()->json([
                'order' => $order,
                'razorpay_order' => $razorpayOrder,
            ], 201);
        }

        return response()->json(['order' => $order], 201);
    }

    public function verifyPayment(Request $request, string $orderNumber): JsonResponse
    {
        $validated = $request->validate([
            'razorpay_order_id' => 'required|string',
            'razorpay_payment_id' => 'required|string',
            'razorpay_signature' => 'required|string',
        ]);

        $order = $this->orderRepository->findByOrderNumber($orderNumber);

        if (!$order || $order->user_id !== auth()->id()) {
            return response()->json(['message' => 'Order not found.'], 404);
        }

        $isValid = $this->razorpayService->verifyPayment(
            $validated['razorpay_order_id'],
            $validated['razorpay_payment_id'],
            $validated['razorpay_signature']
        );

        if (!$isValid) {
            return response()->json(['message' => 'Payment verification failed.'], 422);
        }

        $this->razorpayService->handlePaymentSuccess($order, $validated);

        return response()->json(['message' => 'Payment verified successfully.', 'order' => $order->fresh()]);
    }

    public function verifyPaymentFromRequest(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'order_id' => 'required|integer',
            'razorpay_order_id' => 'required|string',
            'razorpay_payment_id' => 'required|string',
            'razorpay_signature' => 'required|string',
        ]);

        $order = \App\Models\Order::find($validated['order_id']);

        if (!$order || $order->user_id !== auth()->id()) {
            return response()->json(['message' => 'Order not found.'], 404);
        }

        $isValid = $this->razorpayService->verifyPayment(
            $validated['razorpay_order_id'],
            $validated['razorpay_payment_id'],
            $validated['razorpay_signature']
        );

        if (!$isValid) {
            return response()->json(['message' => 'Payment verification failed.'], 422);
        }

        $this->razorpayService->handlePaymentSuccess($order, $validated);

        return response()->json([
            'success' => true,
            'message' => 'Payment verified successfully.',
            'order' => $order->fresh()
        ]);
    }
}