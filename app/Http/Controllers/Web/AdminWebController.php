<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Contracts\Repositories\OrderRepositoryInterface;
use App\Contracts\Repositories\CustomerRepositoryInterface;
use App\Contracts\Repositories\ProductRepositoryInterface;
use App\Contracts\Repositories\CategoryRepositoryInterface;
use App\Models\Product;
use App\Models\Review;
use App\Models\ReturnRequest;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminWebController extends Controller
{
    public function __construct(
        private OrderRepositoryInterface $orderRepository,
        private CustomerRepositoryInterface $customerRepository,
        private ProductRepositoryInterface $productRepository,
        private CategoryRepositoryInterface $categoryRepository
    ) {
    }

    public function loginForm()
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');
    }

    public function dashboard()
    {
        $stats = $this->orderRepository->getDashboardStats();
        $stats['total_customers'] = $this->customerRepository->getTotalCount();
        $stats['total_products'] = Product::count();
        $stats['pending_reviews'] = Review::where('is_approved', false)->count();
        $stats['pending_returns'] = ReturnRequest::where('status', 'pending')->count();
        $stats['low_stock_count'] = Product::where('stock', '<=', 10)->count();

        $recentOrders = $this->orderRepository->getRecentOrders(10);
        $lowStockProducts = Product::where('stock', '<=', 10)->limit(5)->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'lowStockProducts'));
    }

    public function categories()
    {
        return view('admin.categories');
    }

    public function products()
    {
        return view('admin.products');
    }

    public function orders()
    {
        return view('admin.orders');
    }

    public function orderDetail(string $id)
    {
        $order = $this->orderRepository->findByOrderNumber($id);
        
        if (!$order) {
            // Try by database ID
            $order = $this->orderRepository->find($id);
        }

        if (!$order) {
            abort(404, 'Order not found.');
        }

        return view('admin.order-detail', compact('order'));
    }

    public function customers()
    {
        return view('admin.customers');
    }

    public function coupons()
    {
        return view('admin.coupons');
    }

    public function reviews()
    {
        return view('admin.reviews');
    }

    public function returns()
    {
        return view('admin.returns');
    }

    public function reports()
    {
        return view('admin.reports');
    }

    public function settings()
    {
        $settings = Setting::all()->pluck('value', 'key')->toArray();
        return view('admin.settings', compact('settings'));
    }
}
