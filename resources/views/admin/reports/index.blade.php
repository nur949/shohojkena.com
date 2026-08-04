@extends('layouts.admin')

@section('title', 'Business Reports & Analytics')
@section('page_title', 'Business Reports')

@section('content')
<div class="space-y-6 sm:space-y-8" x-data="{ activeTab: 'chart' }">
 
 <!-- Page Header & Action Bar -->
 <div class="bg-white rounded-2xl p-4 sm:p-6 shadow-sm border border-stone-200/60 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
 <div>
 <h2 class="text-lg sm:text-xl font-bold text-stone-900 flex items-center gap-2">
 <svg class="w-6 h-6 text-rose-500 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
 <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"></path>
 </svg>
 Business Reports & Performance Overview
 </h2>
 <p class="text-xs sm:text-sm text-stone-500 mt-1">Real-time revenue, order analytics, inventory status, and customer insights.</p>
 </div>
 <div class="flex items-center gap-2 flex-wrap no-print">
 <button onclick="window.print()" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-stone-200 bg-stone-50 hover:bg-stone-100 text-stone-700 text-xs sm:text-sm font-semibold transition-colors shadow-2xs">
 <svg class="w-4 h-4 text-stone-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
 <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231a1.125 1.125 0 01-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m0 0a48.1 48.1 0 0110.56 0m-10.56 0V3.375c0-.621.504-1.125 1.125-1.125h8.25c.621 0 1.125.504 1.125 1.125v3.656"></path>
 </svg>
 <span>Print Report</span>
 </button>
 <a href="{{ route('admin.reports.index') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-rose-500 hover:bg-rose-600 text-white text-xs sm:text-sm font-semibold transition-colors shadow-2xs">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
 <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99"></path>
 </svg>
 <span>Refresh</span>
 </a>
 </div>
 </div>

 <!-- Overview Metrics Cards Grid (100% Responsive) -->
 <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
 <!-- Total Net Revenue -->
 <div class="bg-white rounded-2xl p-4 sm:p-6 shadow-sm border border-stone-200/60 transition-all hover:shadow-md flex flex-col justify-between">
 <div class="flex items-center justify-between gap-3 mb-3">
 <p class="text-xs sm:text-sm font-bold text-stone-500 uppercase tracking-wider">Total Net Revenue</p>
 <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-xl bg-rose-50 text-rose-500 flex items-center justify-center flex-shrink-0">
 <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
 <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-6h6m-9 0a9 9 0 1118 0 9 9 0 01-18 0z"></path>
 </svg>
 </div>
 </div>
 <div>
 <h3 class="text-xl sm:text-2xl lg:text-3xl font-extrabold text-stone-900 tracking-tight">{{ formatPrice($totalRevenue) }}</h3>
 <p class="text-xs text-stone-450 mt-1 flex items-center gap-1">
 <span class="inline-block w-1.5 h-1.5 rounded-full bg-rose-500"></span> Excludes cancelled orders
 </p>
 </div>
 </div>

 <!-- Total Orders -->
 <div class="bg-white rounded-2xl p-4 sm:p-6 shadow-sm border border-stone-200/60 transition-all hover:shadow-md flex flex-col justify-between">
 <div class="flex items-center justify-between gap-3 mb-3">
 <p class="text-xs sm:text-sm font-bold text-stone-500 uppercase tracking-wider">Total Orders</p>
 <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center flex-shrink-0">
 <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
 <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"></path>
 </svg>
 </div>
 </div>
 <div>
 <h3 class="text-xl sm:text-2xl lg:text-3xl font-extrabold text-stone-900 tracking-tight">{{ number_format($totalOrders) }}</h3>
 <p class="text-xs text-stone-450 mt-1 flex items-center gap-1">
 <span class="inline-block w-1.5 h-1.5 rounded-full bg-amber-500"></span> Total placed orders
 </p>
 </div>
 </div>

 <!-- Delivered Orders -->
 <div class="bg-white rounded-2xl p-4 sm:p-6 shadow-sm border border-stone-200/60 transition-all hover:shadow-md flex flex-col justify-between">
 <div class="flex items-center justify-between gap-3 mb-3">
 <p class="text-xs sm:text-sm font-bold text-stone-500 uppercase tracking-wider">Delivered Orders</p>
 <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center flex-shrink-0">
 <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
 <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
 </svg>
 </div>
 </div>
 <div>
 <div class="flex items-baseline justify-between gap-1">
 <h3 class="text-xl sm:text-2xl lg:text-3xl font-extrabold text-emerald-600 tracking-tight">{{ number_format($totalDelivered) }}</h3>
 @if($totalOrders > 0)
 <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/50">
 {{ round(($totalDelivered / $totalOrders) * 100, 1) }}%
 </span>
 @endif
 </div>
 <p class="text-xs text-stone-450 mt-1 flex items-center gap-1">
 <span class="inline-block w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Fulfillment success
 </p>
 </div>
 </div>

 <!-- Cancelled Orders -->
 <div class="bg-white rounded-2xl p-4 sm:p-6 shadow-sm border border-stone-200/60 transition-all hover:shadow-md flex flex-col justify-between">
 <div class="flex items-center justify-between gap-3 mb-3">
 <p class="text-xs sm:text-sm font-bold text-stone-500 uppercase tracking-wider">Cancelled Orders</p>
 <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center flex-shrink-0">
 <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
 <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
 </svg>
 </div>
 </div>
 <div>
 <div class="flex items-baseline justify-between gap-1">
 <h3 class="text-xl sm:text-2xl lg:text-3xl font-extrabold text-rose-600 tracking-tight">{{ number_format($totalCancelled) }}</h3>
 @if($totalOrders > 0)
 <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200/50">
 {{ round(($totalCancelled / $totalOrders) * 100, 1) }}%
 </span>
 @endif
 </div>
 <p class="text-xs text-stone-450 mt-1 flex items-center gap-1">
 <span class="inline-block w-1.5 h-1.5 rounded-full bg-rose-500"></span> Cancellation rate
 </p>
 </div>
 </div>
 </div>

 <!-- Middle Grid: Monthly Sales Breakdown & Inventory Health -->
 <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
 
 <!-- Monthly Sales Trends (Chart & Table Switcher) -->
 <div class="bg-white rounded-2xl p-4 sm:p-6 shadow-sm border border-stone-200/60 lg:col-span-2 flex flex-col justify-between">
 <div>
 <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
 <h3 class="text-base sm:text-lg font-bold text-stone-850 flex items-center gap-2">
 <div class="p-1.5 rounded-lg bg-rose-50 text-rose-500">
 <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
 <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 005.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941"></path>
 </svg>
 </div>
 Monthly Sales Trends
 </h3>
 
 <!-- Tab Switcher -->
 <div class="inline-flex p-1 rounded-xl bg-stone-100 border border-stone-200/60 self-start sm:self-auto no-print">
 <button @click="activeTab = 'chart'" :class="activeTab === 'chart' ? 'bg-white text-stone-900 shadow-2xs font-bold' : 'text-stone-500 hover:text-stone-800 font-medium'" class="px-3 py-1.5 rounded-lg text-xs transition-all flex items-center gap-1.5">
 <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625z"></path></svg>
 <span>Chart View</span>
 </button>
 <button @click="activeTab = 'table'" :class="activeTab === 'table' ? 'bg-white text-stone-900 shadow-2xs font-bold' : 'text-stone-500 hover:text-stone-800 font-medium'" class="px-3 py-1.5 rounded-lg text-xs transition-all flex items-center gap-1.5">
 <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"></path></svg>
 <span>Table View</span>
 </button>
 </div>
 </div>

 <!-- Tab 1: Chart View -->
 <div x-show="activeTab === 'chart'" x-transition:enter="transition ease-out duration-200" class="w-full">
 <div class="h-64 sm:h-72 w-full relative">
 <canvas id="monthlySalesChart"></canvas>
 </div>
 </div>

 <!-- Tab 2: Table View -->
 <div x-show="activeTab === 'table'" x-transition:enter="transition ease-out duration-200" class="w-full">
 <div class="overflow-x-auto rounded-xl border border-stone-100">
 <table class="w-full text-left text-xs sm:text-sm min-w-[480px]">
 <thead>
 <tr class="bg-stone-50 text-stone-500 font-bold uppercase tracking-wider text-[11px] border-b border-stone-200/60">
 <th class="p-3.5">Month</th>
 <th class="p-3.5 text-center">Orders Count</th>
 <th class="p-3.5 text-right">Revenue</th>
 <th class="p-3.5 text-right w-36">Revenue Trend</th>
 </tr>
 </thead>
 <tbody class="divide-y divide-stone-100">
 @php
 $maxRevenue = $monthlySales->max('revenue') ?: 1;
 @endphp
 @forelse($monthlySales as $sale)
 <tr class="hover:bg-stone-50/70 transition-colors">
 <td class="p-3.5 font-bold text-stone-800 flex items-center gap-2">
 <span class="w-2 h-2 rounded-full bg-rose-500"></span>
 {{ $sale->month_year }}
 </td>
 <td class="p-3.5 text-center font-semibold text-stone-700">
 <span class="inline-block px-2.5 py-0.5 rounded-full bg-stone-100 text-stone-800 text-xs">
 {{ number_format($sale->orders_count) }} orders
 </span>
 </td>
 <td class="p-3.5 text-right font-extrabold text-stone-900 whitespace-nowrap">
 {{ formatPrice($sale->revenue) }}
 </td>
 <td class="p-3.5 text-right">
 <div class="w-full bg-stone-100 rounded-full h-2 overflow-hidden">
 <div class="bg-gradient-to-r from-rose-500 to-amber-500 h-2 rounded-full transition-all duration-500" style="width: {{ min(100, max(5, round(($sale->revenue / $maxRevenue) * 100))) }}%"></div>
 </div>
 </td>
 </tr>
 @empty
 <tr>
 <td colspan="4" class="p-8 text-center text-stone-400">
 <svg class="w-8 h-8 mx-auto mb-2 text-stone-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5m6 4.5h3m-6 3h6m-3-10.5v2.25m-3-2.25h6"></path></svg>
 No monthly sales data recorded yet.
 </td>
 </tr>
 @endforelse
 </tbody>
 </table>
 </div>
 </div>
 </div>
 
 <div class="mt-4 pt-3 border-t border-stone-100 flex items-center justify-between text-xs text-stone-450">
 <span>Showing {{ $monthlySales->count() }} active period(s)</span>
 <span class="hidden xs:inline">Updated automatically with real-time orders</span>
 </div>
 </div>

 <!-- Inventory Status Summary -->
 <div class="bg-white rounded-2xl p-4 sm:p-6 shadow-sm border border-stone-200/60 flex flex-col justify-between">
 <div>
 <h3 class="text-base sm:text-lg font-bold text-stone-850 mb-4 flex items-center gap-2">
 <div class="p-1.5 rounded-lg bg-amber-50 text-amber-500">
 <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
 <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.75 7.5h16.5M6.75 3.75h10.5a1.5 1.5 0 011.5 1.5v2.25H5.25V5.25a1.5 1.5 0 011.5-1.5z"></path>
 </svg>
 </div>
 Inventory Health
 </h3>

 @php
 $totalProductsCount = max(1, $inStockCount + $lowStockCount + $outOfStockCount);
 $inStockPct = round(($inStockCount / $totalProductsCount) * 100);
 $lowStockPct = round(($lowStockCount / $totalProductsCount) * 100);
 $outOfStockPct = round(($outOfStockCount / $totalProductsCount) * 100);
 @endphp

 <!-- Total Products Summary Badge -->
 <div class="mb-6 p-4 rounded-xl bg-stone-50 border border-stone-100 flex items-center justify-between">
 <div>
 <p class="text-xs text-stone-500 font-semibold uppercase tracking-wider">Catalog Products</p>
 <p class="text-xl font-black text-stone-900">{{ number_format($inStockCount + $lowStockCount + $outOfStockCount) }} Items</p>
 </div>
 <div class="w-10 h-10 rounded-full bg-stone-200/60 flex items-center justify-center font-bold text-stone-700 text-sm">
 100%
 </div>
 </div>

 <!-- Stock Item Progress Bars -->
 <div class="space-y-5">
 <!-- In Stock -->
 <div>
 <div class="flex items-center justify-between text-xs sm:text-sm font-semibold text-stone-700 mb-1.5">
 <span class="flex items-center gap-2">
 <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
 In Stock (Adequate)
 </span>
 <span class="font-bold text-stone-900">{{ number_format($inStockCount) }} <span class="text-stone-400 font-normal">({{ $inStockPct }}%)</span></span>
 </div>
 <div class="w-full bg-stone-100 rounded-full h-2.5 overflow-hidden">
 <div class="bg-emerald-500 h-2.5 rounded-full transition-all duration-500" style="width: {{ $inStockPct }}%"></div>
 </div>
 </div>

 <!-- Low Stock -->
 <div>
 <div class="flex items-center justify-between text-xs sm:text-sm font-semibold text-stone-700 mb-1.5">
 <span class="flex items-center gap-2">
 <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
 Low Stock (&lt; 5 Qty)
 </span>
 <span class="font-bold text-amber-600">{{ number_format($lowStockCount) }} <span class="text-stone-400 font-normal">({{ $lowStockPct }}%)</span></span>
 </div>
 <div class="w-full bg-stone-100 rounded-full h-2.5 overflow-hidden">
 <div class="bg-amber-500 h-2.5 rounded-full transition-all duration-500" style="width: {{ $lowStockPct }}%"></div>
 </div>
 </div>

 <!-- Out of Stock -->
 <div>
 <div class="flex items-center justify-between text-xs sm:text-sm font-semibold text-stone-700 mb-1.5">
 <span class="flex items-center gap-2">
 <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>
 Out of Stock
 </span>
 <span class="font-bold text-rose-600">{{ number_format($outOfStockCount) }} <span class="text-stone-400 font-normal">({{ $outOfStockPct }}%)</span></span>
 </div>
 <div class="w-full bg-stone-100 rounded-full h-2.5 overflow-hidden">
 <div class="bg-rose-500 h-2.5 rounded-full transition-all duration-500" style="width: {{ $outOfStockPct }}%"></div>
 </div>
 </div>
 </div>
 </div>

 <div class="mt-6 pt-4 border-t border-stone-100 no-print">
 <a href="{{ route('admin.products.index') }}" class="w-full py-2.5 px-4 bg-stone-900 hover:bg-stone-800 text-white rounded-xl text-xs sm:text-sm font-semibold transition-colors flex items-center justify-center gap-2 shadow-2xs">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.75 7.5h16.5M6.75 3.75h10.5a1.5 1.5 0 011.5 1.5v2.25H5.25V5.25a1.5 1.5 0 011.5-1.5z"></path></svg>
 Manage Product Inventory
 </a>
 </div>
 </div>
 </div>

 <!-- Bottom Section: Best Selling Products & VIP Customers -->
 <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
 
 <!-- Best-Selling Products -->
 <div class="bg-white rounded-2xl p-4 sm:p-6 shadow-sm border border-stone-200/60 flex flex-col justify-between">
 <div>
 <div class="flex items-center justify-between gap-2 mb-4 pb-3 border-b border-stone-100">
 <h3 class="text-base sm:text-lg font-bold text-stone-850 flex items-center gap-2">
 <div class="p-1.5 rounded-lg bg-amber-50 text-amber-500">
 <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
 <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385c.116.486-.41.869-.831.618l-4.757-2.853a.563.563 0 00-.58 0l-4.757 2.853c-.42.25-.947-.132-.831-.618l1.285-5.385a.563.563 0 00-.182-.557l-4.204-3.602c-.38-.325-.178-.948.32-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z"></path>
 </svg>
 </div>
 Top-Selling Products
 </h3>
 <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-amber-50 text-amber-700 border border-amber-200/50">Top 8</span>
 </div>

 <div class="overflow-x-auto rounded-xl border border-stone-100">
 <table class="w-full text-left text-xs sm:text-sm">
 <thead>
 <tr class="bg-stone-50 text-stone-500 font-bold uppercase tracking-wider text-[11px] border-b border-stone-200/60">
 <th class="p-3 w-10 text-center">#</th>
 <th class="p-3">Product Name</th>
 <th class="p-3 text-center">Units Sold</th>
 <th class="p-3 text-right">Revenue</th>
 </tr>
 </thead>
 <tbody class="divide-y divide-stone-100">
 @forelse($topProducts as $index => $item)
 <tr class="hover:bg-stone-50/70 transition-colors">
 <td class="p-3 text-center font-bold text-stone-400 text-xs">
 <span class="inline-flex items-center justify-center w-6 h-6 rounded-full {{ $index === 0 ? 'bg-amber-100 text-amber-800' : ($index === 1 ? 'bg-stone-200 text-stone-700' : ($index === 2 ? 'bg-amber-50 text-amber-700' : 'bg-stone-100 text-stone-500')) }}">
 {{ $index + 1 }}
 </span>
 </td>
 <td class="p-3 font-semibold text-stone-800">
 <p class="line-clamp-1" title="{{ $item->product?->name ?? 'Deleted Product' }}">
 {{ $item->product?->name ?? 'Deleted Product' }}
 </p>
 </td>
 <td class="p-3 text-center">
 <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-600 whitespace-nowrap">
 {{ number_format($item->total_qty) }} sold
 </span>
 </td>
 <td class="p-3 text-right font-extrabold text-stone-900 whitespace-nowrap">
 {{ formatPrice($item->total_sales) }}
 </td>
 </tr>
 @empty
 <tr>
 <td colspan="4" class="p-6 text-center text-stone-400">No product sales transactions recorded yet.</td>
 </tr>
 @endforelse
 </tbody>
 </table>
 </div>
 </div>
 
 <div class="mt-4 pt-3 border-t border-stone-100 no-print flex justify-end">
 <a href="{{ route('admin.products.index') }}" class="text-xs font-semibold text-rose-500 hover:text-rose-600 transition-colors">View All Products →</a>
 </div>
 </div>

 <!-- VIP Customers by Spending -->
 <div class="bg-white rounded-2xl p-4 sm:p-6 shadow-sm border border-stone-200/60 flex flex-col justify-between">
 <div>
 <div class="flex items-center justify-between gap-2 mb-4 pb-3 border-b border-stone-100">
 <h3 class="text-base sm:text-lg font-bold text-stone-850 flex items-center gap-2">
 <div class="p-1.5 rounded-lg bg-emerald-50 text-emerald-500">
 <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
 <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"></path>
 </svg>
 </div>
 VIP Customers Overview
 </h3>
 <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200/50">Top Spenders</span>
 </div>

 <div class="overflow-x-auto rounded-xl border border-stone-100">
 <table class="w-full text-left text-xs sm:text-sm">
 <thead>
 <tr class="bg-stone-50 text-stone-500 font-bold uppercase tracking-wider text-[11px] border-b border-stone-200/60">
 <th class="p-3 w-10 text-center">#</th>
 <th class="p-3">Customer Details</th>
 <th class="p-3 text-center">Orders</th>
 <th class="p-3 text-right">Total Spent</th>
 </tr>
 </thead>
 <tbody class="divide-y divide-stone-100">
 @forelse($topCustomers as $index => $item)
 <tr class="hover:bg-stone-50/70 transition-colors">
 <td class="p-3 text-center font-bold text-stone-400 text-xs">
 <span class="inline-flex items-center justify-center w-6 h-6 rounded-full {{ $index === 0 ? 'bg-emerald-100 text-emerald-800' : 'bg-stone-100 text-stone-500' }}">
 {{ $index + 1 }}
 </span>
 </td>
 <td class="p-3 font-semibold text-stone-800">
 <div class="flex items-center gap-2">
 <div class="w-7 h-7 rounded-full bg-stone-100 text-stone-700 font-bold flex items-center justify-center text-xs flex-shrink-0 border border-stone-200">
 {{ strtoupper(substr($item->user?->name ?? 'G', 0, 1)) }}
 </div>
 <div class="min-w-0">
 <p class="font-bold text-stone-900 line-clamp-1">{{ $item->user?->name ?? 'Guest User' }}</p>
 <p class="text-[11px] font-normal text-stone-450 truncate">{{ $item->user?->email ?? 'N/A' }}</p>
 </div>
 </div>
 </td>
 <td class="p-3 text-center">
 <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 whitespace-nowrap">
 {{ number_format($item->total_orders) }} orders
 </span>
 </td>
 <td class="p-3 text-right font-extrabold text-stone-900 whitespace-nowrap">
 {{ formatPrice($item->total_spent) }}
 </td>
 </tr>
 @empty
 <tr>
 <td colspan="4" class="p-6 text-center text-stone-400">No customer purchase records available yet.</td>
 </tr>
 @endforelse
 </tbody>
 </table>
 </div>
 </div>
 
 <div class="mt-4 pt-3 border-t border-stone-100 no-print flex justify-end">
 <a href="{{ route('admin.customers.index') }}" class="text-xs font-semibold text-rose-500 hover:text-rose-600 transition-colors">View All Customers →</a>
 </div>
 </div>

 </div>
</div>

<!-- Print Styles -->
<style>
 @media print {
 aside, header, #mobile-nav-toggle, .no-print {
 display: none !important;
 }
 body {
 background-color: white !important;
 }
 main {
 padding: 0 !important;
 }
 .shadow-sm, .shadow-md, .shadow-2xs {
 box-shadow: none !important;
 }
 .border {
 border-color: #e7e5e4 !important;
 }
 }
</style>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
 document.addEventListener("DOMContentLoaded", function () {
 const ctx = document.getElementById('monthlySalesChart')?.getContext('2d');
 if (!ctx) return;

 const monthlyData = @json($monthlySales);

 // Sort data chronologically for chart display
 const sortedData = [...monthlyData].reverse();
 const labels = sortedData.map(item => item.month_year);
 const revenues = sortedData.map(item => parseFloat(item.revenue));
 const orders = sortedData.map(item => parseInt(item.orders_count));

 new Chart(ctx, {
 type: 'bar',
 data: {
 labels: labels,
 datasets: [
 {
 label: 'Revenue ({{ getSetting('currency_symbol', '$') }})',
 data: revenues,
 backgroundColor: 'rgba(244, 63, 94, 0.85)',
 hoverBackgroundColor: 'rgba(225, 29, 72, 1)',
 borderRadius: 6,
 yAxisID: 'y'
 },
 {
 label: 'Orders Count',
 data: orders,
 type: 'line',
 borderColor: '#f59e0b',
 backgroundColor: 'rgba(245, 158, 11, 0.1)',
 borderWidth: 3,
 pointRadius: 4,
 pointBackgroundColor: '#f59e0b',
 fill: false,
 yAxisID: 'y1'
 }
 ]
 },
 options: {
 responsive: true,
 maintainAspectRatio: false,
 plugins: {
 legend: {
 display: true,
 position: 'top',
 labels: {
 font: { family: 'Plus Jakarta Sans', size: 12 },
 usePointStyle: true
 }
 },
 tooltip: {
 padding: 12,
 cornerRadius: 8,
 bodyFont: { family: 'Plus Jakarta Sans' },
 titleFont: { family: 'Plus Jakarta Sans', weight: 'bold' }
 }
 },
 scales: {
 y: {
 type: 'linear',
 display: true,
 position: 'left',
 beginAtZero: true,
 grid: { color: '#f5f5f4' },
 ticks: {
 font: { family: 'Plus Jakarta Sans', size: 11 },
 callback: function(value) {
 return '{{ getSetting('currency_symbol', '$') }}' + value.toLocaleString();
 }
 }
 },
 y1: {
 type: 'linear',
 display: true,
 position: 'right',
 beginAtZero: true,
 grid: { drawOnChartArea: false },
 ticks: {
 font: { family: 'Plus Jakarta Sans', size: 11 },
 precision: 0,
 callback: function(value) {
 return value + ' orders';
 }
 }
 },
 x: {
 grid: { display: false },
 ticks: { font: { family: 'Plus Jakarta Sans', size: 11 } }
 }
 }
 }
 });
 });
</script>
@endpush
@endsection
