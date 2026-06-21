@extends('layouts.admin')

@section('title', "Order details #{$order->order_number} | Velora ERP")

@section('content')
<div class="row g-4" ng-controller="AdminOrderController">
    <!-- Main Order Details -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm p-4 rounded-3 bg-white mb-4">
            <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-2">
                <h5 class="font-heading fw-bold mb-0">Order Items</h5>
                <span class="badge bg-gold text-dark fs-8 font-heading uppercase">{{ $order->status }}</span>
            </div>

            <div class="table-responsive">
                <table class="table align-middle fs-7">
                    <thead>
                        <tr class="bg-light">
                            <th>Product Details</th>
                            <th class="text-center">Quantity</th>
                            <th class="text-end">MRP</th>
                            <th class="text-end">Selling Price</th>
                            <th class="text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="{{ $item->thumbnail }}" class="rounded shadow-sm" style="width: 35px; aspect-ratio: 3/4; object-fit: cover;" alt="">
                                        <div>
                                            <strong class="d-block text-dark">{{ $item->product_name }}</strong>
                                            <span class="text-muted fs-8">SKU: {{ $item->product_sku }}</span>
                                            @if($item->variant_details)
                                                <span class="badge bg-light text-dark fs-9 border">{{ $item->variant_details }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center">{{ $item->quantity }}</td>
                                <td class="text-end text-muted text-decoration-line-through">₹{{ number_format($item->mrp, 2) }}</td>
                                <td class="text-end">₹{{ number_format($item->price, 2) }}</td>
                                <td class="text-end fw-bold">₹{{ number_format($item->total, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Summary Totals Row -->
            <div class="row mt-4 pt-3 border-top justify-content-end">
                <div class="col-md-5 fs-7">
                    <div class="d-flex justify-content-between text-muted mb-2">
                        <span>Subtotal</span>
                        <span>₹{{ number_format($order->subtotal, 2) }}</span>
                    </div>
                    @if($order->discount_amount > 0)
                        <div class="d-flex justify-content-between text-danger mb-2">
                            <span>Discount</span>
                            <span>-₹{{ number_format($order->discount_amount, 2) }}</span>
                        </div>
                    @endif
                    @if($order->coupon_discount > 0)
                        <div class="d-flex justify-content-between text-danger mb-2">
                            <span>Coupon Discount</span>
                            <span>-₹{{ number_format($order->coupon_discount, 2) }}</span>
                        </div>
                    @endif
                    <div class="d-flex justify-content-between text-muted mb-2">
                        <span>Delivery Fee</span>
                        <span>₹{{ number_format($order->shipping_charge, 2) }}</span>
                    </div>
                    <div class="d-flex justify-content-between fw-bold text-dark fs-6 mt-1 border-top pt-2">
                        <span>Total Paid</span>
                        <span>₹{{ number_format($order->total, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Timelines Card -->
        <div class="card border-0 shadow-sm p-4 rounded-3 bg-white">
            <h5 class="font-heading fw-bold mb-4">Order Progress History</h5>
            <div class="d-flex flex-column gap-3 fs-7">
                @foreach($order->timelines as $timeline)
                    <div class="d-flex gap-3 align-items-start border-bottom pb-2">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center p-1 fs-8" style="width: 25px; height: 25px;">
                            <i class="bi bi-clock"></i>
                        </div>
                        <div>
                            <span class="fw-bold text-dark text-uppercase fs-8">{{ $timeline->status }}</span>
                            <span class="text-muted ms-2 fs-9">{{ $timeline->created_at->format('d M Y H:i') }}</span>
                            @if($timeline->comment)
                                <p class="text-muted mb-0 mt-1">{{ $timeline->comment }}</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Sidebar Management -->
    <div class="col-lg-4">
        <!-- 1. Customer Card -->
        <div class="card border-0 shadow-sm p-4 rounded-3 bg-white mb-4 fs-7 text-muted">
            <h5 class="font-heading fw-bold mb-3 text-dark">Customer Details</h5>
            <div class="mb-2"><strong class="text-dark">Name:</strong> {{ $order->user->name ?? 'Guest Customer' }}</div>
            <div class="mb-2"><strong class="text-dark">Phone:</strong> {{ $order->user->phone ?? 'N/A' }}</div>
            <div class="mb-3"><strong class="text-dark">Email:</strong> {{ $order->user->email ?? 'N/A' }}</div>
            
            <h6 class="fw-bold text-dark border-top pt-3">Shipping Address:</h6>
            @php
                $shipping = is_array($order->shipping_address) ? $order->shipping_address : json_decode($order->shipping_address, true);
            @endphp
            @if($shipping)
                <p class="mb-0 mt-1" style="line-height: 1.5;">
                    {{ $shipping['full_name'] }}<br>
                    {{ $shipping['address_line1'] }}, {{ $shipping['address_line2'] ?? '' }}<br>
                    {{ $shipping['city'] }}, {{ $shipping['state'] }} - {{ $shipping['pincode'] }}<br>
                    Phone: {{ $shipping['phone'] }}
                </p>
            @else
                <p>N/A</p>
            @endif
        </div>

        <!-- 2. Status Controller -->
        <div class="card border-0 shadow-sm p-4 rounded-3 bg-white mb-4">
            <h5 class="font-heading fw-bold mb-3">Update Order Status</h5>
            
            <div class="d-flex flex-column gap-2 mb-3">
                <button class="btn btn-outline-primary btn-sm rounded-pill font-heading" ng-click="updateStatus({{ $order->id }}, 'confirmed')"><i class="bi bi-check2-circle me-1"></i>Confirm Order</button>
                <button class="btn btn-outline-info btn-sm rounded-pill font-heading" ng-click="updateStatus({{ $order->id }}, 'shipped')"><i class="bi bi-truck me-1"></i>Mark Shipped</button>
                <button class="btn btn-outline-success btn-sm rounded-pill font-heading" ng-click="updateStatus({{ $order->id }}, 'delivered')"><i class="bi bi-house-check me-1"></i>Mark Delivered</button>
                <button class="btn btn-outline-danger btn-sm rounded-pill font-heading" ng-click="updateStatus({{ $order->id }}, 'cancelled')"><i class="bi bi-x-circle me-1"></i>Cancel Order</button>
            </div>
        </div>

        <!-- 3. Shiprocket Dispatch -->
        <div class="card border-0 shadow-sm p-4 rounded-3 bg-white">
            <h5 class="font-heading fw-bold mb-3"><i class="bi bi-rocket-takeoff-fill text-danger me-2"></i>Shiprocket Integration</h5>
            
            @if($order->awb_code)
                <div class="alert alert-success fs-7 py-3">
                    <i class="bi bi-check-circle-fill me-2"></i>Synced with Shiprocket!<br>
                    <strong>AWB Code:</strong> {{ $order->awb_code }}<br>
                    <strong>Courier:</strong> {{ $order->courier_name }}
                </div>
            @else
                <p class="fs-8 text-muted">Generate shipping labels, AWB courier tracking, and push order details directly to your Shiprocket account.</p>
                <button class="btn btn-danger btn-lg w-100 rounded-pill font-heading fw-bold fs-7 uppercase py-2.5 shadow" ng-click="syncShiprocket({{ $order->id }})">
                    Push to Shiprocket
                </button>
            @endif
        </div>
    </div>
</div>
@endsection
