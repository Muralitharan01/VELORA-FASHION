@extends('layouts.app')

@section('title', 'Forgot Password | Velora')

@section('content')
<section class="py-5 bg-secondary d-flex align-items-center justify-content-center" style="min-height: 80vh;" ng-controller="ForgotPasswordController">
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5 col-12">
                <div class="auth-glass-card shadow-sm mx-auto">
                    
                    <div class="text-center mb-4">
                        <span class="text-gold font-heading fw-bold tracking-widest text-uppercase fs-8">Reset Password</span>
                        <h3 class="font-heading fw-bold mt-1 text-dark uppercase tracking-wide">Forgot Password</h3>
                        <p class="text-muted fs-8 mt-2 font-body" style="line-height: 1.5;">Enter your phone number to receive a verification OTP code and reset your password.</p>
                        <div class="bg-gold mx-auto mt-2" style="width: 40px; height: 2px;"></div>
                    </div>

                    <!-- Step 1: Send OTP -->
                    <form ng-submit="sendOtp()" ng-show="!otpVerified" class="fade-in-up">
                        <div class="mb-3" ng-show="!otpSent">
                            <label class="form-label-premium">Registered Phone Number</label>
                            <input type="text" class="form-control form-control-premium" placeholder="e.g. 9876543210" ng-model="phone" required pattern="[0-9]{10}">
                        </div>
                        
                        <!-- Verify OTP inputs -->
                        <div class="mb-3 fade-in-up" ng-show="otpSent">
                            <label class="form-label-premium">Enter 6-Digit OTP Code</label>
                            <input type="text" class="form-control form-control-premium text-center letter-spacing-2 fw-bold fs-4" placeholder="------" ng-model="otpCode" required pattern="[0-9]{6}">
                            <div class="d-flex justify-content-between mt-2 fs-8 font-heading">
                                <a href="#" class="text-muted text-decoration-none" ng-click="otpSent = false"><i class="bi bi-arrow-left me-1"></i>Change Phone</a>
                                <span class="text-muted" ng-show="countdown > 0">Resend in <strong ng-bind="countdown"></strong>s</span>
                                <a href="#" class="text-gold text-decoration-none fw-bold" ng-show="countdown <= 0" ng-click="sendOtp()">Resend OTP</a>
                            </div>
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
    app.controller('ForgotPasswordController', ['$scope', '$http', '$window', '$interval', function($scope, $http, $window, $interval) {
        $scope.phone = '';
        $scope.otpCode = '';
        $scope.otpSent = false;
        $scope.otpVerified = false;
        
        $scope.countdown = 0;
        let timer = null;

        $scope.startTimer = function() {
            $scope.countdown = 60;
            if (timer) $interval.cancel(timer);
            timer = $interval(function() {
                if ($scope.countdown > 0) {
                    $scope.countdown--;
                } else {
                    $interval.cancel(timer);
                }
            }, 1000);
        };

        $scope.sendOtp = function() {
            $scope.$parent.isLoading = true;
            $http.post('/api/auth/otp/send', { phone: $scope.phone, action: 'forgot_password' })
                .then(function() {
                    $scope.otpSent = true;
                    $scope.startTimer();
                    $scope.showAlert('Verification OTP sent successfully.', 'success');
                })
                .catch(function(err) {
                    $scope.showAlert(err.data.message || 'Failed to send OTP.', 'danger');
                })
                .finally(function() {
                    $scope.$parent.isLoading = false;
                });
        };

        $scope.verifyOtp = function() {
            $scope.$parent.isLoading = true;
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
        };

        // Form submit routers
        $scope.sendOtp = function() {
            if (!$scope.otpSent) {
                $scope.$parent.isLoading = true;
                $http.post('/api/auth/otp/send', { phone: $scope.phone, action: 'forgot_password' })
                    .then(function() {
                        $scope.otpSent = true;
                        $scope.startTimer();
                        $scope.showAlert('Verification OTP sent successfully.', 'success');
                    })
                    .catch(function(err) {
                        $scope.showAlert(err.data.message || 'Failed to send OTP.', 'danger');
                    })
                    .finally(function() {
                        $scope.$parent.isLoading = false;
                    });
            } else {
                $scope.$parent.isLoading = true;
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
