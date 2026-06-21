<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Contracts\Repositories\OrderRepositoryInterface;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function __construct(private OrderRepositoryInterface $orderRepository)
    {
    }

    public function sales(Request $request): JsonResponse
    {
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $startDate = $request->input('start_date', now()->subDays(30)->toDateString());
        $endDate = $request->input('end_date', now()->toDateString());

        $data = $this->orderRepository->getSalesReport($startDate, $endDate);
        return response()->json($data);
    }

    public function inventory(): JsonResponse
    {
        $data = Product::with('category')
            ->select('id', 'name', 'sku', 'stock', 'category_id', 'is_active')
            ->orderBy('stock')
            ->paginate(50);

        return response()->json($data);
    }

    public function revenue(Request $request): JsonResponse
    {
        $monthly = Order::selectRaw("DATE_FORMAT(created_at, '%Y-%m') as month, SUM(total) as revenue, COUNT(*) as orders")
            ->where('payment_status', 'paid')
            ->whereYear('created_at', now()->year)
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return response()->json($monthly);
    }
}