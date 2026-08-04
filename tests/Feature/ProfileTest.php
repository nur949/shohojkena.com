<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileTest extends TestCase
{
 use RefreshDatabase;

 public function test_profile_page_is_displayed(): void
 {
 $user = User::factory()->create();

 $response = $this
 ->actingAs($user)
 ->get('/account/profile');

 $response->assertOk();
 }

 public function test_profile_information_can_be_updated(): void
 {
 $user = User::factory()->create();

 $response = $this
 ->actingAs($user)
 ->put('/account/profile', [
 'name' => 'Test User',
 'phone' => '+8801700000000',
 'address' => 'Test Address',
 'city' => 'Dhaka',
 'postcode' => '1200',
 ]);

 $response->assertSessionHasNoErrors();

 $user->refresh();

 $this->assertSame('Test User', $user->name);
 $this->assertSame('+8801700000000', $user->phone);
 }
}
