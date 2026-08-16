@extends('layouts.app')

@section('title', 'My Orders — ' . getSetting('site_name', 'ShohojKena'))

@section('content')
<div class="container-app py-6 sm:py-8">
    <div class="mb-6">
        <h1 class="text-2xl sm:text-3xl font-extrabold font-display text-stone-900 tracking-tight">Order History</h1>
        <p class="text-xs sm:text-sm text-stone-500 mt-1">Review all your past and current orders, track deliveries, and download invoices.</p>
    </div>

    <div class="grid lg:grid-cols-[240px_1fr] gap-6 lg:gap-8">
        <!-- Navigation -->
        @include('customer.account._nav', ['active' => 'orders'])

        <div>
            @if($orders->count() > 0)
                <div class="space-y-4">
                    @foreach($orders as $order)
                        <div class="bg-white rounded-3xl border border-stone-200/80 shadow-2xs p-4 sm:p-6 hover:shadow-xs transition-all">
                            <!-- Order Header -->
                            <div class="flex flex-wrap items-center justify-between gap-3 pb-3.5 border-b border-stone-100 mb-3.5">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="font-mono font-bold text-sm sm:text-base text-stone-900">{{ $order->order_no }}</span>
                                        <span class="text-[10px] px-2 py-0.5 rounded-full font-bold uppercase bg-stone-100 text-stone-600">
                                            {{ strtoupper($order->payment_method) }}
                                        </span>
                                    </div>
                                    <p class="text-[11px] text-stone-400 mt-0.5">{{ $order->created_at->format('d M, Y • h:i A') }}</p>
                                </div>
                                <div>
                                    @include('customer.account._status-badge')
                                </div>
                            </div>

                            <!-- Product Thumbnails Row -->
                            <div class="flex flex-wrap items-center gap-2.5 mb-4">
                                @foreach($order->orderItems->take(4) as $item)
                                    @php
                                        $prod = $item->product;
                                        $imgUrl = $prod ? ($prod->primary_image_url ?? $prod->images->first()?->image_path ?? '') : '';
                                        $prodName = $prod ? $prod->name : 'Ordered Item';
                                    @endphp
                                    <div class="flex items-center gap-2 bg-stone-50 rounded-xl p-1.5 pr-3 border border-stone-200/60 max-w-[200px]">
                                        <div class="w-10 h-10 rounded-lg bg-stone-200 overflow-hidden shrink-0">
                                            @if($imgUrl)
                                                <img src="{{ $imgUrl }}" alt="{{ $prodName }}" class="w-full h-full object-cover" loading="lazy">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center text-xs text-stone-400 font-bold bg-stone-100">🛍️</div>
                                            @endif
                                        </div>
                                        <div class="min-w-0">
                                            <p class="text-xs font-bold text-stone-800 truncate leading-tight">{{ $prodName }}</p>
                                            <p class="text-[10px] text-stone-400">Qty: {{ $item->quantity }}</p>
                                        </div>
                                    </div>
                                @endforeach

                                @if($order->orderItems->count() > 4)
                                    <span class="px-2.5 py-1 rounded-xl bg-stone-100 text-stone-600 text-xs font-bold">
                                        +{{ $order->orderItems->count() - 4 }} more
                                    </span>
                                @endif
                            </div>

                            <!-- Order Footer / Actions -->
                            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 pt-3.5 border-t border-stone-100">
                                <div class="text-xs text-stone-500">
                                    <span>{{ $order->orderItems->count() }} items • </span>
                                    <span class="text-stone-900 font-extrabold text-sm sm:text-base">{{ formatPrice($order->total) }}</span>
                                </div>

                                <div class="flex items-center gap-2 w-full sm:w-auto justify-end">
                                    <a href="{{ route('orders.invoice', $order->order_no) }}" target="_blank" class="px-3.5 py-1.5 rounded-xl border border-stone-200 bg-white hover:bg-stone-50 text-stone-700 text-xs font-bold transition-all shadow-2xs">
                                        Invoice
                                    </a>
                                    <a href="{{ route('account.orderShow', $order->order_no) }}" class="px-4 py-1.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold transition-all shadow-xs flex items-center gap-1">
                                        <span>Details</span>
                                        <span>→</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    <!-- Pagination -->
                    <div class="pt-4">
                        {{ $orders->links() }}
                    </div>
                </div>
            @else
                <div class="text-center py-16 px-4 bg-white rounded-3xl border border-stone-200/80 shadow-2xs">
                    <div class="w-16 h-16 rounded-full bg-rose-50 text-rose-400 flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                    </div>
                    <h3 class="text-lg font-bold text-stone-900 mb-1">No orders found</h3>
                    <p class="text-xs sm:text-sm text-stone-500 max-w-sm mx-auto mb-6">You have not made any purchases yet. Browse our store to place your first order.</p>
                    <a href="{{ route('products.index') }}" class="inline-flex items-center gap-1.5 px-6 py-2.5 rounded-full bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs shadow-md transition-all">
                        Browse Products
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
