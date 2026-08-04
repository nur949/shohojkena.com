<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
 public function up(): void
 {
 Schema::table('users', function (Blueprint $table) {
 $table->string('phone')->nullable();
 $table->text('address')->nullable();
 $table->string('city')->nullable();
 $table->string('postcode')->nullable();
 $table->string('country')->default('Bangladesh');
 $table->boolean('is_admin')->default(false);
 $table->boolean('status')->default(true);
 });
 }

 public function down(): void
 {
 Schema::table('users', function (Blueprint $table) {
 $table->dropColumn(['phone', 'address', 'city', 'postcode', 'country', 'is_admin', 'status']);
 });
 }
};
