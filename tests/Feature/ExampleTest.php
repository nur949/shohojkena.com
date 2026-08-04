<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
 use RefreshDatabase;
 /**
 * A basic test example.
 */
 public function test_the_application_returns_a_successful_response(): void
 {
 $response = $this->get('/');
 $response->assertStatus(200);
 }

 public function test_about_page_loads_successfully()
 {
 $response = $this->get('/about');
 $response->assertStatus(200);
 $response->assertSee('About Us');
 }

 public function test_contact_page_loads_successfully()
 {
 $response = $this->get('/contact');
 $response->assertStatus(200);
 $response->assertSee('Contact Us');
 }

 public function test_privacy_page_loads_successfully()
 {
 $response = $this->get('/privacy');
 $response->assertStatus(200);
 $response->assertSee('Privacy Policy');
 }

 public function test_terms_page_loads_successfully()
 {
 $response = $this->get('/terms');
 $response->assertStatus(200);
 $response->assertSee('Terms & Conditions');
 }
}
