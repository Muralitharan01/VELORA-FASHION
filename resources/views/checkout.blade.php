@extends('layouts.app')

@section('title', 'Secure Checkout | Velora')

@section('content')
<!-- Include Razorpay Checkout SDK -->
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

<section class="py-5 bg-secondary" ng-controller="CheckoutController">
    <div class="container">
        
        <div class="text-center mb-5">
            <span class="text-gold font-heading fw-bold tracking-widest text-uppercase fs-8">Secure Gateway</span>
            <h1 class="font-heading display-6 fw-bold mt-2 uppercase tracking-wide"><i class="bi bi-shield-lock text-gold me-2"></i>Checkout</h1>
            <div class="bg-gold mx-auto mt-2" style="width: 40px; height: 2px;"></div>
        </div>

        <div class="row g-4" ng-cloak>
            <!-- Checkout Fields -->
            <div class="col-lg-8">
                <!-- 1. Shipping Address Selection -->
                <div class="card border border-light-subtle p-4 bg-white mb-4" style="border-radius: 0;">
                    <div class="d-flex align-items-center justify-content-between mb-3 border-bottom border-light-subtle pb-2.5">
                        <h5 class="font-heading fw-bold mb-0 uppercase tracking-wider fs-7">1. Shipping Address</h5>
                        <button class="btn btn-outline-dark btn-sm rounded-pill font-heading fs-8 py-1.5 px-3 uppercase fw-bold" data-bs-toggle="modal" data-bs-target="#newAddressModal">
                            <i class="bi bi-plus-lg me-1"></i>Add Address
                        </button>
                    </div>

                    @if($addresses->count() == 0)
                        <div class="alert alert-warning fs-8 py-3 mb-0 font-heading fw-semibold">
                            <i class="bi bi-exclamation-triangle-fill me-2 text-warning"></i>NO SAVED ADDRESSES FOUND. PLEASE ADD A SHIPPING ADDRESS TO PROCEED.
                        </div>
                    @else
                        <div class="row g-3">
                            @foreach($addresses as $addr)
                                <div class="col-md-6">
                                    <div class="card border p-3.5 position-relative cursor-pointer" ng-class="{'border-dark bg-gold-light': selectedAddressId == '{{ $addr->id }}'}" style="border-radius: 0; transition: var(--transition-smooth);" ng-click="selectedAddressId = '{{ $addr->id }}'">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="checkoutAddress" id="addr_{{ $addr->id }}" value="{{ $addr->id }}" ng-model="selectedAddressId" ng-init="selectedAddressId = '{{ $addr->is_default ? $addr->id : '' }}'">
                                            <label class="form-check-label fw-bold font-heading fs-7 text-dark uppercase tracking-wider" for="addr_{{ $addr->id }}">
                                                {{ $addr->full_name }}
                                                <span class="badge bg-dark uppercase fs-9 ms-1">{{ $addr->type }}</span>
                                                @if($addr->is_default)
                                                    <span class="badge bg-gold text-dark uppercase fs-9">Default</span>
                                                @endif
                                            </label>
                                        </div>
                                        <p class="text-muted fs-8 font-body mb-0 mt-2 ps-4" style="line-height: 1.6;">
                                            {{ $addr->address_line1 }}, {{ $addr->address_line2 ? $addr->address_line2 . ',' : '' }}<br>
                                            {{ $addr->city }}, {{ $addr->state }} - {{ $addr->pincode }}<br>
                                            <strong>Phone:</strong> {{ $addr->phone }}
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- 2. Payment Method -->
                <div class="card border border-light-subtle p-4 bg-white mb-4" style="border-radius: 0;">
                    <h5 class="font-heading fw-bold mb-3 border-bottom border-light-subtle pb-2.5 uppercase tracking-wider fs-7">2. Payment Method</h5>
                    
                    <div class="d-flex flex-column gap-3 mt-3">
                        <!-- Cash on Delivery -->
                        <div class="card border p-3.5 cursor-pointer" ng-class="{'border-dark bg-gold-light': paymentMethod == 'cod'}" ng-click="paymentMethod = 'cod'" style="border-radius: 0; transition: var(--transition-smooth);">
                            <div class="form-check m-0">
                                <input class="form-check-input" type="radio" name="paymentRadio" id="payCOD" value="cod" ng-model="paymentMethod">
                                <label class="form-check-label fw-bold font-heading fs-7 text-dark uppercase tracking-wider d-flex align-items-center gap-2" for="payCOD">
                                    <i class="bi bi-cash-stack text-success fs-5"></i>
                                    <span>Cash on Delivery (COD)</span>
                                </label>
                            </div>
                            <p class="text-muted fs-8 font-body mb-0 mt-2 ps-4" style="line-height: 1.5;">Pay in cash upon doorstep delivery. (No extra transaction fees applied).</p>
                        </div>

                        <!-- Razorpay Online Gateway -->
                        <div class="card border p-3.5 cursor-pointer" ng-class="{'border-dark bg-gold-light': paymentMethod == 'razorpay'}" ng-click="paymentMethod = 'razorpay'" style="border-radius: 0; transition: var(--transition-smooth);">
                            <div class="form-check m-0">
                                <input class="form-check-input" type="radio" name="paymentRadio" id="payRazorpay" value="razorpay" ng-model="paymentMethod">
                                <label class="form-check-label fw-bold font-heading fs-7 text-dark uppercase tracking-wider d-flex align-items-center gap-2" for="payRazorpay">
                                    <i class="bi bi-credit-card-2-front text-primary fs-5"></i>
                                    <span>Pay Online (Razorpay)</span>
                                </label>
                            </div>
                            <p class="text-muted fs-8 font-body mb-0 mt-2 ps-4" style="line-height: 1.5;">Pay securely using Instant UPI, Credit/Debit Cards, Net Banking, or Mobile Wallets.</p>
                        </div>
                    </div>
                </div>

                <!-- 3. Additional Order Notes -->
                <div class="card border border-light-subtle p-4 bg-white" style="border-radius: 0;">
                    <h5 class="font-heading fw-bold mb-3 border-bottom border-light-subtle pb-2.5 uppercase tracking-wider fs-7">3. Order Instructions</h5>
                    <textarea class="form-control form-control-premium fs-8 mt-2" rows="3" placeholder="E.g. Apartment gate code, ring bell instructions, or delivery preferences..." ng-model="notes" style="resize: none;"></textarea>
                </div>
            </div>

            <!-- Order Review Sidebar -->
            <div class="col-lg-4">
                <div class="card border border-light-subtle p-4 bg-white shadow-sm" style="border-radius: 0;">
                    <h5 class="font-heading fw-bold mb-4 uppercase tracking-wider fs-7 text-dark border-bottom pb-2">Review Order</h5>
                    
                    <div class="d-flex flex-column gap-3 mb-4">
                        <div ng-repeat="item in cart.items" class="d-flex align-items-center justify-content-between border-bottom border-light-subtle pb-2">
                            <div class="d-flex align-items-center gap-2">
                                <img ng-src="@{{ item.thumbnail }}" class="border border-light-subtle" style="width: 45px; aspect-ratio: 3/4; object-fit: cover; border-radius: 0;" alt="">
                                <div>
                                    <h6 class="font-heading fw-bold mb-0 text-truncate uppercase fs-8" style="max-width: 140px;" ng-bind="item.product_name"></h6>
                                    <span class="text-muted fs-9 font-heading uppercase fw-semibold">Size: @{{ item.size }} | Qty: @{{ item.quantity }}</span>
                                </div>
                            </div>
                            <span class="font-heading fw-bold fs-8 text-dark">₹@{{ item.total | number:0 }}</span>
                        </div>
                    </div>

                    <div class="d-flex flex-column gap-2.5 fs-8 mb-4 border-bottom pb-3">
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
                            <span>₹@{{ cart.total | number:0 }}</span>
                        </div>
                    </div>

                    <button class="btn btn-gold btn-lg w-100 rounded-pill py-2.5 font-heading fw-bold uppercase letter-spacing-1 fs-7 shadow-sm" ng-click="placeOrder()">
                        Place Order
                    </button>
                </div>
            </div>
        </div>

    </div>

    <!-- Add Address Modal Component -->
    <div class="modal fade" id="newAddressModal" tabindex="-1" aria-labelledby="newAddressModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 0;">
                <div class="modal-header bg-dark-gray text-white border-0 py-3">
                    <h5 class="modal-title font-heading fw-bold uppercase tracking-wider fs-8 text-white" id="newAddressModalLabel">Add Shipping Address</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form ng-submit="addNewAddress()">
                    <div class="modal-body p-4 bg-secondary">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label-premium">Full Name</label>
                                <input type="text" class="form-control form-control-premium fs-8" ng-model="newAddress.full_name" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label-premium">Mobile Phone (10 digits)</label>
                                <input type="text" class="form-control form-control-premium fs-8" ng-model="newAddress.phone" required pattern="[0-9]{10}">
                            </div>
                            <div class="col-12">
                                <label class="form-label-premium">Address Line 1</label>
                                <input type="text" class="form-control form-control-premium fs-8" ng-model="newAddress.address_line1" required placeholder="House No, Building, Street">
                            </div>
                            <div class="col-12">
                                <label class="form-label-premium">Address Line 2 (Optional)</label>
                                <input type="text" class="form-control form-control-premium fs-8" ng-model="newAddress.address_line2" placeholder="Locality, Landmark">
                            </div>
                            <div class="col-6">
                                <label class="form-label-premium">City</label>
                                <input type="text" class="form-control form-control-premium fs-8" ng-model="newAddress.city" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label-premium">State</label>
                                <input type="text" class="form-control form-control-premium fs-8" ng-model="newAddress.state" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label-premium">Pincode</label>
                                <input type="text" class="form-control form-control-premium fs-8" ng-model="newAddress.pincode" required pattern="[0-9]{6}">
                            </div>
                            <div class="col-6">
                                <label class="form-label-premium">Address Type</label>
                                <select class="form-select form-control-premium fs-8 py-2" ng-model="newAddress.type" style="font-weight: 600;">
                                    <option value="home">Home (Delivery all day)</option>
                                    <option value="work">Office (Delivery 9 AM - 6 PM)</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            <div class="col-12 mt-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="defaultAddressCheck" ng-model="newAddress.is_default">
                                    <label class="form-check-label fs-8 font-heading fw-bold text-dark uppercase tracking-wider" for="defaultAddressCheck">Set as Default Address</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 p-3 bg-secondary">
                        <button type="button" class="btn btn-outline-dark rounded-pill fs-8 font-heading uppercase px-4 fw-bold" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-gold rounded-pill fs-8 font-heading uppercase px-4 fw-bold">Save Address</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
