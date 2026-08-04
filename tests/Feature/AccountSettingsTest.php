<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountSettingsTest extends TestCase
{
 use RefreshDatabase;

 public function test_guest_cannot_access_settings_page()
 {
 $response = $this->get(route('account.settings'));
 $response->assertRedirect(route('login'));
 }

 public function test_authenticated_user_can_view_settings_page()
 {
 $user = User::factory()->create();

 $response = $this->actingAs($user)->get(route('account.settings'));

 $response->assertStatus(200);
 $response->assertSee('Account Settings');
 $response->assertSee('Notification Preferences');
 }

 public function test_user_can_update_account_settings()
 {
 $user = User::factory()->create();

 $payload = [
 'email_order_updates' => '1',
 'sms_order_updates' => '1',
 'newsletter' => '1',
 'preferred_currency' => 'BDT',
 'preferred_language' => 'bn',
 'theme' => 'dark',
 ];

 $response = $this->actingAs($user)->put(route('account.settings.update'), $payload);

 $response->assertSessionHas('success');
 $user->refresh();
 $this->assertEquals('dark', $user->getSetting('theme'));
 $this->assertTrue($user->getSetting('email_order_updates'));
 $this->assertEquals('BDT', $user->getSetting('preferred_currency'));
 }
}
