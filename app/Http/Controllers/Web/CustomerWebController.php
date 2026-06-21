<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Contracts\Repositories\ProductRepositoryInterface;
use App\Contracts\Repositories\CategoryRepositoryInterface;
use App\Contracts\Repositories\OrderRepositoryInterface;
use App\Models\Address;
use App\Models\ReturnRequest;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerWebController extends Controller
{
    public function __construct(
        private ProductRepositoryInterface $productRepository,
        private CategoryRepositoryInterface $categoryRepository,
        private OrderRepositoryInterface $orderRepository
    ) {
    }

    public function home(Request $request)
    {
        $featured = $this->productRepository->getFeatured(8);
        $newArrivals = $this->productRepository->getNewArrivals(8);
        $trending = $this->productRepository->getTrending(8);
        $bestSellers = $this->productRepository->getBestSellers(8);
        $categories = $this->categoryRepository->getHierarchy();
        
        return view('home', compact('featured', 'newArrivals', 'trending', 'bestSellers', 'categories'));
    }

    public function shop(Request $request)
    {
        $categories = $this->categoryRepository->getHierarchy();
        // Initially load products based on requests for SEO
        $filters = $request->only(['category_id', 'search', 'min_price', 'max_price', 'sizes', 'sort']);
        $products = $this->productRepository->paginate($filters, 12);
        
        return view('shop', compact('categories', 'products'));
    }

    public function productDetail(string $slug)
    {
        $product = $this->productRepository->findBySlug($slug);

        if (!$product) {
            abort(404, 'Product not found.');
        }

        $this->productRepository->incrementViewCount($product);
        $related = $this->productRepository->getRelated($product, 4);

        return view('product-detail', compact('product', 'related'));
    }

    public function cart()
    {
        return view('cart');
    }

    public function checkout()
    {
        $user = Auth::user();
        $addresses = Address::where('user_id', $user->id)->get();
        return view('checkout', compact('addresses'));
    }

    public function orderSuccess(string $orderNumber)
    {
        $order = $this->orderRepository->findByOrderNumber($orderNumber);
        
        if (!$order || $order->user_id !== Auth::id()) {
            abort(404, 'Order not found.');
        }

        return view('order-success', compact('order'));
    }

    public function wishlist()
    {
        return view('wishlist');
    }

    public function account()
    {
        $user = Auth::user()->load('addresses');
        $orders = $this->orderRepository->getForUser($user->id);
        $returns = ReturnRequest::where('user_id', $user->id)->with(['order', 'orderItem'])->latest()->get();

        return view('account', compact('user', 'orders', 'returns'));
    }

    public function loginForm()
    {
        if (Auth::check()) {
            return redirect()->route('account');
        }
        return view('auth.login');
    }

    public function registerForm()
    {
        if (Auth::check()) {
            return redirect()->route('account');
        }
        return view('auth.register');
    }

    public function forgotPasswordForm()
    {
        if (Auth::check()) {
            return redirect()->route('account');
        }
        return view('auth.forgot-password');
    }

    public function resetPasswordForm()
    {
        if (Auth::check()) {
            return redirect()->route('account');
        }
        return view('auth.reset-password');
    }

    public function faq()
    {
        return view('faq');
    }

    public function terms()
    {
        return view('terms');
    }

    public function privacy()
    {
        return view('privacy');
    }

    public function shipping()
    {
        return view('shipping');
    }
}
