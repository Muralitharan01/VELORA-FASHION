@extends('layouts.app')

@section('title', 'Login to Velora')

@section('content')
<section class="py-5 bg-light" ng-controller="AuthController">
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card border-0 shadow-sm p-4.5 rounded-3 bg-white">
                    
                    <div class="text-center mb-4">
                        <span class="text-gold font-heading fw-bold tracking-widest text-uppercase">Welcome back</span>
                        <h2 class="font-heading fw-bold mt-1 text-dark uppercase">Sign In</h2>
                    </div>

                    <!-- Login Type Selector -->
                    <div class="btn-group w-100 mb-4 font-heading fs-7">
                        <button type="button" class="btn btn-outline-dark" ng-class="{'active': loginType == 'password'}" ng-click="loginType = 'password'">Password Login</button>
                        <button type="button" class="btn btn-outline-dark" ng-class="{'active': loginType == 'otp'}" ng-click="loginType = 'otp'">OTP Login</button>
                    </div>

                    <!-- 1. Password Login Form -->
                    <form ng-submit="submitLogin()" ng-show="loginType == 'password'">
                        <div class="mb-3">
                            <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted mb-1">Email or Phone Number</label>
                            <input type="text" class="form-control font-heading fs-7" placeholder="Enter email or mobile" ng-model="credentials.email" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted mb-1">Password</label>
                            <input type="password" class="form-control font-heading fs-7" placeholder="Enter password" ng-model="credentials.password" required>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-4 fs-8 font-heading">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="rememberMeCheck" checked>
                                <label class="form-check-label text-muted" for="rememberMeCheck">Remember Me</label>
                            </div>
                            <a href="{{ route('forgot-password') }}" class="text-gold text-decoration-none fw-medium">Forgot Password?</a>
                        </div>
                        <button type="submit" class="btn btn-gold btn-lg w-100 rounded-pill py-2.5 font-heading fw-bold uppercase letter-spacing-1 fs-7 shadow-sm">
                            Login
                        </button>
                    </form>

                    <!-- 2. OTP Login Form -->
                    <div ng-show="loginType == 'otp'">
                        <!-- Send OTP screen -->
                        <form ng-submit="sendLoginOtp()" ng-show="!otpSent">
                            <div class="mb-3">
                                <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted mb-1">Mobile Phone (10 digits)</label>
                                <input type="text" class="form-control font-heading fs-7" placeholder="e.g. 9876543210" ng-model="phoneForOtp" required pattern="[0-9]{10}">
                            </div>
                            <button type="submit" class="btn btn-gold btn-lg w-100 rounded-pill py-2.5 font-heading fw-bold uppercase letter-spacing-1 fs-7 shadow-sm">
                                Send OTP Code
                            </button>
                        </form>

                        <!-- Verify OTP screen -->
                        <form ng-submit="verifyLoginOtp()" ng-show="otpSent">
                            <div class="mb-3">
                                <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted mb-1">Enter OTP Code</label>
                                <input type="text" class="form-control font-heading fs-7 text-center letter-spacing-1 fw-bold fs-5" placeholder="------" ng-model="otpCode" required pattern="[0-9]{6}">
                                <div class="text-end mt-1 fs-8">
                                    <a href="#" class="text-muted text-decoration-none" ng-click="otpSent = false">Change Phone Number</a>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-gold btn-lg w-100 rounded-pill py-2.5 font-heading fw-bold uppercase letter-spacing-1 fs-7 shadow-sm">
                                Verify & Sign In
                            </button>
                        </form>
                    </div>

                    <!-- Footnote Links -->
                    <div class="text-center mt-4 border-top pt-3 fs-8 text-muted font-heading">
                        Don't have an account? <a href="{{ route('register') }}" class="text-gold text-decoration-none fw-bold">Sign Up Here</a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>
@endsection
