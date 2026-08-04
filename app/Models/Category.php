<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\LogsActivity;

class Category extends Model
{
 use HasFactory, LogsActivity;

 protected $fillable = [
 'name', 'slug', 'image', 'description', 'status',
 ];

 protected static function booted()
 {
  static::saved(function () {
  \Illuminate\Support\Facades\Cache::forget('sitemap_xml');
  \Illuminate\Support\Facades\Cache::forget('sitemap_xml_v2');
  \Illuminate\Support\Facades\Cache::forget('sitemap_xml_v3');
  \Illuminate\Support\Facades\Cache::forget('home_listings_cache_v1');
  \Illuminate\Support\Facades\Cache::forget('home_listings_cache_v2');
  \Illuminate\Support\Facades\Cache::forget('global_active_categories_v2');
  });
  static::deleted(function () {
  \Illuminate\Support\Facades\Cache::forget('sitemap_xml');
  \Illuminate\Support\Facades\Cache::forget('sitemap_xml_v2');
  \Illuminate\Support\Facades\Cache::forget('sitemap_xml_v3');
  \Illuminate\Support\Facades\Cache::forget('home_listings_cache_v1');
  \Illuminate\Support\Facades\Cache::forget('home_listings_cache_v2');
  \Illuminate\Support\Facades\Cache::forget('global_active_categories_v2');
  });
 }

 public function subCategories()
 {
 return $this->hasMany(SubCategory::class);
 }

 public function products()
 {
 return $this->hasMany(Product::class);
 }

 public function activeSubCategories()
 {
 return $this->subCategories()->where('status', true);
 }

    public function getImageUrlAttribute()
    {
        return imageUrl($this->image, 400, 400);
    }

    public function getThumbUrlAttribute()
    {
        return imageUrl($this->image, 150, 150);
    }
}
