<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
 public function up(): void
 {
 Schema::create('orders', function (Blueprint $table) {
 $table->id();
 $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
 $table->string('order_no')->unique();
 $table->decimal('subtotal', 12, 2);
 $table->decimal('discount', 12, 2)->default(0);
 $table->decimal('shipping_charge', 10, 2)->default(0);
 $table->decimal('total', 12, 2);
 $table->enum('status', ['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled'])->default('pending');
 $table->enum('payment_method', ['cod', 'bkash', 'nagad', 'bank_transfer'])->default('cod');
 $table->enum('payment_status', ['pending', 'paid', 'failed'])->default('pending');
 $table->json('shipping_address')->nullable();
 $table->json('billing_address')->nullable();
 $table->text('notes')->nullable();
 $table->foreignId('coupon_id')->nullable()->constrained()->nullOnDelete();
 $table->timestamps();
 });
 }

 public function down(): void
 {
 Schema::dropIfExists('orders');
 }
};
