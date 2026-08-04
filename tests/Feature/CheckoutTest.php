<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Cart;
use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
 use RefreshDatabase;

 protected Category $category;
 protected Brand $brand;
 protected Product $product;

 protected function setUp(): void
 {
 parent::setUp();

 $this->category = Category::create([
 'name' => 'Skincare',
 'slug' => 'skincare',
 'status' => true,
 ]);

 $this->brand = Brand::create([
 'name' => 'Loreal',
 'slug' => 'loreal',
 'status' => true,
 ]);

 $this->product = Product::create([
 'category_id' => $this->category->id,
 'brand_id' => $this->brand->id,
 'name' => 'Rose Face Serum',
 'slug' => 'rose-face-serum',
 'sku' => 'SERUM-001',
 'stock_quantity' => 10,
 'price' => 1200,
 'status' => true,
 ]);
 }

 public function test_user_can_checkout_with_simplified_shipping_form_outside_dhaka(): void
 {
 $user = User::factory()->create([
 'email' => 'testuser@example.com',
 'city' => 'Chittagong',
 'postcode' => '4000',
 ]);

 Cart::create([
 'user_id' => $user->id,
 'product_id' => $this->product->id,
 'quantity' => 1,
 ]);

 $response = $this
 ->actingAs($user)
 ->post('/checkout', [
 'name' => 'Jane Doe',
 'phone' => '01712345678',
 'address' => 'House 12, Road 4, GEC Circle',
 'shipping_area' => 'outside',
 'payment_method' => 'cod',
 'notes' => 'Leave at the front gate please',
 ]);

 $response->assertRedirect();
 
 $order = Order::latest()->first();
 $this->assertNotNull($order);
 $this->assertEquals($user->id, $order->user_id);
 $this->assertEquals(120.00, $order->shipping_charge);
 
 // Assert address has been split and mapped correctly
 $address = $order->shipping_address;
 $this->assertEquals('Jane', $address['first_name']);
 $this->assertEquals('Doe', $address['last_name']);
 $this->assertEquals('testuser@example.com', $address['email']);
 $this->assertEquals('01712345678', $address['phone']);
 $this->assertEquals('House 12, Road 4, GEC Circle', $address['address']);
 $this->assertEquals('Outside Dhaka', $address['city']);
 $this->assertEquals('4000', $address['postcode']);
 }

 public function test_guest_can_checkout_with_simplified_shipping_form_inside_dhaka(): void
 {
 // Add to guest session cart
 session(['cart' => [$this->product->id => 2]]);

 $response = $this->post('/checkout', [
 'name' => 'Guest User',
 'phone' => '01987654321',
 'address' => 'Flat 3B, Lakeview Apartments, Gulshan',
 'shipping_area' => 'inside',
 'payment_method' => 'cod',
 ]);

 $response->assertRedirect();

 $order = Order::latest()->first();
 $this->assertNotNull($order);
 $this->assertNull($order->user_id);
 $this->assertEquals(60.00, $order->shipping_charge);

 // Assert guest details mapped correctly
 $address = $order->shipping_address;
 $this->assertEquals('Guest', $address['first_name']);
 $this->assertEquals('User', $address['last_name']);
 $this->assertEquals('guest@shohojkena.com', $address['email']);
 $this->assertEquals('01987654321', $address['phone']);
 $this->assertEquals('Flat 3B, Lakeview Apartments, Gulshan', $address['address']);
 $this->assertEquals('Dhaka', $address['city']);
 $this->assertEquals('', $address['postcode']);
 }

 public function test_free_shipping_over_threshold(): void
 {
 // 3 products at 1200 = 3600 (threshold is 3000)
 session(['cart' => [$this->product->id => 3]]);

 $response = $this->post('/checkout', [
 'name' => 'Guest User',
 'phone' => '01987654321',
 'address' => 'Flat 3B, Lakeview Apartments, Gulshan',
 'shipping_area' => 'outside',
 'payment_method' => 'cod',
 ]);

 $response->assertRedirect();

 $order = Order::latest()->first();
 $this->assertNotNull($order);
 $this->assertEquals(0.00, $order->shipping_charge);
 }

 public function test_save_abandoned_lead_creates_incomplete_order(): void
 {
 session(['cart' => [$this->product->id => 1]]);

 $response = $this->postJson('/checkout/abandoned-lead', [
 'name' => 'John Abandoned',
 'phone' => '01511223344',
 'address' => 'Some address draft',
 'shipping_area' => 'inside',
 'payment_method' => 'cod',
 'notes' => 'Draft note',
 ]);

 $response->assertStatus(200);
 $response->assertJson([
 'success' => true
 ]);

 $orderId = $response->json('order_id');
 $this->assertNotNull($orderId);

 $order = Order::find($orderId);
 $this->assertNotNull($order);
 $this->assertEquals('incomplete', $order->status);
 $this->assertEquals('John Abandoned', $order->shipping_address['first_name'] . ' ' . $order->shipping_address['last_name']);
 $this->assertEquals('01511223344', $order->shipping_address['phone']);

 $this->assertEquals($orderId, session('incomplete_order_id'));
 }

 public function test_completed_checkout_promotes_incomplete_order(): void
 {
 session(['cart' => [$this->product->id => 1]]);

 // Create incomplete order first
 $incompleteOrder = Order::create([
 'order_no' => 'GLM-TEST-123',
 'subtotal' => 1200,
 'discount' => 0,
 'shipping_charge' => 60,
 'total' => 1260,
 'status' => 'incomplete',
 'payment_method' => 'cod',
 'payment_status' => 'pending',
 'shipping_address' => [],
 ]);

 session(['incomplete_order_id' => $incompleteOrder->id]);

 $response = $this->post('/checkout', [
 'name' => 'John Completed',
 'phone' => '01511223344',
 'address' => 'Final Address',
 'shipping_area' => 'inside',
 'payment_method' => 'cod',
 ]);

 $response->assertRedirect();

 $incompleteOrder->refresh();
 $this->assertEquals('pending', $incompleteOrder->status);
 $this->assertEquals('John Completed', $incompleteOrder->shipping_address['first_name'] . ' ' . $incompleteOrder->shipping_address['last_name']);
 $this->assertNull(session('incomplete_order_id'));
 }

  public function test_order_combo_direct_checkout_guest(): void
  {
      $p2 = Product::create([
          'category_id' => $this->category->id,
          'brand_id' => $this->brand->id,
          'name' => 'Rose Day Cream',
          'slug' => 'rose-day-cream',
          'sku' => 'CREAM-001',
          'stock_quantity' => 5,
          'price' => 800,
          'status' => true,
      ]);

      $response = $this->postJson('/buy-combo', [
          'product_ids' => [$this->product->id, $p2->id],
      ]);

      $response->assertStatus(200);
      $response->assertJson([
          'success' => true,
          'redirect' => route('checkout.index'),
      ]);

      $cart = session('cart', []);
      $this->assertEquals(1, $cart[$this->product->id]);
      $this->assertEquals(1, $cart[$p2->id]);
  }

  public function test_order_combo_direct_checkout_authenticated(): void
  {
      $user = User::factory()->create();

      $p2 = Product::create([
          'category_id' => $this->category->id,
          'brand_id' => $this->brand->id,
          'name' => 'Night Cream',
          'slug' => 'night-cream',
          'sku' => 'CREAM-002',
          'stock_quantity' => 5,
          'price' => 900,
          'status' => true,
      ]);

      $response = $this->actingAs($user)->get('/buy-combo?ids=' . $this->product->id . ',' . $p2->id);

      $response->assertRedirect(route('checkout.index'));

      $this->assertDatabaseHas('carts', [
          'user_id' => $user->id,
          'product_id' => $this->product->id,
          'quantity' => 1,
      ]);
      $this->assertDatabaseHas('carts', [
          'user_id' => $user->id,
          'product_id' => $p2->id,
          'quantity' => 1,
      ]);
  }
}
