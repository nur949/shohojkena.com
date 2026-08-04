<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\LogsActivity;

class LandingPage extends Model
{
 use HasFactory, LogsActivity;

 protected $fillable = [
 'product_id',
 'title',
 'slug',
 'subtitle',
 'description',
 'video_url',
 'banner',
 'features',
 'faqs',
 'reviews',
 'images',
 'theme_color',
 'fb_pixel_id',
 'tiktok_pixel_id',
 'status',
 'shipping_inside_charge',
 'shipping_outside_charge',
 'show_countdown',
 'countdown_datetime',
 'alert_text',
 'custom_price',
 'custom_discount_price',
 'recent_purchases',
 'meta_title',
 'meta_description',
 ];

 protected function casts(): array
 {
 return [
 'features' => 'array',
 'faqs' => 'array',
 'reviews' => 'array',
 'images' => 'array',
 'recent_purchases' => 'array',
 'status' => 'boolean',
 'show_countdown' => 'boolean',
 'countdown_datetime' => 'datetime',
 'shipping_inside_charge' => 'decimal:2',
 'shipping_outside_charge' => 'decimal:2',
 'custom_price' => 'decimal:2',
 'custom_discount_price' => 'decimal:2',
 ];
 }

 protected static function booted()
 {
  static::saved(function () {
  \Illuminate\Support\Facades\Cache::forget('sitemap_xml');
  \Illuminate\Support\Facades\Cache::forget('sitemap_xml_v2');
  \Illuminate\Support\Facades\Cache::forget('sitemap_xml_v3');
  });
  static::deleted(function () {
  \Illuminate\Support\Facades\Cache::forget('sitemap_xml');
  \Illuminate\Support\Facades\Cache::forget('sitemap_xml_v2');
  \Illuminate\Support\Facades\Cache::forget('sitemap_xml_v3');
  });
 }

 /**
 * Get the associated product.
 */
 public function product()
 {
 return $this->belongsTo(Product::class);
 }

 /**
 * Get the landing page display price.
 * Uses custom override price if set, otherwise falls back to product price.
 */
 public function getDisplayPriceAttribute()
 {
 if ($this->custom_discount_price) {
 return $this->custom_discount_price;
 }
 if ($this->custom_price) {
 return $this->custom_price;
 }
 
 return $this->product ? $this->product->display_price : 0;
 }

 /**
 * Get the original price before discount.
 */
 public function getOriginalPriceAttribute()
 {
 if ($this->custom_price) {
 return $this->custom_price;
 }
 
 return $this->product ? $this->product->price : 0;
 }

 /**
 * Get the discount percentage.
 */
 public function getDiscountPercentageAttribute()
 {
 $original = $this->original_price;
 $display = $this->display_price;
 
 if ($original > 0 && $display < $original) {
 return round((($original - $display) / $original) * 100);
 }
 
 return 0;
 }
}
