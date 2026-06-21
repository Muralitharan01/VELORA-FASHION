<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'category_id', 'sub_category_id', 'child_category_id', 'name', 'slug', 'sku', 'brand',
        'short_description', 'description', 'mrp', 'selling_price',
        'discount_percentage', 'discount_amount', 'stock', 'weight',
        'barcode', 'hsn_code', 'gst_percentage', 'length', 'width', 'height',
        'thumbnail', 'video_url', 'images_360', 'is_active', 'is_featured', 'is_new_arrival',
        'is_trending', 'is_best_seller', 'is_offer_product', 'is_recommended',
        'is_cod_available', 'is_pre_order', 'offer_badge',
        'meta_title', 'meta_description', 'rating_average', 'rating_count', 'view_count',
    ];

    protected $casts = [
        'mrp' => 'decimal:2',
        'selling_price' => 'decimal:2',
        'discount_percentage' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'rating_average' => 'decimal:2',
        'gst_percentage' => 'decimal:2',
        'weight' => 'decimal:2',
        'length' => 'decimal:2',
        'width' => 'decimal:2',
        'height' => 'decimal:2',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'is_new_arrival' => 'boolean',
        'is_trending' => 'boolean',
        'is_best_seller' => 'boolean',
        'is_offer_product' => 'boolean',
        'is_recommended' => 'boolean',
        'is_cod_available' => 'boolean',
        'is_pre_order' => 'boolean',
        'images_360' => 'array',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function subCategory(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'sub_category_id');
    }

    public function childCategory(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'child_category_id');
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class)->where('is_active', true);
    }

    public function specifications(): HasMany
    {
        return $this->hasMany(ProductSpecification::class)->orderBy('sort_order');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class)->where('is_approved', true);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true)->active();
    }

    public function scopeNewArrivals($query)
    {
        return $query->where('is_new_arrival', true)->active();
    }

    public function scopeTrending($query)
    {
        return $query->where('is_trending', true)->active();
    }

    public function scopeBestSellers($query)
    {
        return $query->where('is_best_seller', true)->active();
    }

    public function scopeOfferProducts($query)
    {
        return $query->where('is_offer_product', true)->active();
    }

    public function scopeRecommended($query)
    {
        return $query->where('is_recommended', true)->active();
    }

    public function getThumbnailUrlAttribute(): ?string
    {
        return $this->thumbnail ? asset('storage/' . $this->thumbnail) : null;
    }

    public function getAvailableSizesAttribute(): array
    {
        return $this->variants()->whereNotNull('size')->pluck('size')->unique()->values()->toArray();
    }

    public function getAvailableColorsAttribute(): array
    {
        return $this->variants()->whereNotNull('color')
            ->select('color', 'color_hex')
            ->distinct()
            ->get()
            ->toArray();
    }
}