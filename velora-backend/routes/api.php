<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\Auth\AuthController;
use App\Http\Controllers\Api\V1\ProductController;
use App\Http\Controllers\Api\V1\CartController;
use App\Http\Controllers\Api\V1\OrderController;
use App\Http\Controllers\Api\V1\WishlistController;
use App\Http\Controllers\Api\V1\CouponController;
use App\Http\Controllers\Api\V1\ReviewController;
use App\Http\Controllers\Api\V1\CategoryController;
use App\Http\Controllers\Api\V1\AddressController;
use App\Http\Controllers\Api\V1\ReturnRequestController;

Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
    Route::post('otp/send', [AuthController::class, 'sendOtp']);
    Route::post('otp/verify', [AuthController::class, 'verifyOtp']);
    Route::post('password/reset', [AuthController::class, 'resetPassword']);
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('me', [AuthController::class, 'me']);
    });
});

Route::get('categories', [CategoryController::class, 'index']);
Route::get('categories/{slug}', [CategoryController::class, 'show']);

Route::prefix('products')->group(function () {
    Route::get('/', [ProductController::class, 'index']);
    Route::get('featured', [ProductController::class, 'featured']);
    Route::get('new-arrivals', [ProductController::class, 'newArrivals']);
    Route::get('trending', [ProductController::class, 'trending']);
    Route::get('best-sellers', [ProductController::class, 'bestSellers']);
    Route::get('{slug}', [ProductController::class, 'show']);
    Route::get('{productId}/reviews', [ReviewController::class, 'index']);
});

Route::prefix('cart')->group(function () {
    Route::get('/', [CartController::class, 'index']);
    Route::post('add', [CartController::class, 'add']);
    Route::post('items', [CartController::class, 'add']);
    Route::put('items/{itemId}', [CartController::class, 'update']);
    Route::delete('items/{itemId}', [CartController::class, 'remove']);
    Route::put('{itemId}', [CartController::class, 'update']);
    Route::delete('{itemId}', [CartController::class, 'remove']);
    Route::post('sync', [CartController::class, 'sync']);
    Route::delete('/', [CartController::class, 'clear']);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::prefix('orders')->group(function () {
        Route::get('/', [OrderController::class, 'index']);
        Route::post('/', [OrderController::class, 'store']);
        Route::get('{orderNumber}', [OrderController::class, 'show']);
        Route::post('{orderNumber}/verify-payment', [OrderController::class, 'verifyPayment']);
    });

    Route::prefix('wishlist')->group(function () {
        Route::get('/', [WishlistController::class, 'index']);
        Route::post('toggle', [WishlistController::class, 'toggle']);
    });

    Route::post('coupon/validate', [CouponController::class, 'validate']);
    Route::post('coupons/apply', [CouponController::class, 'validate']);
    Route::post('payments/verify', [OrderController::class, 'verifyPaymentFromRequest']);

    Route::post('products/{productId}/reviews', [ReviewController::class, 'store']);

    Route::apiResource('addresses', AddressController::class);
    Route::post('addresses/{address}/default', [AddressController::class, 'makeDefault']);
    
    Route::get('returns', [ReturnRequestController::class, 'index']);
    Route::post('returns', [ReturnRequestController::class, 'store']);

    Route::put('customer/profile', [AuthController::class, 'updateProfile']);
});