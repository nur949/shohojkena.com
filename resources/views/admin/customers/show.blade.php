@extends('layouts.admin')

@section('title', 'Customer Profile')
@section('page_title', 'Customer Profile: ' . $customer->name)

@section('content')
<div class="mb-6">
 <a href="{{ route('admin.customers.index') }}" class="text-sm font-semibold text-stone-500 hover:text-rose-500 transition-colors">
 ← Back to Directory
 </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
 <!-- Profile card -->
 <div class="bg-white rounded-2xl border border-stone-200/60 p-6 shadow-sm h-fit space-y-6">
 <div class="flex flex-col items-center text-center">
 <div class="w-20 h-20 bg-rose-50 border-2 border-rose-100 rounded-full flex items-center justify-center text-3xl font-bold text-rose-500 mb-3">
 {{ substr($customer->name, 0, 1) }}
 </div>
 <h2 class="text-xl font-bold text-stone-900">{{ $customer->name }}</h2>
 <p class="text-sm text-stone-400 font-mono">{{ $customer->email }}</p>
 </div>

 <div class="border-t border-stone-100 pt-4 space-y-3">
 <div>
 <span class="text-xs text-stone-400 block font-semibold uppercase">Phone</span>
 <span class="text-sm font-medium text-stone-800">{{ $customer->phone ?? 'Not provided' }}</span>
 </div>
 <div>
 <span class="text-xs text-stone-400 block font-semibold uppercase">Street Address</span>
 <span class="text-sm font-medium text-stone-800">{{ $customer->address ?? 'Not provided' }}</span>
 </div>
 <div>
 <span class="text-xs text-stone-400 block font-semibold uppercase">City / Zip</span>
 <span class="text-sm font-medium text-stone-800">{{ $customer->city ?? 'Not provided' }} {{ $customer->postcode ? ' - ' . $customer->postcode : '' }}</span>
 </div>
 <div>
 <span class="text-xs text-stone-400 block font-semibold uppercase">Registered On</span>
 <span class="text-sm font-medium text-stone-800">{{ $customer->created_at->format('M d, Y h:i A') }}</span>
 </div>
 </div>
 </div>

 <!-- Orders list -->
 <div class="lg:col-span-2 bg-white rounded-2xl border border-stone-200/60 shadow-sm overflow-hidden flex flex-col justify-between">
 <div>
 <div class="p-4 sm:p-6 border-b border-stone-100 bg-stone-50/50">
 <h3 class="text-base font-bold text-stone-800">Order History ({{ count($orders) }} orders)</h3>
 </div>

 <!-- Desktop Orders Table -->
 <div class="hidden md:block overflow-x-auto">
 <table class="w-full text-left border-collapse">
 <thead>
 <tr class="bg-stone-50 text-stone-500 text-xs font-semibold uppercase tracking-wider border-b border-stone-150 whitespace-nowrap">
 <th class="p-4 pl-6">Order No</th>
 <th class="p-4">Date</th>
 <th class="p-4">Total Amount</th>
 <th class="p-4">Payment Method</th>
 <th class="p-4">Status</th>
 <th class="p-4 pr-6 text-right">Action</th>
 </tr>
 </thead>
 <tbody class="divide-y divide-stone-100 text-sm text-stone-700">
 @forelse($orders as $order)
 <tr class="hover:bg-stone-50/50 transition-colors">
 <td class="p-4 pl-6 font-mono font-bold text-rose-500 whitespace-nowrap">
 #{{ $order->order_no }}
 </td>
 <td class="p-4 whitespace-nowrap">
 {{ $order->created_at->format('M d, Y') }}
 </td>
 <td class="p-4 font-bold whitespace-nowrap">
 {{ formatPrice($order->total) }}
 </td>
 <td class="p-4 capitalize whitespace-nowrap">
 {{ $order->payment_method }}
 </td>
 <td class="p-4 whitespace-nowrap">
 @php
 $statusClasses = [
 'pending' => 'bg-amber-50 text-amber-600',
 'confirmed' => 'bg-blue-50 text-blue-600',
 'processing' => 'bg-indigo-50 text-indigo-600',
 'shipped' => 'bg-purple-50 text-purple-600',
 'delivered' => 'bg-emerald-50 text-emerald-600',
 'cancelled' => 'bg-rose-50 text-rose-600',
 ];
 $class = $statusClasses[$order->status] ?? 'bg-stone-100 text-stone-600';
 @endphp
 <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold capitalize {{ $class }}">
 {{ $order->status }}
 </span>
 </td>
 <td class="p-4 pr-6 text-right whitespace-nowrap">
 <a href="{{ route('admin.orders.show', $order->id) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-stone-100 hover:bg-rose-50 hover:text-rose-500 transition-all text-stone-600" title="View details">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
 </a>
 </td>
 </tr>
 @empty
 <tr>
 <td colspan="6" class="p-8 text-center text-stone-400">
 This customer hasn't placed any orders yet.
 </td>
 </tr>
 @endforelse
 </tbody>
 </table>
 </div>

 <!-- Mobile Orders Cards -->
 <div class="md:hidden divide-y divide-stone-100">
 @forelse($orders as $order)
 @php
 $statusClasses = [
 'pending' => 'bg-amber-50 text-amber-600',
 'confirmed' => 'bg-blue-50 text-blue-600',
 'processing' => 'bg-indigo-50 text-indigo-600',
 'shipped' => 'bg-purple-50 text-purple-600',
 'delivered' => 'bg-emerald-50 text-emerald-600',
 'cancelled' => 'bg-rose-50 text-rose-600',
 ];
 $class = $statusClasses[$order->status] ?? 'bg-stone-100 text-stone-600';
 @endphp
 <div class="p-4 space-y-2.5">
 <div class="flex items-center justify-between">
 <span class="font-mono font-bold text-rose-500 text-sm">#{{ $order->order_no }}</span>
 <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold capitalize shrink-0 {{ $class }}">
 {{ $order->status }}
 </span>
 </div>
 <div class="flex items-center justify-between text-xs text-stone-500">
 <span>Date: <strong class="text-stone-700 font-semibold">{{ $order->created_at->format('M d, Y') }}</strong></span>
 <span>Total: <strong class="text-stone-900 font-bold text-sm">{{ formatPrice($order->total) }}</strong></span>
 </div>
 <div class="flex items-center justify-between pt-2 border-t border-stone-100">
 <span class="text-xs text-stone-400 capitalize">Payment: {{ $order->payment_method }}</span>
 <a href="{{ route('admin.orders.show', $order->id) }}" class="inline-flex items-center gap-1 text-xs font-bold text-rose-500 hover:text-rose-600">
 View Details →
 </a>
 </div>
 </div>
 @empty
 <div class="p-6 text-center text-stone-400 text-sm">
 This customer hasn't placed any orders yet.
 </div>
 @endforelse
 </div>
 </div>
 </div>
</div>
@endsection
