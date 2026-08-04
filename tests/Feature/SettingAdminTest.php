<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SettingAdminTest extends TestCase
{
 use RefreshDatabase;

 protected function getSuperAdmin()
 {
 return User::factory()->create([
 'is_admin' => true,
 'role' => User::ROLE_SUPER_ADMIN,
 ]);
 }

 public function test_super_admin_can_update_settings_and_upload_logo()
 {
 Storage::fake('public');
 $superAdmin = $this->getSuperAdmin();

 $logoFile = UploadedFile::fake()->image('logo.png');
 $faviconFile = UploadedFile::fake()->image('favicon.png');

 $response = $this->actingAs($superAdmin)->post(route('admin.settings.update'), [
 'site_name' => 'Test ShohojKena Store',
 'site_email' => 'store@test.com',
 'site_logo' => $logoFile,
 'site_favicon' => $faviconFile,
 ]);

 $response->assertRedirect();
 $response->assertSessionHasNoErrors();

 $this->assertSame('Test ShohojKena Store', Setting::get('site_name'));
 $this->assertSame('store@test.com', Setting::get('site_email'));

 $savedLogo = Setting::get('site_logo');
 $savedFavicon = Setting::get('site_favicon');

 $this->assertNotNull($savedLogo);
 $this->assertNotNull($savedFavicon);

 Storage::disk('public')->assertExists($savedLogo);
 Storage::disk('public')->assertExists($savedFavicon);
 }
}
