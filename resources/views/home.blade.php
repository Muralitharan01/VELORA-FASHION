@extends('layouts.app')

@section('title', "Velora | Premium Women's Leggings Brand")

@section('content')
<!-- Hero Section -->
<section class="hero-banner" style="background-image: url('https://images.unsplash.com/photo-1518310383802-640c2de311b2?auto=format&fit=crop&w=1920&q=80');">
    <div class="hero-overlay"></div>
    <div class="container hero-content">
        <div class="row">
            <div class="col-lg-7">
                <span class="badge bg-gold text-dark uppercase tracking-widest font-heading mb-3 px-3 py-2">Exclusive Collection</span>
                <h1 class="display-3 fw-bold text-white mb-3 font-heading uppercase tracking-wider">Ultimate Comfort.<br>Premium Style.</h1>
                <p class="lead text-light mb-4 fs-5 font-body">Engineered with 4-way stretch organic cotton. Experience leggings that feel like a second skin.</p>
                <a href="{{ route('shop') }}" class="btn btn-gold btn-lg rounded-pill px-5 py-3 font-heading fw-bold uppercase letter-spacing-1 shadow-lg">Shop Leggings</a>
            </div>
        </div>
    </div>
</section>

<!-- Brand Trust Markers -->
<section class="py-5 bg-light border-bottom">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-md-4">
                <div class="p-3">
                    <i class="bi bi-truck text-gold fs-1 mb-3"></i>
                    <h5 class="font-heading fw-bold">Free India Shipping</h5>
                    <p class="text-muted fs-7 mb-0">On all orders above ₹999. Fast delivery across the country.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-3">
                    <i class="bi bi-shield-check text-gold fs-1 mb-3"></i>
                    <h5 class="font-heading fw-bold">Premium Quality</h5>
                    <p class="text-muted fs-7 mb-0">Organic combed cotton, skin-friendly dyes, and squat-proof designs.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-3">
                    <i class="bi bi-arrow-left-right text-gold fs-1 mb-3"></i>
                    <h5 class="font-heading fw-bold">Easy Returns</h5>
                    <p class="text-muted fs-7 mb-0">Hassle-free return and exchange requests via your dashboard within 7 days.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Categories -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <span class="text-gold font-heading fw-bold tracking-widest text-uppercase">Shop by Vibe</span>
            <h2 class="font-heading display-6 fw-bold mt-2 uppercase">Curated Collections</h2>
            <div class="bg-gold mx-auto mt-2" style="width: 60px; height: 3px;"></div>
        </div>

        <div class="row g-4">
            @foreach($categories as $category)
                @if($category->is_active)
                    <div class="col-md-4">
                        <div class="category-card shadow-sm">
                            <img src="{{ $category->image ?? 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=500&q=80' }}" class="w-100 h-100 object-fit-cover" alt="{{ $category->name }}">
                            <div class="category-card-overlay">
                                <h4 class="font-heading fw-bold text-white mb-2">{{ $category->name }}</h4>
                                <a href="{{ route('shop', ['category_id' => $category->id]) }}" class="btn btn-light rounded-pill btn-sm px-4 py-2 font-heading fw-bold fs-7 hover-gold">View Collection</a>
                            </div>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    </div>
</section>

<!-- Featured Products (AngularJS Integrated for dynamic actions) -->
<section class="py-5 bg-light" ng-controller="HomeController">
    <div class="container">
        <div class="text-center mb-5">
            <span class="text-gold font-heading fw-bold tracking-widest text-uppercase">Best Sellers</span>
            <h2 class="font-heading display-6 fw-bold mt-2 uppercase">Velora Favorites</h2>
            <div class="bg-gold mx-auto mt-2" style="width: 60px; height: 3px;"></div>
        </div>

        <div class="row g-4">
            @foreach($bestSellers as $product)
                <div class="col-lg-3 col-md-6 col-6">
                    <div class="product-card card shadow-sm">
                        <div class="product-card-img-wrapper">
                            @if($product->offer_badge)
                                <span class="product-badge bg-gold text-dark">{{ $product->offer_badge }}</span>
                            @endif
                            <button class="wishlist-btn-absolute" ng-click="addToWishlist({{ $product->id }})" title="Add to Wishlist">
                                <i class="bi bi-heart"></i>
                            </button>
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
                                <span class="text-success fs-8 fw-semibold font-heading">({{ round($product->discount_percentage) }}% OFF)</span>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Brand Showcase -->
<section class="py-5">
    <div class="container text-center py-4">
        <h3 class="font-heading display-6 fw-bold uppercase mb-4">Why Women Choose Velora</h3>
        <p class="lead text-muted mx-auto mb-5" style="max-width: 800px;">
            We spent months perfecting our signature fabric. Spun from premium organic fibers and double-combed for an incredibly smooth touch, Velora leggings deliver the ultimate shape, retention, and comfort.
        </p>
        <div class="row g-4 text-start mt-4">
            <div class="col-lg-4 col-md-6">
                <div class="d-flex gap-3 align-items-start">
                    <div class="bg-gold p-3 rounded-circle text-dark"><i class="bi bi-water-drop fs-4"></i></div>
                    <div>
                        <h5 class="font-heading fw-bold">Moisture Wicking</h5>
                        <p class="text-muted fs-7">Keeps you cool, dry, and fresh all day long.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="d-flex gap-3 align-items-start">
                    <div class="bg-gold p-3 rounded-circle text-dark"><i class="bi bi-arrow-repeat fs-4"></i></div>
                    <div>
                        <h5 class="font-heading fw-bold">4-Way Stretch</h5>
                        <p class="text-muted fs-7">Flexes in all directions for unrestricted movement.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="d-flex gap-3 align-items-start">
                    <div class="bg-gold p-3 rounded-circle text-dark"><i class="bi bi-align-center fs-4"></i></div>
                    <div>
                        <h5 class="font-heading fw-bold">No-Roll High Waistband</h5>
                        <p class="text-muted fs-7">Stays in place comfortably without pinching.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
