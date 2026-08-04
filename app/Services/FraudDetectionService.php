<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Str;

class FraudDetectionService
{
 /**
 * Analyze an order for potential fraud and calculate risk score.
 *
 * @param Order $order
 * @return array
 */
 public function analyze(Order $order): array
 {
 $score = 0;
 $reasons = [];
 $ip = $order->ip_address;
 $deviceToken = $order->device_token;
 
 $shipping = $order->shipping_address;
 $phone = $shipping['phone'] ?? '';
 $name = trim(($shipping['first_name'] ?? '') . ' ' . ($shipping['last_name'] ?? ''));
 $email = $shipping['email'] ?? '';
 $address = $shipping['address'] ?? '';
 
 // 1. IP Order Velocity (Last 24 Hours)
 if ($ip && $ip !== '127.0.0.1' && $ip !== '::1') {
 $ipOrderCount = Order::where('ip_address', $ip)
 ->where('id', '!=', $order->id)
 ->where('status', '!=', 'incomplete')
 ->where('created_at', '>=', now()->subHours(24))
 ->count();

 if ($ipOrderCount >= 5) {
 $score += 50;
 $reasons[] = "Extreme IP Order Velocity: {$ipOrderCount} other orders placed from IP {$ip} in the last 24h.";
 } elseif ($ipOrderCount >= 2) {
 $score += 25;
 $reasons[] = "Moderate IP Order Velocity: {$ipOrderCount} other orders placed from IP {$ip} in the last 24h.";
 }
 }

 // 2. Device Order Velocity (Last 24 Hours)
 if ($deviceToken && $deviceToken !== 'admin_created' && $deviceToken !== 'unknown') {
 $deviceOrderCount = Order::where('device_token', $deviceToken)
 ->where('id', '!=', $order->id)
 ->where('status', '!=', 'incomplete')
 ->where('created_at', '>=', now()->subHours(24))
 ->count();

 if ($deviceOrderCount >= 4) {
 $score += 60;
 $reasons[] = "Extreme Device Order Velocity: {$deviceOrderCount} other orders placed from this device in the last 24h.";
 } elseif ($deviceOrderCount >= 2) {
 $score += 30;
 $reasons[] = "Moderate Device Order Velocity: {$deviceOrderCount} other orders placed from this device in the last 24h.";
 }
 }

 // 3. Name Suspicious Patterns
 if (!empty($name)) {
 $lowerName = strtolower($name);
 $suspiciousNameKeywords = ['test', 'demo', 'asdf', 'dummy', 'admin', 'null', 'guest', 'abcd', '1234', 'user', 'owner'];
 foreach ($suspiciousNameKeywords as $keyword) {
 if (str_contains($lowerName, $keyword)) {
 $score += 25;
 $reasons[] = "Suspicious customer name contains keyword: '{$keyword}'.";
 break;
 }
 }
 if (strlen($name) < 4) {
 $score += 15;
 $reasons[] = "Customer name is abnormally short ('{$name}').";
 }
 } else {
 $score += 30;
 $reasons[] = "Customer name is empty.";
 }

 // 4. Phone Number Anomalies (Bangladesh Standard Format)
 if (!empty($phone)) {
 $cleanPhone = OrderLimitService::normalizePhone($phone);
 
 // Standard BD mobile length check (should be 11 digits after normalization)
 if (strlen($cleanPhone) !== 11) {
 $score += 30;
 $reasons[] = "Invalid mobile number length: expected 11 digits, got " . strlen($cleanPhone) . " digits.";
 } else {
 // Check prefix
 $validPrefixes = ['013', '014', '015', '016', '017', '018', '019'];
 $prefix = substr($cleanPhone, 0, 3);
 if (!in_array($prefix, $validPrefixes)) {
 $score += 25;
 $reasons[] = "Suspicious mobile prefix '{$prefix}'. Standard BD prefixes are " . implode(', ', $validPrefixes) . ".";
 }
 }

 // Check for repeated pattern or sequence
 if (preg_match('/(\d)\1{5,}/', $cleanPhone)) { // Same digit repeated 6 or more times
 $score += 20;
 $reasons[] = "Repeated digit sequence in phone number (e.g. 000000).";
 }
 if (str_contains($cleanPhone, '123456') || str_contains($cleanPhone, '654321')) {
 $score += 20;
 $reasons[] = "Sequential numbers in phone number.";
 }

 // Duplicate Phone Number usage recently (last 48 hours)
 $duplicatePhoneCount = Order::where('id', '!=', $order->id)
 ->where('status', '!=', 'incomplete')
 ->where('created_at', '>=', now()->subHours(48))
 ->where(function ($q) use ($phone) {
 $q->where('shipping_address->phone', $phone)
 ->orWhere('shipping_address->phone', 'like', '%' . substr($phone, -10));
 })
 ->count();

 if ($duplicatePhoneCount >= 2) {
 $score += 40;
 $reasons[] = "High Phone Usage: Phone number used {$duplicatePhoneCount} times in last 48 hours.";
 } elseif ($duplicatePhoneCount == 1) {
 $score += 15;
 $reasons[] = "Recent usage: Phone number was used in another order within last 48 hours.";
 }
 } else {
 $score += 40;
 $reasons[] = "Phone number is empty.";
 }

 // 5. Disposable/Suspicious Email Domains
 if (!empty($email)) {
 $lowerEmail = strtolower($email);
 $disposableDomains = [
 'yopmail.com', 'mailinator.com', 'tempmail.com', '10minutemail.com', 
 'dispostable.com', 'guerrillamail.com', 'throwawaymail.com', 'sharklasers.com',
 'getairmail.com', 'maildrop.cc', 'temp-mail.org'
 ];
 
 $domain = substr(strrchr($lowerEmail, "@"), 1);
 if (in_array($domain, $disposableDomains)) {
 $score += 40;
 $reasons[] = "Disposable email domain detected: '@{$domain}'.";
 }
 
 if ($email === 'guest@shohojkena.com' && $order->payment_method === 'cod') {
 $score += 10; // Default placeholder guest email with COD
 }
 }

 // 6. Address Quality
 if (!empty($address)) {
 $lowerAddress = strtolower($address);
 $addressWords = explode(' ', $lowerAddress);
 if (count($addressWords) < 3 || strlen($address) < 10) {
 $score += 20;
 $reasons[] = "Abnormally short or vague delivery address: '{$address}'.";
 }
 
 $suspiciousAddressKeywords = ['test', 'none', 'na', 'n/a', 'asdf', 'xyz', 'dhaka only', 'dhaka dhaka'];
 foreach ($suspiciousAddressKeywords as $keyword) {
 if ($lowerAddress === $keyword || str_contains($lowerAddress, ' ' . $keyword . ' ') || str_starts_with($lowerAddress, $keyword . ' ')) {
 $score += 25;
 $reasons[] = "Address contains suspicious placeholder: '{$keyword}'.";
 break;
 }
 }
 } else {
 $score += 35;
 $reasons[] = "Delivery address is empty.";
 }

 // 7. Cash On Delivery with High Total
 if ($order->payment_method === 'cod' && $order->total >= 5000) {
 $score += 20;
 $reasons[] = "High value Cash on Delivery (COD) order: " . formatPrice($order->total) . " (Threshold 5,000 BDT).";
 }

 // Limit score to max 100
 $score = min($score, 100);
 
 // Define risk level
 $riskLevel = 'low';
 if ($score >= 60) {
 $riskLevel = 'high';
 } elseif ($score >= 30) {
 $riskLevel = 'medium';
 }

 return [
 'score' => $score,
 'level' => $riskLevel,
 'is_suspicious' => ($score >= 45),
 'is_fake' => ($score >= 45),
 'reasons' => $reasons,
 ];
 }
}
