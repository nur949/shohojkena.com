@extends('layouts.app')

@section('title', 'My Account — ShohojKena')

@section('content')
<div class="container-app py-8">
 <h1 class="text-2xl md:text-3xl font-bold font-display mb-6">My Account</h1>

 <div class="grid lg:grid-cols-[240px_1fr] gap-8">
 @include('customer.account._nav', ['active' => 'dashboard'])

 <div class="space-y-6">
 <div class="grid sm:grid-cols-3 gap-4">
 <div class="card p-5">
 <div class="w-10 h-10 rounded-full bg-rose-50 text-rose-500 flex items-center justify-center text-xl mb-3">
 <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
 </div>
 <p class="text-2xl font-bold text-stone-800">{{ $totalOrders }}</p>
 <p class="text-sm text-stone-400">Total Order</p>
 </div>
 <div class="card p-5">
 <div class="w-10 h-10 rounded-full bg-amber-50 text-amber-600 flex items-center justify-center text-xl mb-3">
 <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
 </div>
 <p class="text-2xl font-bold text-stone-800">{{ formatPrice($totalSpent) }}</p>
 <p class="text-sm text-stone-400">Total Spent</p>
 </div>
 <div class="card p-5">
 <div class="w-10 h-10 rounded-full bg-rose-50 text-rose-500 flex items-center justify-center text-xl mb-3">
 <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
 </div>
 <p class="text-2xl font-bold text-stone-800">{{ wishlistCount() }}</p>
 <p class="text-sm text-stone-400">Wishlist Items</p>
 </div>
 </div>

 <div class="card p-6">
 <div class="flex items-center justify-between mb-4">
 <h3 class="font-bold text-lg">Recent Orders</h3>
 <a href="{{ route('account.orders') }}" class="text-sm text-rose-700 hover:underline">View All →</a>
 </div>
 @if($orders->count() > 0)
 <div class="overflow-x-auto">
 <table class="w-full text-sm">
 <thead class="text-stone-400 border-b border-stone-100">
 <tr>
 <th class="text-left py-2 font-medium">Order Number</th>
 <th class="text-left py-2 font-medium">Date</th>
 <th class="text-left py-2 font-medium">Grand Total</th>
 <th class="text-left py-2 font-medium">Status</th>
 <th class="text-left py-2 font-medium"></th>
 </tr>
 </thead>
 <tbody>
 @foreach($orders as $order)
 <tr class="border-b border-stone-50">
 <td class="py-3 font-semibold text-stone-800">{{ $order->order_no }}</td>
 <td class="py-3 text-stone-500">{{ $order->created_at->format('d M, Y') }}</td>
 <td class="py-3 font-semibold">{{ formatPrice($order->total) }}</td>
 <td class="py-3">@include('customer.account._status-badge')</td>
 <td class="py-3"><a href="{{ route('account.orderShow', $order->order_no) }}" class="text-rose-700 hover:underline text-xs">View</a></td>
 </tr>
 @endforeach
 </tbody>
 </table>
 </div>
 @else
 <div class="text-center py-8">
 <p class="text-stone-400 mb-3">No orders placed yet।</p>
 <a href="{{ route('products.index') }}" class="btn-primary">Start Shopping</a>
 </div>
 @endif
 </div>
 </div>
 </div>
</div>
@endsection
