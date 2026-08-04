<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
 use RefreshDatabase;

 protected function getSuperAdmin()
 {
 return User::factory()->create([
 'is_admin' => true,
 'role' => User::ROLE_SUPER_ADMIN,
 'status' => true,
 ]);
 }

 protected function getAdmin()
 {
 return User::factory()->create([
 'is_admin' => true,
 'role' => User::ROLE_ADMIN,
 'status' => true,
 ]);
 }

 protected function getCustomer()
 {
 return User::factory()->create([
 'is_admin' => false,
 'role' => User::ROLE_CUSTOMER,
 'status' => true,
 ]);
 }

 public function test_non_admin_cannot_access_user_management()
 {
 $customer = $this->getCustomer();
 $response = $this->actingAs($customer)->get(route('admin.users.index'));
 $response->assertStatus(403);
 }

 public function test_super_admin_can_view_users_list()
 {
 $superAdmin = $this->getSuperAdmin();
 $response = $this->actingAs($superAdmin)->get(route('admin.users.index'));
 $response->assertStatus(200);
 $response->assertSee($superAdmin->name);
 }

 public function test_super_admin_can_create_user_with_avatar()
 {
 Storage::fake('public');
 $superAdmin = $this->getSuperAdmin();
 $avatar = UploadedFile::fake()->image('avatar.jpg');

 $response = $this->actingAs($superAdmin)->post(route('admin.users.store'), [
 'name' => 'New User',
 'email' => 'newuser@shohojkena.com',
 'password' => 'password123',
 'password_confirmation' => 'password123',
 'role' => User::ROLE_MANAGER,
 'status' => '1',
 'avatar' => $avatar,
 ]);

 $response->assertRedirect(route('admin.users.index'));
 $response->assertSessionHasNoErrors();

 $user = User::where('email', 'newuser@shohojkena.com')->first();
 $this->assertNotNull($user);
 $this->assertSame(User::ROLE_MANAGER, $user->role);
 $this->assertTrue($user->is_admin);
 $this->assertNotNull($user->avatar);

 $storedPath = str_replace('/storage/', '', $user->avatar);
 Storage::disk('public')->assertExists($storedPath);
 }

 public function test_admin_cannot_edit_super_admin()
 {
 $admin = $this->getAdmin();
 $superAdmin = $this->getSuperAdmin();

 // Admin tries to load edit form for Super Admin
 $response = $this->actingAs($admin)->get(route('admin.users.edit', $superAdmin->id));
 $response->assertRedirect(route('admin.users.index'));
 $response->assertSessionHas('error', 'You are not authorized to edit this user.');

 // Admin tries to update Super Admin details
 $responseUpdate = $this->actingAs($admin)->put(route('admin.users.update', $superAdmin->id), [
 'name' => 'Hacked Admin',
 'email' => 'hacked@shohojkena.com',
 'role' => User::ROLE_ADMIN,
 ]);
 $responseUpdate->assertStatus(403);
 }

 public function test_super_admin_can_toggle_user_status()
 {
 $superAdmin = $this->getSuperAdmin();
 $customer = $this->getCustomer();
 
 $this->assertTrue($customer->status);

 $response = $this->actingAs($superAdmin)->post(route('admin.users.toggleStatus', $customer->id));
 
 $response->assertJson([
 'success' => true,
 'active' => false,
 ]);

 $customer->refresh();
 $this->assertFalse($customer->status);
 }

 public function test_user_with_blocked_status_cannot_login()
 {
 $customer = User::factory()->create([
 'email' => 'blocked@shohojkena.com',
 'password' => bcrypt('password123'),
 'status' => false,
 'is_admin' => false,
 'role' => User::ROLE_CUSTOMER,
 ]);

 $response = $this->post(route('login'), [
 'email' => 'blocked@shohojkena.com',
 'password' => 'password123',
 ]);

 $response->assertSessionHasErrors('email');
 $this->assertFalse(auth()->check());
 }

 public function test_manager_cannot_access_settings_without_permission()
 {
 $manager = User::factory()->create([
 'is_admin' => true,
 'role' => User::ROLE_MANAGER,
 ]);

 // Manager tries to access settings (requires manage_settings, not assigned to manager by default)
 $response = $this->actingAs($manager)->get(route('admin.settings.index'));
 $response->assertStatus(403);
 }

 public function test_super_admin_can_toggle_role_permission()
 {
 $superAdmin = $this->getSuperAdmin();
 $permission = \App\Models\Permission::where('name', 'manage_settings')->first();

 // Toggle permission (Super Admin gives settings permission to manager)
 $response = $this->actingAs($superAdmin)->post(route('admin.roles.permissions.toggle'), [
 'role' => User::ROLE_MANAGER,
 'permission_id' => $permission->id,
 ]);

 $response->assertJson([
 'success' => true,
 'active' => true,
 ]);

 // Assert Manager now HAS settings permission in database
 $hasAfter = \DB::table('role_permissions')
 ->where('role', User::ROLE_MANAGER)
 ->where('permission_id', $permission->id)
 ->exists();
 $this->assertTrue($hasAfter);
 }

 public function test_manager_cannot_delete_orders()
 {
 $manager = User::factory()->create([
 'is_admin' => true,
 'role' => User::ROLE_MANAGER,
 ]);

 $order = \App\Models\Order::create([
 'order_no' => 'GLM-TEST-DELETE',
 'subtotal' => 1000,
 'discount' => 0,
 'shipping_charge' => 60,
 'total' => 1060,
 'status' => 'pending',
 'payment_method' => 'cod',
 'payment_status' => 'pending',
 'shipping_address' => [],
 'is_fake' => false,
 ]);

 $response = $this->actingAs($manager)->post(route('admin.orders.bulkAction'), [
 'order_ids' => [$order->id],
 'action' => 'delete',
 ]);

 $response->assertSessionHas('error', 'Managers are not authorized to delete orders.');
 $this->assertNotNull(\App\Models\Order::find($order->id));
 }

 public function test_super_admin_can_delete_single_order()
 {
 $superAdmin = User::factory()->create([
 'is_admin' => true,
 'role' => User::ROLE_SUPER_ADMIN,
 ]);

 $order = \App\Models\Order::create([
 'order_no' => 'GLM-TEST-DEL1',
 'subtotal' => 1000,
 'discount' => 0,
 'shipping_charge' => 60,
 'total' => 1060,
 'status' => 'pending',
 'payment_method' => 'cod',
 'payment_status' => 'pending',
 'shipping_address' => [],
 'is_fake' => false,
 ]);

 $response = $this->actingAs($superAdmin)->delete(route('admin.orders.destroy', $order->id));

 $response->assertRedirect(route('admin.orders.index'));
 $response->assertSessionHas('success', 'Order deleted successfully.');
 $this->assertNull(\App\Models\Order::find($order->id));
 }

 public function test_non_super_admin_cannot_delete_single_order()
 {
 $admin = User::factory()->create([
 'is_admin' => true,
 'role' => User::ROLE_ADMIN,
 ]);

 $order = \App\Models\Order::create([
 'order_no' => 'GLM-TEST-DEL2',
 'subtotal' => 1000,
 'discount' => 0,
 'shipping_charge' => 60,
 'total' => 1060,
 'status' => 'pending',
 'payment_method' => 'cod',
 'payment_status' => 'pending',
 'shipping_address' => [],
 'is_fake' => false,
 ]);

 $response = $this->actingAs($admin)->delete(route('admin.orders.destroy', $order->id));

 $response->assertRedirect(route('admin.orders.index'));
 $response->assertSessionHas('error', 'Only Super Admins are authorized to delete orders.');
 $this->assertNotNull(\App\Models\Order::find($order->id));
 }
}
