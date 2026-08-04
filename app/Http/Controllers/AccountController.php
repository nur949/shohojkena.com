<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AccountController extends Controller
{
 public function dashboard()
 {
 $user = auth()->user();
 $orders = Order::where('user_id', $user->id)->latest()->take(5)->get();
 $totalOrders = Order::where('user_id', $user->id)->count();
 $totalSpent = Order::where('user_id', $user->id)->where('status', '!=', 'cancelled')->sum('total');

 return view('customer.account.dashboard', compact('orders', 'totalOrders', 'totalSpent'));
 }

 public function orders(Request $request)
 {
 $orders = Order::where('user_id', auth()->id())
 ->with('orderItems.product')
 ->latest()
 ->paginate(10);

 return view('customer.account.orders', compact('orders'));
 }

 public function orderShow($orderNo)
 {
 $order = Order::where('order_no', $orderNo)
 ->where('user_id', auth()->id())
 ->with('orderItems.product', 'payment')
 ->firstOrFail();

 return view('customer.account.order-show', compact('order'));
 }

 public function profile()
 {
 return view('customer.account.profile', ['user' => auth()->user()]);
 }

 public function profileUpdate(Request $request)
 {
 $user = auth()->user();
 $request->validate([
 'name' => 'required|string|max:100',
 'phone' => 'nullable|string|max:20',
 'address' => 'nullable|string',
 'city' => 'nullable|string|max:100',
 'postcode' => 'nullable|string|max:20',
 'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp,bmp,tiff,avif,heic,heif,heics|max:2048',
 ]);

 $user->update($request->only('name', 'phone', 'address', 'city', 'postcode'));

 if ($request->hasFile('avatar')) {
 // Delete old avatar if exists
 if ($user->avatar) {
 if (\Illuminate\Support\Str::startsWith($user->avatar, '/storage/')) {
 $oldPath = str_replace('/storage/', 'public/', $user->avatar);
 \Illuminate\Support\Facades\Storage::delete($oldPath);
 } elseif (file_exists(public_path($user->avatar))) {
 @unlink(public_path($user->avatar));
 }
 }

 $path = optimizeAndUploadImage($request->file('avatar'), 'avatars');
 $user->avatar = '/storage/' . $path;
 $user->save();
 }

 if ($request->expectsJson()) {
 return response()->json([
 'success' => true,
 'message' => 'Profile updated successfully.',
 'user' => [
 'name' => $user->name,
 'email' => $user->email,
 'phone' => $user->phone,
 'city' => $user->city,
 'postcode' => $user->postcode,
 'avatar_url' => $user->avatar_url,
 ]
 ]);
 }

 return back()->with('success', 'Profile updated successfully.');
 }

 public function changePassword()
 {
 return view('customer.account.change-password');
 }

 public function updatePassword(Request $request)
 {
 $request->validate([
 'current_password' => 'required',
 'password' => 'required|string|min:8|confirmed',
 ]);

 $user = auth()->user();

 if (!Hash::check($request->current_password, $user->password)) {
 if ($request->expectsJson()) {
 return response()->json([
 'success' => false,
 'errors' => ['current_password' => ['Current password is incorrect.']]
 ], 422);
 }
 return back()->withErrors(['current_password' => 'Current password is incorrect.']);
 }

 $user->update(['password' => Hash::make($request->password)]);

 if ($request->expectsJson()) {
 return response()->json([
 'success' => true,
 'message' => 'Password changed successfully.'
 ]);
 }

 return back()->with('success', 'Password changed successfully.');
 }

 public function settings()
 {
 $user = auth()->user();
 $defaultSettings = [
 'email_order_updates' => true,
 'sms_order_updates' => true,
 'promotional_emails' => false,
 'newsletter' => true,
 'security_alerts' => true,
 'public_profile' => false,
 'preferred_currency' => 'BDT',
 'preferred_language' => 'en',
 'theme' => 'light',
 ];
 $settings = array_merge($defaultSettings, $user->settings ?? []);

 return view('customer.account.settings', compact('user', 'settings'));
 }

 public function updateSettings(Request $request)
 {
 $user = auth()->user();

 $request->validate([
 'preferred_currency' => 'nullable|string|in:BDT,USD,EUR',
 'preferred_language' => 'nullable|string|in:bn,en',
 'theme' => 'nullable|string|in:light,dark,system',
 ]);

 $currentSettings = $user->settings ?? [];
 
 $newSettings = [
 'email_order_updates' => $request->has('email_order_updates'),
 'sms_order_updates' => $request->has('sms_order_updates'),
 'promotional_emails' => $request->has('promotional_emails'),
 'newsletter' => $request->has('newsletter'),
 'security_alerts' => $request->has('security_alerts'),
 'public_profile' => $request->has('public_profile'),
 'preferred_currency' => $request->input('preferred_currency', 'BDT'),
 'preferred_language' => $request->input('preferred_language', 'en'),
 'theme' => $request->input('theme', 'light'),
 ];

 $user->settings = array_merge($currentSettings, $newSettings);
 $user->save();

 if ($request->expectsJson()) {
 return response()->json([
 'success' => true,
 'message' => 'Account settings updated successfully.',
 'settings' => $user->settings,
 ]);
 }

 return back()->with('success', 'Account settings updated successfully.');
 }
}
