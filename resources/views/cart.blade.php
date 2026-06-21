@extends('layouts.app')

@section('title', 'Shopping Bag | Velora')

@section('content')
<section class="py-5 bg-secondary" ng-controller="CartController" style="background-color: var(--color-secondary) !important;">
    <div class="container">
        
        <div class="text-center mb-5">
            <span class="text-gold font-heading fw-bold tracking-widest text-uppercase fs-8">Your Order</span>
            <h1 class="font-heading display-6 fw-bold mt-2 uppercase tracking-wide" style="color: var(--color-primary);">Shopping Bag</h1>
            <div class="bg-gold mx-auto mt-2" style="width: 40px; height: 2px;"></div>
        </div>

        <div class="row g-4" ng-cloak>
            <!-- Cart Items List -->
            <div class="col-lg-8" ng-show="cart.items.length > 0">
                <div class="card border-0 shadow-sm p-4 bg-white">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead>
                                <tr class="text-uppercase fs-8 text-muted font-heading fw-bold tracking-wider" style="border-bottom: 2px solid var(--color-border-light);">
                                    <th scope="col" class="border-0 pb-3" style="color: var(--color-primary);">Product Details</th>
                                    <th scope="col" class="border-0 text-center pb-3" style="color: var(--color-primary);">Quantity</th>
                                    <th scope="col" class="border-0 text-end pb-3" style="color: var(--color-primary);">Price</th>
                                    <th scope="col" class="border-0 text-end pb-3"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr ng-repeat="item in cart.items" class="border-bottom" style="border-color: var(--color-border-light) !important;">
                                    <!-- Image and Name -->
                                    <td class="py-3.5">
                                        <div class="d-flex align-items-center gap-3">
                                            <img ng-src="@{{ item.thumbnail || 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=100&q=80' }}" class="border rounded" style="width: 70px; aspect-ratio: 3/4; object-fit: cover; border-color: var(--color-border-light) !important;" alt="">
                                            <div>
                                                <h6 class="font-heading fw-bold mb-1 fs-7">
                                                    <a href="/products/@{{ item.slug }}" class="text-dark text-decoration-none hover-gold uppercase fw-semibold">@{{ item.product_name || item.product.name }}</a>
                                                </h6>
                                                <div class="d-flex gap-1.5 mt-2">
                                                    <span class="badge bg-gold-light text-gold font-heading fs-9 border fw-bold px-2.5 py-1.5 rounded-pill" style="background-color: var(--color-gold-light) !important; color: var(--color-gold) !important; border-color: rgba(194, 159, 76, 0.15) !important;">SIZE: @{{ item.size }}</span>
                                                    <span class="badge bg-gold-light text-gold font-heading fs-9 border fw-bold px-2.5 py-1.5 rounded-pill" ng-show="item.color" style="background-color: var(--color-gold-light) !important; color: var(--color-gold) !important; border-color: rgba(194, 159, 76, 0.15) !important;">COLOR: @{{ item.color }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    
                                    <!-- Qty Adjustment -->
                                    <td class="text-center py-3.5">
                                        <div class="input-group mx-auto border rounded-pill overflow-hidden" style="width: 105px; border-color: var(--color-border-light) !important;">
                                            <button class="btn btn-outline-secondary btn-sm border-0 bg-white" ng-click="updateQty(item.id, -1)"><i class="bi bi-dash"></i></button>
                                            <input type="text" class="form-control text-center font-heading fs-8 p-1 border-0 bg-white" ng-value="item.quantity" readonly style="font-weight: 600;">
                                            <button class="btn btn-outline-secondary btn-sm border-0 bg-white" ng-click="updateQty(item.id, 1)"><i class="bi bi-plus"></i></button>
                                        </div>
                                    </td>
                                    
                                    <!-- Total Item Price -->
                                    <td class="text-end py-3.5 font-heading fw-bold fs-7" style="color: var(--color-primary) !important;">
                                        ₹@{{ item.total || (item.price * item.quantity) | number:0 }}
                                    </td>
                                    
                                    <!-- Remove Button -->
                                    <td class="text-end py-3.5">
                                        <button class="btn btn-outline-danger btn-sm border-0 text-muted hover-gold" ng-click="removeItem(item.id)" title="Remove Item">
                                            <i class="bi bi-trash fs-6"></i>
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
                <div class="card border-0 shadow-sm p-4 bg-white mb-4">
                    <h6 class="font-heading fw-bold mb-3 uppercase tracking-wider fs-8" style="color: var(--color-primary);">Promo Code</h6>
                    <div class="input-group">
                        <input type="text" class="form-control form-control-premium fs-8" placeholder="E.g. VELORA20" ng-model="couponCode" ng-disabled="couponApplied">
                        <button class="btn btn-gold fs-8 uppercase font-heading fw-bold px-3.5 py-2" ng-click="applyCoupon()" ng-disabled="couponApplied">Apply</button>
                    </div>
                    <small class="text-success mt-2 fw-bold fs-8 d-block" ng-show="couponApplied"><i class="bi bi-check-circle-fill me-1"></i>Coupon applied successfully!</small>
                </div>

                <!-- Order Totals Card -->
                <div class="card border-0 shadow-sm p-4 bg-white">
                    <h5 class="font-heading fw-bold mb-4 uppercase tracking-wider fs-7 border-bottom pb-2" style="color: var(--color-primary); border-color: var(--color-border-light) !important;">Order Summary</h5>
                    <div class="d-flex flex-column gap-3.5 mb-4 fs-8">
                        <div class="d-flex justify-content-between text-muted">
                            <span class="font-heading uppercase tracking-wider fs-8 fw-semibold">Subtotal</span>
                            <span class="font-heading text-dark fw-bold">₹@{{ cart.subtotal | number:0 }}</span>
                        </div>
                        <div class="d-flex justify-content-between text-muted" ng-show="cart.discount_amount > 0">
                            <span class="font-heading uppercase tracking-wider fs-8 fw-semibold">Discount</span>
                            <span class="font-heading text-danger fw-bold">-₹@{{ cart.discount_amount | number:0 }}</span>
                        </div>
                        <div class="d-flex justify-content-between text-muted" ng-show="cart.coupon_discount > 0">
                            <span class="font-heading uppercase tracking-wider fs-8 fw-semibold">Coupon Discount</span>
                            <span class="font-heading text-danger fw-bold">-₹@{{ cart.coupon_discount | number:0 }}</span>
                        </div>
                        <div class="d-flex justify-content-between text-muted">
                            <span class="font-heading uppercase tracking-wider fs-8 fw-semibold">Delivery Fee</span>
                            <span class="font-heading text-dark fw-bold">
                                <span ng-show="cart.shipping_charge > 0">₹@{{ cart.shipping_charge | number:0 }}</span>
                                <span class="text-success fw-bold uppercase fs-8" ng-show="cart.shipping_charge == 0">Free Delivery</span>
                            </span>
                        </div>
                        <hr class="my-1 border-secondary opacity-25">
                        <div class="d-flex justify-content-between font-heading fw-bold fs-6 text-dark uppercase tracking-wider">
                            <span>Total</span>
                            <span style="color: var(--color-primary) !important;">₹@{{ cart.total | number:0 }}</span>
                        </div>
                    </div>

                    <a href="{{ route('checkout') }}" class="btn btn-gold btn-lg w-100 rounded-pill py-2.5 font-heading fw-bold uppercase letter-spacing-1 fs-7 shadow-sm">
                        Proceed to Checkout
                    </a>
                </div>
            </div>

            <!-- Empty Cart Screen -->
            <div class="col-12 text-center py-5 fade-in-up" ng-show="cart.items.length === 0">
                <i class="bi bi-bag text-gold display-1 mb-4 d-block" style="color: var(--color-gold) !important;"></i>
                <h3 class="font-heading fw-bold mb-3 uppercase tracking-wide" style="color: var(--color-primary);">Your Bag is Empty</h3>
                <p class="text-muted mb-4 fs-7 font-body">Looks like you haven't added any premium leggings to your shopping bag yet.</p>
                <a href="{{ route('shop') }}" class="btn btn-gold rounded-pill px-5 py-2.5 font-heading fw-bold uppercase tracking-wider fs-7 hover-lift">Start Shopping</a>
            </div>
        </div>

    </div>
</section>
@endsection
