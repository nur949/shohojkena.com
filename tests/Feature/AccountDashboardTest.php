<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountDashboardTest extends TestCase
{
 use RefreshDatabase;

 public function test_dashboard_page_can_be_rendered(): void
 {
 $user = User::factory()->create();

 $response = $this
 ->actingAs($user)
 ->get('/account');

 $response->assertOk();
 }
}
