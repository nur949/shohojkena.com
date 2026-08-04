<?php

namespace Tests\Feature;

use App\Mail\WelcomeNewsletterMail;
use App\Models\Newsletter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class NewsletterTest extends TestCase
{
 use RefreshDatabase;

 public function test_can_subscribe_to_newsletter_and_receives_welcome_email(): void
 {
 Mail::fake();

 $response = $this->post(route('newsletter.subscribe'), [
 'email' => 'newsubscriber@example.com'
 ]);

 $response->assertRedirect();
 $response->assertSessionHas('success', 'Subscribed successfully! Check your inbox for a welcome discount.');

 $this->assertDatabaseHas('newsletters', [
 'email' => 'newsubscriber@example.com'
 ]);

 Mail::assertSent(WelcomeNewsletterMail::class, function ($mail) {
 return $mail->hasTo('newsubscriber@example.com');
 });
 }

 public function test_cannot_subscribe_with_invalid_email(): void
 {
 Mail::fake();

 $response = $this->post(route('newsletter.subscribe'), [
 'email' => 'not-an-email'
 ]);

 $response->assertSessionHasErrors('email');
 $this->assertDatabaseEmpty('newsletters');
 Mail::assertNothingSent();
 }

 public function test_cannot_subscribe_duplicate_email(): void
 {
 Mail::fake();

 Newsletter::create([
 'email' => 'duplicate@example.com',
 'subscribed_at' => now()
 ]);

 $response = $this->post(route('newsletter.subscribe'), [
 'email' => 'duplicate@example.com'
 ]);

 $response->assertRedirect();
 $response->assertSessionHas('error', 'You are already subscribed to our newsletter!');
 
 $this->assertEquals(1, Newsletter::where('email', 'duplicate@example.com')->count());
 Mail::assertNothingSent();
 }

 protected function getAdminUser()
 {
 return \App\Models\User::factory()->create([
 'is_admin' => true,
 ]);
 }

 protected function getCustomerUser()
 {
 return \App\Models\User::factory()->create([
 'is_admin' => false,
 ]);
 }

 public function test_guest_cannot_view_subscribers_list(): void
 {
 $response = $this->get(route('admin.subscribers.index'));
 $response->assertRedirect('/login');
 }

 public function test_customer_cannot_view_subscribers_list(): void
 {
 $customer = $this->getCustomerUser();
 $response = $this->actingAs($customer)->get(route('admin.subscribers.index'));
 $response->assertStatus(403);
 }

 public function test_admin_can_view_subscribers_list(): void
 {
 $admin = $this->getAdminUser();
 Newsletter::create(['email' => 'subscriber1@example.com', 'subscribed_at' => now()]);
 Newsletter::create(['email' => 'subscriber2@example.com', 'subscribed_at' => now()]);

 $response = $this->actingAs($admin)->get(route('admin.subscribers.index'));
 
 $response->assertStatus(200);
 $response->assertSee('subscriber1@example.com');
 $response->assertSee('subscriber2@example.com');
 }

 public function test_admin_can_search_subscribers(): void
 {
 $admin = $this->getAdminUser();
 Newsletter::create(['email' => 'matchme@example.com', 'subscribed_at' => now()]);
 Newsletter::create(['email' => 'other@example.com', 'subscribed_at' => now()]);

 $response = $this->actingAs($admin)->get(route('admin.subscribers.index', ['q' => 'matchme']));
 
 $response->assertStatus(200);
 $response->assertSee('matchme@example.com');
 $response->assertDontSee('other@example.com');
 }

 public function test_admin_can_delete_subscriber(): void
 {
 $admin = $this->getAdminUser();
 $subscriber = Newsletter::create(['email' => 'todelete@example.com', 'subscribed_at' => now()]);

 $response = $this->actingAs($admin)->delete(route('admin.subscribers.destroy', $subscriber->id));
 
 $response->assertRedirect(route('admin.subscribers.index'));
 $response->assertSessionHas('success', 'Subscriber removed successfully.');
 $this->assertDatabaseMissing('newsletters', ['email' => 'todelete@example.com']);
 }

 public function test_admin_can_access_compose_page_for_all_subscribers(): void
 {
 $admin = $this->getAdminUser();
 Newsletter::create(['email' => 'sub1@example.com', 'subscribed_at' => now()]);

 $response = $this->actingAs($admin)->get(route('admin.subscribers.compose'));
 
 $response->assertStatus(200);
 $response->assertSee('Audience: 1 Recipient');
 $response->assertSee('All Subscribers');
 }

 public function test_admin_can_access_compose_page_for_selected_subscribers(): void
 {
 $admin = $this->getAdminUser();
 $sub1 = Newsletter::create(['email' => 'sub1@example.com', 'subscribed_at' => now()]);
 $sub2 = Newsletter::create(['email' => 'sub2@example.com', 'subscribed_at' => now()]);

 $response = $this->actingAs($admin)->post(route('admin.subscribers.composePost'), [
 'selected_subscribers' => [$sub1->id]
 ]);
 
 $response->assertStatus(200);
 $response->assertSee('Audience: 1 Recipient');
 $response->assertSee('sub1@example.com');
 $response->assertDontSee('sub2@example.com');
 }

 public function test_admin_can_send_campaign_to_all_subscribers(): void
 {
 Mail::fake();
 $admin = $this->getAdminUser();
 Newsletter::create(['email' => 'sub1@example.com', 'subscribed_at' => now()]);
 Newsletter::create(['email' => 'sub2@example.com', 'subscribed_at' => now()]);

 $response = $this->actingAs($admin)->post(route('admin.subscribers.sendCampaign'), [
 'subject' => 'Weekend Promo',
 'message' => 'Join our amazing sale this weekend!',
 'subscriber_ids' => ''
 ]);

 $response->assertRedirect(route('admin.subscribers.index'));
 $response->assertSessionHas('success', 'Campaign email sent successfully to 2 subscribers.');

 Mail::assertSent(\App\Mail\CampaignMail::class, 2);
 Mail::assertSent(\App\Mail\CampaignMail::class, function ($mail) {
 return $mail->mailSubject === 'Weekend Promo' && 
 $mail->messageBody === 'Join our amazing sale this weekend!' &&
 ($mail->hasTo('sub1@example.com') || $mail->hasTo('sub2@example.com'));
 });
 }

 public function test_admin_can_send_campaign_to_selected_subscribers(): void
 {
 Mail::fake();
 $admin = $this->getAdminUser();
 $sub1 = Newsletter::create(['email' => 'sub1@example.com', 'subscribed_at' => now()]);
 $sub2 = Newsletter::create(['email' => 'sub2@example.com', 'subscribed_at' => now()]);

 $response = $this->actingAs($admin)->post(route('admin.subscribers.sendCampaign'), [
 'subject' => 'Only for you',
 'message' => 'This is a special offer.',
 'subscriber_ids' => (string) $sub1->id
 ]);

 $response->assertRedirect(route('admin.subscribers.index'));
 $response->assertSessionHas('success', 'Campaign email sent successfully to 1 subscribers.');

 Mail::assertSent(\App\Mail\CampaignMail::class, 1);
 Mail::assertSent(\App\Mail\CampaignMail::class, function ($mail) {
 return $mail->hasTo('sub1@example.com');
 });
 Mail::assertNotSent(\App\Mail\CampaignMail::class, function ($mail) {
 return $mail->hasTo('sub2@example.com');
 });
 }

 public function test_admin_can_manually_add_subscriber(): void
 {
 $admin = $this->getAdminUser();

 $response = $this->actingAs($admin)->post(route('admin.subscribers.store'), [
 'email' => 'manual-sub@example.com'
 ]);

 $response->assertRedirect(route('admin.subscribers.index'));
 $response->assertSessionHas('success', 'Subscriber added successfully.');
 $this->assertDatabaseHas('newsletters', ['email' => 'manual-sub@example.com']);
 }

 public function test_admin_cannot_manually_add_subscriber_with_invalid_email(): void
 {
 $admin = $this->getAdminUser();

 $response = $this->actingAs($admin)->post(route('admin.subscribers.store'), [
 'email' => 'invalid-email'
 ]);

 $response->assertSessionHasErrors('email');
 $this->assertDatabaseEmpty('newsletters');
 }

 public function test_admin_cannot_manually_add_duplicate_subscriber(): void
 {
 $admin = $this->getAdminUser();
 Newsletter::create(['email' => 'existing@example.com', 'subscribed_at' => now()]);

 $response = $this->actingAs($admin)->post(route('admin.subscribers.store'), [
 'email' => 'existing@example.com'
 ]);

 $response->assertSessionHasErrors('email');
 $this->assertEquals(1, Newsletter::where('email', 'existing@example.com')->count());
 }

 public function test_admin_can_send_campaign_to_manual_emails(): void
 {
 Mail::fake();
 $admin = $this->getAdminUser();
 Newsletter::create(['email' => 'sub1@example.com', 'subscribed_at' => now()]);

 $response = $this->actingAs($admin)->post(route('admin.subscribers.sendCampaign'), [
 'subject' => 'Manual only',
 'message' => 'Hello manually entered emails!',
 'send_to_subscribers' => '0',
 'manual_emails' => 'manual1@example.com, manual2@example.com'
 ]);

 $response->assertRedirect(route('admin.subscribers.index'));
 $response->assertSessionHas('success', 'Campaign email sent successfully to 2 subscribers.');

 Mail::assertSent(\App\Mail\CampaignMail::class, 2);
 Mail::assertSent(\App\Mail\CampaignMail::class, function ($mail) {
 return $mail->hasTo('manual1@example.com') || $mail->hasTo('manual2@example.com');
 });
 Mail::assertNotSent(\App\Mail\CampaignMail::class, function ($mail) {
 return $mail->hasTo('sub1@example.com');
 });
 }

 public function test_admin_can_send_campaign_to_both_subscribers_and_manual_emails(): void
 {
 Mail::fake();
 $admin = $this->getAdminUser();
 $sub1 = Newsletter::create(['email' => 'sub1@example.com', 'subscribed_at' => now()]);

 $response = $this->actingAs($admin)->post(route('admin.subscribers.sendCampaign'), [
 'subject' => 'Both lists',
 'message' => 'Hello subscribers and guests!',
 'send_to_subscribers' => '1',
 'subscriber_ids' => (string) $sub1->id,
 'manual_emails' => 'manual1@example.com'
 ]);

 $response->assertRedirect(route('admin.subscribers.index'));
 $response->assertSessionHas('success', 'Campaign email sent successfully to 2 subscribers.');

 Mail::assertSent(\App\Mail\CampaignMail::class, 2);
 Mail::assertSent(\App\Mail\CampaignMail::class, function ($mail) {
 return $mail->hasTo('sub1@example.com') || $mail->hasTo('manual1@example.com');
 });
 }
}
