<?php

namespace App\Http\Controllers;

use App\Mail\WelcomeNewsletterMail;
use App\Models\Coupon;
use App\Models\Newsletter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class NewsletterController extends Controller
{
 public function subscribe(Request $request)
 {
 $request->validate(['email' => 'required|email']);

 $alreadySubscribed = Newsletter::where('email', $request->email)->exists();

 if ($alreadySubscribed) {
 return back()->with('error', 'You are already subscribed to our newsletter!');
 }

 Newsletter::create([
 'email' => $request->email,
 'subscribed_at' => now()
 ]);

 // Find or create the WELCOME10 coupon
 $coupon = Coupon::firstOrCreate(
 ['code' => 'WELCOME10'],
 [
 'type' => 'percent',
 'value' => 10.00,
 'min_order_amount' => 1000.00,
 'max_uses' => 500,
 'used_count' => 0,
 'expires_at' => now()->addMonths(6),
 'status' => true,
 ]
 );

 // Send the welcome email
 try {
 Mail::to($request->email)->send(new WelcomeNewsletterMail($coupon));
 } catch (\Throwable $e) {
 // Log warning but don't crash the response if mail fails
 \Illuminate\Support\Facades\Log::warning('Failed to send newsletter welcome email: ' . $e->getMessage());
 }

 return back()->with('success', 'Subscribed successfully! Check your inbox for a welcome discount.');
 }
}
