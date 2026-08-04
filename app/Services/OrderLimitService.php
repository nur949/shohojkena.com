<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderLimitService
{
 /**
 * Normalize a phone number to standard Bangladesh format (e.g. 01712345678).
 *
 * @param string|null $phone
 * @return string
 */
 public static function normalizePhone(?string $phone): string
 {
 if (empty($phone)) {
 return '';
 }

 // Remove all non-numeric characters
 $clean = preg_replace('/[^0-9]/', '', $phone);

 // Strip country code prefix '880' or '88' if present
 if (str_starts_with($clean, '880')) {
 $clean = substr($clean, 2);
 } elseif (str_starts_with($clean, '88') && strlen($clean) === 13) {
 $clean = substr($clean, 2);
 }

 // If 10 digits starting with 1 (e.g., 1712345678), prepend 0
 if (strlen($clean) === 10 && str_starts_with($clean, '1')) {
 $clean = '0' . $clean;
 }

 return $clean;
 }

 /**
 * Check if an order placement violates the daily order limit per IP, device, or phone number.
 *
 * @param Request $request
 * @return array|null Null if allowed, or ['allowed' => false, 'message' => string] if blocked.
 */
 public static function validateOrderLimit(Request $request): ?array
 {
 $enableLimit = getSetting('enable_order_limit', false);
 if (!$enableLimit) {
 return null;
 }

 $limitTime = now()->subHours(24);
 $ipAddress = $request->ip();
 $deviceToken = $request->cookie('device_token');
 $phone = $request->phone;

 // 1. Check IP address (Same Internet / IP)
 if (!empty($ipAddress) && $ipAddress !== '127.0.0.1' && $ipAddress !== '::1') {
 $ipOrderExists = Order::where('ip_address', $ipAddress)
 ->where('status', '!=', 'incomplete')
 ->where('created_at', '>=', $limitTime)
 ->exists();

 if ($ipOrderExists) {
 return [
 'allowed' => false,
 'message' => 'আজকে আপনার ইন্টারনেট সংযোগ থেকে ইতিমধ্যে একটি অর্ডার করা হয়েছে।'
 ];
 }
 }

 // 2. Check Device token (Same Device)
 if (!empty($deviceToken) && $deviceToken !== 'admin_created' && $deviceToken !== 'unknown') {
 $deviceOrderExists = Order::where('device_token', $deviceToken)
 ->where('status', '!=', 'incomplete')
 ->where('created_at', '>=', $limitTime)
 ->exists();

 if ($deviceOrderExists) {
 return [
 'allowed' => false,
 'message' => 'আজকে আপনার এই ডিভাইস থেকে ইতিমধ্যে একটি অর্ডার করা হয়েছে।'
 ];
 }
 }

 // 3. Check Phone number (Same Phone Number)
 if (!empty($phone)) {
 $normalizedInputPhone = self::normalizePhone($phone);
 if (!empty($normalizedInputPhone)) {
 $recentOrders = Order::where('status', '!=', 'incomplete')
 ->where('created_at', '>=', $limitTime)
 ->get(['id', 'shipping_address']);

 foreach ($recentOrders as $recentOrder) {
 $existingPhone = $recentOrder->shipping_address['phone'] ?? null;
 if ($existingPhone && self::normalizePhone($existingPhone) === $normalizedInputPhone) {
 return [
 'allowed' => false,
 'message' => 'আজকে এই মোবাইল নম্বর দিয়ে ইতিমধ্যে একটি অর্ডার করা হয়েছে।'
 ];
 }
 }
 }
 }

 return null;
 }
}
