<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\LogsActivity;

class Product extends Model
{
 use HasFactory, LogsActivity;

 protected $fillable = [
 'name', 'slug', 'sku', 'product_code',
 'brand_id', 'category_id', 'sub_category_id',
 'price', 'discount_price', 'stock_quantity',
 'short_description', 'full_description', 'ingredients', 'usage_instructions',
 'video_url',
 'is_featured', 'is_new_arrival', 'is_best_selling',
 'status', 'seo_title', 'meta_description',
 ];

 protected function casts(): array
 {
 return [
 'price' => 'decimal:2',
 'discount_price' => 'decimal:2',
 'is_featured' => 'boolean',
 'is_new_arrival' => 'boolean',
 'is_best_selling' => 'boolean',
 'status' => 'boolean',
 ];
 }

    protected static function booted()
    {
        static::saved(function ($product) {
            \Illuminate\Support\Facades\Cache::forget('sitemap_xml');
            \Illuminate\Support\Facades\Cache::forget('sitemap_xml_v2');
            \Illuminate\Support\Facades\Cache::forget('sitemap_xml_v3');
            \Illuminate\Support\Facades\Cache::forget('sitemap_xml_v4');
            \Illuminate\Support\Facades\Cache::forget('home_listings_cache_v1');

            if ($product->status && $product->slug) {
                try {
                    app(\App\Services\SearchIndexingService::class)->submitSingleUrl(route('product.show', $product->slug));
                } catch (\Throwable $e) {}
            }
        });
        static::deleted(function () {
            \Illuminate\Support\Facades\Cache::forget('sitemap_xml');
            \Illuminate\Support\Facades\Cache::forget('sitemap_xml_v2');
            \Illuminate\Support\Facades\Cache::forget('sitemap_xml_v3');
            \Illuminate\Support\Facades\Cache::forget('sitemap_xml_v4');
            \Illuminate\Support\Facades\Cache::forget('home_listings_cache_v1');
        });
    }

 public function brand()
 {
 return $this->belongsTo(Brand::class);
 }

 public function category()
 {
 return $this->belongsTo(Category::class);
 }

 public function subCategory()
 {
 return $this->belongsTo(SubCategory::class);
 }

 public function landingPages()
 {
     return $this->hasMany(LandingPage::class);
 }

 public function activeLandingPage()
 {
     return $this->hasOne(LandingPage::class)->where('status', true);
 }

 public function images()
 {
 return $this->hasMany(ProductImage::class);
 }

 public function primaryImage()
 {
 return $this->hasOne(ProductImage::class)->where('is_primary', true);
 }

 public function reviews()
 {
 return $this->hasMany(Review::class);
 }

 public function orderItems()
 {
 return $this->hasMany(OrderItem::class);
 }

 public function getDisplayPriceAttribute()
 {
 return $this->discount_price ? $this->discount_price : $this->price;
 }

    public function getRawImagePath(): ?string
    {
        if ($this->relationLoaded('primaryImage') && $this->primaryImage) {
            return $this->primaryImage->image_path;
        }
        if ($this->relationLoaded('images') && $this->images->isNotEmpty()) {
            $primary = $this->images->firstWhere('is_primary', true) ?? $this->images->first();
            if ($primary) return $primary->image_path;
        }
        if ($this->primaryImage) {
            return $this->primaryImage->image_path;
        }
        return $this->images()->first()?->image_path;
    }

    public function getPrimaryImageUrlAttribute()
    {
        $path = $this->getRawImagePath();
        return imageUrl($path, 800, 800);
    }

    public function getCardImageUrlAttribute()
    {
        $path = $this->getRawImagePath();
        return imageUrl($path, 400, 400);
    }

    public function getThumbImageUrlAttribute()
    {
        $path = $this->getRawImagePath();
        return imageUrl($path, 150, 150);
    }

    public function getPrimarySrcsetAttribute()
    {
        $path = $this->getRawImagePath();
        return imageSrcset($path, [150, 300, 400, 600, 800]);
    }


 public function getDiscountPercentageAttribute()
 {
 if ($this->discount_price && $this->price > 0) {
 return round((($this->price - $this->discount_price) / $this->price) * 100);
 }
 return 0;
 }

    public function getAverageRatingAttribute()
    {
        if ($this->relationLoaded('reviews')) {
            return $this->reviews->avg('rating') ?? 0;
        }
        return $this->reviews()->avg('rating') ?? 0;
    }

 public function scopeActive($query)
 {
 return $query->where('status', true);
 }

 public function scopeFeatured($query)
 {
 return $query->where('is_featured', true);
 }

 public function scopeNewArrivals($query)
 {
 return $query->where('is_new_arrival', true);
 }

 public function scopeBestSelling($query)
 {
 return $query->where('is_best_selling', true);
 }

 public function scopeInStock($query)
 {
 return $query->where('stock_quantity', '>', 0);
 }
}
