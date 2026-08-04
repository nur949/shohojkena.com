<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\LogsActivity;

class Coupon extends Model
{
 use HasFactory, LogsActivity;

 protected $fillable = [
 'code', 'type', 'value', 'min_order_amount', 'max_uses', 'used_count', 'expires_at', 'status',
 ];

 protected function casts(): array
 {
 return [
 'value' => 'decimal:2',
 'min_order_amount' => 'decimal:2',
 'expires_at' => 'datetime',
 'status' => 'boolean',
 ];
 }

 public function orders()
 {
 return $this->hasMany(Order::class);
 }

 public function isValid(): bool
 {
 if (!$this->status) return false;
 if ($this->expires_at && $this->expires_at->isPast()) return false;
 if ($this->max_uses && $this->used_count >= $this->max_uses) return false;
 return true;
 }

 public function getDiscountAmountAttribute(): float
 {
 return 0; // calculated dynamically at checkout
 }
}
