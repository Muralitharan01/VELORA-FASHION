@extends('layouts.app')

@section('title', 'Order Confirmed | Velora')

@section('content')
<section class="py-5 bg-light">
    <div class="container py-4">
        
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm p-5 rounded-3 text-center">
                    
                    <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-4" style="width: 80px; height: 80px;">
                        <i class="bi bi-check-lg display-4"></i>
                    </div>

                    <span class="text-gold font-heading fw-bold tracking-widest text-uppercase">Thank You</span>
                    <h1 class="font-heading display-6 fw-bold mt-2 uppercase mb-3 text-success">Order Confirmed!</h1>
                    <p class="text-muted fs-6 mb-4 max-width-600 mx-auto">
                        Your order has been placed successfully. A confirmation message along with your order summary will be sent to your phone/email shortly.
                    </p>
                    
                    <!-- Order Info Panel -->
                    <div class="bg-light p-4 rounded-3 border text-start mb-5 col-md-10 mx-auto">
                        <div class="row g-3 fs-7">
                            <div class="col-6 text-muted">Order Number</div>
                            <div class="col-6 text-dark font-heading fw-bold text-end">#{{ $order->order_number }}</div>
                            
                            <div class="col-6 text-muted">Payment Method</div>
                            <div class="col-6 text-dark font-heading uppercase text-end">{{ $order->payment_method }}</div>

                            <div class="col-6 text-muted">Payment Status</div>
                            <div class="col-6 text-dark font-heading uppercase text-end">
                                <span class="badge bg-{{ $order->payment_status === 'paid' ? 'success' : 'warning' }}">{{ $order->payment_status }}</span>
                            </div>

                            <div class="col-6 text-muted">Amount Paid</div>
                            <div class="col-6 text-dark font-heading fw-bold text-end">₹{{ number_format($order->total, 2) }}</div>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-3 justify-content-center">
                        <a href="{{ route('account') }}#orders" class="btn btn-dark rounded-pill px-4 py-2.5 font-heading fs-7 uppercase tracking-wider">
                            <i class="bi bi-box-seam me-2"></i>Track Order
                        </a>
                        <a href="{{ route('shop') }}" class="btn btn-outline-dark rounded-pill px-4 py-2.5 font-heading fs-7 uppercase tracking-wider">
                            Continue Shopping
                        </a>
                    </div>

                </div>
            </div>
        </div>

    </div>
</section>
@endsection
