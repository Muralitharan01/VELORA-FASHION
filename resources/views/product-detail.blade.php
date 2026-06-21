@extends('layouts.app')

@section('title', "{$product->name} | Velora")
@section('meta_description', $product->meta_description ?? $product->short_description)

@section('product_name', $product->name)

@section('content')
<section class="py-5" ng-controller="ProductDetailController">
    <div class="container">
        
        <div class="row g-5">
            <!-- Product Images Gallery -->
            <div class="col-md-6">
                <!-- Large Image (with Zoom) -->
                <div class="zoom-container mb-3 shadow-sm rounded-3">
                    <img id="mainProductImage" src="{{ $product->thumbnail ?? 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=800&q=80' }}" class="img-fluid w-100" alt="{{ $product->name }}">
                </div>
                
                <!-- Thumbnails List -->
                <div class="row g-2">
                    <div class="col-3">
                        <img src="{{ $product->thumbnail ?? 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=200&q=80' }}" class="img-thumbnail rounded cursor-pointer border-secondary" onclick="document.getElementById('mainProductImage').src = this.src" alt="Thumbnail">
                    </div>
                    @foreach($product->images as $img)
                        @if(!$img->is_thumbnail)
                            <div class="col-3">
                                <img src="{{ $img->url ?? asset('storage/' . $img->path) }}" class="img-thumbnail rounded cursor-pointer" onclick="document.getElementById('mainProductImage').src = this.src" alt="Thumbnail">
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>

            <!-- Product Details Block -->
            <div class="col-md-6">
                <span class="text-gold uppercase tracking-wider font-heading fs-7 fw-bold">{{ $product->category->name }}</span>
                <h1 class="font-heading display-6 fw-bold mt-1 mb-2">{{ $product->name }}</h1>
                
                <!-- Ratings summary -->
                <div class="d-flex align-items-center mb-3 gap-2">
                    <div class="d-flex align-items-center text-gold gap-1">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="bi {{ $i <= round($product->rating_average) ? 'bi-star-fill' : 'bi-star' }}"></i>
                        @endfor
                    </div>
                    <span class="text-dark fw-medium font-heading fs-7">{{ $product->rating_average }} ({{ $product->rating_count }} reviews)</span>
                </div>

                <!-- Price Block -->
                <div class="d-flex align-items-center gap-3 mb-4 bg-light p-3 rounded-3 border">
                    <h2 class="text-dark fw-bold font-heading mb-0">₹{{ number_format($product->selling_price, 2) }}</h2>
                    <span class="text-muted text-decoration-line-through fs-5 font-heading">MRP ₹{{ number_format($product->mrp, 2) }}</span>
                    <span class="badge bg-gold text-dark fs-7 font-heading uppercase px-2.5 py-1.5">{{ round($product->discount_percentage) }}% OFF</span>
                </div>

                <!-- Short description -->
                <p class="text-muted fs-6 mb-4">{{ $product->short_description }}</p>

                <!-- Variant Selectors -->
                <div class="mb-4">
                    <label class="form-label fs-7 fw-semibold font-heading uppercase text-muted">Select Size</label>
                    <div class="d-flex flex-wrap gap-2 size-selector">
                        @foreach($product->variants->pluck('size')->unique() as $size)
                            @if($size)
                                <input type="radio" name="size" id="size_{{ $size }}" value="{{ $size }}" ng-model="selectedSize">
                                <label for="size_{{ $size }}">{{ $size }}</label>
                            @endif
                        @endforeach
                    </div>
                </div>

                @if($product->variants->pluck('color')->unique()->filter()->count() > 0)
                <div class="mb-4">
                    <label class="form-label fs-7 fw-semibold font-heading uppercase text-muted">Select Color</label>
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
                        <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted mb-1">Quantity</label>
                        <div class="input-group">
                            <button class="btn btn-outline-secondary py-2" type="button" ng-click="quantity = quantity > 1 ? quantity - 1 : 1"><i class="bi bi-dash"></i></button>
                            <input type="text" class="form-control text-center font-heading" ng-model="quantity" readonly>
                            <button class="btn btn-outline-secondary py-2" type="button" ng-click="quantity = quantity + 1"><i class="bi bi-plus"></i></button>
                        </div>
                    </div>
                    <div class="col-lg-9 col-md-8 col-8">
                        <label class="form-label d-none d-md-block fs-8 mb-1">&nbsp;</label>
                        <button class="btn btn-gold btn-lg w-100 rounded-pill py-3 font-heading fw-bold uppercase letter-spacing-1 shadow" ng-click="addToCart({{ $product->id }})">
                            <i class="bi bi-bag-plus me-2"></i>Add to Bag
                        </button>
                    </div>
                </div>

                <!-- Shipping / Trust -->
                <div class="card bg-light border-0 p-3 rounded-3 mb-4">
                    <div class="d-flex flex-column gap-2 fs-7">
                        <div class="d-flex align-items-center gap-2"><i class="bi bi-truck text-gold"></i><span>Free Delivery above ₹999</span></div>
                        <div class="d-flex align-items-center gap-2"><i class="bi bi-arrow-repeat text-gold"></i><span>7 Days Hassle-Free Returns</span></div>
                        <div class="d-flex align-items-center gap-2"><i class="bi bi-shield-check text-gold"></i><span>Secure transaction via encrypted gateway</span></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Description, Specs, Reviews Tabs -->
        <div class="row mt-5 pt-4">
            <div class="col-12">
                <ul class="nav nav-tabs border-bottom font-heading fw-semibold mb-4" id="productTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active text-dark px-4 py-3" id="desc-tab" data-bs-toggle="tab" data-bs-target="#desc-pane" type="button" role="tab">Description</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link text-dark px-4 py-3" id="specs-tab" data-bs-toggle="tab" data-bs-target="#specs-pane" type="button" role="tab">Specifications</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link text-dark px-4 py-3" id="reviews-tab" data-bs-toggle="tab" data-bs-target="#reviews-pane" type="button" role="tab">Reviews ({{ $product->rating_count }})</button>
                    </li>
                </ul>

                <div class="tab-content" id="productTabContent">
                    <!-- Description Panel -->
                    <div class="tab-pane fade show active py-3" id="desc-pane" role="tabpanel" tabindex="0">
                        <div class="font-body fs-6 text-muted" style="line-height: 1.8;">
                            {!! $product->description !!}
                        </div>
                    </div>
                    
                    <!-- Specs Panel -->
                    <div class="tab-pane fade py-3" id="specs-pane" role="tabpanel" tabindex="0">
                        <div class="table-responsive col-lg-8">
                            <table class="table table-bordered bg-white fs-7">
                                <tbody>
                                    <tr>
                                        <td class="fw-semibold font-heading bg-light w-25">Fabric</td>
                                        <td class="text-muted">Organic Combed Cotton (95%), Spandex (5%)</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-semibold font-heading bg-light">Elasticity</td>
                                        <td class="text-muted">4-Way Premium Stretch</td>
                                    </tr>
                                    @foreach($product->specifications as $spec)
                                        <tr>
                                            <td class="fw-semibold font-heading bg-light">{{ $spec->name }}</td>
                                            <td class="text-muted">{{ $spec->value }}</td>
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
                                <h5 class="font-heading fw-bold mb-4">Customer Reviews</h5>
                                
                                @if($product->rating_count == 0)
                                    <p class="text-muted">No reviews yet for this product. Be the first to review!</p>
                                @else
                                    <div class="d-flex flex-column gap-4">
                                        <!-- Real Reviews list (from database) -->
                                        @foreach($product->reviews()->where('is_approved', true)->latest()->get() as $review)
                                            <div class="border-bottom pb-4">
                                                <div class="d-flex align-items-center justify-content-between mb-2">
                                                    <h6 class="font-heading fw-bold mb-0">{{ $review->title ?? 'Verified Purchaser' }}</h6>
                                                    <span class="text-muted fs-8">{{ $review->created_at->format('M d, Y') }}</span>
                                                </div>
                                                <div class="d-flex text-gold gap-1 fs-8 mb-2">
                                                    @for($i = 1; $i <= 5; $i++)
                                                        <i class="bi {{ $i <= $review->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                                                    @endfor
                                                </div>
                                                <p class="text-muted fs-7 mb-1">{{ $review->body }}</p>
                                                <small class="text-secondary">- {{ $review->user->name ?? 'Customer' }}</small>
                                                
                                                @if($review->admin_reply)
                                                    <div class="bg-light p-3 rounded mt-2 border-start border-gold fs-7">
                                                        <span class="fw-bold font-heading text-dark">Velora Team Reply:</span>
                                                        <p class="text-muted mb-0 mt-1">{{ $review->admin_reply }}</p>
                                                    </div>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>

                            <!-- Write Review Form -->
                            <div class="col-md-5">
                                <div class="card border-0 bg-light p-4 rounded-3">
                                    <h5 class="font-heading fw-bold mb-3">Write a Review</h5>
                                    @auth
                                        <form ng-submit="submitReview({{ $product->id }})">
                                            <div class="mb-3">
                                                <label class="form-label fs-7 fw-semibold font-heading uppercase">Rating</label>
                                                <select class="form-select font-heading fs-7" ng-model="reviewData.rating" required>
                                                    <option value="5">5 Stars - Excellent</option>
                                                    <option value="4">4 Stars - Good</option>
                                                    <option value="3">3 Stars - Average</option>
                                                    <option value="2">2 Stars - Poor</option>
                                                    <option value="1">1 Star - Very Bad</option>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fs-7 fw-semibold font-heading uppercase">Title</label>
                                                <input type="text" class="form-control font-heading fs-7" placeholder="Summarize your review" ng-model="reviewData.title" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fs-7 fw-semibold font-heading uppercase">Your Review</label>
                                                <textarea class="form-control font-heading fs-7" rows="4" placeholder="Write review details..." ng-model="reviewData.body" required></textarea>
                                            </div>
                                            <button type="submit" class="btn btn-dark rounded-pill px-4 py-2 font-heading fs-7 uppercase">Submit Review</button>
                                        </form>
                                    @else
                                        <p class="text-muted fs-7 mb-0">Please <a href="{{ route('login') }}" class="text-gold fw-bold text-decoration-none">login</a> to write a product review.</p>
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
                <span class="text-gold font-heading fw-bold tracking-widest text-uppercase">Recommended</span>
                <h3 class="font-heading display-6 fw-bold mt-2 uppercase">Complete Your Look</h3>
                <div class="bg-gold mx-auto mt-2" style="width: 60px; height: 3px;"></div>
            </div>

            <div class="row g-4">
                @foreach($related as $p)
                    <div class="col-lg-3 col-md-6 col-6">
                        <div class="product-card card shadow-sm">
                            <div class="product-card-img-wrapper">
                                <a href="{{ route('product.detail', $p->slug) }}">
                                    <img src="{{ $p->thumbnail ?? 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=600&q=80' }}" alt="{{ $p->name }}">
                                </a>
                            </div>
                            <div class="card-body px-3 py-3 d-flex flex-column">
                                <span class="text-muted fs-8 font-heading uppercase">{{ $p->category->name }}</span>
                                <h6 class="font-heading fw-bold mt-1 text-truncate">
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
