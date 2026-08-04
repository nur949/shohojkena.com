<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Order;
use App\Models\Product;
use App\Models\Brand;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FakeOrderTest extends TestCase
{
 use RefreshDatabase;

 protected User $admin;
 protected User $customer;
 protected Product $product;

 protected function setUp(): void
 {
 parent::setUp();

 $this->admin = User::factory()->create([
 'is_admin' => true,
 ]);

 $this->customer = User::factory()->create([
 'is_admin' => false,
 ]);

 $category = Category::create([
 'name' => 'Skincare',
 'slug' => 'skincare',
 'status' => true,
 ]);

 $brand = Brand::create([
 'name' => 'MAC',
 'slug' => 'mac',
 'status' => true,
 ]);

 $this->product = Product::create([
 'category_id' => $category->id,
 'brand_id' => $brand->id,
 'name' => 'Matte Foundation',
 'slug' => 'matte-foundation',
 'sku' => 'MAT-FND-01',
 'stock_quantity' => 20,
 'price' => 2500,
 'status' => true,
 ]);
 }

 public function test_non_admin_cannot_access_fake_generator_form()
 {
 $response = $this->actingAs($this->customer)->get(route('admin.orders.fakeGeneratorForm'));
 $response->assertStatus(403);
 }

 public function test_admin_can_access_fake_generator_form()
 {
 $response = $this->actingAs($this->admin)->get(route('admin.orders.fakeGeneratorForm'));
 $response->assertStatus(200);
 $response->assertSee('Simulate Sales Orders');
 }

 public function test_admin_can_generate_fake_orders()
 {
 $response = $this->actingAs($this->admin)->post(route('admin.orders.generateFake'), [
 'count' => 5,
 'status' => 'delivered',
 ]);

 $response->assertRedirect(route('admin.orders.index'));
 $response->assertSessionHasNoErrors();

 $this->assertEquals(5, Order::where('is_fake', true)->count());
 $this->assertEquals(5, Order::where('status', 'delivered')->count());
 }

 public function test_admin_can_clear_fake_orders()
 {
 // Pre-create 3 fake orders
 for ($i = 0; $i < 3; $i++) {
 Order::create([
 'order_no' => 'GLM-FAKE-' . $i,
 'subtotal' => 2500,
 'discount' => 0,
 'shipping_charge' => 60,
 'total' => 2560,
 'status' => 'pending',
 'payment_method' => 'cod',
 'payment_status' => 'pending',
 'shipping_address' => [],
 'is_fake' => true,
 ]);
 }

 // Pre-create 1 real order
 Order::create([
 'order_no' => 'GLM-REAL-999',
 'subtotal' => 2500,
 'discount' => 0,
 'shipping_charge' => 60,
 'total' => 2560,
 'status' => 'pending',
 'payment_method' => 'cod',
 'payment_status' => 'pending',
 'shipping_address' => [],
 'is_fake' => false,
 ]);

 $this->assertEquals(4, Order::count());

 $response = $this->actingAs($this->admin)->post(route('admin.orders.clearFake'));
 $response->assertRedirect(route('admin.orders.index'));

 $this->assertEquals(1, Order::count());
 $this->assertEquals(0, Order::where('is_fake', true)->count());
 }
}
