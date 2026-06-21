@extends('layouts.app')

@section('title', "Shop Premium Leggings | Velora Catalog")
@section('meta_description', "Explore the full collection of Velora premium women's leggings. Filter by size, category, and price to find your perfect fit.")

@section('content')
<section class="py-5 bg-light" ng-controller="ShopController">
    <div class="container">
        <div class="row g-4">
            
            <!-- Filters Sidebar -->
            <div class="col-lg-3">
                <div class="card border-0 shadow-sm p-4 rounded-3">
                    <h5 class="font-heading fw-bold mb-4 uppercase tracking-wider">Filters</h5>
                    
                    <!-- Search Input -->
                    <div class="mb-4">
                        <label class="form-label fs-7 fw-semibold font-heading uppercase text-muted">Search</label>
                        <div class="input-group">
                            <input type="text" class="form-control font-heading fs-7" placeholder="Search product..." ng-model="filters.search" ng-change="fetchProducts()">
                        </div>
                    </div>

                    <!-- Category Filter -->
                    <div class="mb-4">
                        <label class="form-label fs-7 fw-semibold font-heading uppercase text-muted">Category</label>
                        <div class="d-flex flex-column gap-2">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="catRadio" id="catAll" ng-click="selectCategory('')" checked>
                                <label class="form-check-label fs-7" for="catAll">All Leggings</label>
                            </div>
                            @foreach($categories as $category)
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="catRadio" id="cat_{{ $category->id }}" ng-click="selectCategory({{ $category->id }})">
                                    <label class="form-check-label fs-7" for="cat_{{ $category->id }}">{{ $category->name }}</label>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Price Filter -->
                    <div class="mb-4">
                        <label class="form-label fs-7 fw-semibold font-heading uppercase text-muted">Price Range</label>
                        <div class="row g-2">
                            <div class="col-6">
                                <input type="number" class="form-control font-heading fs-7" placeholder="Min" ng-model="filters.min_price" ng-change="fetchProducts()">
                            </div>
                            <div class="col-6">
                                <input type="number" class="form-control font-heading fs-7" placeholder="Max" ng-model="filters.max_price" ng-change="fetchProducts()">
                            </div>
                        </div>
                    </div>

                    <!-- Size Filter -->
                    <div class="mb-4">
                        <label class="form-label fs-7 fw-semibold font-heading uppercase text-muted">Select Size</label>
                        <div class="d-flex flex-wrap gap-2 size-selector">
                            <div ng-repeat="size in sizesList">
                                <input type="checkbox" id="size_@{{size}}" ng-click="toggleSize(size)">
                                <label for="size_@{{size}}">@{{size}}</label>
                            </div>
                        </div>
                    </div>

                    <!-- Reset Button -->
                    <button class="btn btn-outline-dark w-100 rounded-pill fs-7 font-heading py-2 mt-2" ng-click="resetFilters()">Reset All</button>
                </div>
            </div>

            <!-- Products List Area -->
            <div class="col-lg-9">
                <div class="d-flex align-items-center justify-content-between mb-4 bg-white p-3 rounded shadow-sm">
                    <span class="fs-7 text-muted font-heading">Showing @{{ pagination.total || {{ $products->total() }} }} items</span>
                    
                    <div class="d-flex align-items-center gap-2">
                        <label class="fs-7 text-muted font-heading text-nowrap mb-0">Sort By:</label>
                        <select class="form-select border-0 font-heading fs-7 shadow-none" ng-model="filters.sort" ng-change="fetchProducts()">
                            <option value="latest">Newest First</option>
                            <option value="price_asc">Price: Low to High</option>
                            <option value="price_desc">Price: High to Low</option>
                            <option value="popular">Most Popular</option>
                            <option value="rating">Top Rated</option>
                        </select>
                    </div>
                </div>

                <!-- Products Grid -->
                <!-- Blade initial rendering for SEO and fast loading -->
                <div class="row g-4" ng-show="products.length === 0" id="blade-shop-grid">
                    @foreach($products as $product)
                        <div class="col-lg-4 col-md-6 col-6">
                            <div class="product-card card shadow-sm">
                                <div class="product-card-img-wrapper">
                                    @if($product->offer_badge)
                                        <span class="product-badge bg-gold text-dark">{{ $product->offer_badge }}</span>
                                    @endif
                                    <a href="{{ route('product.detail', $product->slug) }}">
                                        <img src="{{ $product->thumbnail ?? 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=600&q=80' }}" alt="{{ $product->name }}">
                                    </a>
                                </div>
                                <div class="card-body px-3 py-3 d-flex flex-column">
                                    <span class="text-muted fs-8 font-heading uppercase">{{ $product->category->name }}</span>
                                    <h6 class="font-heading fw-bold mt-1 text-truncate">
                                        <a href="{{ route('product.detail', $product->slug) }}" class="text-dark text-decoration-none hover-gold">{{ $product->name }}</a>
                                    </h6>
                                    <div class="d-flex align-items-center mb-2 gap-1 text-gold fs-8">
                                        <i class="bi bi-star-fill"></i>
                                        <span class="text-dark fw-medium ms-1">{{ $product->rating_average }} ({{ $product->rating_count }})</span>
                                    </div>
                                    <div class="d-flex align-items-center gap-2 mt-auto">
                                        <span class="text-dark fw-bold font-heading">₹{{ number_format($product->selling_price, 0) }}</span>
                                        <span class="text-muted text-decoration-line-through fs-7 font-heading">₹{{ number_format($product->mrp, 0) }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    <!-- Blade Pagination Links -->
                    <div class="col-12 mt-5 d-flex justify-content-center">
                        {{ $products->links() }}
                    </div>
                </div>

                <!-- AngularJS dynamic rendering once user interacts -->
                <div class="row g-4 ng-cloak" ng-show="products.length > 0">
                    <div class="col-lg-4 col-md-6 col-6" ng-repeat="product in products">
                        <div class="product-card card shadow-sm">
                            <div class="product-card-img-wrapper">
                                <span class="product-badge bg-gold text-dark" ng-bind="product.offer_badge" ng-show="product.offer_badge"></span>
                                <a href="/products/@{{ product.slug }}">
                                    <img ng-src="@{{ product.thumbnail }}" alt="@{{ product.name }}">
                                </a>
                            </div>
                            <div class="card-body px-3 py-3 d-flex flex-column">
                                <span class="text-muted fs-8 font-heading uppercase" ng-bind="product.category.name"></span>
                                <h6 class="font-heading fw-bold mt-1 text-truncate">
                                    <a href="/products/@{{ product.slug }}" class="text-dark text-decoration-none hover-gold" ng-bind="product.name"></a>
                                </h6>
                                <div class="d-flex align-items-center mb-2 gap-1 text-gold fs-8">
                                    <i class="bi bi-star-fill"></i>
                                    <span class="text-dark fw-medium ms-1">@{{ product.rating_average }} (@{{ product.rating_count }})</span>
                                </div>
                                <div class="d-flex align-items-center gap-2 mt-auto">
                                    <span class="text-dark fw-bold font-heading">₹@{{ product.selling_price }}</span>
                                    <span class="text-muted text-decoration-line-through fs-7 font-heading">₹@{{ product.mrp }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- AngularJS Pagination Controls -->
                    <div class="col-12 mt-5 d-flex justify-content-center">
                        <nav aria-label="AngularJS Navigation" ng-show="pagination.last_page > 1">
                            <ul class="pagination shadow-sm rounded-pill overflow-hidden">
                                <li class="page-item" ng-class="{'disabled': pagination.current_page === 1}">
                                    <button class="page-link py-2.5 px-3" ng-click="fetchProducts(pagination.current_page - 1)"><i class="bi bi-chevron-left"></i></button>
                                </li>
                                <li class="page-item" ng-repeat="link in pagination.links" ng-class="{'active': link.active, 'disabled': !link.url}" ng-if="link.label != '&laquo; Previous' && link.label != 'Next &raquo;'">
                                    <button class="page-link py-2.5 px-3" ng-click="fetchProducts(link.label)" ng-bind="link.label"></button>
                                </li>
                                <li class="page-item" ng-class="{'disabled': pagination.current_page === pagination.last_page}">
                                    <button class="page-link py-2.5 px-3" ng-click="fetchProducts(pagination.current_page + 1)"><i class="bi bi-chevron-right"></i></button>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
@endsection
