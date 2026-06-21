@extends('layouts.app')

@section('title', 'Forgot Password | Velora')

@section('content')
<section class="py-5 bg-light" ng-controller="ForgotPasswordController">
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card border-0 shadow-sm p-4.5 rounded-3 bg-white">
                    
                    <div class="text-center mb-4">
                        <span class="text-gold font-heading fw-bold tracking-widest text-uppercase">Reset Password</span>
                        <h2 class="font-heading fw-bold mt-1 text-dark uppercase">Forgot Password</h2>
                        <p class="text-muted fs-8 mt-2">Enter your phone number to receive a verification OTP code and reset your password.</p>
                    </div>

                    <!-- Step 1: Send OTP -->
                    <form ng-submit="sendOtp()" ng-show="!otpVerified">
                        <div class="mb-3" ng-show="!otpSent">
                            <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted mb-1">Registered Phone Number</label>
                            <input type="text" class="form-control font-heading fs-7" placeholder="e.g. 9876543210" ng-model="phone" required pattern="[0-9]{10}">
                        </div>
                        
                        <!-- Verify OTP inputs -->
                        <div class="mb-3" ng-show="otpSent">
                            <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted mb-1">Enter OTP Code</label>
                            <input type="text" class="form-control font-heading fs-7 text-center letter-spacing-1 fw-bold fs-5" placeholder="------" ng-model="otpCode" required pattern="[0-9]{6}">
                        </div>

                        <button type="submit" class="btn btn-gold btn-lg w-100 rounded-pill py-2.5 font-heading fw-bold uppercase letter-spacing-1 fs-7 shadow-sm">
                            <span ng-show="!otpSent">Send Verification Code</span>
                            <span ng-show="otpSent">Verify OTP</span>
                        </button>
                    </form>

                    <div class="text-center mt-4 border-top pt-3 fs-8 text-muted font-heading">
                        Remembered details? <a href="{{ route('login') }}" class="text-gold text-decoration-none fw-bold">Login Here</a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('scripts')
<script>
    app.controller('ForgotPasswordController', ['$scope', '$http', '$window', function($scope, $http, $window) {
        $scope.phone = '';
        $scope.otpCode = '';
        $scope.otpSent = false;
        $scope.otpVerified = false;

        $scope.sendOtp = function() {
            $scope.$parent.isLoading = true;
            if (!$scope.otpSent) {
                // Step 1: Send OTP
                $http.post('/api/auth/otp/send', { phone: $scope.phone, action: 'forgot_password' })
                    .then(function() {
                        $scope.otpSent = true;
                        $scope.showAlert('Verification OTP sent successfully.', 'success');
                    })
                    .catch(function(err) {
                        $scope.showAlert(err.data.message || 'Failed to send OTP.', 'danger');
                    })
                    .finally(function() {
                        $scope.$parent.isLoading = false;
                    });
            } else {
                // Step 2: Verify OTP
                $http.post('/api/auth/otp/verify', { phone: $scope.phone, otp: $scope.otpCode, action: 'forgot_password' })
                    .then(function() {
                        $scope.otpVerified = true;
                        $scope.showAlert('OTP verified. Redirecting to reset page...', 'success');
                        $window.location.href = `/auth/reset-password?phone=${$scope.phone}&otp=${$scope.otpCode}`;
                    })
                    .catch(function(err) {
                        $scope.showAlert(err.data.message || 'Verification failed.', 'danger');
                    })
                    .finally(function() {
                        $scope.$parent.isLoading = false;
                    });
            }
        };
    }]);
</script>
@endsection
