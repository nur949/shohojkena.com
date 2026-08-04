<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\CampaignMail;
use App\Models\Newsletter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class NewsletterSubscriberController extends Controller
{
 public function index(Request $request)
 {
 $query = Newsletter::latest();

 if ($request->filled('q')) {
 $query->where('email', 'like', '%' . $request->q . '%');
 }

 $subscribers = $query->paginate(20)->appends($request->query());

 return view('admin.subscribers.index', compact('subscribers'));
 }

 public function destroy($id)
 {
 $subscriber = Newsletter::findOrFail($id);
 $subscriber->delete();

 return redirect()->route('admin.subscribers.index')
 ->with('success', 'Subscriber removed successfully.');
 }

 public function compose(Request $request)
 {
 $subscriberIds = [];
 $emailsSummary = 'All Subscribers';
 $count = Newsletter::count();

 if ($request->filled('ids')) {
 $subscriberIds = explode(',', $request->ids);
 $subscribers = Newsletter::whereIn('id', $subscriberIds)->get();
 $count = $subscribers->count();
 $emailsSummary = $subscribers->pluck('email')->implode(', ');
 }

 return view('admin.subscribers.compose', [
 'subscriberIds' => implode(',', $subscriberIds),
 'emailsSummary' => $emailsSummary,
 'count' => $count
 ]);
 }

 public function composePost(Request $request)
 {
 $request->validate([
 'selected_subscribers' => 'required|array',
 'selected_subscribers.*' => 'exists:newsletters,id'
 ]);

 $subscriberIds = $request->selected_subscribers;
 $subscribers = Newsletter::whereIn('id', $subscriberIds)->get();
 $count = $subscribers->count();
 $emailsSummary = $subscribers->pluck('email')->implode(', ');

 return view('admin.subscribers.compose', [
 'subscriberIds' => implode(',', $subscriberIds),
 'emailsSummary' => $emailsSummary,
 'count' => $count
 ]);
 }

 public function store(Request $request)
 {
 $request->validate([
 'email' => 'required|email|unique:newsletters,email',
 ]);

 Newsletter::create([
 'email' => $request->email,
 'subscribed_at' => now(),
 ]);

 return redirect()->route('admin.subscribers.index')
 ->with('success', 'Subscriber added successfully.');
 }

 public function sendCampaign(Request $request)
 {
 $request->validate([
 'subject' => 'required|string|max:255',
 'message' => 'required|string',
 'subscriber_ids' => 'nullable|string',
 'send_to_subscribers' => 'nullable|boolean',
 'manual_emails' => 'nullable|string',
 ]);

 $recipientEmails = [];

 // Check if we should send to subscribers
 $sendToSubscribers = $request->boolean('send_to_subscribers', true);
 if ($sendToSubscribers) {
 if ($request->filled('subscriber_ids')) {
 $ids = explode(',', $request->subscriber_ids);
 $recipientEmails = Newsletter::whereIn('id', $ids)->pluck('email')->toArray();
 } else {
 $recipientEmails = Newsletter::pluck('email')->toArray();
 }
 }

 // Get manual emails
 if ($request->filled('manual_emails')) {
 $manual = preg_split('/[\s,;]+/', $request->manual_emails, -1, PREG_SPLIT_NO_EMPTY);
 foreach ($manual as $email) {
 $email = trim($email);
 if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
 $recipientEmails[] = $email;
 }
 }
 }

 $recipientEmails = array_values(array_unique($recipientEmails));

 if (empty($recipientEmails)) {
 return redirect()->back()
 ->withInput()
 ->with('error', 'No valid email addresses found.');
 }

 // Create Mailable and send
 $subject = $request->subject;
 $messageBody = $request->message;

 $sentCount = 0;
 foreach ($recipientEmails as $email) {
 try {
 Mail::to($email)->send(new CampaignMail($subject, $messageBody));
 $sentCount++;
 } catch (\Throwable $e) {
 \Illuminate\Support\Facades\Log::warning("Failed to send campaign mail to {$email}: " . $e->getMessage());
 }
 }

 return redirect()->route('admin.subscribers.index')
 ->with('success', 'Campaign email sent successfully to ' . $sentCount . ' subscribers.');
 }
}
