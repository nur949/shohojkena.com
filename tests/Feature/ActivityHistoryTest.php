<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ActivityHistoryTest extends TestCase
{
 use RefreshDatabase;

 /**
 * Test that guest users cannot view activities.
 */
 public function test_guest_cannot_view_activities(): void
 {
 $response = $this->get(route('admin.activities.index'));
 $response->assertRedirect(route('login'));
 }

 /**
 * Test that customers cannot view activities.
 */
 public function test_customer_cannot_view_activities(): void
 {
 $user = User::factory()->create(['role' => 'customer', 'is_admin' => false]);

 $response = $this->actingAs($user)->get(route('admin.activities.index'));
 $response->assertStatus(403);
 }

 /**
 * Test that super admin can view activities.
 */
 public function test_super_admin_can_view_activities(): void
 {
 $admin = User::factory()->create(['role' => 'super_admin', 'is_admin' => true]);

 $response = $this->actingAs($admin)->get(route('admin.activities.index'));
 $response->assertStatus(200);
 $response->assertViewIs('admin.activities.index');
 }

 /**
 * Test that creating a product creates an activity log entry.
 */
 public function test_product_creation_creates_activity_log(): void
 {
 $admin = User::factory()->create(['role' => 'super_admin', 'is_admin' => true]);

 $this->actingAs($admin);

 $category = \App\Models\Category::create([
 'name' => 'Test Category',
 'slug' => 'test-category',
 'status' => true,
 ]);

 $product = Product::create([
 'name' => 'Test Product',
 'slug' => 'test-product',
 'sku' => 'TEST-SKU-123',
 'category_id' => $category->id,
 'price' => 100,
 'stock_quantity' => 10,
 'status' => true,
 ]);

 $this->assertDatabaseHas('activity_logs', [
 'action' => 'created',
 'subject_type' => Product::class,
 'subject_id' => $product->id,
 'user_id' => $admin->id,
 ]);
 }

 /**
 * Test that clearing activity logs works.
 */
 public function test_clearing_activity_logs(): void
 {
 $admin = User::factory()->create(['role' => 'super_admin', 'is_admin' => true]);

 // Clear automatic logs from user creation
 ActivityLog::truncate();

 ActivityLog::create([
 'user_id' => $admin->id,
 'action' => 'login',
 'description' => 'Test log',
 ]);

 $this->assertDatabaseCount('activity_logs', 1);

 $response = $this->actingAs($admin)->post(route('admin.activities.clear'), [
 'range' => 'all',
 ]);

 $response->assertRedirect(route('admin.activities.index'));
 $this->assertDatabaseCount('activity_logs', 0);
 }
}
