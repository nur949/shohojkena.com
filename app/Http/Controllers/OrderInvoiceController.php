<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OrderInvoiceController extends Controller
{
 public function show(Request $request, $orderNo)
 {
 $order = Order::where('order_no', $orderNo)->with('orderItems.product', 'payment')->firstOrFail();

 // Access Authorization Check
 $canAccess = false;
 
 // 1. Admin has access
 if (auth()->check() && auth()->user()->is_admin) {
 $canAccess = true;
 }
 // 2. Registered owner has access
 elseif (auth()->check() && $order->user_id === auth()->id()) {
 $canAccess = true;
 }
 // 3. Guest with valid session matching order no
 elseif ($request->session()->get('last_placed_order_no') === $orderNo) {
 $canAccess = true;
 }

 if (!$canAccess) {
 abort(403, 'Unauthorized access to this invoice.');
 }

 return view('customer.orders.invoice', compact('order'));
 }
}
