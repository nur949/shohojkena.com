<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CategoryAdminTest extends TestCase
{
 use RefreshDatabase;

 protected function getAdminUser()
 {
 return User::factory()->create([
 'is_admin' => true,
 ]);
 }

 public function test_admin_can_view_categories_list()
 {
 $admin = $this->getAdminUser();
 $response = $this->actingAs($admin)->get(route('admin.categories.index'));
 $response->assertStatus(200);
 }

 public function test_admin_can_create_category_with_image()
 {
 Storage::fake('public');
 $admin = $this->getAdminUser();

 $imageFile = UploadedFile::fake()->image('category.jpg');

 $response = $this->actingAs($admin)->post(route('admin.categories.store'), [
 'name' => 'New Category',
 'description' => 'New Description',
 'status' => '1',
 'image' => $imageFile,
 ]);

 $response->assertRedirect(route('admin.categories.index'));
 $response->assertSessionHasNoErrors();

 $category = Category::where('name', 'New Category')->first();
 $this->assertNotNull($category);
 $this->assertNotNull($category->image);
 $this->assertStringContainsString('/storage/categories/', $category->image);

 // Assert file was stored
 $storedPath = str_replace('/storage/', '', $category->image);
 Storage::disk('public')->assertExists($storedPath);
 }

 public function test_admin_can_update_category_image()
 {
 Storage::fake('public');
 $admin = $this->getAdminUser();

 $category = Category::create([
 'name' => 'Old Category',
 'slug' => 'old-category',
 'description' => 'Old Description',
 'status' => true,
 'image' => '/storage/categories/old.jpg',
 ]);

 // Place a fake old file in fake storage
 Storage::disk('public')->put('categories/old.jpg', 'fake content');

 $newImageFile = UploadedFile::fake()->image('new_category.jpg');

 $response = $this->actingAs($admin)->put(route('admin.categories.update', $category->id), [
 'name' => 'Updated Category',
 'description' => 'Updated Description',
 'status' => '1',
 'image' => $newImageFile,
 ]);

 $response->assertRedirect(route('admin.categories.index'));
 $response->assertSessionHasNoErrors();

 $category->refresh();
 $this->assertSame('Updated Category', $category->name);
 $this->assertStringContainsString('/storage/categories/', $category->image);
 $this->assertNotSame('/storage/categories/old.jpg', $category->image);

 // Assert old file was deleted and new file exists
 Storage::disk('public')->assertMissing('categories/old.jpg');
 $newPath = str_replace('/storage/', '', $category->image);
 Storage::disk('public')->assertExists($newPath);
 }

 public function test_admin_can_remove_category_image()
 {
 Storage::fake('public');
 $admin = $this->getAdminUser();

 $category = Category::create([
 'name' => 'Category with Image',
 'slug' => 'category-with-image',
 'description' => 'Description',
 'status' => true,
 'image' => '/storage/categories/remove-me.jpg',
 ]);

 Storage::disk('public')->put('categories/remove-me.jpg', 'fake content');

 $response = $this->actingAs($admin)->put(route('admin.categories.update', $category->id), [
 'name' => 'Category with Image',
 'description' => 'Description',
 'status' => '1',
 'remove_image' => '1',
 ]);

 $response->assertRedirect(route('admin.categories.index'));
 $response->assertSessionHasNoErrors();

 $category->refresh();
 $this->assertNull($category->image);
 Storage::disk('public')->assertMissing('categories/remove-me.jpg');
 }

 public function test_admin_can_delete_category_cleans_up_image()
 {
 Storage::fake('public');
 $admin = $this->getAdminUser();

 $category = Category::create([
 'name' => 'Delete Me Category',
 'slug' => 'delete-me-category',
 'description' => 'Description',
 'status' => true,
 'image' => '/storage/categories/deleted.jpg',
 ]);

 Storage::disk('public')->put('categories/deleted.jpg', 'fake content');

 $response = $this->actingAs($admin)->delete(route('admin.categories.destroy', $category->id));

 $response->assertRedirect(route('admin.categories.index'));
 $this->assertNull(Category::find($category->id));
 Storage::disk('public')->assertMissing('categories/deleted.jpg');
 }

 public function test_user_can_retrieve_ajax_categories_list()
 {
 Category::create([
 'name' => 'Active Category',
 'slug' => 'active-category',
 'status' => true,
 'image' => '/storage/categories/active.jpg',
 ]);

 Category::create([
 'name' => 'Inactive Category',
 'slug' => 'inactive-category',
 'status' => false,
 ]);

 $response = $this->get(route('categories.ajax'));

 $response->assertStatus(200);
 $response->assertJsonCount(1);
 $response->assertJsonFragment([
 'name' => 'Active Category',
 'slug' => 'active-category',
 'image' => asset('/storage/categories/active.jpg'),
 'url' => route('category.show', 'active-category'),
 ]);
 }
}
