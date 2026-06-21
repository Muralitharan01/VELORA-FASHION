<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Contracts\Repositories\OrderRepositoryInterface;
use App\Contracts\Repositories\CustomerRepositoryInterface;
use App\Contracts\Repositories\ProductRepositoryInterface;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function __construct(
        private OrderRepositoryInterface $orderRepository,
        private CustomerRepositoryInterface $customerRepository,
        private ProductRepositoryInterface $productRepository
    ) {
    }

    public function index(): JsonResponse
    {
        $stats = $this->orderRepository->getDashboardStats();
        $stats['total_customers'] = $this->customerRepository->getTotalCount();
        $stats['total_products'] = Product::count();
        $stats['pending_reviews'] = Review::where('is_approved', false)->count();
        $stats['pending_returns'] = \App\Models\ReturnRequest::where('status', 'pending')->count();
        $stats['low_stock_count'] = Product::where('stock', '<=', 10)->count();

        $recentOrders = $this->orderRepository->getRecentOrders(10);

        $topProducts = Product::withCount(['items as sold_count' => function ($q) {
            $q->join('orders', 'order_items.order_id', '=', 'orders.id')
              ->where('orders.status', 'delivered');
        }])
        ->orderByDesc('sold_count')
        ->limit(5)
        ->get();

        $lowStockProducts = Product::where('stock', '<=', 10)
            ->select('id', 'name', 'sku', 'stock', 'thumbnail')
            ->limit(5)
            ->get();

        $salesData = $this->orderRepository->getSalesReport(
            now()->subDays(30)->toDateString(),
            now()->toDateString()
        );

        return response()->json([
            'stats' => $stats,
            'recent_orders' => $recentOrders,
            'top_products' => $topProducts,
            'low_stock_products' => $lowStockProducts,
            'sales_data' => $salesData,
        ]);
    }
}