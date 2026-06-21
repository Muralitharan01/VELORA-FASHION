@extends('layouts.app')

@section('title', 'Choose New Password | Velora')

@section('content')
<section class="py-5 bg-secondary d-flex align-items-center justify-content-center" style="min-height: 80vh;" ng-controller="ResetPasswordController">
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5 col-12">
                <div class="auth-glass-card shadow-sm mx-auto">
                    
                    <div class="text-center mb-4">
                        <span class="text-gold font-heading fw-bold tracking-widest text-uppercase fs-8">Reset Password</span>
                        <h3 class="font-heading fw-bold mt-1 text-dark uppercase tracking-wide">New Password</h3>
                        <p class="text-muted fs-8 mt-2 font-body">Choose a new secure password for account phone: <strong ng-bind="phone" class="text-dark"></strong></p>
                        <div class="bg-gold mx-auto mt-2" style="width: 40px; height: 2px;"></div>
                    </div>

                    <form ng-submit="submitReset()" class="fade-in-up">
                        <div class="mb-3">
                            <label class="form-label-premium">New Password</label>
                            <input type="password" class="form-control form-control-premium" placeholder="Enter new password" ng-model="resetData.password" required minlength="8">
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label-premium">Confirm New Password</label>
                            <input type="password" class="form-control form-control-premium" placeholder="Confirm new password" ng-model="resetData.password_confirmation" required minlength="8">
                        </div>

                        <button type="submit" class="btn btn-gold btn-lg w-100 rounded-pill py-2.5 font-heading fw-bold uppercase letter-spacing-1 fs-7 shadow-sm">
                            Reset Password
                        </button>
                    </form>

                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('scripts')
<script>
    app.controller('ResetPasswordController', ['$scope', '$http', '$window', function($scope, $http, $window) {
        // Parse URL params
        const urlParams = new URLSearchParams($window.location.search);
        $scope.phone = urlParams.get('phone') || '';
        $scope.otp = urlParams.get('otp') || '';
        
        $scope.resetData = {
            phone: $scope.phone,
            otp: $scope.otp,
            password: '',
            password_confirmation: ''
        };

        if (!$scope.phone || !$scope.otp) {
            $scope.showAlert('Invalid password reset session. Please request OTP again.', 'danger');
            $window.location.href = '/auth/forgot-password';
        }

        $scope.submitReset = function() {
            if ($scope.resetData.password !== $scope.resetData.password_confirmation) {
                $scope.showAlert('Passwords do not match.', 'danger');
                return;
            }

            $scope.$parent.isLoading = true;
            $http.post('/api/auth/password/reset', $scope.resetData)
                .then(function(res) {
                    $scope.showAlert('Password reset successfully. Redirecting to login...', 'success');
                    $window.location.href = '/auth/login';
                })
                .catch(function(err) {
                    $scope.showAlert(err.data.message || 'Failed to reset password.', 'danger');
                })
                .finally(function() {
                    $scope.$parent.isLoading = false;
                });
        };
    }]);
</script>
@endsection
