@extends('layouts.app')

@section('title', 'Sign Up | Create Account at Velora')

@section('content')
<section class="py-5 bg-light" ng-controller="AuthController">
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card border-0 shadow-sm p-4.5 rounded-3 bg-white">
                    
                    <div class="text-center mb-4">
                        <span class="text-gold font-heading fw-bold tracking-widest text-uppercase">Start your journey</span>
                        <h2 class="font-heading fw-bold mt-1 text-dark uppercase">Create Account</h2>
                    </div>

                    <form ng-submit="submitRegister()">
                        <div class="mb-3">
                            <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted mb-1">Full Name</label>
                            <input type="text" class="form-control font-heading fs-7" placeholder="Enter name" ng-model="regData.name" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted mb-1">Mobile Phone (10 digits)</label>
                            <div class="input-group">
                                <input type="text" class="form-control font-heading fs-7" placeholder="Phone number" ng-model="regData.phone" required pattern="[0-9]{10}">
                                <button type="button" class="btn btn-outline-dark fs-8 font-heading" ng-click="sendRegisterOtp()">Send OTP</button>
                            </div>
                            <small class="text-success fs-8 mt-1 d-block" ng-show="otpSent"><i class="bi bi-check-circle-fill me-1"></i>OTP sent successfully.</small>
                        </div>
                        
                        <!-- OTP verification input -->
                        <div class="mb-3" ng-show="otpSent">
                            <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted mb-1">Verification OTP Code</label>
                            <input type="text" class="form-control font-heading fs-7 text-center letter-spacing-1 fw-bold fs-6" placeholder="Enter 6-digit OTP" ng-model="regData.otp" required pattern="[0-9]{6}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted mb-1">Email Address (Optional)</label>
                            <input type="email" class="form-control font-heading fs-7" placeholder="Enter email address" ng-model="regData.email">
                        </div>
                        <div class="mb-4">
                            <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted mb-1">Password</label>
                            <input type="password" class="form-control font-heading fs-7" placeholder="Choose strong password" ng-model="regData.password" required minlength="8">
                        </div>
                        
                        <button type="submit" class="btn btn-gold btn-lg w-100 rounded-pill py-2.5 font-heading fw-bold uppercase letter-spacing-1 fs-7 shadow-sm">
                            Create Account
                        </button>
                    </form>

                    <div class="text-center mt-4 border-top pt-3 fs-8 text-muted font-heading">
                        Already have an account? <a href="{{ route('login') }}" class="text-gold text-decoration-none fw-bold">Login Here</a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>
@endsection
