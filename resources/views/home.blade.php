@extends('layouts.app')

@section('title', "Velora | Premium Women's Leggings Brand")

@section('content')
<!-- Hero Section (Focus: Premium Women's Leggings, Comfort, Activewear) -->
<section class="hero-banner" style="background-image: url('https://images.unsplash.com/photo-1506152983158-b4a74a01c721?auto=format&fit=crop&w=1920&q=80');">
    <div class="hero-overlay"></div>
    <div class="container hero-content">
        <div class="row align-items-center">
            <div class="col-lg-6 col-md-8 col-12 fade-in-up">
                <span class="badge bg-gold text-dark uppercase tracking-widest font-heading mb-3 px-3 py-2 fs-9 fw-bold">The Second-Skin Feel</span>
                <h1 class="display-3 fw-bold text-white mb-3 font-heading uppercase tracking-wider" style="line-height: 1.1;">Ultimate Comfort.<br>Sculpted Style.</h1>
                <p class="lead text-light mb-4.5 fs-6 font-body opacity-90" style="max-width: 500px; line-height: 1.6;">Engineered with 4-way stretch double-combed organic cotton. Experience high-waisted compression leggings that feel light, soft, and completely squat-proof.</p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('shop') }}" class="btn btn-gold btn-lg px-4.5 py-3 font-heading fw-bold fs-7 hover-lift">Shop Leggings</a>
                    <a href="{{ route('shop', ['category_id' => 8]) }}" class="btn btn-outline-light rounded-pill px-4.5 py-3 font-heading fw-bold fs-7 hover-lift">Active Collection</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Brand Trust Markers (Minimalist Row) -->
<section class="py-5 bg-white border-bottom border-secondary">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-md-4">
                <div class="p-3 border-end border-light-subtle h-100 d-flex flex-column align-items-center justify-content-center">
                    <i class="bi bi-truck text-gold fs-2 mb-2"></i>
                    <h6 class="font-heading fw-bold uppercase tracking-wider fs-8 mb-1">Free Indian Shipping</h6>
                    <p class="text-muted fs-8 font-body mb-0" style="max-width: 250px;">Complimentary delivery on all orders above ₹999 across India.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-3 border-end border-light-subtle h-100 d-flex flex-column align-items-center justify-content-center">
                    <i class="bi bi-shield-check text-gold fs-2 mb-2"></i>
                    <h6 class="font-heading fw-bold uppercase tracking-wider fs-8 mb-1">Premium Quality Guaranteed</h6>
                    <p class="text-muted fs-8 font-body mb-0" style="max-width: 250px;">100% squat-proof, organic combed fibers, and non-toxic skin-safe dyes.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-3 h-100 d-flex flex-column align-items-center justify-content-center">
                    <i class="bi bi-arrow-left-right text-gold fs-2 mb-2"></i>
                    <h6 class="font-heading fw-bold uppercase tracking-wider fs-8 mb-1">Easy Return & Exchange</h6>
                    <p class="text-muted fs-8 font-body mb-0" style="max-width: 250px;">Hassle-free 7-day returns and sizing exchange right from your account dashboard.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Curated Vibe Collections -->
<section class="py-5 bg-gold-light">
    <div class="container">
        <div class="text-center mb-5 fade-in-up">
            <span class="text-gold font-heading fw-bold tracking-widest text-uppercase fs-8">Shop by Vibe</span>
            <h2 class="font-heading display-6 fw-bold mt-2 uppercase tracking-wide">Curated Collections</h2>
            <div class="bg-gold mx-auto mt-2" style="width: 40px; height: 2px;"></div>
        </div>

        <div class="row g-4">
            @foreach($categories as $category)
                @if($category->is_active && $category->parent_id === null && $category->id != 13 && $category->id != 14 && $category->id != 15)
                    <div class="col-md-4 col-sm-6">
                        <div class="category-card shadow-sm hover-lift">
                            <img src="{{ $category->image ?? 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=600&q=80' }}" class="w-100 h-100 object-fit-cover" alt="{{ $category->name }}" loading="lazy">
                            <div class="category-card-overlay">
                                <h4 class="font-heading fw-bold text-white mb-2 uppercase">{{ $category->name }}</h4>
                                <p class="text-light-subtle fs-8 font-body mb-3 opacity-90 d-none d-md-block">{{ Str::limit($category->description, 60) }}</p>
                                <a href="{{ route('shop', ['category_id' => $category->id]) }}" class="btn btn-light rounded-pill btn-sm px-4 py-2 font-heading fw-bold fs-8 uppercase letter-spacing-1">Explore</a>
                            </div>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    </div>
</section>

<!-- Best Sellers Favorites Section -->
<section class="py-5 bg-white" ng-controller="HomeController">
    <div class="container">
        <div class="text-center mb-5">
            <span class="text-gold font-heading fw-bold tracking-widest text-uppercase fs-8">Best Sellers</span>
            <h2 class="font-heading display-6 fw-bold mt-2 uppercase tracking-wide">Velora Favorites</h2>
            <div class="bg-gold mx-auto mt-2" style="width: 40px; height: 2px;"></div>
        </div>

        <div class="row g-4">
            @foreach($bestSellers as $product)
                <div class="col-lg-3 col-md-6 col-6">
                    <div class="product-card card hover-lift border border-light-subtle">
                        <div class="product-card-img-wrapper">
                            @if($product->offer_badge)
                                <span class="product-badge">{{ $product->offer_badge }}</span>
                            @endif
                            <button class="wishlist-btn-absolute" ng-click="addToWishlist({{ $product->id }})" title="Add to Wishlist">
                                <i class="bi bi-heart"></i>
                            </button>
                            
                            <a href="{{ route('product.detail', $product->slug) }}">
                                <!-- Dual image hover swap -->
                                <img src="{{ $product->thumbnail ?? 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=600&q=80' }}" class="primary-img" alt="{{ $product->name }}" loading="lazy">
                                <img src="https://images.unsplash.com/photo-1506152983158-b4a74a01c721?auto=format&fit=crop&w=600&q=80" class="secondary-img" alt="{{ $product->name }}" loading="lazy">
                            </a>
                            
                            <div class="product-quick-view-overlay d-none d-md-block">
                                <a href="{{ route('product.detail', $product->slug) }}" class="text-dark text-decoration-none font-heading fw-bold fs-8 uppercase letter-spacing-1">
                                    <i class="bi bi-eye me-1"></i> Quick View
                                </a>
                            </div>
                        </div>
                        <div class="card-body px-3 py-3 d-flex flex-column bg-secondary">
                            <span class="text-gold fs-8 font-heading uppercase fw-bold tracking-wider">{{ $product->category->name }}</span>
                            <h6 class="font-heading fw-bold mt-1 mb-2 text-truncate">
                                <a href="{{ route('product.detail', $product->slug) }}" class="text-dark text-decoration-none hover-gold">{{ $product->name }}</a>
                            </h6>
                            
                            <div class="d-flex align-items-center mb-2 gap-1 text-gold fs-8 font-heading">
                                <i class="bi bi-star-fill"></i>
                                <span class="text-dark fw-medium ms-1">{{ $product->rating_average }} ({{ $product->rating_count }})</span>
                            </div>
                            
                            <div class="d-flex align-items-center gap-2 mt-auto">
                                <span class="text-dark fw-bold font-heading">₹{{ number_format($product->selling_price, 0) }}</span>
                                <span class="text-muted text-decoration-line-through fs-8 font-heading">₹{{ number_format($product->mrp, 0) }}</span>
                                <span class="text-success fs-8 fw-semibold font-heading">({{ round($product->discount_percentage) }}% OFF)</span>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- The Technical Detail Showcasing Leggings Comfort -->
<section class="py-5.5 bg-secondary border-top border-bottom border-light-subtle">
    <div class="container py-4 text-center">
        <span class="text-gold font-heading fw-bold tracking-widest text-uppercase fs-8">Designed to Flex</span>
        <h3 class="font-heading display-6 fw-bold uppercase mt-2 mb-4 tracking-wide">Why Women Choose Velora</h3>
        <p class="lead text-muted mx-auto mb-5 font-body fs-7" style="max-width: 750px; line-height: 1.7;">
            We engineered our signature fabric after months of research. Blending combed organic cotton threads with premium micro-spandex, Velora leggings provide structural waist compression, complete squat-proof thickness, and moisture-wicking comfort that feels incredibly soft all day.
        </p>
        <div class="row g-4 text-start mt-4 justify-content-center">
            <div class="col-lg-4 col-md-6">
                <div class="d-flex gap-3 align-items-start p-3 bg-white border border-light-subtle shadow-sm hover-lift">
                    <div class="bg-gold-light p-3 rounded text-gold"><i class="bi bi-droplet-half fs-4"></i></div>
                    <div>
                        <h6 class="font-heading fw-bold uppercase tracking-wider mb-1">Moisture Wicking Tech</h6>
                        <p class="text-muted fs-8 font-body mb-0">Keeps you cool, dry, and fresh from fitness classes to daily runs.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="d-flex gap-3 align-items-start p-3 bg-white border border-light-subtle shadow-sm hover-lift">
                    <div class="bg-gold-light p-3 rounded text-gold"><i class="bi bi-arrows-expand fs-4"></i></div>
                    <div>
                        <h6 class="font-heading fw-bold uppercase tracking-wider mb-1">4-Way Stretch Fiber</h6>
                        <p class="text-muted fs-8 font-body mb-0">Unrestricted movement with dynamic shape retention that never sags.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="d-flex gap-3 align-items-start p-3 bg-white border border-light-subtle shadow-sm hover-lift">
                    <div class="bg-gold-light p-3 rounded text-gold"><i class="bi bi-percent fs-4"></i></div>
                    <div>
                        <h6 class="font-heading fw-bold uppercase tracking-wider mb-1">No-Roll High Waist</h6>
                        <p class="text-muted fs-8 font-body mb-0">Optimal abdominal compression that holds comfortably and stays put.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Lifestyle Grid (Alo / Lululemon Vibe Mock Feed) -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <span class="text-gold font-heading fw-bold tracking-widest text-uppercase fs-8">Velora Club</span>
            <h2 class="font-heading display-6 fw-bold mt-2 uppercase tracking-wide">Wear It Everywhere</h2>
            <div class="bg-gold mx-auto mt-2" style="width: 40px; height: 2px;"></div>
        </div>

        <div class="row g-3">
            <div class="col-md-3 col-6">
                <div class="position-relative overflow-hidden aspect-ratio-1-1 hover-lift">
                    <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=400&q=80" class="w-100 h-100 object-fit-cover" alt="Leggings Lifestyle 1" loading="lazy">
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="position-relative overflow-hidden aspect-ratio-1-1 hover-lift">
                    <img src="https://images.unsplash.com/photo-1506152983158-b4a74a01c721?auto=format&fit=crop&w=400&q=80" class="w-100 h-100 object-fit-cover" alt="Leggings Lifestyle 2" loading="lazy">
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="position-relative overflow-hidden aspect-ratio-1-1 hover-lift">
                    <img src="https://images.unsplash.com/photo-1518310383802-640c2de311b2?auto=format&fit=crop&w=400&q=80" class="w-100 h-100 object-fit-cover" alt="Leggings Lifestyle 3" loading="lazy">
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="position-relative overflow-hidden aspect-ratio-1-1 hover-lift">
                    <img src="https://images.unsplash.com/photo-1583454110551-21f2fa2afe61?auto=format&fit=crop&w=400&q=80" class="w-100 h-100 object-fit-cover" alt="Leggings Lifestyle 4" loading="lazy">
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
