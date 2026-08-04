<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
 /**
 * Run the migrations.
 */
 public function up(): void
 {
 Schema::create('landing_pages', function (Blueprint $table) {
 $table->id();
 $table->unsignedBigInteger('product_id')->nullable();
 $table->string('title');
 $table->string('slug')->unique();
 $table->string('subtitle')->nullable();
 $table->text('description')->nullable();
 $table->string('video_url')->nullable();
 $table->string('banner')->nullable();
 $table->json('features')->nullable();
 $table->json('faqs')->nullable();
 $table->json('reviews')->nullable();
 $table->json('images')->nullable();
 $table->string('theme_color')->default('#e11d48'); // rose-600
 $table->string('fb_pixel_id')->nullable();
 $table->string('tiktok_pixel_id')->nullable();
 $table->boolean('status')->default(true);
 $table->decimal('shipping_inside_charge', 8, 2)->nullable();
 $table->decimal('shipping_outside_charge', 8, 2)->nullable();
 $table->boolean('show_countdown')->default(false);
 $table->timestamp('countdown_datetime')->nullable();
 $table->string('alert_text')->nullable();
 $table->decimal('custom_price', 10, 2)->nullable();
 $table->decimal('custom_discount_price', 10, 2)->nullable();
 $table->json('recent_purchases')->nullable();
 $table->string('meta_title')->nullable();
 $table->text('meta_description')->nullable();
 $table->timestamps();

 $table->foreign('product_id')->references('id')->on('products')->onDelete('set null');
 });

 // Seed permission for managing landing pages
 try {
 $permissionId = DB::table('permissions')->insertGetId([
 'name' => 'manage_landing_pages',
 'label' => 'Manage Landing Pages',
 'module' => 'Marketing',
 'created_at' => now(),
 'updated_at' => now()
 ]);

 // Assign permission to Super Admin
 DB::table('role_permissions')->insert([
 'role' => 'super_admin',
 'permission_id' => $permissionId
 ]);

 // Assign permission to Admin
 DB::table('role_permissions')->insert([
 'role' => 'admin',
 'permission_id' => $permissionId
 ]);

 // Assign permission to Manager
 DB::table('role_permissions')->insert([
 'role' => 'manager',
 'permission_id' => $permissionId
 ]);
 } catch (\Exception $e) {
 // In case permissions table isn't present or unique constraint fails
 Log::warning('Failed to seed manage_landing_pages permission: ' . $e->getMessage());
 }
 }

 /**
 * Reverse the migrations.
 */
 public function down(): void
 {
 try {
 $perm = DB::table('permissions')->where('name', 'manage_landing_pages')->first();
 if ($perm) {
 DB::table('role_permissions')->where('permission_id', $perm->id)->delete();
 DB::table('permissions')->where('id', $perm->id)->delete();
 }
 } catch (\Exception $e) {
 // Ignore down errors
 }

 Schema::dropIfExists('landing_pages');
 }
};
