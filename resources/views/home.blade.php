@extends('layouts.app')

@section('title', "Velora | Premium Women's Leggings Brand")

@section('content')
<!-- Hero Section (Focus: Premium Women's Leggings, Comfort, Activewear) -->
<section class="hero-banner" style="background-image: url('https://images.unsplash.com/photo-1506152983158-b4a74a01c721?auto=format&fit=crop&w=1920&q=80');">
    <div class="hero-overlay"></div>
    <div class="container hero-content">
        <div class="row align-items-center">
            <div class="col-lg-6 col-md-8 col-12 fade-in-up">
                <span class="badge uppercase tracking-widest font-heading mb-3 px-3 py-2 fs-9 fw-bold" style="background-color: var(--color-gold) !important; color: #ffffff !important;">The Second-Skin Feel</span>
                <h1 class="display-3 fw-bold text-white mb-3 font-heading uppercase tracking-wider" style="line-height: 1.15; font-weight: 800 !important;">Ultimate Comfort.<br>Sculpted Style.</h1>
                <p class="lead text-light mb-4.5 fs-7 font-body opacity-90" style="max-width: 500px; line-height: 1.65; color: var(--color-gold-light) !important;">Engineered with 4-way stretch double-combed organic cotton. Experience high-waisted compression leggings that feel light, soft, and completely squat-proof.</p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('shop') }}" class="btn btn-gold btn-lg px-4.5 py-3 font-heading fw-bold fs-7 shadow-sm">Shop Leggings</a>
                    <a href="{{ route('shop', ['category_id' => 8]) }}" class="btn btn-outline-light rounded-pill px-4.5 py-3 font-heading fw-bold fs-7 hover-lift" style="border-color: #fff; color: #fff;">Active Collection</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Brand Trust Markers (Minimalist Row) -->
<section class="py-5 border-bottom" style="background-color: var(--color-gold-light); border-color: var(--color-border-light) !important;">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-md-4">
                <div class="p-3 border-end border-light-subtle h-100 d-flex flex-column align-items-center justify-content-center" style="border-color: rgba(194, 159, 76, 0.2) !important;">
                    <i class="bi bi-truck text-gold fs-2 mb-2"></i>
                    <h6 class="font-heading fw-bold uppercase tracking-wider fs-8 mb-1" style="color: var(--color-primary);">Free Indian Shipping</h6>
                    <p class="text-muted fs-8 font-body mb-0" style="max-width: 260px; color: var(--color-text-muted) !important;">Complimentary delivery on all orders above ₹999 across India.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-3 border-end border-light-subtle h-100 d-flex flex-column align-items-center justify-content-center" style="border-color: rgba(194, 159, 76, 0.2) !important;">
                    <i class="bi bi-shield-check text-gold fs-2 mb-2"></i>
                    <h6 class="font-heading fw-bold uppercase tracking-wider fs-8 mb-1" style="color: var(--color-primary);">Premium Quality Guaranteed</h6>
                    <p class="text-muted fs-8 font-body mb-0" style="max-width: 260px; color: var(--color-text-muted) !important;">100% squat-proof, organic combed fibers, and non-toxic skin-safe dyes.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-3 h-100 d-flex flex-column align-items-center justify-content-center">
                    <i class="bi bi-arrow-left-right text-gold fs-2 mb-2"></i>
                    <h6 class="font-heading fw-bold uppercase tracking-wider fs-8 mb-1" style="color: var(--color-primary);">Easy Return & Exchange</h6>
                    <p class="text-muted fs-8 font-body mb-0" style="max-width: 260px; color: var(--color-text-muted) !important;">Hassle-free 7-day returns and sizing exchange right from your account dashboard.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Curated Vibe Collections -->
<section class="py-5" style="background-color: var(--color-secondary);">
    <div class="container py-3">
        <div class="text-center mb-5 fade-in-up">
            <span class="text-gold font-heading fw-bold tracking-widest text-uppercase fs-8">Shop by Vibe</span>
            <h2 class="font-heading display-6 fw-bold mt-2 uppercase tracking-wide" style="color: var(--color-primary); font-weight: 800;">Curated Collections</h2>
            <div class="bg-gold mx-auto mt-2.5" style="width: 50px; height: 2px;"></div>
        </div>

        <div class="row g-4">
            @foreach($categories as $category)
                @if($category->is_active && $category->parent_id === null && $category->id != 13 && $category->id != 14 && $category->id != 15)
                    <div class="col-md-4 col-sm-6">
                        <div class="category-card shadow-sm hover-lift" style="border-radius: 16px;">
                            <img src="{{ $category->image ?? 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=600&q=80' }}" class="w-100 h-100 object-fit-cover" alt="{{ $category->name }}" loading="lazy">
                            <div class="category-card-overlay">
                                <h4 class="font-heading fw-bold text-white mb-2 uppercase">{{ $category->name }}</h4>
                                <p class="text-light-subtle fs-8 font-body mb-3 opacity-90 d-none d-md-block" style="color: var(--color-gold-light) !important;">{{ Str::limit($category->description, 60) }}</p>
                                <a href="{{ route('shop', ['category_id' => $category->id]) }}" class="btn btn-gold rounded-pill btn-sm px-4 py-2 font-heading fw-bold fs-8 uppercase letter-spacing-1" style="background-color: var(--color-gold) !important; border-color: var(--color-gold) !important; color: #fff !important;">Explore</a>
                            </div>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    </div>
</section>

<!-- Best Sellers Favorites Section -->
<section class="py-5 bg-white border-top border-bottom" style="border-color: var(--color-border-light) !important;" ng-controller="HomeController">
    <div class="container py-3">
        <div class="text-center mb-5">
            <span class="text-gold font-heading fw-bold tracking-widest text-uppercase fs-8">Best Sellers</span>
            <h2 class="font-heading display-6 fw-bold mt-2 uppercase tracking-wide" style="color: var(--color-primary); font-weight: 800;">Velora Favorites</h2>
            <div class="bg-gold mx-auto mt-2.5" style="width: 50px; height: 2px;"></div>
        </div>

        <div class="row g-4">
            @foreach($bestSellers as $product)
                <div class="col-lg-3 col-md-6 col-6">
                    <div class="product-card card hover-lift" style="border-radius: 16px; overflow: hidden;">
                        <div class="product-card-img-wrapper">
                            @if($product->offer_badge)
                                <span class="product-badge">{{ $product->offer_badge }}</span>
                            @else
                                <span class="product-badge" style="background-color: var(--color-gold) !important; color: #fff !important;">Best Seller</span>
                            @endif
                            <button class="wishlist-btn-absolute" ng-click="addToWishlist({{ $product->id }})" title="Add to Wishlist">
                                <i class="bi bi-heart" style="color: var(--color-primary);"></i>
                            </button>
                            
                            <a href="{{ route('product.detail', $product->slug) }}">
                                <!-- Dual image hover swap -->
                                <img src="{{ $product->thumbnail ?? 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=600&q=80' }}" class="primary-img" alt="{{ $product->name }}" loading="lazy">
                                <img src="https://images.unsplash.com/photo-1506152983158-b4a74a01c721?auto=format&fit=crop&w=600&q=80" class="secondary-img" alt="{{ $product->name }}" loading="lazy">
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
        </div>
    </div>
</section>

<!-- The Technical Detail Showcasing Leggings Comfort -->
<section class="py-5.5 border-bottom" style="background-color: var(--color-secondary); border-color: var(--color-border-light) !important;">
    <div class="container py-5 text-center">
        <span class="text-gold font-heading fw-bold tracking-widest text-uppercase fs-8">Designed to Flex</span>
        <h3 class="font-heading display-6 fw-bold uppercase mt-2 mb-4 tracking-wide" style="color: var(--color-primary); font-weight: 800;">Why Women Choose Velora</h3>
        <p class="lead text-muted mx-auto mb-5 font-body fs-7" style="max-width: 750px; line-height: 1.75; color: var(--color-text-muted) !important;">
            We engineered our signature fabric after months of research. Blending combed organic cotton threads with premium micro-spandex, Velora leggings provide structural waist compression, complete squat-proof thickness, and moisture-wicking comfort that feels incredibly soft all day.
        </p>
        <div class="row g-4 text-start mt-4 justify-content-center">
            <div class="col-lg-4 col-md-6">
                <div class="card d-flex flex-row gap-3 align-items-start p-4 bg-white border shadow-sm hover-lift" style="border-radius: 16px;">
                    <div class="bg-gold-light p-3 rounded-circle text-gold" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;"><i class="bi bi-droplet-half fs-4"></i></div>
                    <div>
                        <h6 class="font-heading fw-bold uppercase tracking-wider mb-1" style="color: var(--color-primary);">Moisture Wicking Tech</h6>
                        <p class="text-muted fs-8 font-body mb-0" style="color: var(--color-text-muted) !important;">Keeps you cool, dry, and fresh from fitness classes to daily runs.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="card d-flex flex-row gap-3 align-items-start p-4 bg-white border shadow-sm hover-lift" style="border-radius: 16px;">
                    <div class="bg-gold-light p-3 rounded-circle text-gold" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;"><i class="bi bi-arrows-expand fs-4"></i></div>
                    <div>
                        <h6 class="font-heading fw-bold uppercase tracking-wider mb-1" style="color: var(--color-primary);">4-Way Stretch Fiber</h6>
                        <p class="text-muted fs-8 font-body mb-0" style="color: var(--color-text-muted) !important;">Unrestricted movement with dynamic shape retention that never sags.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="card d-flex flex-row gap-3 align-items-start p-4 bg-white border shadow-sm hover-lift" style="border-radius: 16px;">
                    <div class="bg-gold-light p-3 rounded-circle text-gold" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;"><i class="bi bi-percent fs-4"></i></div>
                    <div>
                        <h6 class="font-heading fw-bold uppercase tracking-wider mb-1" style="color: var(--color-primary);">No-Roll High Waist</h6>
                        <p class="text-muted fs-8 font-body mb-0" style="color: var(--color-text-muted) !important;">Optimal abdominal compression that holds comfortably and stays put.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Luxury Testimonials Section -->
<section class="py-5 bg-white border-bottom" style="border-color: var(--color-border-light) !important;">
    <div class="container py-3">
        <div class="text-center mb-5">
            <span class="text-gold font-heading fw-bold tracking-widest text-uppercase fs-8">Testimonials</span>
            <h2 class="font-heading display-6 fw-bold mt-2 uppercase tracking-wide" style="color: var(--color-primary); font-weight: 800;">What They Say</h2>
            <div class="bg-gold mx-auto mt-2.5" style="width: 50px; height: 2px;"></div>
        </div>
        
        <div class="row g-4 justify-content-center">
            <div class="col-md-4">
                <div class="card p-4 h-100 text-center border-0 shadow-sm" style="background-color: var(--color-secondary); border-radius: 16px;">
                    <div class="text-gold mb-3">
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                    </div>
                    <p class="fs-8 text-dark font-body italic mb-4" style="line-height: 1.6; color: var(--color-text-dark) !important;">"Honestly the softest leggings I have ever owned. The high waistband doesn't roll down during yoga sessions and they are completely squat-proof!"</p>
                    <h6 class="font-heading uppercase fs-9 tracking-wider fw-bold text-gold mb-0">Rhea S. - Mumbai</h6>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4 h-100 text-center border-0 shadow-sm" style="background-color: var(--color-secondary); border-radius: 16px;">
                    <div class="text-gold mb-3">
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                    </div>
                    <p class="fs-8 text-dark font-body italic mb-4" style="line-height: 1.6; color: var(--color-text-dark) !important;">"Perfect fit! The cotton blend fabric feels incredibly premium and soft against the skin, yet holds everything in place beautifully. Highly recommend."</p>
                    <h6 class="font-heading uppercase fs-9 tracking-wider fw-bold text-gold mb-0">Anjali K. - Bangalore</h6>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4 h-100 text-center border-0 shadow-sm" style="background-color: var(--color-secondary); border-radius: 16px;">
                    <div class="text-gold mb-3">
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                    </div>
                    <p class="fs-8 text-dark font-body italic mb-4" style="line-height: 1.6; color: var(--color-text-dark) !important;">"I was skeptical about organic cotton leggings but Velora is a gamechanger. They stretch perfectly and wash very well without losing shape."</p>
                    <h6 class="font-heading uppercase fs-9 tracking-wider fw-bold text-gold mb-0">Meera P. - Delhi</h6>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Lifestyle Grid (Alo / Lululemon Vibe Mock Feed) -->
<section class="py-5" style="background-color: var(--color-secondary);">
    <div class="container py-3">
        <div class="text-center mb-5">
            <span class="text-gold font-heading fw-bold tracking-widest text-uppercase fs-8">Velora Club</span>
            <h2 class="font-heading display-6 fw-bold mt-2 uppercase tracking-wide" style="color: var(--color-primary); font-weight: 800;">Wear It Everywhere</h2>
            <div class="bg-gold mx-auto mt-2.5" style="width: 50px; height: 2px;"></div>
        </div>

        <div class="row g-3">
            <div class="col-md-3 col-6">
                <div class="position-relative overflow-hidden aspect-ratio-1-1 hover-lift" style="border-radius: 16px;">
                    <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=400&q=80" class="w-100 h-100 object-fit-cover" alt="Leggings Lifestyle 1" loading="lazy">
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="position-relative overflow-hidden aspect-ratio-1-1 hover-lift" style="border-radius: 16px;">
                    <img src="https://images.unsplash.com/photo-1506152983158-b4a74a01c721?auto=format&fit=crop&w=400&q=80" class="w-100 h-100 object-fit-cover" alt="Leggings Lifestyle 2" loading="lazy">
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="position-relative overflow-hidden aspect-ratio-1-1 hover-lift" style="border-radius: 16px;">
                    <img src="https://images.unsplash.com/photo-1518310383802-640c2de311b2?auto=format&fit=crop&w=400&q=80" class="w-100 h-100 object-fit-cover" alt="Leggings Lifestyle 3" loading="lazy">
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="position-relative overflow-hidden aspect-ratio-1-1 hover-lift" style="border-radius: 16px;">
                    <img src="https://images.unsplash.com/photo-1583454110551-21f2fa2afe61?auto=format&fit=crop&w=400&q=80" class="w-100 h-100 object-fit-cover" alt="Leggings Lifestyle 4" loading="lazy">
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
