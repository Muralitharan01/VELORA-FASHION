<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\CustomerWebController;
use App\Http\Controllers\Web\AdminWebController;

// Customer Front-End Routes
Route::get('/', [CustomerWebController::class, 'home'])->name('home');
Route::get('/products', [CustomerWebController::class, 'shop'])->name('shop');
Route::get('/products/{slug}', [CustomerWebController::class, 'productDetail'])->name('product.detail');
Route::get('/cart', [CustomerWebController::class, 'cart'])->name('cart');
Route::get('/faq', [CustomerWebController::class, 'faq'])->name('faq');
Route::get('/terms', [CustomerWebController::class, 'terms'])->name('terms');
Route::get('/privacy', [CustomerWebController::class, 'privacy'])->name('privacy');
Route::get('/shipping', [CustomerWebController::class, 'shipping'])->name('shipping');

// Customer Auth Routes
Route::get('/auth/login', [CustomerWebController::class, 'loginForm'])->name('login');
Route::get('/auth/register', [CustomerWebController::class, 'registerForm'])->name('register');
Route::get('/auth/forgot-password', [CustomerWebController::class, 'forgotPasswordForm'])->name('forgot-password');
Route::get('/auth/reset-password', [CustomerWebController::class, 'resetPasswordForm'])->name('reset-password');

// Google Socialite Auth
Route::get('/auth/google', [App\Http\Controllers\Api\V1\Auth\SocialAuthController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [App\Http\Controllers\Api\V1\Auth\SocialAuthController::class, 'handleGoogleCallback']);

// Protected Customer Routes
Route::middleware('auth')->group(function () {
    Route::get('/checkout', [CustomerWebController::class, 'checkout'])->name('checkout');
    Route::get('/order-success/{orderNumber}', [CustomerWebController::class, 'orderSuccess'])->name('order.success');
    Route::get('/wishlist', [CustomerWebController::class, 'wishlist'])->name('wishlist');
    Route::get('/account', [CustomerWebController::class, 'account'])->name('account');
});

// Admin Web Routes
Route::get('/admin/login', [AdminWebController::class, 'loginForm'])->name('admin.login');

Route::middleware('admin.auth')->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminWebController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/categories', [AdminWebController::class, 'categories'])->name('admin.categories');
    Route::get('/products', [AdminWebController::class, 'products'])->name('admin.products');
    Route::get('/orders', [AdminWebController::class, 'orders'])->name('admin.orders');
    Route::get('/orders/{id}', [AdminWebController::class, 'orderDetail'])->name('admin.orders.detail');
    Route::get('/customers', [AdminWebController::class, 'customers'])->name('admin.customers');
    Route::get('/coupons', [AdminWebController::class, 'coupons'])->name('admin.coupons');
    Route::get('/reviews', [AdminWebController::class, 'reviews'])->name('admin.reviews');
    Route::get('/returns', [AdminWebController::class, 'returns'])->name('admin.returns');
    Route::get('/reports', [AdminWebController::class, 'reports'])->name('admin.reports');
    Route::get('/settings', [AdminWebController::class, 'settings'])->name('admin.settings');
});

