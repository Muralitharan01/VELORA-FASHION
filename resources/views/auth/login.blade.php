@extends('layouts.app')

@section('title', 'Login to Velora | Premium Leggings Brand')

@section('content')
<section class="auth-split-container" ng-controller="AuthController">
    <!-- Left Banner Side (Desktop Only) -->
    <div class="auth-banner-side" style="background-image: url('https://images.unsplash.com/photo-1506152983158-b4a74a01c721?auto=format&fit=crop&w=1000&q=80');">
        <div class="auth-banner-overlay">
            <span class="badge uppercase tracking-widest font-heading mb-3 px-3 py-2 fs-9 align-self-start fw-bold" style="background-color: var(--color-gold) !important; color: #fff !important;">Velora Club</span>
            <h2 class="font-heading display-5 fw-bold text-white uppercase mb-2 tracking-wider">Experience Premium.</h2>
            <p class="text-light-subtle fs-7 font-body opacity-90" style="max-width: 450px; line-height: 1.6; color: var(--color-gold-light) !important;">Join our community of women who prioritize luxury comfort, effortless stretch, and premium active styling.</p>
        </div>
    </div>

    <!-- Right Form Side -->
    <div class="auth-form-side">
        <div class="auth-glass-card shadow-sm" style="border-radius: 16px; border: 1px solid var(--color-border-light) !important;">
            <div class="text-center mb-4.5">
                <span class="text-gold font-heading fw-bold tracking-widest text-uppercase fs-8" style="color: var(--color-gold) !important;">Welcome back</span>
                <h3 class="font-heading fw-bold mt-1 text-dark uppercase tracking-wide" style="color: var(--color-primary) !important; font-weight: 800;">Sign In</h3>
                <div class="bg-gold mx-auto mt-2" style="width: 50px; height: 2px;"></div>
            </div>

            <!-- Google Social Login Button -->
            <div class="mb-4">
                <a href="{{ route('auth.google') }}" class="btn-social text-decoration-none border shadow-xs" style="border-color: var(--color-border-light) !important; border-radius: 50px;">
                    <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17.64 9.2c0-.637-.057-1.251-.164-1.84H9v3.481h4.844c-.209 1.125-.843 2.078-1.796 2.717v2.258h2.908c1.702-1.567 2.684-3.874 2.684-6.615z" fill="#4285F4"/>
                        <path d="M9 18c2.43 0 4.467-.806 5.956-2.184l-2.908-2.258c-.806.54-1.837.861-3.048.861-2.344 0-4.328-1.584-5.036-3.711H.957v2.332A8.997 8.997 0 009 18z" fill="#34A853"/>
                        <path d="M3.964 10.708a5.41 5.41 0 010-3.416V4.96H.957a8.997 8.997 0 000 8.08l3.007-2.332z" fill="#FBBC05"/>
                        <path d="M9 3.58c1.32 0 2.5.454 3.436 1.348l2.58-2.58C13.463.886 11.426 0 9 0A8.997 8.997 0 00.957 4.96l3.007 2.332C4.672 5.164 6.656 3.58 9 3.58z" fill="#EA4335"/>
                    </svg>
                    <span style="color: var(--color-primary); font-weight: 700;">Sign in with Google</span>
                </a>
            </div>

            <div class="d-flex align-items-center mb-4">
                <hr class="flex-grow-1 border-secondary opacity-25" style="border-color: var(--color-border-light) !important;">
                <span class="mx-3 text-muted fs-8 font-heading uppercase tracking-wider" style="color: var(--color-text-muted) !important;">Or continue with</span>
                <hr class="flex-grow-1 border-secondary opacity-25" style="border-color: var(--color-border-light) !important;">
            </div>

            <!-- Login Type Tabs -->
            <div class="btn-group w-100 mb-4 font-heading fs-8 tracking-wider">
                <button type="button" class="btn btn-outline-dark uppercase py-2 fs-8 fw-bold" ng-class="{'active': loginType == 'password'}" ng-click="loginType = 'password'" ng-style="{'background-color': loginType == 'password' ? 'var(--color-primary)' : 'transparent', 'color': loginType == 'password' ? '#fff' : 'var(--color-primary)', 'border-color': 'var(--color-primary)'}">Password</button>
                <button type="button" class="btn btn-outline-dark uppercase py-2 fs-8 fw-bold" ng-class="{'active': loginType == 'otp'}" ng-click="loginType = 'otp'" ng-style="{'background-color': loginType == 'otp' ? 'var(--color-primary)' : 'transparent', 'color': loginType == 'otp' ? '#fff' : 'var(--color-primary)', 'border-color': 'var(--color-primary)'}">OTP Login</button>
            </div>

            <!-- 1. Password Login Form -->
            <form ng-submit="submitLogin()" ng-show="loginType == 'password'" class="fade-in-up">
                <div class="mb-3">
                    <label class="form-label-premium">Email or Phone Number</label>
                    <input type="text" class="form-control form-control-premium w-100" placeholder="Enter email or mobile" ng-model="credentials.email" required autocomplete="username">
                </div>
                <div class="mb-3">
                    <label class="form-label-premium">Password</label>
                    <input type="password" class="form-control form-control-premium w-100" placeholder="Enter password" ng-model="credentials.password" required autocomplete="current-password">
                </div>
                <div class="d-flex justify-content-between align-items-center mb-4 fs-8 font-heading">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="rememberMeCheck" checked>
                        <label class="form-check-label text-muted" for="rememberMeCheck" style="color: var(--color-text-muted) !important;">Remember Me</label>
                    </div>
                    <a href="{{ route('forgot-password') }}" class="text-gold text-decoration-none fw-bold">Forgot Password?</a>
                </div>
                <button type="submit" class="btn btn-gold btn-lg w-100 rounded-pill py-2.5 font-heading fw-bold uppercase letter-spacing-1 fs-7 shadow-sm">
                    Sign In
                </button>
            </form>

            <!-- 2. OTP Login Form -->
            <div ng-show="loginType == 'otp'" class="fade-in-up">
                <!-- Send OTP screen -->
                <form ng-submit="sendLoginOtp()" ng-show="!otpSent">
                    <div class="mb-4">
                        <label class="form-label-premium">Mobile Phone (10 digits)</label>
                        <input type="text" class="form-control form-control-premium w-100" placeholder="e.g. 9876543210" ng-model="phoneForOtp" required pattern="[0-9]{10}">
                    </div>
                    <button type="submit" class="btn btn-gold btn-lg w-100 rounded-pill py-2.5 font-heading fw-bold uppercase letter-spacing-1 fs-7 shadow-sm">
                        Send OTP Code
                    </button>
                </form>

                <!-- Verify OTP screen -->
                <form ng-submit="verifyLoginOtp()" ng-show="otpSent">
                    <div class="mb-4">
                        <label class="form-label-premium">Enter 6-Digit OTP Code</label>
                        <input type="text" class="form-control form-control-premium text-center letter-spacing-2 fw-bold fs-4 w-100" placeholder="------" ng-model="otpCode" required pattern="[0-9]{6}">
                        <div class="d-flex justify-content-between mt-2.5 fs-8 font-heading">
                            <a href="#" class="text-muted text-decoration-none" ng-click="otpSent = false"><i class="bi bi-arrow-left me-1"></i>Edit Number</a>
                            <span class="text-muted font-semibold" ng-show="countdown > 0" style="color: var(--color-primary) !important;">Resend in <strong ng-bind="countdown"></strong>s</span>
                            <a href="#" class="text-gold text-decoration-none fw-bold" ng-show="countdown <= 0" ng-click="sendLoginOtp()">Resend OTP</a>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-gold btn-lg w-100 rounded-pill py-2.5 font-heading fw-bold uppercase letter-spacing-1 fs-7 shadow-sm">
                        Verify & Sign In
                    </button>
                </form>
            </div>

            <!-- Footer Signup Link -->
            <div class="text-center mt-4 border-top pt-3.5 fs-8 text-muted font-heading" style="border-color: var(--color-border-light) !important;">
                New to Velora? <a href="{{ route('register') }}" class="text-gold text-decoration-none fw-bold">Create Account</a>
            </div>
        </div>
    </div>
</section>
@endsection
