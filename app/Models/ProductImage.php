<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductImage extends Model
{
 use HasFactory;

 protected $fillable = [
 'product_id', 'image_path', 'is_primary',
 ];

 protected function casts(): array
 {
 return [
 'is_primary' => 'boolean',
 ];
 }

    public function getUrlAttribute()
    {
        return imageUrl($this->image_path, 800, 800);
    }

    public function getCardUrlAttribute()
    {
        return imageUrl($this->image_path, 400, 400);
    }

    public function getThumbUrlAttribute()
    {
        return imageUrl($this->image_path, 150, 150);
    }

 public function product()
 {
 return $this->belongsTo(Product::class);
 }
}
