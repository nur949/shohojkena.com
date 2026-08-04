<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WishlistTest extends TestCase
{
 use RefreshDatabase;

 protected Category $category;
 protected Brand $brand;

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
 }

 public function test_wishlist_page_can_be_rendered(): void
 {
 $user = User::factory()->create();
 $product = Product::create([
 'category_id' => $this->category->id,
 'brand_id' => $this->brand->id,
 'name' => 'Rose Face Serum',
 'slug' => 'rose-face-serum',
 'sku' => 'SERUM-001',
 'stock_quantity' => 10,
 'price' => 1200,
 'status' => true,
 ]);

 Wishlist::create([
 'user_id' => $user->id,
 'product_id' => $product->id,
 ]);

 $response = $this
 ->actingAs($user)
 ->get('/wishlist');

 $response->assertOk();
 $response->assertSee('Rose Face Serum');
 $response->assertSee('Tk 1,200');
 }

 public function test_empty_wishlist_shows_empty_state(): void
 {
 $user = User::factory()->create();

 $response = $this
 ->actingAs($user)
 ->get('/wishlist');

 $response->assertOk();
 $response->assertSee('Your wishlist is empty');
 }

 public function test_item_can_be_removed_from_wishlist(): void
 {
 $user = User::factory()->create();
 $product = Product::create([
 'category_id' => $this->category->id,
 'brand_id' => $this->brand->id,
 'name' => 'Rose Face Serum',
 'slug' => 'rose-face-serum',
 'sku' => 'SERUM-001',
 'stock_quantity' => 10,
 'price' => 1200,
 'status' => true,
 ]);

 $wishlist = Wishlist::create([
 'user_id' => $user->id,
 'product_id' => $product->id,
 ]);

 $response = $this
 ->actingAs($user)
 ->get("/wishlist/remove/{$wishlist->id}");

 $response->assertRedirect();
 $this->assertDatabaseMissing('wishlists', [
 'id' => $wishlist->id,
 ]);
 }
}
