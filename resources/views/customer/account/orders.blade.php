@extends('layouts.app')

@section('title', 'My Orders — ShohojKena')

@section('content')
<div class="container-app py-8">
 <h1 class="text-2xl md:text-3xl font-bold font-display mb-6">My Orders</h1>
 <div class="grid lg:grid-cols-[240px_1fr] gap-8">
 @include('customer.account._nav', ['active' => 'orders'])
 <div>
 @if($orders->count() > 0)
 <div class="space-y-4">
 @foreach($orders as $order)
 <div class="card p-5">
 <div class="flex flex-wrap items-center justify-between gap-3 mb-3">
 <div>
 <p class="font-bold text-stone-800">{{ $order->order_no }}</p>
 <p class="text-xs text-stone-400">{{ $order->created_at->format('d M, Y • h:i A') }}</p>
 </div>
 @include('customer.account._status-badge')
 </div>
 <div class="flex flex-wrap gap-3 mb-3">
 @foreach($order->orderItems->take(3) as $item)
 <div class="flex items-center gap-2 bg-stone-50 rounded-lg p-2 pr-4">
 <div class="w-10 h-10 rounded bg-stone-200 overflow-hidden shrink-0">
 <img src="{{ $item->product->images->first()?->image_path ?? '' }}" class="w-full h-full object-cover">
 </div>
 <div>
 <p class="text-xs font-medium text-stone-700 line-clamp-1">{{ $item->product->name }}</p>
 <p class="text-xs text-stone-400">× {{ $item->quantity }}</p>
 </div>
 </div>
 @endforeach
 @if($order->orderItems->count() > 3)
 <div class="flex items-center px-3 text-sm text-stone-400">+{{ $order->orderItems->count() - 3 }} more</div>
 @endif
 </div>
 <div class="flex items-center justify-between border-t border-stone-100 pt-3">
 <span class="text-sm text-stone-500">{{ $order->orderItems->count() }} items • <strong class="text-stone-800">{{ formatPrice($order->total) }}</strong></span>
 <a href="{{ route('account.orderShow', $order->order_no) }}" class="text-sm text-rose-500 hover:underline font-semibold">View Details →</a>
 </div>
 </div>
 @endforeach
 </div>
 <div class="mt-6">{{ $orders->links() }}</div>
 @else
 <div class="text-center py-20 card">
 <div class="flex justify-center text-stone-300 mb-4">
 <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
 </div>
 <h3 class="text-xl font-bold text-stone-800 mb-2">No orders placed yet</h3>
 <p class="text-stone-500 mb-4">You have no order history.</p>
 <a href="{{ route('products.index') }}" class="btn-primary">Start Shopping</a>
 </div>
 @endif
 </div>
 </div>
</div>
@endsection
