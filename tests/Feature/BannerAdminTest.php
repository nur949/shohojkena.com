<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Banner;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BannerAdminTest extends TestCase
{
 use RefreshDatabase;

 protected function getAdminUser()
 {
 return User::factory()->create([
 'is_admin' => true,
 ]);
 }

 public function test_admin_can_view_banners_list()
 {
 $admin = $this->getAdminUser();
 $response = $this->actingAs($admin)->get(route('admin.banners.index'));
 $response->assertStatus(200);
 }

 public function test_admin_can_create_banner_with_image_upload()
 {
 $admin = $this->getAdminUser();
 $imageFile = UploadedFile::fake()->image('banner.jpg', 1600, 500);

 $response = $this->actingAs($admin)->post(route('admin.banners.store'), [
 'title' => 'New Banner Title',
 'image' => $imageFile,
 'position' => 'hero',
 'sort_order' => '1',
 'status' => '1',
 ]);

 $response->assertRedirect(route('admin.banners.index'));
 $response->assertSessionHasNoErrors();

 $banner = Banner::where('title', 'New Banner Title')->first();
 $this->assertNotNull($banner);
 $this->assertStringContainsString('/storage/banners/', $banner->image);
 }

 public function test_admin_can_create_banner_with_image_url()
 {
 $admin = $this->getAdminUser();

 $response = $this->actingAs($admin)->post(route('admin.banners.store'), [
 'title' => 'URL Banner Title',
 'image_url' => 'https://example.com/some-image.jpg',
 'position' => 'hero',
 'sort_order' => '2',
 'status' => '1',
 ]);

 $response->assertRedirect(route('admin.banners.index'));
 $response->assertSessionHasNoErrors();

 $banner = Banner::where('title', 'URL Banner Title')->first();
 $this->assertNotNull($banner);
 $this->assertEquals('https://example.com/some-image.jpg', $banner->image);
 }

 public function test_admin_can_create_banner_without_title()
 {
 $admin = $this->getAdminUser();
 $imageFile = UploadedFile::fake()->image('banner_no_title.jpg', 1600, 500);

 $response = $this->actingAs($admin)->post(route('admin.banners.store'), [
 'image' => $imageFile,
 'position' => 'hero',
 'sort_order' => '1',
 'status' => '1',
 ]);

 $response->assertRedirect(route('admin.banners.index'));
 $response->assertSessionHasNoErrors();

 $banner = Banner::whereNull('title')->orWhere('title', '')->first();
 $this->assertNotNull($banner);
 $this->assertStringContainsString('/storage/banners/', $banner->image);
 }

 public function test_admin_can_update_banner()
 {
 $admin = $this->getAdminUser();

 $banner = Banner::create([
 'title' => 'Old Banner Title',
 'image' => '/storage/banners/old.jpg',
 'position' => 'hero',
 'sort_order' => 1,
 'status' => true,
 ]);

 $newImageFile = UploadedFile::fake()->image('updated_banner.jpg', 1600, 500);

 $response = $this->actingAs($admin)->put(route('admin.banners.update', $banner->id), [
 'title' => 'Updated Banner Title',
 'image' => $newImageFile,
 'position' => 'promo',
 'sort_order' => '3',
 'status' => '1',
 ]);

 $response->assertRedirect(route('admin.banners.index'));
 $response->assertSessionHasNoErrors();

 $banner->refresh();
 $this->assertEquals('Updated Banner Title', $banner->title);
 $this->assertEquals('promo', $banner->position);
 $this->assertStringContainsString('/storage/banners/', $banner->image);
 $this->assertNotEquals('/storage/banners/old.jpg', $banner->image);
 }
}
