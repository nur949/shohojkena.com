@extends('layouts.admin')

@section('title', 'Order Details')
@section('page_title', 'Order Details: #' . $order->order_no)

@section('content')
<div class="mb-6">
 <a href="{{ route('admin.orders.index') }}" class="text-sm font-semibold text-stone-500 hover:text-rose-500 transition-colors">
 ← Back to Orders
 </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
 <!-- Left Column: Order details & Products list -->
 <div class="lg:col-span-2 space-y-6">
 <!-- Products list -->
 <div class="bg-white rounded-2xl border border-stone-200/60 shadow-sm overflow-hidden">
 <div class="p-6 border-b border-stone-100 bg-stone-50/50">
 <h3 class="text-base font-bold text-stone-850">Order Items</h3>
 </div>
 <div class="divide-y divide-stone-100">
 @foreach($order->orderItems as $item)
 <div class="p-6 flex items-center gap-4">
 <img src="{{ $item->product->primary_image_url }}" alt="Product" class="w-16 h-16 object-cover rounded-lg border border-stone-100">
 <div class="flex-1 min-w-0">
 <h4 class="font-bold text-stone-900 text-sm line-clamp-1">{{ $item->product->name }}</h4>
 <p class="text-xs text-stone-400">SKU: {{ $item->product->sku }} | Code: {{ $item->product->product_code ?? 'N/A' }}</p>
 <p class="text-xs font-semibold mt-1">Qty: <span class="text-stone-900">{{ $item->quantity }}</span> × {{ formatPrice($item->price) }}</p>
 </div>
 <div class="text-right">
 <p class="font-bold text-stone-900 text-sm">{{ formatPrice($item->subtotal) }}</p>
 </div>
 </div>
 @endforeach
 </div>
 <!-- Subtotal / Shipping / Total -->
 <div class="p-6 bg-stone-50 border-t border-stone-100 space-y-2 text-sm text-stone-600">
 <div class="flex justify-between">
 <span>Subtotal:</span>
 <span class="font-semibold text-stone-900">{{ formatPrice($order->subtotal) }}</span>
 </div>
 @if($order->discount > 0)
 <div class="flex justify-between text-rose-500">
 <span>Discount:</span>
 <span class="font-semibold">-{{ formatPrice($order->discount) }}</span>
 </div>
 @endif
 <div class="flex justify-between">
 <span>Shipping Charge:</span>
 <span class="font-semibold text-stone-900">{{ formatPrice($order->shipping_charge) }}</span>
 </div>
 <div class="flex justify-between text-base font-bold text-stone-900 pt-2 border-t border-stone-200">
 <span>Total Amount:</span>
 <span class="text-rose-500">{{ formatPrice($order->total) }}</span>
 </div>
 </div>
 </div>

 <!-- Notes -->
 @if($order->notes)
 <div class="bg-white rounded-2xl border border-stone-200/60 p-6 shadow-sm">
 <h3 class="text-sm font-bold text-stone-800 uppercase tracking-wider mb-2">Customer Order Notes</h3>
 <p class="text-stone-600 text-sm italic">"{{ $order->notes }}"</p>
 </div>
 @endif
 </div>

 <!-- Right Column: Status updates, Customer and Delivery Details -->
 <div class="space-y-6">
 <!-- Fraud Risk Assessment -->
 <div class="bg-white rounded-2xl border border-stone-200/60 p-6 shadow-sm">
 <h3 class="text-sm font-bold text-stone-850 uppercase tracking-wider mb-4 border-b border-stone-100 pb-2 flex items-center justify-between">
 <span>Fraud Risk Assessment</span>
 @if($order->is_fake)
 <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-red-100 text-red-700 uppercase">FRAUD MARKED</span>
 @endif
 </h3>

 @php
 $score = $order->fraud_score ?? 0;
 $level = 'Low Risk';
 $progressColor = 'bg-emerald-500';
 $textColor = 'text-emerald-600';
 $badgeBg = 'bg-emerald-50';

 if ($order->is_fake || $score >= 60) {
 $level = 'High Risk';
 $progressColor = 'bg-red-500';
 $textColor = 'text-red-600';
 $badgeBg = 'bg-red-50';
 } elseif ($score >= 45) {
 $level = 'Suspicious';
 $progressColor = 'bg-amber-500';
 $textColor = 'text-amber-600';
 $badgeBg = 'bg-amber-50';
 }
 @endphp

 <!-- Risk Score Indicator -->
 <div class="mb-4">
 <div class="flex items-center justify-between text-sm mb-1.5">
 <span class="font-semibold text-stone-600">Risk Score: <span class="font-bold {{ $textColor }}">{{ $score }}%</span></span>
 <span class="px-2.5 py-0.5 rounded-full text-xs font-bold capitalize {{ $textColor }} {{ $badgeBg }}">
 {{ $level }}
 </span>
 </div>
 <div class="w-full bg-stone-100 rounded-full h-2">
 <div class="h-2 rounded-full {{ $progressColor }} transition-all" style="width: {{ $score }}%"></div>
 </div>
 </div>

 <!-- Risk Reasons -->
 <div class="mb-5">
 <span class="text-xs text-stone-400 block font-semibold uppercase mb-2">Analysis Triggers</span>
 @if(!empty($order->fraud_reasons))
 <ul class="space-y-2">
 @foreach($order->fraud_reasons as $reason)
 <li class="flex items-start gap-2 text-xs text-stone-600">
 <svg class="w-3.5 h-3.5 mt-0.5 text-stone-400 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
 <span>{{ $reason }}</span>
 </li>
 @endforeach
 </ul>
 @else
 <p class="text-xs text-emerald-600 bg-emerald-50/50 p-2.5 rounded-xl border border-emerald-100 flex items-center gap-2">
 <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 0 1-1.043 3.296 3.745 3.745 0 0 1-3.296 1.043A3.745 3.745 0 0 1 12 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 0 1-3.296-1.043 3.745 3.745 0 0 1-1.043-3.296A3.745 3.745 0 0 1 3 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 0 1 1.043-3.296 3.746 3.746 0 0 1 3.296-1.043A3.746 3.746 0 0 1 12 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 0 1 3.296 1.043 3.746 3.746 0 0 1 1.043 3.296A3.745 3.745 0 0 1 21 12Z"/></svg>
 <span>No suspicious triggers detected. Order appears clean.</span>
 </p>
 @endif
 </div>

 <!-- Network Details -->
 <div class="mb-5 pt-3 border-t border-stone-100 grid grid-cols-2 gap-3 text-xs">
 <div>
 <span class="text-stone-400 font-semibold uppercase block">IP Address</span>
 @if($order->ip_address)
 <a href="{{ route('admin.orders.index', ['q' => $order->ip_address]) }}" class="text-rose-500 font-mono font-semibold hover:underline block mt-0.5">
 {{ $order->ip_address }}
 </a>
 @else
 <span class="text-stone-500 font-mono block mt-0.5">N/A</span>
 @endif
 </div>
 <div>
 <span class="text-stone-400 font-semibold uppercase block">Device Token</span>
 @if($order->device_token)
 <a href="{{ route('admin.orders.index', ['q' => $order->device_token]) }}" class="text-rose-500 font-mono font-semibold hover:underline block mt-0.5 truncate" title="{{ $order->device_token }}">
 {{ \Illuminate\Support\Str::limit($order->device_token, 12) }}
 </a>
 @else
 <span class="text-stone-500 font-mono block mt-0.5">N/A</span>
 @endif
 </div>
 </div>

 <!-- Manual Toggle Form -->
 <form method="POST" action="{{ route('admin.orders.toggleFake', $order->id) }}">
 @csrf
 <button type="submit" class="w-full py-2 border rounded-xl text-xs font-semibold shadow-sm transition-all flex items-center justify-center gap-1.5 {{ $order->is_fake ? 'border-emerald-200 bg-emerald-50 hover:bg-emerald-100 text-emerald-700' : 'border-red-200 bg-red-50 hover:bg-red-100 text-red-700' }}">
 @if($order->is_fake)
 <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
 Mark as Legitimate (Clean)
 @else
 <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"/></svg>
 Confirm as Fraud / Fake
 @endif
 </button>
 </form>
 </div>

 <!-- Order status manager -->
 <div class="bg-white rounded-2xl border border-stone-200/60 p-6 shadow-sm">
 <h3 class="text-sm font-bold text-stone-800 uppercase tracking-wider mb-4 border-b border-stone-100 pb-2">Status Manager</h3>

 <div class="mb-5 flex flex-col gap-2">
 <a href="{{ route('orders.invoice', $order->order_no) }}" target="_blank" class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2.5 bg-stone-900 hover:bg-stone-850 text-white rounded-xl text-xs font-semibold shadow-sm transition-all">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
 Download Invoice
 </a>
 
 @if(auth()->user()->isSuperAdmin())
 <form action="{{ route('admin.orders.destroy', $order->id) }}" method="POST" class="w-full confirm-submit" data-title="Delete Order #{{ $order->order_no }}" data-text="Are you sure you want to delete this order? This action is permanent and cannot be undone." data-confirm-text="Delete" data-variant="danger">
 @csrf
 @method('DELETE')
 <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2.5 bg-red-650 hover:bg-red-700 text-white rounded-xl text-xs font-semibold shadow-sm transition-all bg-red-650">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"></path></svg>
 Delete Order
 </button>
 </form>
 @endif
 </div>

 <div class="mb-4">
 <span class="text-xs text-stone-400 block font-semibold uppercase">Current Status</span>
 @php
 $statusClasses = [
 'pending' => 'bg-amber-50 text-amber-600 border border-amber-200',
 'confirmed' => 'bg-blue-50 text-blue-600 border border-blue-200',
 'processing' => 'bg-indigo-50 text-indigo-600 border border-indigo-200',
 'shipped' => 'bg-purple-50 text-purple-600 border border-purple-200',
 'delivered' => 'bg-emerald-50 text-emerald-600 border border-emerald-200',
 'cancelled' => 'bg-rose-50 text-rose-600 border border-rose-200',
 'incomplete' => 'bg-stone-50 text-stone-500 border border-stone-250',
 ];
 $class = $statusClasses[$order->status] ?? 'bg-stone-100 text-stone-600 border border-stone-200';
 @endphp
 <span class="inline-block px-3 py-1 rounded-full text-sm font-bold capitalize mt-1.5 {{ $class }}">
 {{ $order->status === 'incomplete' ? 'incomplete (abandoned)' : $order->status }}
 </span>
 </div>

 <!-- Status Update form -->
 <form method="POST" action="{{ route('admin.orders.update', $order->id) }}" class="space-y-4">
 @csrf
 @method('PUT')
 <div>
 <label class="label">Update Status</label>
 <select name="status" class="input">
 @foreach(['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled', 'incomplete'] as $st)
 <option value="{{ $st }}" {{ $order->status === $st ? 'selected' : '' }} class="capitalize">
 {{ $st === 'incomplete' ? 'incomplete (abandoned)' : $st }}
 </option>
 @endforeach
 </select>
 </div>
 <button type="submit" class="btn btn-primary w-full py-2.5">Update Status</button>
 </form>
 </div>

 <!-- Customer & Shipping info -->
 <div class="bg-white rounded-2xl border border-stone-200/60 p-6 shadow-sm space-y-4">
 <h3 class="text-sm font-bold text-stone-800 uppercase tracking-wider border-b border-stone-100 pb-2">Delivery Details</h3>

 <div>
 <span class="text-xs text-stone-400 block font-semibold uppercase">Receiver Name</span>
 <p class="text-sm font-bold text-stone-800">
 {{ $order->shipping_address['first_name'] ?? '' }} {{ $order->shipping_address['last_name'] ?? '' }}
 </p>
 </div>

 <div>
 <span class="text-xs text-stone-400 block font-semibold uppercase">Contact Phone</span>
 <p class="text-sm font-medium text-stone-800">
 {{ $order->shipping_address['phone'] ?? 'N/A' }}
 </p>
 </div>

 <div>
 <span class="text-xs text-stone-400 block font-semibold uppercase">Email</span>
 <p class="text-sm font-medium text-stone-800">
 {{ $order->shipping_address['email'] ?? 'N/A' }}
 </p>
 </div>

 <div>
 <span class="text-xs text-stone-400 block font-semibold uppercase">Delivery Address</span>
 <p class="text-sm font-medium text-stone-800">
 {{ $order->shipping_address['address'] ?? 'N/A' }}
 </p>
 <p class="text-xs text-stone-500 mt-0.5">
 City: {{ $order->shipping_address['city'] ?? 'N/A' }} | Postcode: {{ $order->shipping_address['postcode'] ?? 'N/A' }}
 </p>
 </div>

 <div class="pt-2 border-t border-stone-100">
 <span class="text-xs text-stone-400 block font-semibold uppercase">Payment Details</span>
 <p class="text-sm font-semibold text-stone-800 mt-1 capitalize">
 Method: {{ $order->payment_method }}
 </p>
 <p class="text-xs text-stone-500">
 Status: <span class="font-bold text-rose-500">{{ $order->payment_status }}</span>
 </p>
 @if($order->payment && $order->payment->transaction_id)
 <p class="text-xs text-stone-500 font-mono mt-1">
 TrxID: {{ $order->payment->transaction_id }}
 </p>
 @endif
 </div>
 </div>
 </div>
</div>
@endsection
