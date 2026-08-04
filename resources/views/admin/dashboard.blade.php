@extends('layouts.admin')

@section('title', 'Admin Dashboard')
@section('page_title', 'Dashboard Overview')

@section('content')
<!-- Stats Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-6 sm:mb-8">
 <!-- Total Sales -->
 <div class="bg-white rounded-2xl p-4 sm:p-6 shadow-sm border border-stone-200/60 flex items-center justify-between transition-all hover:shadow-md">
 <div>
 <p class="text-xs sm:text-sm font-semibold text-stone-500 uppercase tracking-wider mb-1">Total Sales</p>
 <h3 class="text-xl sm:text-2xl font-bold text-stone-900">{{ formatPrice($totalSales) }}</h3>
 </div>
 <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-rose-50 text-rose-500 flex items-center justify-center flex-shrink-0">
 <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
 </div>
 </div>

 <!-- Total Orders -->
 <div class="bg-white rounded-2xl p-4 sm:p-6 shadow-sm border border-stone-200/60 flex items-center justify-between transition-all hover:shadow-md">
 <div>
 <p class="text-xs sm:text-sm font-semibold text-stone-500 uppercase tracking-wider mb-1">Total Orders</p>
 <h3 class="text-xl sm:text-2xl font-bold text-stone-900">{{ $totalOrders }}</h3>
 </div>
 <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center flex-shrink-0">
 <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 11m8 4V11m-8 0v10l8 4"></path></svg>
 </div>
 </div>

 <!-- Total Products -->
 <div class="bg-white rounded-2xl p-4 sm:p-6 shadow-sm border border-stone-200/60 flex items-center justify-between transition-all hover:shadow-md">
 <div>
 <p class="text-xs sm:text-sm font-semibold text-stone-500 uppercase tracking-wider mb-1">Total Products</p>
 <h3 class="text-xl sm:text-2xl font-bold text-stone-900">{{ $totalProducts }}</h3>
 </div>
 <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-emerald-50 text-emerald-500 flex items-center justify-center flex-shrink-0">
 <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
 </div>
 </div>

 <!-- Total Customers -->
 <div class="bg-white rounded-2xl p-4 sm:p-6 shadow-sm border border-stone-200/60 flex items-center justify-between transition-all hover:shadow-md">
 <div>
 <p class="text-xs sm:text-sm font-semibold text-stone-500 uppercase tracking-wider mb-1">Total Customers</p>
 <h3 class="text-xl sm:text-2xl font-bold text-stone-900">{{ $totalCustomers }}</h3>
 </div>
 <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-blue-50 text-blue-500 flex items-center justify-center flex-shrink-0">
 <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
 </div>
 </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-6 mb-6 sm:mb-8">
 <!-- Chart Container -->
 <div class="bg-white rounded-2xl p-4 sm:p-6 shadow-sm border border-stone-200/60 lg:col-span-2">
 <h3 class="text-base sm:text-lg font-bold text-stone-800 mb-4">Sales Analytics (Last 7 Days)</h3>
 <div class="h-56 sm:h-64 relative">
 <canvas id="salesChart"></canvas>
 </div>
 </div>

 <!-- Low Stock Alert -->
 <div class="bg-white rounded-2xl p-4 sm:p-6 shadow-sm border border-stone-200/60">
 <h3 class="text-base sm:text-lg font-bold text-stone-800 mb-4 flex items-center gap-1.5">
 <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
 Low Stock Alert
 </h3>
 @if($lowStock->count() > 0)
 <div class="space-y-3 sm:space-y-4">
 @foreach($lowStock as $product)
 <div class="flex items-center justify-between border-b border-stone-100 pb-3 last:border-b-0 last:pb-0">
 <div class="min-w-0 pr-2">
 <p class="text-sm font-semibold text-stone-800 line-clamp-1">{{ $product->name }}</p>
 <p class="text-xs text-stone-400 truncate">SKU: {{ $product->sku }} | Price: {{ formatPrice($product->display_price) }}</p>
 </div>
 <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-600 shrink-0">
 {{ $product->stock_quantity }} left
 </span>
 </div>
 @endforeach
 </div>
 @else
 <div class="text-center py-8 text-stone-400">
 <div class="text-emerald-400 w-10 h-10 mx-auto mb-2">
 <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
 </div>
 <p class="text-xs sm:text-sm">All products have sufficient stock!</p>
 </div>
 @endif
 </div>
</div>

<!-- Recent Orders -->
<div class="bg-white rounded-2xl shadow-sm border border-stone-200/60 overflow-hidden">
 <div class="p-4 sm:p-6 border-b border-stone-100 flex items-center justify-between">
 <h3 class="text-base sm:text-lg font-bold text-stone-800">Recent Orders</h3>
 <a href="{{ route('admin.orders.index') }}" class="text-xs sm:text-sm font-semibold text-rose-500 hover:text-rose-600 transition-colors">
 View All Orders →
 </a>
 </div>
 <div class="overflow-x-auto">
 <table class="w-full text-left border-collapse">
 <thead>
 <tr class="bg-stone-50 text-stone-500 text-xs font-semibold uppercase tracking-wider border-b border-stone-150 whitespace-nowrap">
 <th class="p-3 sm:p-4 pl-4 sm:pl-6">Order No</th>
 <th class="p-3 sm:p-4">Customer</th>
 <th class="p-3 sm:p-4">Date</th>
 <th class="p-3 sm:p-4">Amount</th>
 <th class="p-3 sm:p-4">Payment</th>
 <th class="p-3 sm:p-4">Status</th>
 <th class="p-3 sm:p-4 pr-4 sm:pr-6 text-right">Action</th>
 </tr>
 </thead>
 <tbody class="divide-y divide-stone-100 text-sm text-stone-700 whitespace-nowrap">
 @forelse($recentOrders as $order)
 <tr class="hover:bg-stone-50/50 transition-colors">
 <td class="p-4 pl-6 font-mono font-semibold text-rose-500">
 #{{ $order->order_no }}
 @if($order->is_fake)
 <span class="ml-1 inline-flex items-center px-1.5 py-0.5 rounded text-[9px] font-bold bg-red-100 text-red-700 uppercase">FRAUD</span>
 @elseif($order->fraud_score >= 45)
 <span class="ml-1 inline-flex items-center px-1.5 py-0.5 rounded text-[9px] font-bold bg-amber-100 text-amber-700 uppercase">RISK</span>
 @endif
 </td>
 <td class="p-4">
 @if($order->user)
 <p class="font-semibold text-stone-800">{{ $order->user->name }}</p>
 <p class="text-xs text-stone-400">{{ $order->user->email }}</p>
 @else
 <p class="font-semibold text-stone-800">{{ ($order->shipping_address['first_name'] ?? '') . ' ' . ($order->shipping_address['last_name'] ?? '') }}</p>
 <p class="text-xs text-stone-400">{{ $order->shipping_address['email'] ?? 'guest@shohojkena.com' }}</p>
 @endif
 </td>
 <td class="p-4">
 {{ $order->created_at->format('M d, Y h:i A') }}
 </td>
 <td class="p-4 font-semibold">
 {{ formatPrice($order->total) }}
 </td>
 <td class="p-4">
 <span class="text-xs uppercase font-bold">{{ $order->payment_method }}</span>
 <span class="text-xs block text-stone-400">Status: {{ $order->payment_status }}</span>
 </td>
 <td class="p-4">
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
 <span class="px-2.5 py-1 rounded-full text-xs font-semibold capitalize {{ $class }}">
 {{ $order->status }}
 </span>
 <td class="p-4 pr-6 text-right">
 <a href="{{ route('admin.orders.show', $order->id) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-stone-100 hover:bg-rose-50 hover:text-rose-500 transition-all text-stone-600" title="View details">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
 </a>
 </td>
 </tr>
 @empty
 <tr>
 <td colspan="7" class="p-8 text-center text-stone-400">
 No orders found yet.
 </td>
 </tr>
 @endforelse
 </tbody>
 </table>
 </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
 document.addEventListener("DOMContentLoaded", function () {
 const ctx = document.getElementById('salesChart').getContext('2d');
 const salesData = @json($salesData);

 const labels = salesData.map(item => item.day);
 const data = salesData.map(item => item.sales);

 new Chart(ctx, {
 type: 'line',
 data: {
 labels: labels,
 datasets: [{
 label: 'Sales ({{ getSetting('currency_symbol', '$') }})',
 data: data,
 borderColor: '#f43f5e',
 backgroundColor: 'rgba(244, 63, 94, 0.1)',
 borderWidth: 3,
 fill: true,
 tension: 0.4,
 pointRadius: 4,
 pointBackgroundColor: '#f43f5e'
 }]
 },
 options: {
 responsive: true,
 maintainAspectRatio: false,
 plugins: {
 legend: {
 display: false
 }
 },
 scales: {
 y: {
 beginAtZero: true,
 grid: {
 color: '#f5f5f4'
 },
 ticks: {
 callback: function(value) {
 return '{{ getSetting('currency_symbol', '$') }}' + value;
 }
 }
 },
 x: {
 grid: {
 display: false
 }
 }
 }
 }
 });
 });
</script>
@endpush
@endsection
