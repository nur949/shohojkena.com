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
 // 1. Create Permissions Table
 Schema::create('permissions', function (Blueprint $table) {
 $table->id();
 $table->string('name')->unique();
 $table->string('label');
 $table->string('module');
 $table->timestamps();
 });

 // 2. Create Role Permissions Pivot Table
 Schema::create('role_permissions', function (Blueprint $table) {
 $table->string('role');
 $table->unsignedBigInteger('permission_id');
 
 $table->foreign('permission_id')->references('id')->on('permissions')->onDelete('cascade');
 $table->primary(['role', 'permission_id']);
 });

 // 3. Seed Permissions
 $permissions = [
 ['name' => 'manage_products', 'label' => 'Manage Products', 'module' => 'Catalog'],
 ['name' => 'manage_categories', 'label' => 'Manage Categories', 'module' => 'Catalog'],
 ['name' => 'manage_brands', 'label' => 'Manage Brands', 'module' => 'Catalog'],
 ['name' => 'manage_orders', 'label' => 'Manage Orders', 'module' => 'Sales'],
 ['name' => 'manage_coupons', 'label' => 'Manage Coupons', 'module' => 'Sales'],
 ['name' => 'manage_banners', 'label' => 'Manage Banners', 'module' => 'Marketing'],
 ['name' => 'manage_reports', 'label' => 'Manage Reports', 'module' => 'Analytics'],
 ['name' => 'manage_settings', 'label' => 'Manage Settings', 'module' => 'System'],
 ['name' => 'manage_users', 'label' => 'Manage Users & Staff', 'module' => 'System'],
 ];

 foreach ($permissions as $permission) {
 DB::table('permissions')->insert(array_merge($permission, [
 'created_at' => now(),
 'updated_at' => now()
 ]));
 }

 // 4. Seed Default Role Permissions
 // Super Admin gets ALL permissions
 $allPermissions = DB::table('permissions')->get();
 foreach ($allPermissions as $perm) {
 DB::table('role_permissions')->insert([
 'role' => 'super_admin',
 'permission_id' => $perm->id
 ]);
 }

 // Admin gets all permissions except manage_settings
 $adminPermissions = DB::table('permissions')->where('name', '!=', 'manage_settings')->get();
 foreach ($adminPermissions as $perm) {
 DB::table('role_permissions')->insert([
 'role' => 'admin',
 'permission_id' => $perm->id
 ]);
 }

 // Manager gets Catalog and Sales permissions
 $managerPermissions = DB::table('permissions')
 ->whereIn('name', ['manage_products', 'manage_categories', 'manage_brands', 'manage_orders'])
 ->get();
 foreach ($managerPermissions as $perm) {
 DB::table('role_permissions')->insert([
 'role' => 'manager',
 'permission_id' => $perm->id
 ]);
 }
 }

 /**
 * Reverse the migrations.
 */
 public function down(): void
 {
 Schema::dropIfExists('role_permissions');
 Schema::dropIfExists('permissions');
 }
};
