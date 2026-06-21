@extends('layouts.app')

@section('title', 'Shipping & Returns Policy | Velora')

@section('content')
<section class="py-5 bg-light">
    <div class="container py-4">
        
        <div class="text-center mb-5">
            <span class="text-gold font-heading fw-bold tracking-widest text-uppercase">Logistics Info</span>
            <h1 class="font-heading display-6 fw-bold mt-2 uppercase">Shipping & Returns</h1>
            <div class="bg-gold mx-auto mt-2" style="width: 60px; height: 3px;"></div>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm p-4.5 rounded-3 bg-white fs-7 text-muted border" style="line-height: 1.8;">
                    <h5 class="text-dark font-heading fw-bold mb-3">1. Shipping Options & Charges</h5>
                    <p>We ship all orders across India. We offer free standard delivery on all orders above ₹999. For orders below ₹999, a flat delivery fee of ₹60 is applied at checkout. COD is available for all serviceable pincodes.</p>
                    
                    <h5 class="text-dark font-heading fw-bold mt-4 mb-3">2. Processing & Delivery Timeline</h5>
                    <p>Orders are dispatched from our warehouse within 24-48 hours. Standard shipping takes 3-5 business days to reach metro cities, and up to 7 business days for non-metro locations.</p>

                    <h5 class="text-dark font-heading fw-bold mt-4 mb-3">3. Tracking Your Shipment</h5>
                    <p>Once dispatched, you will receive an SMS and email notification with your tracking number and courier link. You can also view live tracking updates on your Velora account dashboard.</p>

                    <h5 class="text-dark font-heading fw-bold mt-4 mb-3">4. 7-Day Easy Return & Exchanges</h5>
                    <p>If you are not satisfied with your purchase, you can file a return or size exchange request via your Account Dashboard within 7 days of delivery. The product must be unused, unwashed, and in its original packaging with tags intact.</p>
                </div>
            </div>
        </div>

    </div>
</section>
@endsection
