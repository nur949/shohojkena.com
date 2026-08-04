<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\SubCategory;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductFilteringTest extends TestCase
{
 use RefreshDatabase;

 protected function setUp(): void
 {
 parent::setUp();
 }

 public function test_category_filters_automatically_switches_brand_when_one_brand_exists(): void
 {
 $category = Category::create([
 'name' => 'Cosmetics',
 'slug' => 'cosmetics',
 'status' => true,
 ]);

 $brand = Brand::create([
 'name' => 'MAC',
 'slug' => 'mac',
 'status' => true,
 ]);

 // Create product matching the single relationship
 Product::create([
 'category_id' => $category->id,
 'brand_id' => $brand->id,
 'name' => 'MAC Lipstick',
 'slug' => 'mac-lipstick',
 'sku' => 'MAC-LIP-1',
 'price' => 2000,
 'stock_quantity' => 5,
 'status' => true,
 ]);

 // Request cosmetics category
 $response = $this->get(route('products.index', ['category' => 'cosmetics']));

 $response->assertStatus(200);
 // Assert that the page renders with the brand 'mac' checked in the HTML filter
 $response->assertSee('value="mac" class="rounded text-rose-500 focus:ring-rose-400" checked', false);
 }

 public function test_brand_filters_automatically_switches_category_when_one_category_exists(): void
 {
 $category = Category::create([
 'name' => 'Skincare',
 'slug' => 'skincare',
 'status' => true,
 ]);

 $brand = Brand::create([
 'name' => 'The Ordinary',
 'slug' => 'the-ordinary',
 'status' => true,
 ]);

 Product::create([
 'category_id' => $category->id,
 'brand_id' => $brand->id,
 'name' => 'Niacinamide Serum',
 'slug' => 'niacinamide-serum',
 'sku' => 'ORD-NIA-1',
 'price' => 1200,
 'stock_quantity' => 10,
 'status' => true,
 ]);

 // Request the-ordinary brand
 $response = $this->get(route('products.index', ['brand' => 'the-ordinary']));

 $response->assertStatus(200);
 // Assert that the page renders with the category 'skincare' selected
 $response->assertSee('name="category" value="skincare" class="text-rose-500 focus:ring-rose-400" checked', false);
 }

 public function test_clears_invalid_category_when_switching_to_non_matching_brand(): void
 {
 $category1 = Category::create(['name' => 'Skincare', 'slug' => 'skincare', 'status' => true]);
 $category2 = Category::create(['name' => 'Haircare', 'slug' => 'haircare', 'status' => true]);

 $brand = Brand::create(['name' => 'Olaplex', 'slug' => 'olaplex', 'status' => true]);

 // Olaplex only has products in Haircare, none in Skincare
 Product::create([
 'category_id' => $category2->id,
 'brand_id' => $brand->id,
 'name' => 'Olaplex No 3',
 'slug' => 'olaplex-no-3',
 'sku' => 'OLA-3',
 'price' => 3500,
 'stock_quantity' => 3,
 'status' => true,
 ]);

 // Query both, but category1 (skincare) is invalid for olaplex, should clear skincare category and fallback to haircare or no category
 $response = $this->get(route('products.index', [
 'category' => 'skincare',
 'brand' => 'olaplex'
 ]));

 $response->assertStatus(200);
 // Skincare should not be checked anymore
 $response->assertDontSee('name="category" value="skincare" class="text-rose-500 focus:ring-rose-400" checked', false);
 }

 public function test_clears_invalid_brand_when_switching_to_non_matching_category(): void
 {
 $category = Category::create(['name' => 'Skincare', 'slug' => 'skincare', 'status' => true]);
 $brand1 = Brand::create(['name' => 'MAC', 'slug' => 'mac', 'status' => true]);
 $brand2 = Brand::create(['name' => 'CeraVe', 'slug' => 'cerave', 'status' => true]);

 // CeraVe has products in Skincare, MAC does not
 Product::create([
 'category_id' => $category->id,
 'brand_id' => $brand2->id,
 'name' => 'Moisturizing Cream',
 'slug' => 'moisturizing-cream',
 'sku' => 'CER-MC-1',
 'price' => 1800,
 'stock_quantity' => 5,
 'status' => true,
 ]);

 // Query both, but brand 'mac' is invalid for skincare category, should clear mac brand filter
 $response = $this->get(route('products.index', [
 'category' => 'skincare',
 'brand' => 'mac'
 ]));

 $response->assertStatus(200);
 // MAC should not be checked anymore
 $response->assertDontSee('value="mac" class="rounded text-rose-500 focus:ring-rose-400" checked', false);
 }
}
