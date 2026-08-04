<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\LogsActivity;

class Banner extends Model
{
 use HasFactory, LogsActivity;

 protected $fillable = [
 'title', 'image', 'link', 'position', 'sort_order', 'status',
 ];

 protected function casts(): array
 {
 return [
 'status' => 'boolean',
 ];
 }

 protected static function booted()
 {
 static::saved(function () {
 \Illuminate\Support\Facades\Cache::forget('home_listings_cache_v1');
 \Illuminate\Support\Facades\Cache::forget('sitemap_xml_v2');
 });

 static::deleted(function () {
 \Illuminate\Support\Facades\Cache::forget('home_listings_cache_v1');
 \Illuminate\Support\Facades\Cache::forget('sitemap_xml_v2');
 });
 }

 public function scopeHero($query)
 {
 return $query->where('position', 'hero')->where('status', true)->orderBy('sort_order');
 }

 public function scopePromo($query)
 {
 return $query->where('position', 'promo')->where('status', true)->orderBy('sort_order');
 }

 public function getImageUrlAttribute(): string
 {
 return imageUrl($this->image, 1200, 600);
 }
}
