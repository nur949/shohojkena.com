@extends('layouts.app')

@section('title', 'Order Details #' . $order->order_no . ' — ' . getSetting('site_name', 'ShohojKena'))

@section('content')
<div class="container-app py-6 sm:py-8">
    <!-- Breadcrumb -->
    <nav class="text-xs text-stone-500 mb-6 flex items-center gap-1.5 flex-wrap">
        <a href="{{ route('account.dashboard') }}" class="hover:text-rose-600 transition-colors">Account</a>
        <span class="text-stone-300">/</span>
        <a href="{{ route('account.orders') }}" class="hover:text-rose-600 transition-colors">Orders</a>
        <span class="text-stone-300">/</span>
        <span class="text-stone-900 font-bold font-mono">{{ $order->order_no }}</span>
    </nav>

    <div class="grid lg:grid-cols-[240px_1fr] gap-6 lg:gap-8">
        <!-- Navigation -->
        @include('customer.account._nav', ['active' => 'orders'])

        <div class="space-y-6">
            <!-- Order Header & Status Tracker -->
            <div class="bg-white rounded-3xl border border-stone-200/80 shadow-2xs p-5 sm:p-7">
                <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b border-stone-100 mb-5">
                    <div>
                        <div class="flex items-center gap-2.5 flex-wrap">
                            <h1 class="text-lg sm:text-2xl font-black font-display text-stone-900 font-mono">{{ $order->order_no }}</h1>
                            @include('customer.account._status-badge')
                        </div>
                        <p class="text-xs text-stone-400 mt-1">Placed on {{ $order->created_at->format('d M, Y • h:i A') }}</p>
                    </div>

                    <div class="flex items-center gap-2">
                        <a href="{{ route('orders.invoice', $order->order_no) }}" target="_blank" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-stone-100 hover:bg-stone-200 text-stone-700 text-xs font-bold transition-all shadow-2xs">
                            <svg class="w-4 h-4 text-stone-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                            <span>Download Invoice</span>
                        </a>
                    </div>
                </div>

                <!-- Stepper Progress Bar (Responsive) -->
                @php 
                    $steps = ['pending', 'confirmed', 'processing', 'shipped', 'delivered'];
                    $stepLabels = [
                        'pending' => 'Order Placed',
                        'confirmed' => 'Confirmed',
                        'processing' => 'Processing',
                        'shipped' => 'Dispatched',
                        'delivered' => 'Delivered',
                    ];
                    $currentIdx = array_search($order->status, $steps);
                @endphp

                @if($order->status === 'cancelled')
                    <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold flex items-center gap-2">
                        <svg class="w-5 h-5 text-rose-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        <span>This order was cancelled. If you need any assistance, please reach out to customer support.</span>
                    </div>
                @else
                    <!-- Stepper -->
                    <div class="py-2">
                        <div class="grid grid-cols-5 gap-1 sm:gap-2 relative">
                            @foreach($steps as $i => $step)
                                @php 
                                    $isPassed = $currentIdx !== false && $i <= $currentIdx;
                                    $isCurrent = $currentIdx !== false && $i === $currentIdx;
                                @endphp
                                <div class="flex flex-col items-center text-center relative z-10">
                                    <!-- Step Circle -->
                                    <div class="w-7 h-7 sm:w-9 sm:h-9 rounded-full flex items-center justify-center text-[10px] sm:text-xs font-black transition-all shadow-2xs {{ $isPassed ? 'bg-rose-600 text-white shadow-rose-200' : 'bg-stone-100 text-stone-400 border border-stone-200' }}">
                                        @if($isPassed && $i < $currentIdx)
                                            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-white" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                        @else
                                            {{ $i + 1 }}
                                        @endif
                                    </div>
                                    <!-- Step Label -->
                                    <span class="text-[9px] sm:text-xs mt-1.5 font-bold leading-tight {{ $isCurrent ? 'text-rose-600' : ($isPassed ? 'text-stone-800' : 'text-stone-400') }}">
                                        {{ $stepLabels[$step] }}
                                    </span>
                                </div>
                            @endforeach

                            <!-- Connector Line Behind -->
                            <div class="absolute top-3.5 sm:top-4.5 left-6 right-6 h-0.5 bg-stone-200 -z-0">
                                @if($currentIdx !== false)
                                    <div class="h-full bg-rose-600 transition-all" style="width: {{ ($currentIdx / 4) * 100 }}%;"></div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Ordered Items Card -->
            <div class="bg-white rounded-3xl border border-stone-200/80 shadow-2xs p-5 sm:p-7">
                <h2 class="text-base sm:text-lg font-bold font-display text-stone-900 mb-4 pb-3 border-b border-stone-100">
                    Ordered Items ({{ $order->orderItems->count() }})
                </h2>

                <div class="divide-y divide-stone-100">
                    @foreach($order->orderItems as $item)
                        @php
                            $prod = $item->product;
                            $imgUrl = $prod ? ($prod->primary_image_url ?? $prod->images->first()?->image_path ?? '') : '';
                            $prodName = $prod ? $prod->name : 'Ordered Product';
                            $prodUrl = $prod ? route('product.show', $prod->slug) : '#';
                        @endphp
                        <div class="py-3.5 first:pt-0 last:pb-0 flex items-center gap-3 sm:gap-4">
                            <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl bg-stone-100 overflow-hidden shrink-0 border border-stone-200/80">
                                @if($imgUrl)
                                    <img src="{{ $imgUrl }}" alt="{{ $prodName }}" class="w-full h-full object-cover" loading="lazy">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-stone-400 text-xs font-bold">🛍️</div>
                                @endif
                            </div>

                            <div class="flex-1 min-w-0">
                                <a href="{{ $prodUrl }}" class="font-bold text-xs sm:text-sm text-stone-800 hover:text-rose-600 transition-colors line-clamp-1 leading-snug">
                                    {{ $prodName }}
                                </a>
                                <p class="text-xs text-stone-400 mt-0.5">
                                    {{ formatPrice($item->price) }} × {{ $item->quantity }}
                                </p>
                            </div>

                            <div class="text-right shrink-0">
                                <span class="font-extrabold text-xs sm:text-sm text-stone-900">{{ formatPrice($item->subtotal) }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Price Summary Breakdown -->
                <div class="border-t border-stone-100 mt-5 pt-4 space-y-2 text-xs sm:text-sm">
                    <div class="flex justify-between text-stone-600">
                        <span>Subtotal</span>
                        <span>{{ formatPrice($order->subtotal) }}</span>
                    </div>
                    @if($order->discount > 0)
                        <div class="flex justify-between text-emerald-600 font-semibold">
                            <span>Coupon Discount</span>
                            <span>-{{ formatPrice($order->discount) }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between text-stone-600">
                        <span>Delivery Fee</span>
                        <span>{{ formatPrice($order->shipping_charge) }}</span>
                    </div>
                    <div class="flex justify-between font-black text-sm sm:text-base border-t border-stone-200/80 pt-3 text-stone-900">
                        <span>Grand Total</span>
                        <span class="text-rose-600 text-base sm:text-lg">{{ formatPrice($order->total) }}</span>
                    </div>
                </div>
            </div>

            <!-- Shipping & Payment Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6">
                <!-- Delivery Info Card -->
                <div class="bg-white rounded-3xl border border-stone-200/80 shadow-2xs p-5 sm:p-6">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-stone-400 mb-3 flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-rose-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span>Shipping Address</span>
                    </h3>
                    @php $a = $order->shipping_address ?? []; @endphp
                    <div class="space-y-1 text-xs sm:text-sm text-stone-700">
                        <p class="font-bold text-stone-900">{{ $a['first_name'] ?? '' }} {{ $a['last_name'] ?? '' }}</p>
                        <p class="text-stone-500 font-mono">{{ $a['phone'] ?? '' }}</p>
                        <p class="text-stone-600 leading-relaxed">{{ $a['address'] ?? 'No address recorded' }}</p>
                        <p class="text-stone-500">{{ $a['city'] ?? '' }} {{ $a['postcode'] ?? '' }}</p>
                    </div>
                </div>

                <!-- Payment Info Card -->
                <div class="bg-white rounded-3xl border border-stone-200/80 shadow-2xs p-5 sm:p-6">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-stone-400 mb-3 flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-rose-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                        <span>Payment Details</span>
                    </h3>
                    <div class="space-y-2 text-xs sm:text-sm text-stone-700">
                        <div class="flex items-center justify-between">
                            <span class="text-stone-500">Method:</span>
                            <span class="font-bold text-stone-900">{{ strtoupper($order->payment_method) }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-stone-500">Payment Status:</span>
                            @if($order->payment_status === 'paid')
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-emerald-100 text-emerald-700">Paid</span>
                            @else
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-amber-100 text-amber-700">Cash on Delivery</span>
                            @endif
                        </div>
                        @if($order->notes)
                            <div class="pt-2 border-t border-stone-100 text-xs text-stone-500">
                                <span class="font-bold text-stone-700">Notes:</span> {{ $order->notes }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Bottom Actions -->
            <div class="flex flex-wrap items-center justify-between gap-3 pt-2">
                <a href="{{ route('account.orders') }}" class="px-5 py-2.5 rounded-xl border border-stone-200 bg-white hover:bg-stone-50 text-stone-700 text-xs font-bold transition-all shadow-2xs">
                    ← Back to Orders
                </a>

                <div class="flex items-center gap-2">
                    <a href="javascript:window.print()" class="px-4 py-2.5 rounded-xl border border-stone-200 bg-white hover:bg-stone-50 text-stone-700 text-xs font-bold transition-all shadow-2xs inline-flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-stone-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                        <span>Print</span>
                    </a>
                    
                    @php $waNum = preg_replace('/[^0-9]/', '', getSetting('whatsapp_number', '8801739391331')); @endphp
                    <a href="https://wa.me/{{ $waNum }}?text={{ urlencode('Hello ShohojKena, I have an inquiry about my order #' . $order->order_no) }}" target="_blank" rel="noopener noreferrer" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition-all shadow-xs inline-flex items-center gap-1.5">
                        <span>WhatsApp Help</span>
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
