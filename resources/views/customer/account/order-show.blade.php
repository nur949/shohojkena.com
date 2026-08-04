@extends('layouts.app')

@section('title', 'Order ' . $order->order_no)

@section('content')
<div class="container-app py-8">
 <nav class="text-sm text-stone-500 mb-4">
 <a href="{{ route('account.dashboard') }}" class="hover:text-rose-500">Account</a> /
 <a href="{{ route('account.orders') }}" class="hover:text-rose-500">Orders</a> /
 <span class="text-stone-800">{{ $order->order_no }}</span>
 </nav>

 <div class="grid lg:grid-cols-[240px_1fr] gap-8">
 @include('customer.account._nav', ['active' => 'orders'])

 <div class="space-y-6">
 <!-- Order status tracker -->
 <div class="card p-6">
 <div class="flex flex-wrap items-center justify-between gap-4 mb-2">
 <div class="flex items-center gap-3">
 <h2 class="text-xl font-bold">{{ $order->order_no }}</h2>
 <a href="{{ route('orders.invoice', $order->order_no) }}" target="_blank" class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-semibold text-rose-600 bg-rose-50 rounded-lg hover:bg-rose-100 transition-colors">
 <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
 Download Invoice 
 </a>
 </div>
 @include('customer.account._status-badge')
 </div>
 <p class="text-sm text-stone-400">Order Date: {{ $order->created_at->format('d M, Y • h:i A') }}</p>

 @php 
 $steps = ['pending', 'confirmed', 'processing', 'shipped', 'delivered'];
 $stepLabels = [
 'pending' => 'Pending',
 'confirmed' => 'Confirmed',
 'processing' => 'Processing',
 'shipped' => 'Shipped',
 'delivered' => 'Delivered',
 ];
 @endphp
 @if(!in_array($order->status, $steps))
 <p class="mt-4 text-rose-600 font-medium">This order has been cancelled.</p>
 @else
 <div class="flex items-center mt-6 overflow-x-auto">
 @foreach($steps as $i => $step)
 @php $currentIdx = array_search($order->status, $steps); @endphp
 <div class="flex items-center {{ !$loop->last ? 'flex-1' : '' }}">
 <div class="flex flex-col items-center shrink-0">
 <div class="w-10 h-10 rounded-full flex items-center justify-center text-sm font-bold {{ $i <= $currentIdx ? 'bg-rose-500 text-white' : 'bg-stone-200 text-stone-400' }}">
 {{ $i < $currentIdx ? '' : $i + 1 }}
 </div>
 <span class="text-xs mt-1 {{ $i <= $currentIdx ? 'text-stone-800 font-medium' : 'text-stone-400' }}">{{ $stepLabels[$step] ?? ucfirst($step) }}</span>
 </div>
 @if(!$loop->last)
 <div class="h-0.5 flex-1 min-w-[30px] mx-2 {{ $i < $currentIdx ? 'bg-rose-500' : 'bg-stone-200' }}"></div>
 @endif
 </div>
 @endforeach
 </div>
 @endif
 </div>

 <!-- Items -->
 <div class="card p-6">
 <h3 class="font-bold text-lg mb-4">Order Products</h3>
 <div class="space-y-3">
 @foreach($order->orderItems as $item)
 <div class="flex gap-4 items-center">
 <div class="w-16 h-16 rounded-lg bg-stone-100 overflow-hidden shrink-0">
 <img src="{{ $item->product->images->first()?->image_path ?? '' }}" class="w-full h-full object-cover">
 </div>
 <div class="flex-1">
 <a href="{{ route('product.show', $item->product->slug) }}" class="font-semibold text-stone-800 hover:text-rose-500 text-sm">{{ $item->product->name }}</a>
 <p class="text-xs text-stone-400">{{ formatPrice($item->price) }} × {{ $item->quantity }}</p>
 </div>
 <span class="font-bold text-stone-800">{{ formatPrice($item->subtotal) }}</span>
 </div>
 @endforeach
 </div>
 <div class="border-t border-stone-100 mt-4 pt-4 space-y-2 text-sm">
 <div class="flex justify-between text-stone-600"><span>Subtotal</span><span>{{ formatPrice($order->subtotal) }}</span></div>
 @if($order->discount > 0)<div class="flex justify-between text-emerald-600"><span>Discount</span><span>-{{ formatPrice($order->discount) }}</span></div>@endif
 <div class="flex justify-between text-stone-600"><span>Shipping Charge</span><span>{{ formatPrice($order->shipping_charge) }}</span></div>
 <div class="flex justify-between font-bold text-lg border-t border-stone-100 pt-2"><span>Grand Total</span><span class="text-rose-600">{{ formatPrice($order->total) }}</span></div>
 </div>
 </div>

 <!-- Shipping info -->
 <div class="grid sm:grid-cols-2 gap-6">
 <div class="card p-6">
 <h3 class="font-bold mb-3">Delivery Address</h3>
 @php $a = $order->shipping_address; @endphp
 <p class="text-sm text-stone-600">{{ $a['first_name'] ?? '' }} {{ $a['last_name'] ?? '' }}</p>
 <p class="text-sm text-stone-600">{{ $a['phone'] ?? '' }}</p>
 <p class="text-sm text-stone-600">{{ $a['address'] ?? '' }}</p>
 <p class="text-sm text-stone-600">{{ $a['city'] ?? '' }} {{ $a['postcode'] ?? '' }}</p>
 </div>
 <div class="card p-6">
 <h3 class="font-bold mb-3">Payment Information</h3>
 <p class="text-sm text-stone-600"><strong>Payment Method:</strong> {{ strtoupper($order->payment_method) }}</p>
 <p class="text-sm text-stone-600 mt-1"><strong>Status:</strong>
 @if($order->payment_status === 'paid')<span class="badge bg-emerald-100 text-emerald-700">Paid</span>
 @else<span class="badge bg-amber-100 text-amber-700">Pending</span>@endif
 </p>
 @if($order->notes)<p class="text-sm text-stone-600 mt-3"><strong>Order Notes:</strong> {{ $order->notes }}</p>@endif
 </div>
 </div>

 <a href="javascript:window.print()" class="btn-outline gap-2 justify-center w-full sm:w-auto">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
 Print Invoice 
 </a>
 </div>
 </div>
</div>
@endsection
