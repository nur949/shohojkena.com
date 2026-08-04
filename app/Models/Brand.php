<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\LogsActivity;

class Brand extends Model
{
 use HasFactory, LogsActivity;

 protected $fillable = [
 'name', 'slug', 'logo', 'description', 'status',
 ];

  protected static function booted()
  {
  static::saved(function () {
  \Illuminate\Support\Facades\Cache::forget('global_active_brands_v2');
  \Illuminate\Support\Facades\Cache::forget('home_listings_cache_v2');
  });
  static::deleted(function () {
  \Illuminate\Support\Facades\Cache::forget('global_active_brands_v2');
  \Illuminate\Support\Facades\Cache::forget('home_listings_cache_v2');
  });
  }

 public function products()
 {
 return $this->hasMany(Product::class);
 }
}
