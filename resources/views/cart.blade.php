@extends('layouts.app')

@section('title', 'Shopping Bag | Velora')

@section('content')
<section class="py-5 bg-light" ng-controller="CartController">
    <div class="container">
        
        <div class="text-center mb-5">
            <h1 class="font-heading display-6 fw-bold uppercase">Your Shopping Bag</h1>
            <div class="bg-gold mx-auto mt-2" style="width: 60px; height: 3px;"></div>
        </div>

        <div class="row g-4" ng-cloak>
            <!-- Cart Items List -->
            <div class="col-lg-8" ng-show="cart.items.length > 0">
                <div class="card border-0 shadow-sm p-4 rounded-3 mb-4">
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr class="text-uppercase fs-8 text-muted font-heading">
                                    <th scope="col" class="border-0">Product Details</th>
                                    <th scope="col" class="border-0 text-center">Quantity</th>
                                    <th scope="col" class="border-0 text-end">Price</th>
                                    <th scope="col" class="border-0 text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr ng-repeat="item in cart.items">
                                    <!-- Image and Name -->
                                    <td class="py-3">
                                        <div class="d-flex align-items-center gap-3">
                                            <img ng-src="@{{ item.thumbnail || 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=100&q=80' }}" class="rounded shadow-sm" style="width: 70px; aspect-ratio: 3/4; object-fit: cover;" alt="">
                                            <div>
                                                <h6 class="font-heading fw-bold mb-1">
                                                    <a href="/products/@{{ item.slug }}" class="text-dark text-decoration-none hover-gold">@{{ item.product_name || item.product.name }}</a>
                                                </h6>
                                                <span class="badge bg-light text-dark font-heading fs-8 border">Size: @{{ item.size }}</span>
                                                <span class="badge bg-light text-dark font-heading fs-8 border" ng-show="item.color">Color: @{{ item.color }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    
                                    <!-- Qty Adjustment -->
                                    <td class="text-center py-3">
                                        <div class="input-group mx-auto" style="width: 110px;">
                                            <button class="btn btn-outline-secondary btn-sm" ng-click="updateQty(item.id, -1)"><i class="bi bi-dash"></i></button>
                                            <input type="text" class="form-control text-center font-heading fs-7 p-1" ng-value="item.quantity" readonly>
                                            <button class="btn btn-outline-secondary btn-sm" ng-click="updateQty(item.id, 1)"><i class="bi bi-plus"></i></button>
                                        </div>
                                    </td>
                                    
                                    <!-- Total Item Price -->
                                    <td class="text-end py-3 font-heading fw-semibold">
                                        ₹@{{ item.total || (item.price * item.quantity) | number:2 }}
                                    </td>
                                    
                                    <!-- Remove Button -->
                                    <td class="text-end py-3">
                                        <button class="btn btn-outline-danger btn-sm border-0" ng-click="removeItem(item.id)" title="Remove Item">
                                            <i class="bi bi-trash-fill fs-6"></i>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Cart Summary Sidebar -->
            <div class="col-lg-4" ng-show="cart.items.length > 0">
                <!-- Apply Coupon -->
                <div class="card border-0 shadow-sm p-4 rounded-3 mb-4">
                    <h6 class="font-heading fw-bold mb-3 uppercase text-muted">Promo Code</h6>
                    <div class="input-group">
                        <input type="text" class="form-control font-heading fs-7" placeholder="Apply Code (e.g. VELORA20)" ng-model="couponCode" ng-disabled="couponApplied">
                        <button class="btn btn-dark font-heading fs-7 uppercase" ng-click="applyCoupon()" ng-disabled="couponApplied">Apply</button>
                    </div>
                    <small class="text-success mt-2 fw-medium" ng-show="couponApplied"><i class="bi bi-check-circle-fill me-1"></i>Coupon code applied successfully!</small>
                </div>

                <!-- Order Totals Card -->
                <div class="card border-0 shadow-sm p-4 rounded-3">
                    <h5 class="font-heading fw-bold mb-4 uppercase tracking-wider">Order Summary</h5>
                    <div class="d-flex flex-column gap-3 mb-4 fs-7">
                        <div class="d-flex justify-content-between text-muted">
                            <span>Subtotal</span>
                            <span class="font-heading text-dark">₹@{{ cart.subtotal | number:2 }}</span>
                        </div>
                        <div class="d-flex justify-content-between text-muted" ng-show="cart.discount_amount > 0">
                            <span>Discount</span>
                            <span class="font-heading text-danger">-₹@{{ cart.discount_amount | number:2 }}</span>
                        </div>
                        <div class="d-flex justify-content-between text-muted" ng-show="cart.coupon_discount > 0">
                            <span>Coupon Discount</span>
                            <span class="font-heading text-danger">-₹@{{ cart.coupon_discount | number:2 }}</span>
                        </div>
                        <div class="d-flex justify-content-between text-muted">
                            <span>Delivery Fee</span>
                            <span class="font-heading text-dark">
                                <span ng-show="cart.shipping_charge > 0">₹@{{ cart.shipping_charge | number:2 }}</span>
                                <span class="text-success fw-bold uppercase" ng-show="cart.shipping_charge == 0">Free Delivery</span>
                            </span>
                        </div>
                        <hr class="my-1">
                        <div class="d-flex justify-content-between font-heading fw-bold fs-5 text-dark">
                            <span>Total</span>
                            <span>₹@{{ cart.total | number:2 }}</span>
                        </div>
                    </div>

                    <a href="{{ route('checkout') }}" class="btn btn-gold btn-lg w-100 rounded-pill py-3 font-heading fw-bold uppercase letter-spacing-1 shadow">
                        Proceed to Checkout
                    </a>
                </div>
            </div>

            <!-- Empty Cart Screen -->
            <div class="col-12 text-center py-5" ng-show="cart.items.length === 0">
                <i class="bi bi-bag-x text-muted display-1 mb-4 d-block"></i>
                <h3 class="font-heading fw-bold mb-3 uppercase">Your Bag is Empty</h3>
                <p class="text-muted mb-4 fs-6">Looks like you haven't added any leggings to your shopping bag yet.</p>
                <a href="{{ route('shop') }}" class="btn btn-gold rounded-pill px-5 py-3 font-heading fw-bold uppercase tracking-wider">Start Shopping</a>
            </div>
        </div>

    </div>
</section>
@endsection
