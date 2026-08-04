<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use App\Services\OrderLimitService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DailyOrderLimitTest extends TestCase
{
 use RefreshDatabase;

 protected Category $category;
 protected Brand $brand;
 protected Product $product;

 protected function setUp(): void
 {
 parent::setUp();

 $this->disableCookieEncryption();

 // Enable order limit setting in DB
 Setting::updateOrCreate(
 ['key' => 'enable_order_limit'],
 ['value' => '1']
 );

 $this->category = Category::create([
 'name' => 'Cosmetics',
 'slug' => 'cosmetics',
 'status' => true,
 ]);

 $this->brand = Brand::create([
 'name' => 'Nivea',
 'slug' => 'nivea',
 'status' => true,
 ]);

 $this->product = Product::create([
 'category_id' => $this->category->id,
 'brand_id' => $this->brand->id,
 'name' => 'Lip Balm',
 'slug' => 'lip-balm',
 'sku' => 'LIP-001',
 'stock_quantity' => 20,
 'price' => 250,
 'status' => true,
 ]);
 }

 public function test_normalize_phone_number_formats(): void
 {
 $this->assertEquals('01712345678', OrderLimitService::normalizePhone('01712345678'));
 $this->assertEquals('01712345678', OrderLimitService::normalizePhone('+8801712345678'));
 $this->assertEquals('01712345678', OrderLimitService::normalizePhone('8801712345678'));
 $this->assertEquals('01712345678', OrderLimitService::normalizePhone('017-1234-5678'));
 $this->assertEquals('01712345678', OrderLimitService::normalizePhone('+880 1712 345678'));
 }

 public function test_same_ip_blocks_second_order_same_day(): void
 {
 session(['cart' => [$this->product->id => 1]]);

 // First order from IP 192.168.1.50
 $response1 = $this->withServerVariables(['REMOTE_ADDR' => '192.168.1.50'])
 ->post('/checkout', [
 'name' => 'Customer One',
 'phone' => '01711111111',
 'address' => 'Test Address 1',
 'shipping_area' => 'inside',
 'payment_method' => 'cod',
 ]);

 $response1->assertRedirect();
 $this->assertEquals(1, Order::where('status', '!=', 'incomplete')->count());

 // Second order from SAME IP (192.168.1.50) with DIFFERENT phone number and device
 session(['cart' => [$this->product->id => 1]]);
 $response2 = $this->withServerVariables(['REMOTE_ADDR' => '192.168.1.50'])
 ->post('/checkout', [
 'name' => 'Customer Two',
 'phone' => '01722222222',
 'address' => 'Test Address 2',
 'shipping_area' => 'inside',
 'payment_method' => 'cod',
 ]);

 $response2->assertSessionHas('error');
 $this->assertEquals(1, Order::where('status', '!=', 'incomplete')->count());
 }

 public function test_same_device_blocks_second_order_same_day(): void
 {
 $this->withoutMiddleware(\Illuminate\Cookie\Middleware\EncryptCookies::class);
 session(['cart' => [$this->product->id => 1]]);

 // First order with device token
 $response1 = $this->withServerVariables(['REMOTE_ADDR' => '10.0.0.1'])
 ->withCookie('device_token', 'token_abc_123')
 ->post('/checkout', [
 'name' => 'Customer One',
 'phone' => '01811111111',
 'address' => 'Test Address 1',
 'shipping_area' => 'inside',
 'payment_method' => 'cod',
 ]);

 $response1->assertRedirect();
 
 $order = Order::where('status', '!=', 'incomplete')->first();
 $this->assertEquals('token_abc_123', $order->device_token);

 // Second order with SAME device token, but DIFFERENT IP (10.0.0.2) and DIFFERENT phone
 session(['cart' => [$this->product->id => 1]]);
 $response2 = $this->withServerVariables(['REMOTE_ADDR' => '10.0.0.2'])
 ->withCookie('device_token', 'token_abc_123')
 ->post('/checkout', [
 'name' => 'Customer Two',
 'phone' => '01822222222',
 'address' => 'Test Address 2',
 'shipping_area' => 'inside',
 'payment_method' => 'cod',
 ]);

 $response2->assertSessionHas('error');
 $this->assertEquals(1, Order::where('status', '!=', 'incomplete')->count());
 }

 public function test_same_phone_blocks_second_order_same_day(): void
 {
 session(['cart' => [$this->product->id => 1]]);

 // First order with phone 01733333333
 $response1 = $this->withServerVariables(['REMOTE_ADDR' => '172.16.0.1'])
 ->withUnencryptedCookies(['device_token' => 'device_user_1'])
 ->post('/checkout', [
 'name' => 'Customer One',
 'phone' => '01733333333',
 'address' => 'Test Address 1',
 'shipping_area' => 'inside',
 'payment_method' => 'cod',
 ]);

 $response1->assertRedirect();

 // Second order with SAME phone (entered as +8801733333333), DIFFERENT IP (172.16.0.2) and DIFFERENT device
 session(['cart' => [$this->product->id => 1]]);
 $response2 = $this->withServerVariables(['REMOTE_ADDR' => '172.16.0.2'])
 ->withUnencryptedCookies(['device_token' => 'device_user_2'])
 ->post('/checkout', [
 'name' => 'Customer Two',
 'phone' => '+8801733333333',
 'address' => 'Test Address 2',
 'shipping_area' => 'inside',
 'payment_method' => 'cod',
 ]);

 $response2->assertSessionHas('error');
 $this->assertEquals(1, Order::where('status', '!=', 'incomplete')->count());
 }
}
