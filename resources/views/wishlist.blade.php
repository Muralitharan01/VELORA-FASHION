@extends('layouts.app')

@section('title', 'My Saved Wishlist | Velora')

@section('content')
<section class="py-5 bg-light" ng-controller="HomeController" ng-init="fetchWishlist()">
    <div class="container">
        
        <div class="text-center mb-5">
            <h1 class="font-heading display-6 fw-bold uppercase"><i class="bi bi-heart-fill text-gold me-2"></i>My Wishlist</h1>
            <div class="bg-gold mx-auto mt-2" style="width: 60px; height: 3px;"></div>
        </div>

        <!-- Wishlist Grid -->
        <div class="row g-4" ng-cloak>
            <div class="col-lg-3 col-md-6 col-6" ng-repeat="item in wishlistItems">
                <div class="product-card card shadow-sm">
                    <div class="product-card-img-wrapper">
                        <button class="wishlist-btn-absolute active" ng-click="toggleWishlist(item.product.id)" title="Remove">
                            <i class="bi bi-heart-fill text-danger"></i>
                        </button>
                        <a href="/products/@{{ item.product.slug }}">
                            <img ng-src="@{{ item.product.thumbnail }}" alt="@{{ item.product.name }}">
                        </a>
                    </div>
                    <div class="card-body px-3 py-3 d-flex flex-column">
                        <span class="text-muted fs-8 font-heading uppercase" ng-bind="item.product.brand"></span>
                        <h6 class="font-heading fw-bold mt-1 text-truncate">
                            <a href="/products/@{{ item.product.slug }}" class="text-dark text-decoration-none hover-gold" ng-bind="item.product.name"></a>
                        </h6>
                        <div class="d-flex align-items-center gap-2 mt-auto mb-3">
                            <span class="text-dark fw-bold font-heading">₹@{{ item.product.selling_price }}</span>
                        </div>
                        <a href="/products/@{{ item.product.slug }}" class="btn btn-dark btn-sm rounded-pill py-2 font-heading fs-8 uppercase">
                            View Options
                        </a>
                    </div>
                </div>
            </div>

            <!-- Empty Wishlist -->
            <div class="col-12 text-center py-5" ng-show="wishlistItems.length === 0">
                <i class="bi bi-heartbreak text-muted display-1 mb-4 d-block"></i>
                <h3 class="font-heading fw-bold mb-3 uppercase">Your Wishlist is Empty</h3>
                <p class="text-muted mb-4 fs-6">Save leggings to your wishlist so you don't miss out on updates!</p>
                <a href="{{ route('shop') }}" class="btn btn-gold rounded-pill px-5 py-3 font-heading fw-bold uppercase tracking-wider">Explore Collections</a>
            </div>
        </div>

    </div>
</section>
@endsection

@section('scripts')
<script>
    // Extend HomeController for wishlist handling
    app.controller('HomeController', ['$scope', '$http', function($scope, $http) {
        $scope.wishlistItems = [];

        $scope.fetchWishlist = function() {
            $scope.$parent.isLoading = true;
            $http.get('/api/wishlist')
                .then(function(res) {
                    $scope.wishlistItems = res.data.items || res.data;
                })
                .finally(function() {
                    $scope.$parent.isLoading = false;
                });
        };

        $scope.toggleWishlist = function(productId) {
            $scope.$parent.isLoading = true;
            $http.post('/api/wishlist/toggle', { product_id: productId })
                .then(function() {
                    $scope.showAlert('Wishlist updated.', 'success');
                    $scope.fetchWishlist();
                })
                .finally(function() {
                    $scope.$parent.isLoading = false;
                });
        };
    }]);
</script>
@endsection
