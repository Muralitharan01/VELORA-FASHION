@extends('layouts.app')

@section('title', 'Sign Up | Create Account at Velora')

@section('content')
<section class="auth-split-container" ng-controller="AuthController">
    <!-- Left Banner Side (Desktop Only) -->
    <div class="auth-banner-side" style="background-image: url('https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=1000&q=80');">
        <div class="auth-banner-overlay">
            <span class="badge uppercase tracking-widest font-heading mb-3 px-3 py-2 fs-9 align-self-start fw-bold" style="background-color: var(--color-gold) !important; color: #fff !important;">Velora Club</span>
            <h2 class="font-heading display-5 fw-bold text-white uppercase mb-2 tracking-wider">Start Your Journey.</h2>
            <p class="text-light-subtle fs-7 font-body opacity-90" style="max-width: 450px; line-height: 1.6; color: var(--color-gold-light) !important;">Unlock early access to activewear releases, size updates, and premium design features.</p>
        </div>
    </div>

    <!-- Right Form Side -->
    <div class="auth-form-side">
        <div class="auth-glass-card shadow-sm" style="border-radius: 16px; border: 1px solid var(--color-border-light) !important;">
            <div class="text-center mb-4.5">
                <span class="text-gold font-heading fw-bold tracking-widest text-uppercase fs-8" style="color: var(--color-gold) !important;">Start your journey</span>
                <h3 class="font-heading fw-bold mt-1 text-dark uppercase tracking-wide" style="color: var(--color-primary) !important; font-weight: 800;">Create Account</h3>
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
                    <span style="color: var(--color-primary); font-weight: 700;">Sign up with Google</span>
                </a>
            </div>

            <div class="d-flex align-items-center mb-4">
                <hr class="flex-grow-1 border-secondary opacity-25" style="border-color: var(--color-border-light) !important;">
                <span class="mx-3 text-muted fs-8 font-heading uppercase tracking-wider" style="color: var(--color-text-muted) !important;">Or register with email</span>
                <hr class="flex-grow-1 border-secondary opacity-25" style="border-color: var(--color-border-light) !important;">
            </div>

            <form ng-submit="submitRegister()" class="fade-in-up">
                <!-- Name -->
                <div class="mb-3">
                    <label class="form-label-premium">Full Name</label>
                    <input type="text" class="form-control form-control-premium w-100" placeholder="Enter name" ng-model="regData.name" required autocomplete="name">
                </div>

                <!-- Phone (with Send OTP button integrated inside input group) -->
                <div class="mb-3">
                    <label class="form-label-premium">Mobile Phone (10 digits)</label>
                    <div class="input-group border bg-white rounded-2 overflow-hidden p-1" style="border-color: var(--color-border-light) !important;">
                        <input type="text" class="form-control border-0 bg-white fs-7" placeholder="Phone number" ng-model="regData.phone" required pattern="[0-9]{10}">
                        <button type="button" class="btn btn-outline-dark fs-8 font-heading uppercase px-3 fw-bold border-0 bg-light text-dark" ng-click="sendRegisterOtp()" style="border-radius: 6px !important; color: var(--color-primary) !important;">
                            Send OTP
                        </button>
                    </div>
                    <small class="text-success fs-8 mt-1.5 d-block fw-semibold" ng-show="otpSent"><i class="bi bi-check-circle-fill me-1"></i>OTP code sent successfully.</small>
                </div>
                
                <!-- OTP verification input -->
                <div class="mb-3 fade-in-up" ng-show="otpSent">
                    <label class="form-label-premium">Verification OTP Code</label>
                    <input type="text" class="form-control form-control-premium text-center letter-spacing-2 fw-bold fs-5 w-100" placeholder="Enter 6-digit OTP" ng-model="regData.otp" ng-required="otpSent" pattern="[0-9]{6}">
                    <div class="d-flex justify-content-between mt-2 fs-8 font-heading">
                        <span class="text-muted font-semibold" ng-show="countdown > 0" style="color: var(--color-primary) !important;">Resend in <strong ng-bind="countdown"></strong>s</span>
                        <a href="#" class="text-gold text-decoration-none fw-bold" ng-show="countdown <= 0" ng-click="sendRegisterOtp()">Resend OTP Code</a>
                    </div>
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <label class="form-label-premium">Email Address (Optional)</label>
                    <input type="email" class="form-control form-control-premium w-100" placeholder="Enter email address" ng-model="regData.email" autocomplete="email">
                </div>

                <!-- Password -->
                <div class="mb-4">
                    <label class="form-label-premium">Password</label>
                    <input type="password" class="form-control form-control-premium w-100" placeholder="Choose strong password" ng-model="regData.password" required minlength="8" autocomplete="new-password">
                </div>
                
                <button type="submit" class="btn btn-gold btn-lg w-100 rounded-pill py-2.5 font-heading fw-bold uppercase letter-spacing-1 fs-7 shadow-sm">
                    Create Account
                </button>
            </form>

            <!-- Footer Login Link -->
            <div class="text-center mt-4 border-top pt-3.5 fs-8 text-muted font-heading" style="border-color: var(--color-border-light) !important;">
                Already have an account? <a href="{{ route('login') }}" class="text-gold text-decoration-none fw-bold">Login Here</a>
            </div>
        </div>
    </div>
</section>
@endsection
