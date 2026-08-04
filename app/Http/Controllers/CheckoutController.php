<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
 public function index()
 {
 if (auth()->check()) {
 $cartItems = Cart::where('user_id', auth()->id())->with('product.images', 'product.brand')->get();
 } else {
 $sessionCart = session('cart', []);
 $cartItems = collect();
 if (!empty($sessionCart)) {
 $products = Product::whereIn('id', array_keys($sessionCart))->with('images', 'brand')->get()->keyBy('id');
 foreach ($sessionCart as $productId => $quantity) {
 if (isset($products[$productId])) {
 $cartItem = new Cart([
 'product_id' => $productId,
 'quantity' => $quantity,
 ]);
 $cartItem->id = $productId;
 $cartItem->setRelation('product', $products[$productId]);
 $cartItems->push($cartItem);
 }
 }
 }
 }

 if ($cartItems->isEmpty()) {
 return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
 }

 $subtotal = $cartItems->sum(fn($item) => $item->product->display_price * $item->quantity);
 $discount = 0;
 $appliedCoupon = session('coupon');
 if ($appliedCoupon) {
 $discount = $appliedCoupon->type === 'percent'
 ? ($subtotal * $appliedCoupon->value) / 100
 : min($appliedCoupon->value, $subtotal);
 }

 $defaultArea = 'inside';
 if (auth()->check() && auth()->user()->city && strtolower(auth()->user()->city) !== 'dhaka') {
 $defaultArea = 'outside';
 }

 $shippingInside = getSetting('shipping_charge_inside', 60);
 $shippingOutside = getSetting('shipping_charge_outside', 120);
 $freeShippingAbove = getSetting('free_shipping_above', 3000);

 $isFreeShipping = ($subtotal - $discount) >= $freeShippingAbove;
 $shipping = 0;
 if (!$isFreeShipping) {
 $shipping = $defaultArea === 'outside' ? $shippingOutside : $shippingInside;
 }

 $total = $subtotal - $discount + $shipping;

 $user = auth()->user();

 return view('customer.checkout.index', compact('cartItems', 'subtotal', 'discount', 'shipping', 'total', 'user', 'defaultArea'));
 }

 public function store(Request $request)
 {
 $request->validate([
 'name' => 'required|string|max:200',
 'email' => 'nullable|email|max:200',
 'phone' => 'required|string|max:20',
 'address' => 'required|string',
 'shipping_area' => 'required|in:inside,outside',
 'payment_method' => 'required|in:cod,bkash,nagad,bank_transfer',
 'notes' => 'nullable|string',
 'transaction_id' => 'nullable|required_if:payment_method,bkash,nagad|string',
 ]);

 // Enforcement of order limit features (1 order per device, IP, and phone number per 24 hours)
 $limitCheck = \App\Services\OrderLimitService::validateOrderLimit($request);
 if ($limitCheck && !$limitCheck['allowed']) {
 if ($request->expectsJson()) {
 return response()->json([
 'success' => false,
 'message' => $limitCheck['message']
 ], 422);
 }
 return back()->with('error', $limitCheck['message'])->withInput();
 }

 if (auth()->check()) {
 $cartItems = Cart::where('user_id', auth()->id())->with('product')->get();
 } else {
 $sessionCart = session('cart', []);
 $cartItems = collect();
 if (!empty($sessionCart)) {
 $products = Product::whereIn('id', array_keys($sessionCart))->get()->keyBy('id');
 foreach ($sessionCart as $productId => $quantity) {
 if (isset($products[$productId])) {
 $cartItem = new Cart([
 'product_id' => $productId,
 'quantity' => $quantity,
 ]);
 $cartItem->setRelation('product', $products[$productId]);
 $cartItems->push($cartItem);
 }
 }
 }
 }

 if ($cartItems->isEmpty()) {
 if ($request->expectsJson()) {
 return response()->json([
 'success' => false,
 'message' => 'Your cart is empty.'
 ], 422);
 }
 return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
 }

 $subtotal = $cartItems->sum(fn($item) => $item->product->display_price * $item->quantity);
 $discount = 0;
 $couponId = null;
 $appliedCoupon = session('coupon');
 if ($appliedCoupon) {
 $discount = $appliedCoupon->type === 'percent'
 ? ($subtotal * $appliedCoupon->value) / 100
 : min($appliedCoupon->value, $subtotal);
 $couponId = $appliedCoupon->id;
 }
 $shippingInside = getSetting('shipping_charge_inside', 60);
 $shippingOutside = getSetting('shipping_charge_outside', 120);
 $freeShippingAbove = getSetting('free_shipping_above', 3000);
 $isFreeShipping = ($subtotal - $discount) >= $freeShippingAbove;

 $shipping = 0;
 if (!$isFreeShipping) {
 $shipping = $request->shipping_area === 'outside' ? $shippingOutside : $shippingInside;
 }
 $total = $subtotal - $discount + $shipping;

 DB::beginTransaction();
 try {
 $incompleteOrderId = session('incomplete_order_id');
 $order = null;
 if ($incompleteOrderId) {
 $order = Order::where('id', $incompleteOrderId)->where('status', 'incomplete')->first();
 }

 if ($order) {
 $order->update([
 'user_id' => auth()->id(),
 'subtotal' => $subtotal,
 'discount' => $discount,
 'shipping_charge' => $shipping,
 'total' => $total,
 'status' => 'pending',
 'payment_method' => $request->payment_method,
 'payment_status' => 'pending',
 'shipping_address' => [
 'first_name' => explode(' ', $request->name, 2)[0] ?? '',
 'last_name' => explode(' ', $request->name, 2)[1] ?? '',
 'email' => $request->email ?? (auth()->check() ? auth()->user()->email : 'guest@shohojkena.com'),
 'phone' => $request->phone,
 'address' => $request->address,
 'city' => $request->shipping_area === 'inside' ? 'Dhaka' : 'Outside Dhaka',
 'postcode' => auth()->check() && auth()->user()->postcode ? auth()->user()->postcode : '',
 ],
 'notes' => $request->notes,
 'coupon_id' => $couponId,
 'ip_address' => $request->ip(),
 'device_token' => $request->cookie('device_token'),
 ]);
 OrderItem::where('order_id', $order->id)->delete();
 } else {
 $order = Order::create([
 'user_id' => auth()->id(),
 'order_no' => Order::generateOrderNo(),
 'subtotal' => $subtotal,
 'discount' => $discount,
 'shipping_charge' => $shipping,
 'total' => $total,
 'status' => 'pending',
 'payment_method' => $request->payment_method,
 'payment_status' => 'pending',
 'shipping_address' => [
 'first_name' => explode(' ', $request->name, 2)[0] ?? '',
 'last_name' => explode(' ', $request->name, 2)[1] ?? '',
 'email' => $request->email ?? (auth()->check() ? auth()->user()->email : 'guest@shohojkena.com'),
 'phone' => $request->phone,
 'address' => $request->address,
 'city' => $request->shipping_area === 'inside' ? 'Dhaka' : 'Outside Dhaka',
 'postcode' => auth()->check() && auth()->user()->postcode ? auth()->user()->postcode : '',
 ],
 'notes' => $request->notes,
 'coupon_id' => $couponId,
 'ip_address' => $request->ip(),
 'device_token' => $request->cookie('device_token'),
 ]);
 }

 foreach ($cartItems as $item) {
 OrderItem::create([
 'order_id' => $order->id,
 'product_id' => $item->product_id,
 'price' => $item->product->display_price,
 'quantity' => $item->quantity,
 'subtotal' => $item->product->display_price * $item->quantity,
 ]);
 $item->product->decrement('stock_quantity', $item->quantity);
 }

 Payment::create([
 'order_id' => $order->id,
 'amount' => $total,
 'method' => $request->payment_method,
 'transaction_id' => $request->transaction_id,
 'status' => 'pending',
 ]);

 if ($appliedCoupon) {
 Coupon::where('id', $appliedCoupon->id)->increment('used_count');
 }

 if (auth()->check()) {
 Cart::where('user_id', auth()->id())->delete();
 } else {
 session()->forget('cart');
 }
 session()->forget('coupon');
 session()->forget('incomplete_order_id');
 session()->forget('checkout_email_verified');

 DB::commit();

 session(['last_placed_order_no' => $order->order_no]);

 if ($request->expectsJson()) {
 return response()->json([
 'success' => true,
 'order_no' => $order->order_no,
 'redirect' => route('checkout.success', $order->order_no),
 'message' => 'Your order has been placed successfully!'
 ]);
 }

 return redirect()->route('checkout.success', $order->order_no)->with('success', 'Your order has been placed successfully!');
 } catch (\Exception $e) {
 DB::rollBack();
 if ($request->expectsJson()) {
 return response()->json([
 'success' => false,
 'message' => 'An error occurred: ' . $e->getMessage()
 ], 500);
 }
 return back()->with('error', 'An error occurred. Please try again.')->withInput();
 }
 }

 public function saveAbandonedLead(Request $request)
 {
 $request->validate([
 'name' => 'nullable|string|max:200',
 'email' => 'nullable|email|max:200',
 'phone' => 'nullable|string|max:20',
 'address' => 'nullable|string',
 'shipping_area' => 'required|in:inside,outside',
 'payment_method' => 'required|in:cod,bkash,nagad,bank_transfer',
 'notes' => 'nullable|string',
 ]);

 if (auth()->check()) {
 $cartItems = Cart::where('user_id', auth()->id())->with('product')->get();
 } else {
 $sessionCart = session('cart', []);
 $cartItems = collect();
 if (!empty($sessionCart)) {
 $products = Product::whereIn('id', array_keys($sessionCart))->get()->keyBy('id');
 foreach ($sessionCart as $productId => $quantity) {
 if (isset($products[$productId])) {
 $cartItem = new Cart([
 'product_id' => $productId,
 'quantity' => $quantity,
 ]);
 $cartItem->setRelation('product', $products[$productId]);
 $cartItems->push($cartItem);
 }
 }
 }
 }

 if ($cartItems->isEmpty()) {
 return response()->json(['success' => false, 'message' => 'Cart is empty.']);
 }

 $subtotal = $cartItems->sum(fn($item) => $item->product->display_price * $item->quantity);
 $discount = 0;
 $couponId = null;
 $appliedCoupon = session('coupon');
 if ($appliedCoupon) {
 $discount = $appliedCoupon->type === 'percent'
 ? ($subtotal * $appliedCoupon->value) / 100
 : min($appliedCoupon->value, $subtotal);
 $couponId = $appliedCoupon->id;
 }
 $shippingInside = getSetting('shipping_charge_inside', 60);
 $shippingOutside = getSetting('shipping_charge_outside', 120);
 $freeShippingAbove = getSetting('free_shipping_above', 3000);
 $isFreeShipping = ($subtotal - $discount) >= $freeShippingAbove;

 $shipping = 0;
 if (!$isFreeShipping) {
 $shipping = $request->shipping_area === 'outside' ? $shippingOutside : $shippingInside;
 }
 $total = $subtotal - $discount + $shipping;

 DB::beginTransaction();
 try {
 $incompleteOrderId = session('incomplete_order_id');
 $order = null;
 if ($incompleteOrderId) {
 $order = Order::where('id', $incompleteOrderId)->where('status', 'incomplete')->first();
 }

 if (!$order) {
 $order = new Order();
 $order->order_no = Order::generateOrderNo();
 }

 $order->fill([
 'user_id' => auth()->id(),
 'subtotal' => $subtotal,
 'discount' => $discount,
 'shipping_charge' => $shipping,
 'total' => $total,
 'status' => 'incomplete',
 'payment_method' => $request->payment_method,
 'payment_status' => 'pending',
 'shipping_address' => [
 'first_name' => explode(' ', $request->name ?? '', 2)[0] ?? '',
 'last_name' => explode(' ', $request->name ?? '', 2)[1] ?? '',
 'email' => $request->email ?? (auth()->check() ? auth()->user()->email : 'guest@shohojkena.com'),
 'phone' => $request->phone ?? '',
 'address' => $request->address ?? '',
 'city' => $request->shipping_area === 'inside' ? 'Dhaka' : 'Outside Dhaka',
 'postcode' => auth()->check() && auth()->user()->postcode ? auth()->user()->postcode : '',
 ],
 'notes' => $request->notes,
 'coupon_id' => $couponId,
 ]);
 $order->save();

 OrderItem::where('order_id', $order->id)->delete();
 foreach ($cartItems as $item) {
 OrderItem::create([
 'order_id' => $order->id,
 'product_id' => $item->product_id,
 'price' => $item->product->display_price,
 'quantity' => $item->quantity,
 'subtotal' => $item->product->display_price * $item->quantity,
 ]);
 }

 session(['incomplete_order_id' => $order->id]);
 DB::commit();

 return response()->json(['success' => true, 'order_id' => $order->id, 'order_no' => $order->order_no]);
 } catch (\Exception $e) {
 DB::rollBack();
 return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
 }
 }

 public function success($orderNo)
 {
 if (auth()->check()) {
 $order = Order::where('order_no', $orderNo)->where('user_id', auth()->id())->with('orderItems.product')->firstOrFail();
 } else {
 // Verify that the guest is viewing the order they just placed to prevent unauthorized access
 if (session('last_placed_order_no') !== $orderNo) {
 abort(403, 'Unauthorized access to guest order details.');
 }
 $order = Order::where('order_no', $orderNo)->whereNull('user_id')->with('orderItems.product')->firstOrFail();
 }
 return view('customer.checkout.success', compact('order'));
 }

 public function buyNow(Request $request, $id)
 {
    $id = (int) $id;
    $product = Product::find($id);
    if (!$product && $id < 100000) {
        $product = Product::find($id + 100000);
    }
    if (!$product) {
        return redirect()->back()->with('error', 'Product not found.');
    }

 if ($product->stock_quantity < 1) {
 return redirect()->back()->with('error', 'Item is currently out of stock.');
 }

 $qty = max(1, (int) $request->get('qty', 1));
 if ($qty > $product->stock_quantity) {
 $qty = $product->stock_quantity;
 }

 if (auth()->check()) {
 $cart = Cart::where('user_id', auth()->id())
 ->where('product_id', $id)
 ->first();

 if ($cart) {
 $cart->update(['quantity' => $qty]);
 } else {
 Cart::create([
 'user_id' => auth()->id(),
 'product_id' => $id,
 'quantity' => $qty,
 ]);
 }
 } else {
 $cart = session('cart', []);
 $cart[$id] = $qty;
 session(['cart' => $cart]);
 }

 return redirect()->route('checkout.index');
 }

    public function buyComboNow(Request $request)
    {
        $idsParam = $request->input('ids') ?? $request->input('product_ids') ?? $request->get('ids') ?? $request->get('product_ids');
        if (is_string($idsParam)) {
            $productIds = array_filter(array_map('intval', explode(',', $idsParam)));
        } elseif (is_array($idsParam)) {
            $productIds = array_filter(array_map('intval', $idsParam));
        } else {
            $productIds = [];
        }

        if (empty($productIds)) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => 'No combo products selected.'], 400);
            }
            return redirect()->route('products.index')->with('error', 'No combo products selected.');
        }

        $addedCount = 0;
        if (auth()->check()) {
            $userId = auth()->id();
            foreach ($productIds as $productId) {
                $product = Product::find($productId);
                if (!$product || $product->stock_quantity < 1) continue;

                $cart = Cart::where('user_id', $userId)->where('product_id', $productId)->first();
                if ($cart) {
                    $cart->increment('quantity', 1);
                } else {
                    Cart::create([
                        'user_id' => $userId,
                        'product_id' => $productId,
                        'quantity' => 1,
                    ]);
                }
                $addedCount++;
            }
        } else {
            $cart = session('cart', []);
            foreach ($productIds as $productId) {
                $product = Product::find($productId);
                if (!$product || $product->stock_quantity < 1) continue;

                $currentQty = $cart[$productId] ?? 0;
                $cart[$productId] = $currentQty + 1;
                $addedCount++;
            }
            session(['cart' => $cart]);
        }

        session()->save();

        if ($addedCount === 0) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Selected combo items are currently out of stock.'], 400);
            }
            return redirect()->route('products.index')->with('error', 'Selected combo items are currently out of stock.');
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'redirect' => route('checkout.index'),
                'cart_count' => cartCount(),
            ]);
        }

        return redirect()->route('checkout.index');
    }

 public function sendOtp(Request $request)
 {
 $request->validate([
 'email' => 'required|email|max:200',
 ]);

 $otp = rand(100000, 999999);
 
 // Store OTP in session with 10-minute expiry
 session([
 'checkout_otp' => $otp,
 'checkout_otp_email' => $request->email,
 'checkout_otp_expires_at' => now()->addMinutes(10),
 ]);

 try {
 // Send the OTP mail using our CheckoutOtpMail mailable
 \Illuminate\Support\Facades\Mail::to($request->email)
 ->send(new \App\Mail\CheckoutOtpMail($otp));
 
 return response()->json([
 'success' => true,
 'message' => 'An OTP has been sent to your email.'
 ]);
 } catch (\Exception $e) {
 \Illuminate\Support\Facades\Log::error("Failed to send checkout OTP: " . $e->getMessage());
 return response()->json([
 'success' => false,
 'message' => 'Failed to send verification code. Please try again.'
 ], 500);
 }
 }

 public function verifyOtp(Request $request)
 {
 $request->validate([
 'email' => 'required|email',
 'otp' => 'required|string|size:6',
 ]);

 $savedOtp = session('checkout_otp');
 $savedEmail = session('checkout_otp_email');
 $expiresAt = session('checkout_otp_expires_at');

 if (!$savedOtp || !$savedEmail || !$expiresAt || now()->gt($expiresAt)) {
 return response()->json([
 'success' => false,
 'message' => 'Verification code has expired. Please request a new OTP.'
 ], 422);
 }

 if ($request->email !== $savedEmail || $request->otp !== (string)$savedOtp) {
 return response()->json([
 'success' => false,
 'message' => 'Incorrect verification code. Please enter the correct code.'
 ], 422);
 }

 // Save verification flag in session
 session(['checkout_email_verified' => $request->email]);

 // Clean up OTP session data
 session()->forget(['checkout_otp', 'checkout_otp_email', 'checkout_otp_expires_at']);

 return response()->json([
 'success' => true,
 'message' => 'Email verified successfully.'
 ]);
 }
}
