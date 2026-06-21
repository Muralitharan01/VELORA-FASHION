@extends('layouts.app')

@section('title', "{$product->name} | Velora Premium Leggings")
@section('meta_description', $product->meta_description ?? $product->short_description)

@section('product_name', $product->name)

@section('content')
<section class="py-5 bg-secondary" ng-controller="ProductDetailController">
    <div class="container">
        
        <div class="row g-5">
            <!-- Product Images Gallery -->
            <div class="col-md-6">
                <!-- Large Image (with Zoom) -->
                <div class="zoom-container mb-3 border border-light-subtle shadow-sm bg-white">
                    <img id="mainProductImage" src="{{ $product->thumbnail ?? 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=800&q=80' }}" class="img-fluid w-100" alt="{{ $product->name }}">
                </div>
                
                <!-- Thumbnails List -->
                <div class="row g-2">
                    <div class="col-3">
                        <img src="{{ $product->thumbnail ?? 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=200&q=80' }}" class="img-thumbnail rounded-0 cursor-pointer border-secondary" onclick="document.getElementById('mainProductImage').src = this.src" alt="Thumbnail">
                    </div>
                    @foreach($product->images as $img)
                        @if(!$img->is_thumbnail)
                            <div class="col-3">
                                <img src="{{ $img->url ?? asset('storage/' . $img->path) }}" class="img-thumbnail rounded-0 cursor-pointer border-light-subtle" onclick="document.getElementById('mainProductImage').src = this.src" alt="Thumbnail">
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>

            <!-- Product Details Block -->
            <div class="col-md-6">
                <span class="text-gold uppercase tracking-widest font-heading fs-8 fw-bold">{{ $product->category->name }}</span>
                <h1 class="font-heading display-6 fw-bold mt-1 mb-2 tracking-wide uppercase">{{ $product->name }}</h1>
                
                <!-- Ratings summary -->
                <div class="d-flex align-items-center mb-3 gap-2">
                    <div class="d-flex align-items-center text-gold gap-1 fs-8">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="bi {{ $i <= round($product->rating_average) ? 'bi-star-fill' : 'bi-star' }}"></i>
                        @endfor
                    </div>
                    <span class="text-dark fw-bold font-heading fs-8">@{{ '{{ $product->rating_average }}' }} ({{ $product->rating_count }} reviews)</span>
                </div>

                <!-- Price Block -->
                <div class="d-flex align-items-center gap-3 mb-4 bg-white p-3 border border-light-subtle shadow-sm">
                    <h3 class="text-dark fw-bold font-heading mb-0">₹{{ number_format($product->selling_price, 0) }}</h3>
                    <span class="text-muted text-decoration-line-through fs-6 font-heading">MRP ₹{{ number_format($product->mrp, 0) }}</span>
                    <span class="badge bg-gold text-dark fs-8 font-heading uppercase px-2.5 py-1.5 fw-bold">{{ round($product->discount_percentage) }}% OFF</span>
                </div>

                <!-- Short description -->
                <p class="text-muted fs-7 mb-4 font-body" style="line-height: 1.6;">{{ $product->short_description }}</p>

                <!-- Variant Selectors -->
                <!-- Size -->
                <div class="mb-4">
                    <label class="form-label-premium">Select Size</label>
                    <div class="d-flex flex-wrap gap-2 size-selector">
                        @foreach($product->variants->pluck('size')->unique() as $size)
                            @if($size)
                                <input type="radio" name="size" id="size_{{ $size }}" value="{{ $size }}" ng-model="selectedSize">
                                <label for="size_{{ $size }}" class="fs-8">{{ $size }}</label>
                            @endif
                        @endforeach
                    </div>
                </div>

                <!-- Color -->
                @if($product->variants->pluck('color')->unique()->filter()->count() > 0)
                <div class="mb-4">
                    <label class="form-label-premium">Select Color</label>
                    <div class="d-flex flex-wrap gap-3 color-selector">
                        @foreach($product->variants->unique('color') as $var)
                            @if($var->color)
                                <input type="radio" name="color" id="color_{{ $var->color }}" value="{{ $var->color }}" ng-model="selectedColor">
                                <label for="color_{{ $var->color }}" style="background-color: {{ $var->color_hex ?? '#000' }};" title="{{ $var->color }}"></label>
                            @endif
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Quantity & Actions -->
                <div class="row g-3 align-items-center mb-5">
                    <div class="col-lg-3 col-md-4 col-4">
                        <label class="form-label-premium mb-1">Quantity</label>
                        <div class="input-group border border-light-subtle">
                            <button class="btn btn-outline-secondary border-0 py-2 bg-white" type="button" ng-click="quantity = quantity > 1 ? quantity - 1 : 1"><i class="bi bi-dash"></i></button>
                            <input type="text" class="form-control text-center font-heading border-0 bg-white" ng-model="quantity" readonly style="font-weight: 600;">
                            <button class="btn btn-outline-secondary border-0 py-2 bg-white" type="button" ng-click="quantity = quantity + 1"><i class="bi bi-plus"></i></button>
                        </div>
                    </div>
                    <div class="col-lg-9 col-md-8 col-8">
                        <label class="form-label d-none d-md-block fs-8 mb-1">&nbsp;</label>
                        <button class="btn btn-gold btn-lg w-100 rounded-pill py-2.5 font-heading fw-bold uppercase letter-spacing-1 shadow" ng-click="addToCart({{ $product->id }})">
                            <i class="bi bi-bag-plus me-2"></i>Add to Bag
                        </button>
                    </div>
                </div>

                <!-- Shipping / Trust -->
                <div class="card bg-white border border-light-subtle p-3.5 mb-4 shadow-sm" style="border-radius: 0;">
                    <div class="d-flex flex-column gap-2.5 fs-8 font-heading">
                        <div class="d-flex align-items-center gap-2"><i class="bi bi-truck text-gold"></i><span>FREE DELIVERY ON ORDERS ABOVE ₹999</span></div>
                        <div class="d-flex align-items-center gap-2"><i class="bi bi-arrow-repeat text-gold"></i><span>7 DAYS HASSLE-FREE RETURNS & SIZE EXCHANGE</span></div>
                        <div class="d-flex align-items-center gap-2"><i class="bi bi-shield-check text-gold"></i><span>SECURE PAYMENTS POWERED BY RAZORPAY</span></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Description, Specs, Reviews Tabs -->
        <div class="row mt-5 pt-4">
            <div class="col-12">
                <ul class="nav nav-tabs border-bottom border-light-subtle font-heading fw-bold mb-4 uppercase fs-8 tracking-wider" id="productTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active text-dark px-4 py-3 border-0 border-bottom border-2 border-transparent" id="desc-tab" data-bs-toggle="tab" data-bs-target="#desc-pane" type="button" role="tab">Description</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link text-dark px-4 py-3 border-0 border-bottom border-2 border-transparent" id="specs-tab" data-bs-toggle="tab" data-bs-target="#specs-pane" type="button" role="tab">Specifications</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link text-dark px-4 py-3 border-0 border-bottom border-2 border-transparent" id="reviews-tab" data-bs-toggle="tab" data-bs-target="#reviews-pane" type="button" role="tab">Reviews ({{ $product->rating_count }})</button>
                    </li>
                </ul>

                <div class="tab-content" id="productTabContent">
                    <!-- Description Panel -->
                    <div class="tab-pane fade show active py-3" id="desc-pane" role="tabpanel" tabindex="0">
                        <div class="font-body fs-7 text-muted" style="line-height: 1.8;">
                            {!! $product->description !!}
                        </div>
                    </div>
                    
                    <!-- Specs Panel -->
                    <div class="tab-pane fade py-3" id="specs-pane" role="tabpanel" tabindex="0">
                        <div class="table-responsive col-lg-8 border border-light-subtle" style="border-radius: 0;">
                            <table class="table table-premium table-bordered bg-white fs-8 mb-0">
                                <tbody>
                                    <tr>
                                        <td class="fw-bold font-heading bg-gold-light w-25 uppercase tracking-wider text-dark">Fabric</td>
                                        <td class="text-muted font-body">Organic Combed Cotton (95%), Spandex (5%)</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold font-heading bg-gold-light uppercase tracking-wider text-dark">Elasticity</td>
                                        <td class="text-muted font-body">4-Way Premium Stretch</td>
                                    </tr>
                                    @foreach($product->specifications as $spec)
                                        <tr>
                                            <td class="fw-bold font-heading bg-gold-light uppercase tracking-wider text-dark">{{ $spec->key }}</td>
                                            <td class="text-muted font-body">{{ $spec->value }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <!-- Reviews Panel -->
                    <div class="tab-pane fade py-3" id="reviews-pane" role="tabpanel" tabindex="0">
                        <div class="row g-4">
                            <!-- Show Reviews -->
                            <div class="col-md-7">
                                <h5 class="font-heading fw-bold mb-4 uppercase tracking-wider fs-7">Customer Reviews</h5>
                                
                                @if($product->rating_count == 0)
                                    <p class="text-muted fs-7">No reviews yet for this product. Be the first to share your comfort experience!</p>
                                @else
                                    <div class="d-flex flex-column gap-4">
                                        <!-- Real Reviews list (from database) -->
                                        @foreach($product->reviews()->where('is_approved', true)->latest()->get() as $review)
                                            <div class="border-bottom border-light-subtle pb-4">
                                                <div class="d-flex align-items-center justify-content-between mb-2">
                                                    <h6 class="font-heading fw-bold mb-0 text-dark">{{ $review->title ?? 'Verified Purchaser' }}</h6>
                                                    <span class="text-muted fs-8 font-heading">{{ $review->created_at->format('M d, Y') }}</span>
                                                </div>
                                                <div class="d-flex text-gold gap-1 fs-8 mb-2">
                                                    @for($i = 1; $i <= 5; $i++)
                                                        <i class="bi {{ $i <= $review->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                                                    @endfor
                                                </div>
                                                <p class="text-muted fs-7 mb-2 font-body" style="line-height: 1.6;">{{ $review->body }}</p>
                                                
                                                <div class="d-flex align-items-center gap-1.5">
                                                    <span class="text-secondary fs-8 font-heading">- {{ $review->user->name ?? 'Customer' }}</span>
                                                    @if($review->is_verified_purchase)
                                                        <span class="badge bg-gold text-dark fs-9 uppercase font-heading fw-bold"><i class="bi bi-patch-check-fill me-1"></i>Verified Purchase</span>
                                                    @endif
                                                </div>
                                                
                                                @if($review->admin_reply)
                                                    <div class="bg-gold-light p-3 mt-3 border-start border-gold fs-8 font-body text-dark" style="line-height: 1.6;">
                                                        <strong class="font-heading uppercase tracking-wider text-dark fs-9 d-block mb-1"><i class="bi bi-reply-fill me-1"></i>Velora Team Reply:</strong>
                                                        {{ $review->admin_reply }}
                                                    </div>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>

                            <!-- Write Review Form -->
                            <div class="col-md-5">
                                <div class="card border border-light-subtle bg-white p-4" style="border-radius: 0;">
                                    <h5 class="font-heading fw-bold mb-3 uppercase tracking-wider fs-7">Write a Review</h5>
                                    @auth
                                        <form ng-submit="submitReview({{ $product->id }})">
                                            <div class="mb-3">
                                                <label class="form-label-premium">Rating</label>
                                                <select class="form-select form-control-premium fs-8 py-2" ng-model="reviewData.rating" required style="font-weight: 600;">
                                                    <option value="5">5 Stars - Excellent</option>
                                                    <option value="4">4 Stars - Good</option>
                                                    <option value="3">3 Stars - Average</option>
                                                    <option value="2">2 Stars - Poor</option>
                                                    <option value="1">1 Star - Very Bad</option>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label-premium">Title</label>
                                                <input type="text" class="form-control form-control-premium fs-8" placeholder="Summarize your review" ng-model="reviewData.title" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label-premium">Your Review</label>
                                                <textarea class="form-control form-control-premium fs-8" rows="4" placeholder="Write review details..." ng-model="reviewData.body" required style="resize: none;"></textarea>
                                            </div>
                                            <button type="submit" class="btn btn-gold btn-sm w-100 py-2 fs-8 font-heading uppercase">Submit Review</button>
                                        </form>
                                    @else
                                        <p class="text-muted fs-8 mb-0 font-body">Please <a href="{{ route('login') }}" class="text-gold fw-bold text-decoration-none">login</a> to share your review.</p>
                                    @endauth
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Products Section -->
        @if($related->count() > 0)
        <div class="row mt-5 pt-5">
            <div class="col-12 text-center mb-5">
                <span class="text-gold font-heading fw-bold tracking-widest text-uppercase fs-8">Recommended</span>
                <h3 class="font-heading display-6 fw-bold mt-2 uppercase tracking-wide">Complete Your Look</h3>
                <div class="bg-gold mx-auto mt-2" style="width: 40px; height: 2px;"></div>
            </div>

            <div class="row g-4">
                @foreach($related as $p)
                    <div class="col-lg-3 col-md-6 col-6">
                        <div class="product-card card hover-lift border border-light-subtle">
                            <div class="product-card-img-wrapper">
                                <a href="{{ route('product.detail', $p->slug) }}">
                                    <img src="{{ $p->thumbnail ?? 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=600&q=80' }}" class="primary-img" alt="{{ $p->name }}">
                                    <img src="https://images.unsplash.com/photo-1506152983158-b4a74a01c721?auto=format&fit=crop&w=600&q=80" class="secondary-img" alt="{{ $p->name }}">
                                </a>
                            </div>
                            <div class="card-body px-3 py-3 d-flex flex-column bg-white">
                                <span class="text-gold fs-8 font-heading uppercase fw-bold tracking-wider">{{ $p->category->name }}</span>
                                <h6 class="font-heading fw-bold mt-1 mb-2 text-truncate">
                                    <a href="{{ route('product.detail', $p->slug) }}" class="text-dark text-decoration-none hover-gold">{{ $p->name }}</a>
                                </h6>
                                <div class="d-flex align-items-center gap-2 mt-auto">
                                    <span class="text-dark fw-bold font-heading">₹{{ number_format($p->selling_price, 0) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        @endif

    </div>
</section>
@endsection
