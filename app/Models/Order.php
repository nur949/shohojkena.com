<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\LogsActivity;

class Order extends Model
{
 use HasFactory, LogsActivity;

 protected $fillable = [
 'user_id', 'order_no',
 'subtotal', 'discount', 'shipping_charge', 'total',
 'status', 'payment_method', 'payment_status',
 'shipping_address', 'billing_address', 'notes', 'coupon_id',
 'is_fake', 'ip_address', 'device_token',
 'fraud_score', 'fraud_reasons',
 ];

 protected function casts(): array
 {
 return [
 'subtotal' => 'decimal:2',
 'discount' => 'decimal:2',
 'shipping_charge' => 'decimal:2',
 'total' => 'decimal:2',
 'shipping_address' => 'array',
 'billing_address' => 'array',
 'fraud_reasons' => 'array',
 ];
 }

 protected static function booted()
 {
 static::saving(function ($order) {
 $isNew = !$order->exists;
 $statusChanged = $order->isDirty('status');
 
 // Analyze fraud on new orders (except incomplete ones) or when transitioning from incomplete to pending
 if (($isNew && $order->status !== 'incomplete') || 
 ($statusChanged && $order->status === 'pending' && $order->getOriginal('status') === 'incomplete')) {
 
 if (empty($order->ip_address)) {
 $order->ip_address = request()->ip();
 }
 if (empty($order->device_token)) {
 $order->device_token = request()->cookie('device_token') ?? 'unknown';
 }
 
 $service = new \App\Services\FraudDetectionService();
 $assessment = $service->analyze($order);
 
 $order->fraud_score = $assessment['score'] ?? 0;
 $order->fraud_reasons = $assessment['reasons'] ?? [];
 
 if (!$order->isDirty('is_fake')) {
 $order->is_fake = $assessment['is_fake'] ?? false;
 }
 }
 });
 }

 public function user()
 {
 return $this->belongsTo(User::class);
 }

 public function orderItems()
 {
 return $this->hasMany(OrderItem::class);
 }

 public function payment()
 {
 return $this->hasOne(Payment::class);
 }

 public function coupon()
 {
 return $this->belongsTo(Coupon::class);
 }

 public static function generateOrderNo()
 {
     $prefix = 'GLM-' . date('Ymd') . '-';
     $count = Order::whereDate('created_at', now()->today())->count() + 1;
     do {
         $orderNo = $prefix . str_pad($count, 4, '0', STR_PAD_LEFT);
         $count++;
     } while (Order::where('order_no', $orderNo)->exists());

     return $orderNo;
 }
}
