@extends('layouts.app')

@section('title', "Shop Premium Leggings | Velora Catalog")
@section('meta_description', "Explore the full collection of Velora premium women's leggings. Filter by size, category, and price to find your perfect fit.")

@section('content')
<section class="py-5" style="background-color: var(--color-secondary);" ng-controller="ShopController">
    <div class="container py-3">
        
        <!-- Header Banner title -->
        <div class="text-center mb-5">
            <span class="text-gold font-heading fw-bold tracking-widest text-uppercase fs-8">Active Collection</span>
            <h1 class="font-heading display-6 fw-bold mt-2 uppercase tracking-wide" style="color: var(--color-primary); font-weight: 800;">Shop Leggings</h1>
            <div class="bg-gold mx-auto mt-2.5" style="width: 50px; height: 2px;"></div>
        </div>

        <div class="row g-4">
            
            <!-- Filters Sidebar -->
            <div class="col-lg-3">
                <div class="card border-0 shadow-sm p-4 bg-white" style="border-radius: 16px; border: 1px solid var(--color-border-light) !important;">
                    <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom" style="border-color: var(--color-border-light) !important;">
                        <h5 class="font-heading fw-bold mb-0 uppercase tracking-wider fs-7" style="color: var(--color-primary);">Filters</h5>
                        <button class="btn btn-link text-gold font-heading fs-8 text-decoration-none fw-bold p-0" ng-click="resetFilters()">Clear All</button>
                    </div>
                    
                    <!-- Search Input -->
                    <div class="mb-4">
                        <label class="form-label-premium">Search</label>
                        <input type="text" class="form-control form-control-premium fs-8 w-100" placeholder="Type query..." ng-model="filters.search" ng-change="fetchProducts()">
                    </div>

                    <!-- Category Filter -->
                    <div class="mb-4">
                        <label class="form-label-premium">Category</label>
                        <div class="d-flex flex-column gap-2.5 font-heading fs-8">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="catRadio" id="catAll" ng-click="selectCategory('')" checked style="cursor: pointer;">
                                <label class="form-check-label text-dark fw-medium" for="catAll" style="cursor: pointer;">All Leggings</label>
                            </div>
                            @foreach($categories as $category)
                                @if($category->is_active && $category->parent_id === 1)
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="catRadio" id="cat_{{ $category->id }}" ng-click="selectCategory({{ $category->id }})" style="cursor: pointer;">
                                        <label class="form-check-label text-dark fw-medium" for="cat_{{ $category->id }}" style="cursor: pointer;">{{ $category->name }}</label>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>

                    <!-- Price Filter -->
                    <div class="mb-4">
                        <label class="form-label-premium">Price Range</label>
                        <div class="row g-2">
                            <div class="col-6">
                                <input type="number" class="form-control form-control-premium fs-8 px-2.5" placeholder="Min (₹)" ng-model="filters.min_price" ng-change="fetchProducts()">
                            </div>
                            <div class="col-6">
                                <input type="number" class="form-control form-control-premium fs-8 px-2.5" placeholder="Max (₹)" ng-model="filters.max_price" ng-change="fetchProducts()">
                            </div>
                        </div>
                    </div>

                    <!-- Size Filter -->
                    <div class="mb-2">
                        <label class="form-label-premium">Select Size</label>
                        <div class="d-flex flex-wrap gap-2 size-selector">
                            <div ng-repeat="size in sizesList">
                                <input type="checkbox" id="size_@{{size}}" ng-click="toggleSize(size)" class="btn-check" autocomplete="off">
                                <label for="size_@{{size}}" class="btn btn-outline-dark fs-8 px-3 py-1.5 font-heading fw-bold" style="border-radius: 8px; border-color: var(--color-border-light); font-weight: 700;">@{{size}}</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Products List Area -->
            <div class="col-lg-9">
                <!-- Sorting & Top bar -->
                <div class="d-flex align-items-center justify-content-between mb-4 bg-white p-3 border shadow-sm" style="border-radius: 16px; border-color: var(--color-border-light) !important;">
                    <span class="fs-8 text-muted font-heading uppercase fw-bold tracking-wider" style="color: var(--color-text-muted) !important;">
                        Showing @{{ pagination.total || {{ $products->total() }} }} items
                    </span>
                    
                    <div class="d-flex align-items-center gap-2">
                        <label class="fs-8 text-muted font-heading text-nowrap mb-0 uppercase fw-bold tracking-wider" style="color: var(--color-text-muted) !important;">Sort By:</label>
                        <select class="form-select border-0 font-heading fs-8 shadow-none py-1 pe-4 text-dark bg-transparent fw-semibold" ng-model="filters.sort" ng-change="fetchProducts()">
                            <option value="latest">Newest First</option>
                            <option value="price_asc">Price: Low to High</option>
                            <option value="price_desc">Price: High to Low</option>
                            <option value="popular">Most Popular</option>
                            <option value="rating">Top Rated</option>
                        </select>
                    </div>
                </div>

                <!-- Skeleton Loader Placeholders (Shown during AngularJS AJAX operations) -->
                <div class="row g-4" ng-show="isLoading" ng-cloak>
                    <div class="col-lg-4 col-md-6 col-6" ng-repeat="i in [1,2,3,4,5,6]">
                        <div class="card border-0 shadow-sm p-3 bg-white" style="border-radius: 16px;">
                            <div class="skeleton-loader skeleton-image mb-3" style="aspect-ratio: 3/4; border-radius: 12px;"></div>
                            <div class="skeleton-loader skeleton-text mb-2" style="width: 40%; height: 12px;"></div>
                            <div class="skeleton-loader skeleton-text mb-2" style="width: 80%; height: 16px;"></div>
                            <div class="skeleton-loader skeleton-text" style="width: 60%; height: 14px;"></div>
                        </div>
                    </div>
                </div>

                <!-- 1. Blade initial rendering for SEO and fast loading (Hidden once AngularJS fetches) -->
                <div class="row g-4" ng-show="products.length === 0 && !isLoading" id="blade-shop-grid">
                    @foreach($products as $product)
                        <div class="col-lg-4 col-md-6 col-6">
                            <div class="product-card card hover-lift">
                                <div class="product-card-img-wrapper">
                                    @if($product->offer_badge)
                                        <span class="product-badge">{{ $product->offer_badge }}</span>
                                    @else
                                        <span class="product-badge" style="background-color: var(--color-gold) !important; color: #fff !important;">ORGANIC</span>
                                    @endif
                                    
                                    <button class="wishlist-btn-absolute" ng-click="addToWishlist({{ $product->id }})" title="Add to Wishlist">
                                        <i class="bi bi-heart" style="color: var(--color-primary);"></i>
                                    </button>
                                    
                                    <a href="{{ route('product.detail', $product->slug) }}">
                                        <img src="{{ $product->thumbnail ?? 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=600&q=80' }}" class="primary-img" alt="{{ $product->name }}">
                                        <img src="https://images.unsplash.com/photo-1506152983158-b4a74a01c721?auto=format&fit=crop&w=600&q=80" class="secondary-img" alt="{{ $product->name }}">
                                    </a>
                                    
                                    <div class="product-quick-view-overlay d-none d-md-block">
                                        <a href="{{ route('product.detail', $product->slug) }}" class="text-dark text-decoration-none font-heading fw-bold fs-8 uppercase letter-spacing-1 hover-gold" style="color: var(--color-primary) !important;">
                                            <i class="bi bi-eye me-1"></i> Quick View
                                        </a>
                                    </div>
                                </div>
                                <div class="card-body px-3 py-3.5 d-flex flex-column bg-white">
                                    <span class="text-gold fs-8 font-heading uppercase fw-bold tracking-wider" style="color: var(--color-gold) !important;">{{ $product->category->name }}</span>
                                    <h6 class="font-heading fw-bold mt-1 mb-2 text-truncate">
                                        <a href="{{ route('product.detail', $product->slug) }}" class="text-dark text-decoration-none hover-gold" style="color: var(--color-primary) !important;">{{ $product->name }}</a>
                                    </h6>
                                    
                                    <div class="d-flex align-items-center mb-2 gap-1 text-gold fs-8 font-heading">
                                        <i class="bi bi-star-fill text-gold"></i>
                                        <span class="text-dark fw-medium ms-1" style="color: var(--color-text-dark) !important;">{{ $product->rating_average }} ({{ $product->rating_count }})</span>
                                    </div>
                                    
                                    <div class="d-flex align-items-center gap-2 mt-auto pt-2 border-top" style="border-color: var(--color-border-light) !important;">
                                        <span class="fw-bold font-heading fs-7 text-dark" style="color: var(--color-primary) !important;">₹{{ number_format($product->selling_price, 0) }}</span>
                                        <span class="text-muted text-decoration-line-through fs-8 font-heading">₹{{ number_format($product->mrp, 0) }}</span>
                                        <span class="text-success fs-9 fw-semibold font-heading">({{ round($product->discount_percentage) }}% OFF)</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    <!-- Blade Pagination Links -->
                    <div class="col-12 mt-5 d-flex justify-content-center font-heading">
                        {{ $products->links() }}
                    </div>
                </div>

                <!-- 2. AngularJS dynamic rendering once user interacts -->
                <div class="row g-4 ng-cloak" ng-show="products.length > 0 && !isLoading">
                    <div class="col-lg-4 col-md-6 col-6" ng-repeat="product in products">
                        <div class="product-card card hover-lift">
                            <div class="product-card-img-wrapper">
                                <span class="product-badge" ng-bind="product.offer_badge || 'PREMIUM'" ng-style="{'background-color': product.offer_badge ? 'var(--color-primary)' : 'var(--color-gold)', 'color': '#fff'}"></span>
                                
                                <button class="wishlist-btn-absolute" ng-click="addToWishlist(product.id)" title="Add to Wishlist">
                                    <i class="bi bi-heart" style="color: var(--color-primary);"></i>
                                </button>
                                
                                <a href="/products/@{{ product.slug }}">
                                    <img ng-src="@{{ product.thumbnail || 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=600&q=80' }}" class="primary-img" alt="@{{ product.name }}">
                                    <img src="https://images.unsplash.com/photo-1506152983158-b4a74a01c721?auto=format&fit=crop&w=600&q=80" class="secondary-img" alt="@{{ product.name }}">
                                </a>
                                
                                <div class="product-quick-view-overlay d-none d-md-block">
                                    <a href="/products/@{{ product.slug }}" class="text-dark text-decoration-none font-heading fw-bold fs-8 uppercase letter-spacing-1 hover-gold" style="color: var(--color-primary) !important;">
                                        <i class="bi bi-eye me-1"></i> Quick View
                                    </a>
                                </div>
                            </div>
                            <div class="card-body px-3 py-3.5 d-flex flex-column bg-white">
                                <span class="text-gold fs-8 font-heading uppercase fw-bold tracking-wider" ng-bind="product.category.name" style="color: var(--color-gold) !important;"></span>
                                <h6 class="font-heading fw-bold mt-1 mb-2 text-truncate">
                                    <a href="/products/@{{ product.slug }}" class="text-dark text-decoration-none hover-gold" ng-bind="product.name" style="color: var(--color-primary) !important;"></a>
                                </h6>
                                
                                <div class="d-flex align-items-center mb-2 gap-1 text-gold fs-8 font-heading">
                                    <i class="bi bi-star-fill text-gold"></i>
                                    <span class="text-dark fw-medium ms-1" ng-bind="product.rating_average + ' (' + product.rating_count + ')'" style="color: var(--color-text-dark) !important;"></span>
                                </div>
                                
                                <div class="d-flex align-items-center gap-2 mt-auto pt-2 border-top" style="border-color: var(--color-border-light) !important;">
                                    <span class="fw-bold font-heading fs-7 text-dark" style="color: var(--color-primary) !important;">₹@{{ product.selling_price | number:0 }}</span>
                                    <span class="text-muted text-decoration-line-through fs-8 font-heading">₹@{{ product.mrp | number:0 }}</span>
                                    <span class="text-success fs-9 fw-semibold font-heading">(@{{ product.discount_percentage | number:0 }}% OFF)</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- AngularJS Pagination Controls -->
                    <div class="col-12 mt-5 d-flex justify-content-center">
                        <nav aria-label="AngularJS Navigation" ng-show="pagination.last_page > 1" class="font-heading">
                            <ul class="pagination shadow-sm rounded-pill overflow-hidden border" style="border-color: var(--color-border-light) !important;">
                                <li class="page-item" ng-class="{'disabled': pagination.current_page === 1}">
                                    <button class="page-link py-2.5 px-3 border-0 bg-white text-dark" ng-click="fetchProducts(pagination.current_page - 1)" style="color: var(--color-primary) !important;"><i class="bi bi-chevron-left"></i></button>
                                </li>
                                <li class="page-item" ng-repeat="link in pagination.links" ng-class="{'active': link.active, 'disabled': !link.url}" ng-if="link.label != '&laquo; Previous' && link.label != 'Next &raquo;'">
                                    <button class="page-link py-2.5 px-3 border-0 bg-white text-dark fw-bold fs-8" ng-click="fetchProducts(link.label)" ng-bind="link.label" ng-style="{'background-color': link.active ? 'var(--color-primary)' : '#fff', 'color': link.active ? '#fff' : 'var(--color-text-dark)'}"></button>
                                </li>
                                <li class="page-item" ng-class="{'disabled': pagination.current_page === pagination.last_page}">
                                    <button class="page-link py-2.5 px-3 border-0 bg-white text-dark" ng-click="fetchProducts(pagination.current_page + 1)" style="color: var(--color-primary) !important;"><i class="bi bi-chevron-right"></i></button>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </div>

                <!-- Empty State -->
                <div class="text-center py-5 bg-white shadow-sm border border-light-subtle rounded-3 mt-4" ng-show="products.length === 0 && !isLoading && filters.search !== ''" style="border-radius: 16px; border-color: var(--color-border-light) !important;">
                    <i class="bi bi-search text-gold display-4 mb-3 d-inline-block"></i>
                    <h5 class="font-heading fw-bold text-dark uppercase tracking-wider fs-6">No products found</h5>
                    <p class="text-muted fs-8 mb-0" style="color: var(--color-text-muted) !important;">We couldn't find any products matching your current search filters.</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
