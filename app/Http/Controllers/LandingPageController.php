<?php

namespace App\Http\Controllers;

use App\Models\LandingPage;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LandingPageController extends Controller
{
 /**
 * Show the landing page.
 */
 public function show($slug)
 {
 $landingPage = LandingPage::where('slug', $slug)
 ->where('status', true)
 ->with(['product.images'])
 ->firstOrFail();

 $product = $landingPage->product;
 if (!$product) {
 abort(404, 'Product associated with this landing page not found.');
 }

 // Determine price, discount, and gallery images
 $displayPrice = $landingPage->display_price;
 $originalPrice = $landingPage->original_price;
 $discountPercentage = $landingPage->discount_percentage;

 // Custom shipping charge or fallbacks
 $shippingInside = $landingPage->shipping_inside_charge ?? getSetting('shipping_charge_inside', 60);
 $shippingOutside = $landingPage->shipping_outside_charge ?? getSetting('shipping_charge_outside', 120);
 $freeShippingAbove = getSetting('free_shipping_above', 3000);

 // Get images: use landing page custom images if set, otherwise product images
 $images = $landingPage->images;
 if (empty($images)) {
 $images = $product->images->pluck('image_path')->toArray();
 if (empty($images)) {
 $images = [$product->primary_image_url];
 }
 }

 // Return the beautiful landing page view
 return view('customer.landing_pages.show', compact(
 'landingPage',
 'product',
 'displayPrice',
 'originalPrice',
 'discountPercentage',
 'shippingInside',
 'shippingOutside',
 'freeShippingAbove',
 'images'
 ));
 }

 /**
 * Handle the single page order submission from the landing page.
 */
 public function placeOrder(Request $request, $slug)
 {
 $landingPage = LandingPage::where('slug', $slug)
 ->where('status', true)
 ->with('product')
 ->firstOrFail();

 $product = $landingPage->product;
 if (!$product) {
 return response()->json([
 'success' => false,
 'message' => 'Associated product not found.'
 ], 404);
 }

    $request->validate([
      'name' => 'required|string|max:200',
      'phone' => 'required|string|min:11|max:20',
      'address' => 'required|string',
      'shipping_area' => 'required|in:inside,outside',
      'quantity' => 'required|integer|min:1|max:100',
      'notes' => 'nullable|string',
    ], [
      'name.required' => 'অনুগ্রহ করে আপনার নাম লিখুন।',
      'phone.required' => '১১ ডিজিটের মোবাইল নম্বর প্রদান করুন।',
      'phone.min' => 'মোবাইল নম্বরটি কমপক্ষে ১১ ডিজিটের হতে হবে।',
      'address.required' => 'আপনার সম্পূর্ণ ডেলিভারি ঠিকানা লিখুন।',
      'shipping_area.required' => 'ডেলিভারি এলাকা নির্বাচন করুন।',
    ]);

    // Stock quantity check
    if ($product->stock_quantity < $request->quantity) {
      return response()->json([
        'success' => false,
        'message' => 'দুঃখিত, স্টকে মাত্র ' . $product->stock_quantity . ' টি পণ্য অবশিষ্ট আছে।'
      ], 422);
    }

 // Enforcement of order limit features (1 order per device, IP, and phone number per 24 hours)
 $limitCheck = \App\Services\OrderLimitService::validateOrderLimit($request);
 if ($limitCheck && !$limitCheck['allowed']) {
 return response()->json([
 'success' => false,
 'message' => $limitCheck['message']
 ], 422);
 }

 // Calculate totals
 $price = $landingPage->display_price;
 $subtotal = $price * $request->quantity;
 
 $shippingInside = $landingPage->shipping_inside_charge ?? getSetting('shipping_charge_inside', 60);
 $shippingOutside = $landingPage->shipping_outside_charge ?? getSetting('shipping_charge_outside', 120);
 $freeShippingAbove = getSetting('free_shipping_above', 3000);

 $isFreeShipping = $subtotal >= $freeShippingAbove;
 $shipping = 0;
 if (!$isFreeShipping) {
 $shipping = $request->shipping_area === 'outside' ? $shippingOutside : $shippingInside;
 }

 $total = $subtotal + $shipping;

 DB::beginTransaction();
 try {
 $order = Order::create([
 'user_id' => auth()->id(),
 'order_no' => Order::generateOrderNo(),
 'subtotal' => $subtotal,
 'discount' => 0.00,
 'shipping_charge' => $shipping,
 'total' => $total,
 'status' => 'pending',
 'payment_method' => 'cod', // Landing page default is Cash on Delivery
 'payment_status' => 'pending',
 'shipping_address' => [
 'first_name' => explode(' ', $request->name, 2)[0] ?? '',
 'last_name' => explode(' ', $request->name, 2)[1] ?? '',
 'email' => auth()->check() ? auth()->user()->email : 'guest@shohojkena.com',
 'phone' => $request->phone,
 'address' => $request->address,
 'city' => $request->shipping_area === 'inside' ? 'Dhaka' : 'Outside Dhaka',
 'postcode' => auth()->check() && auth()->user()->postcode ? auth()->user()->postcode : '',
 ],
 'notes' => $request->notes,
 'coupon_id' => null,
 'ip_address' => $request->ip(),
 'device_token' => $request->cookie('device_token'),
 ]);

 OrderItem::create([
 'order_id' => $order->id,
 'product_id' => $product->id,
 'price' => $price,
 'quantity' => $request->quantity,
 'subtotal' => $subtotal,
 ]);

 // Decrement Stock
 $product->decrement('stock_quantity', $request->quantity);

 // Payment record
 Payment::create([
 'order_id' => $order->id,
 'amount' => $total,
 'method' => 'cod',
 'transaction_id' => null,
 'status' => 'pending',
 ]);

  DB::commit();

  // Set session for guest order page access validation and success flash
  session(['last_placed_order_no' => $order->order_no]);
  session()->flash('success', 'আপনার অর্ডারটি সফলভাবে সম্পন্ন হয়েছে! অর্ডার নম্বর: ' . $order->order_no);

  // Log activity
  try {
    \App\Models\ActivityLog::log('Landing Page Order', "New order {$order->order_no} placed via landing page '{$landingPage->title}' for BDT {$total}", $order);
  } catch(\Exception $e) {}

  return response()->json([
    'success' => true,
    'order_no' => $order->order_no,
    'total' => formatPrice($total),
    'product_name' => $product->name,
    'redirect' => route('checkout.success', $order->order_no),
    'message' => 'আপনার অর্ডারটি সফলভাবে সম্পন্ন হয়েছে! অর্ডার নম্বর: ' . $order->order_no
  ]);

  } catch (\Exception $e) {
  DB::rollBack();
  return response()->json([
  'success' => false,
  'message' => 'Something went wrong: ' . $e->getMessage()
  ], 500);
  }
  }

  /**
   * Fetch live recent order notifications via AJAX.
   */
  public function liveOrders($slug)
  {
    $landingPage = LandingPage::where('slug', $slug)->first();
    if (!$landingPage) {
      return response()->json([]);
    }

    $realOrders = Order::where('status', '!=', 'incomplete')
      ->latest()
      ->take(6)
      ->get()
      ->map(function ($order) {
        $firstName = $order->shipping_address['first_name'] ?? 'গ্রাহক';
        $city = $order->shipping_address['city'] ?? 'ঢাকা';
        return [
          'name' => $firstName,
          'location' => $city,
          'time' => $order->created_at ? $order->created_at->diffForHumans() : 'সম্প্রতি'
        ];
      })
      ->toArray();

    $customPurchases = $landingPage->recent_purchases ?? [];
    $merged = array_merge($realOrders, $customPurchases);

    return response()->json($merged);
  }
}
