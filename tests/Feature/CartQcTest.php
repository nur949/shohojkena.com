<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use App\Models\Cart;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartQcTest extends TestCase
{
 use RefreshDatabase;

 protected Product $product;

 protected function setUp(): void
 {
 parent::setUp();

 // Setup base categories and brands
 $category = Category::create([
 'name' => 'Skincare',
 'slug' => 'skincare',
 'status' => true,
 ]);

 $brand = Brand::create([
 'name' => 'Loreal',
 'slug' => 'loreal',
 'status' => true,
 ]);

 $this->product = Product::create([
 'category_id' => $category->id,
 'brand_id' => $brand->id,
 'name' => 'Facial Cleanser',
 'slug' => 'facial-cleanser',
 'sku' => 'CLEANSER-123',
 'price' => 1500,
 'discount_price' => 1200,
 'stock_quantity' => 10,
 'status' => true,
 ]);
 }

 public function test_guest_can_add_product_to_cart(): void
 {
 $response = $this->postJson(route('cart.add'), [
 'product_id' => $this->product->id,
 'quantity' => 2,
 ]);

 $response->assertStatus(200);
 $response->assertJson([
 'success' => true,
 'message' => 'Product added to cart!',
 'cart_count' => 2,
 ]);

 // Assert it is stored in the session
 $this->assertEquals([$this->product->id => 2], session('cart'));
 }

 public function test_guest_cannot_add_out_of_stock_product(): void
 {
 $outOfStockProduct = Product::create([
 'category_id' => $this->product->category_id,
 'brand_id' => $this->product->brand_id,
 'name' => 'Lipstick',
 'slug' => 'lipstick',
 'sku' => 'LIP-01',
 'price' => 800,
 'stock_quantity' => 0,
 'status' => true,
 ]);

 $response = $this->postJson(route('cart.add'), [
 'product_id' => $outOfStockProduct->id,
 'quantity' => 1,
 ]);

 $response->assertStatus(400);
 $response->assertJson([
 'success' => false,
 'message' => 'Product is out of stock.',
 ]);
 }

 public function test_guest_can_update_cart_quantity(): void
 {
 // Setup initial guest cart session
 session(['cart' => [$this->product->id => 2]]);

 $response = $this->postJson(route('cart.update', $this->product->id), [
 'quantity' => 5,
 ]);

 $response->assertStatus(200);
 $response->assertJson([
 'success' => true,
 'cart_count' => 5,
 ]);

 $this->assertEquals([$this->product->id => 5], session('cart'));
 }

 public function test_guest_can_remove_cart_item(): void
 {
 // Setup initial guest cart session
 session(['cart' => [$this->product->id => 3]]);

 $response = $this->getJson(route('cart.remove', $this->product->id));

 $response->assertStatus(200);
 $response->assertJson([
 'success' => true,
 'message' => 'Item removed from cart.',
 'cart_count' => 0,
 ]);

 $this->assertEmpty(session('cart'));
 }

 public function test_session_cart_merges_to_database_upon_login(): void
 {
 // Setup initial guest cart session
 session(['cart' => [$this->product->id => 3]]);

 $user = User::factory()->create([
 'password' => bcrypt('password'),
 ]);

 // Simulate login
 $response = $this->post('/login', [
 'email' => $user->email,
 'password' => 'password',
 ]);

 $response->assertRedirect();

 // Verify it was successfully merged to database carts table
 $this->assertDatabaseHas('carts', [
 'user_id' => $user->id,
 'product_id' => $this->product->id,
 'quantity' => 3,
 ]);

 // Verify it was cleared from the session
 $this->assertNull(session('cart'));
 }
}
