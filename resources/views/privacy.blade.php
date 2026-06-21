@extends('layouts.app')

@section('title', 'Privacy Policy | Velora')

@section('content')
<section class="py-5 bg-light">
    <div class="container py-4">
        <div class="text-center mb-5">
            <h1 class="font-heading display-6 fw-bold uppercase">Privacy Policy</h1>
            <div class="bg-gold mx-auto mt-2" style="width: 60px; height: 3px;"></div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm p-4.5 rounded-3 bg-white fs-7 text-muted border" style="line-height: 1.8;">
                    <p>At Velora, we value and respect your privacy. This Privacy Policy details how we collect, use, and safeguard your personal information when you visit or make a purchase from our store.</p>
                    
                    <h5 class="text-dark font-heading fw-bold mt-4 mb-2">1. Information We Collect</h5>
                    <p>We collect personal details such as your name, delivery address, email, phone number, and payment information when you place an order, create an account, or subscribe to our newsletter.</p>

                    <h5 class="text-dark font-heading fw-bold mt-4 mb-2">2. How We Use Your Data</h5>
                    <p>Your details are used solely to process transactions, deliver shipments, send tracking details, process returns, and send marketing communications if you have consented to receive them.</p>

                    <h5 class="text-dark font-heading fw-bold mt-4 mb-2">3. Data Sharing</h5>
                    <p>We do not sell your personal data. We only share essential details with third-party partners (such as payment gateways like Razorpay, and shipping aggregates like Shiprocket) to complete transactions and shipping logistics.</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
