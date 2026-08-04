<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use App\Models\Product;
use App\Models\OrderItem;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OrderController extends Controller
{
 public function index(Request $request)
 {
 $query = Order::with('user', 'orderItems');

 // Search filter
 if ($request->filled('q')) {
 $q = $request->q;
 $query->where(function ($sub) use ($q) {
 $sub->where('order_no', 'like', "%{$q}%")
 ->orWhere('shipping_address->first_name', 'like', "%{$q}%")
 ->orWhere('shipping_address->last_name', 'like', "%{$q}%")
 ->orWhere('shipping_address->phone', 'like', "%{$q}%")
 ->orWhere('shipping_address->email', 'like', "%{$q}%")
 ->orWhere('shipping_address->address', 'like', "%{$q}%")
 ->orWhereHas('user', function ($uQuery) use ($q) {
 $uQuery->where('name', 'like', "%{$q}%")
 ->orWhere('email', 'like', "%{$q}%");
 });
 });
 }

 // Status filter
 if ($request->filled('status')) {
 $query->where('status', $request->status);
 }

 // Fraud status filter
 if ($request->filled('fraud_status')) {
 switch ($request->fraud_status) {
 case 'suspicious':
 $query->where(function($q) {
 $q->where('fraud_score', '>=', 45)
 ->orWhere('is_fake', true);
 });
 break;
 case 'fake':
 $query->where('is_fake', true);
 break;
 case 'clean':
 $query->where('is_fake', false)
 ->where('fraud_score', '<', 45);
 break;
 }
 }

 // Calculate counts for stats cards
 $stats = [
 'total' => Order::where('status', '!=', 'incomplete')->count(),
 'suspicious' => Order::where('status', '!=', 'incomplete')
 ->where(function($q) {
 $q->where('fraud_score', '>=', 45)->orWhere('is_fake', true);
 })->count(),
 'fake' => Order::where('status', '!=', 'incomplete')->where('is_fake', true)->count(),
 'incomplete' => Order::where('status', 'incomplete')->count(),
 ];

 $orders = $query->latest()->paginate(15)->withQueryString();

 if ($request->ajax() || $request->expectsJson() || $request->header('X-Alpine-Ajax')) {
 return response()->json([
 'success' => true,
 'html' => view('admin.orders._table', compact('orders'))->render(),
 'stats' => $stats,
 'total' => $orders->total()
 ]);
 }

 return view('admin.orders.index', compact('orders', 'stats'));
 }

 public function show(Order $order)
 {
 $order->load('user', 'orderItems.product', 'payment');
 return view('admin.orders.show', compact('order'));
 }

 public function update(Request $request, Order $order)
 {
 $request->validate(['status' => 'required|in:pending,confirmed,processing,shipped,delivered,cancelled,incomplete']);
 $order->update(['status' => $request->status]);

 if ($request->status === 'delivered' && $order->payment) {
 $order->payment->update(['status' => 'paid']);
 $order->update(['payment_status' => 'paid']);
 }

 if ($request->ajax() || $request->wantsJson()) {
 return response()->json([
 'success' => true,
 'status' => $order->status,
 'payment_status' => $order->payment_status,
 'message' => "Order #{$order->order_no} status updated to " . ucfirst($order->status) . "."
 ]);
 }

 return back()->with('success', 'Order status updated successfully.');
 }

 public function create()
 {
 $products = Product::where('status', true)->orderBy('name')->get();
 $customers = User::where('is_admin', false)->orderBy('name')->get();
 return view('admin.orders.create', compact('products', 'customers'));
 }

 public function store(Request $request)
 {
 $request->validate([
 'customer_type' => 'required|in:guest,registered',
 'user_id' => 'required_if:customer_type,registered|nullable|exists:users,id',
 'name' => 'required_if:customer_type,guest|nullable|string|max:200',
 'email' => 'required_if:customer_type,guest|nullable|email|max:200',
 'phone' => 'required|string|max:20',
 'address' => 'required|string',
 'shipping_area' => 'required|in:inside,outside',
 'payment_method' => 'required|in:cod,bkash,nagad,bank_transfer',
 'payment_status' => 'required|in:pending,paid,failed',
 'discount' => 'nullable|numeric|min:0',
 'shipping_charge' => 'nullable|numeric|min:0',
 'notes' => 'nullable|string',
 'products' => 'required|array|min:1',
 'products.*.product_id' => 'required|exists:products,id',
 'products.*.quantity' => 'required|integer|min:1',
 ]);

 $discount = $request->discount ?? 0;
 $shipping = $request->shipping_charge;

 // Fetch products and calculate subtotal
 $subtotal = 0;
 $orderItemsData = [];

 foreach ($request->products as $item) {
 $product = Product::findOrFail($item['product_id']);
 $qty = intval($item['quantity']);
 $price = $product->display_price;
 $itemSubtotal = $price * $qty;
 
 $subtotal += $itemSubtotal;
 $orderItemsData[] = [
 'product_id' => $product->id,
 'price' => $price,
 'quantity' => $qty,
 'subtotal' => $itemSubtotal,
 ];
 }

 // Determine shipping charge if not custom specified
 if ($shipping === null || $shipping === '') {
 $shippingInside = getSetting('shipping_charge_inside', 60);
 $shippingOutside = getSetting('shipping_charge_outside', 120);
 $freeShippingAbove = getSetting('free_shipping_above', 3000);
 
 $subtotalAfterDiscount = $subtotal - $discount;
 if ($subtotalAfterDiscount >= $freeShippingAbove) {
 $shipping = 0;
 } else {
 $shipping = $request->shipping_area === 'inside' ? $shippingInside : $shippingOutside;
 }
 }

 $total = $subtotal - $discount + $shipping;

 // Set customer info
 $userId = null;
 $firstName = '';
 $lastName = '';
 $email = '';

 if ($request->customer_type === 'registered') {
 $user = User::findOrFail($request->user_id);
 $userId = $user->id;
 $firstName = explode(' ', $user->name, 2)[0] ?? '';
 $lastName = explode(' ', $user->name, 2)[1] ?? '';
 $email = $user->email;
 } else {
 $firstName = explode(' ', $request->name, 2)[0] ?? '';
 $lastName = explode(' ', $request->name, 2)[1] ?? '';
 $email = $request->email;
 }

 \Illuminate\Support\Facades\DB::beginTransaction();
 try {
 $order = Order::create([
 'user_id' => $userId,
 'order_no' => Order::generateOrderNo(),
 'subtotal' => $subtotal,
 'discount' => $discount,
 'shipping_charge' => $shipping,
 'total' => $total,
 'status' => 'pending',
 'payment_method' => $request->payment_method,
 'payment_status' => $request->payment_status,
 'shipping_address' => [
 'first_name' => $firstName,
 'last_name' => $lastName,
 'email' => $email,
 'phone' => $request->phone,
 'address' => $request->address,
 'city' => $request->shipping_area === 'inside' ? 'Dhaka' : 'Outside Dhaka',
 'postcode' => '',
 ],
 'notes' => $request->notes,
 'ip_address' => $request->ip(),
 'device_token' => 'admin_created',
 ]);

 // Save order items
 foreach ($orderItemsData as $itemData) {
 $itemData['order_id'] = $order->id;
 OrderItem::create($itemData);
 }

 // Create Payment record
 Payment::create([
 'order_id' => $order->id,
 'amount' => $total,
 'method' => $request->payment_method,
 'status' => $request->payment_status,
 'transaction_id' => $request->payment_method !== 'cod' ? 'MANUAL' . strtoupper(Str::random(8)) : null,
 ]);

 \Illuminate\Support\Facades\DB::commit();
 return redirect()->route('admin.orders.index')->with('success', 'Order created successfully.');
 } catch (\Exception $e) {
 \Illuminate\Support\Facades\DB::rollBack();
 return back()->with('error', 'Error: ' . $e->getMessage())->withInput();
 }
 }

    public function toggleFake(Order $order)
    {
        $order->update([
            'is_fake' => !$order->is_fake
        ]);
        
        $message = $order->is_fake 
            ? 'Order marked as suspicious.' 
            : 'Order marked as valid.';
        
        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'is_fake' => $order->is_fake,
                'message' => $message
            ]);
        }

        return back()->with('success', $message);
    }

 public function bulkAction(Request $request)
 {
 $request->validate([
 'order_ids' => 'required|array',
 'order_ids.*' => 'exists:orders,id',
 'action' => 'required|string|in:mark_fake,mark_legitimate,cancel,delete,status_pending,status_confirmed,status_processing,status_shipped,status_delivered',
 ]);

 $orderIds = $request->order_ids;
 $action = $request->action;
 $count = 0;

 if ($action === 'delete') {
 if (auth()->user()->isManager()) {
 return back()->with('error', 'Managers are not authorized to delete orders.');
 }
 if (!auth()->user()->isSuperAdmin()) {
 return back()->with('error', 'Only Super Admins are authorized to delete orders.');
 }

 \Illuminate\Support\Facades\DB::transaction(function() use ($orderIds, &$count) {
 \App\Models\OrderItem::whereIn('order_id', $orderIds)->delete();
 \App\Models\Payment::whereIn('order_id', $orderIds)->delete();
 $count = Order::whereIn('id', $orderIds)->delete();
 });
 return back()->with('success', "Successfully deleted {$count} order(s).");
 }

 if ($action === 'mark_fake') {
 $count = Order::whereIn('id', $orderIds)->update(['is_fake' => true]);
 return back()->with('success', "Successfully marked {$count} order(s) as fake.");
 }

 if ($action === 'mark_legitimate') {
 $count = Order::whereIn('id', $orderIds)->update(['is_fake' => false, 'fraud_score' => 0]);
 return back()->with('success', "Successfully marked {$count} order(s) as valid.");
 }

 if ($action === 'cancel') {
 $count = Order::whereIn('id', $orderIds)->update(['status' => 'cancelled']);
 return back()->with('success', "Successfully cancelled {$count} order(s).");
 }

 if (str_starts_with($action, 'status_')) {
 $status = substr($action, 7);
 $count = Order::whereIn('id', $orderIds)->update(['status' => $status]);
 
 if ($status === 'delivered') {
 \App\Models\Payment::whereIn('order_id', $orderIds)->update(['status' => 'paid']);
 Order::whereIn('id', $orderIds)->update(['payment_status' => 'paid']);
 }
 
 return back()->with('success', "Successfully updated status for {$count} order(s).");
 }

 return back()->with('error', 'Invalid action selected.');
 }

 public function destroy(Order $order)
 {
 if (auth()->user()->isManager()) {
 return redirect()->route('admin.orders.index')->with('error', 'Managers are not authorized to delete orders.');
 }
 if (!auth()->user()->isSuperAdmin()) {
 return redirect()->route('admin.orders.index')->with('error', 'Only Super Admins are authorized to delete orders.');
 }

 \Illuminate\Support\Facades\DB::transaction(function() use ($order) {
 \App\Models\OrderItem::where('order_id', $order->id)->delete();
 \App\Models\Payment::where('order_id', $order->id)->delete();
 $order->delete();
 });

 return redirect()->route('admin.orders.index')->with('success', 'Order deleted successfully.');
 }

 public function fakeGeneratorForm()
 {
 return view('admin.orders.fake_generator');
 }

 public function generateFake(Request $request)
 {
 $request->validate([
 'count' => 'required|integer|min:1|max:100',
 'status' => 'required|in:pending,confirmed,processing,shipped,delivered,cancelled',
 ]);

 $count = (int) $request->count;
 $status = $request->status;

 $products = Product::where('status', true)->get();
 if ($products->isEmpty()) {
 return back()->with('error', 'No active products found to create order.');
 }

 for ($i = 0; $i < $count; $i++) {
 $product = $products->random();
 $subtotal = $product->display_price;
 $shippingCharge = 60; // standard inside dhaka
 $total = $subtotal + $shippingCharge;

 $order = Order::create([
 'order_no' => 'GLM-FAKE-' . strtoupper(Str::random(8)),
 'subtotal' => $subtotal,
 'discount' => 0,
 'shipping_charge' => $shippingCharge,
 'total' => $total,
 'status' => $status,
 'payment_method' => 'cod',
 'payment_status' => $status === 'delivered' ? 'paid' : 'pending',
 'shipping_address' => [
 'first_name' => 'Fake',
 'last_name' => 'Customer ' . ($i + 1),
 'phone' => '01700000000',
 'email' => 'fake' . $i . '@example.com',
 'address' => 'Fake Road, Dhaka',
 'city' => 'Dhaka',
 ],
 'is_fake' => true,
 ]);

 OrderItem::create([
 'order_id' => $order->id,
 'product_id' => $product->id,
 'quantity' => 1,
 'price' => $product->display_price,
 'subtotal' => $product->display_price,
 ]);
 }

 return redirect()->route('admin.orders.index')->with('success', "Successfully generated {$count} fake order(s).");
 }

 public function clearFake()
 {
 \Illuminate\Support\Facades\DB::transaction(function() {
 $fakeOrderIds = Order::where('is_fake', true)->pluck('id');
 OrderItem::whereIn('order_id', $fakeOrderIds)->delete();
 Payment::whereIn('order_id', $fakeOrderIds)->delete();
 Order::whereIn('id', $fakeOrderIds)->delete();
 });

 return redirect()->route('admin.orders.index')->with('success', 'All fake orders deleted successfully.');
 }
}
