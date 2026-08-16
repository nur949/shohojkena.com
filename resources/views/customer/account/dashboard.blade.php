@extends('layouts.app')

@section('title', 'My Account — ' . getSetting('site_name', 'ShohojKena'))

@section('content')
<div class="container-app py-6 sm:py-8">
    <!-- Top Welcome Banner -->
    <div class="bg-gradient-to-r from-rose-50 via-white to-stone-50 rounded-3xl p-5 sm:p-7 border border-rose-100/80 shadow-2xs mb-6 sm:mb-8 flex flex-col sm:flex-row items-center justify-between gap-4">
        <div class="flex items-center gap-4 text-center sm:text-left">
            <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-full overflow-hidden border-2 border-white shadow-sm shrink-0 bg-rose-100">
                <img src="{{ auth()->user()->profile_photo_url }}" alt="{{ auth()->user()->name }}" class="w-full h-full object-cover">
            </div>
            <div>
                <h1 class="text-xl sm:text-2xl font-extrabold font-display text-stone-900 leading-tight">
                    Hello, {{ auth()->user()->name }}! 👋
                </h1>
                <p class="text-xs sm:text-sm text-stone-500 mt-0.5">Welcome back to your {{ getSetting('site_name', 'ShohojKena') }} personal customer dashboard.</p>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('products.index') }}" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold shadow-xs transition-all active:scale-95">
                Browse Products →
            </a>
        </div>
    </div>

    <div class="grid lg:grid-cols-[240px_1fr] gap-6 lg:gap-8">
        <!-- Navigation -->
        @include('customer.account._nav', ['active' => 'dashboard'])

        <div class="space-y-6 sm:space-y-8">
            <!-- 3 Stat Highlight Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5 sm:gap-5">
                <!-- Total Orders -->
                <a href="{{ route('account.orders') }}" class="group p-4 sm:p-5 rounded-2xl bg-white border border-stone-200/80 shadow-2xs hover:border-rose-300 hover:shadow-xs transition-all flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold text-stone-400 uppercase tracking-wider">Total Orders</p>
                        <p class="text-2xl sm:text-3xl font-black font-display text-stone-900 mt-1">{{ $totalOrders }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                    </div>
                </a>

                <!-- Total Spent -->
                <div class="p-4 sm:p-5 rounded-2xl bg-white border border-stone-200/80 shadow-2xs flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold text-stone-400 uppercase tracking-wider">Total Spent</p>
                        <p class="text-2xl sm:text-3xl font-black font-display text-stone-900 mt-1">{{ formatPrice($totalSpent) }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </div>

                <!-- Wishlist Items -->
                <a href="{{ route('wishlist.index') }}" class="group p-4 sm:p-5 rounded-2xl bg-white border border-stone-200/80 shadow-2xs hover:border-rose-300 hover:shadow-xs transition-all flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold text-stone-400 uppercase tracking-wider">Wishlist Items</p>
                        <p class="text-2xl sm:text-3xl font-black font-display text-stone-900 mt-1">{{ wishlistCount() }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                    </div>
                </a>
            </div>

            <!-- Quick Action Shortcuts -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                <a href="{{ route('account.orders') }}" class="p-3.5 rounded-2xl bg-stone-50 hover:bg-rose-50/70 border border-stone-200/70 transition-all text-center group">
                    <span class="text-xl block mb-1">📦</span>
                    <span class="text-xs font-bold text-stone-800 group-hover:text-rose-600 transition-colors">Track Orders</span>
                </a>
                <a href="{{ route('account.profile') }}" class="p-3.5 rounded-2xl bg-stone-50 hover:bg-rose-50/70 border border-stone-200/70 transition-all text-center group">
                    <span class="text-xl block mb-1">👤</span>
                    <span class="text-xs font-bold text-stone-800 group-hover:text-rose-600 transition-colors">Edit Profile</span>
                </a>
                <a href="{{ route('account.password') }}" class="p-3.5 rounded-2xl bg-stone-50 hover:bg-rose-50/70 border border-stone-200/70 transition-all text-center group">
                    <span class="text-xl block mb-1">🔒</span>
                    <span class="text-xs font-bold text-stone-800 group-hover:text-rose-600 transition-colors">Password</span>
                </a>
                <a href="{{ route('account.settings') }}" class="p-3.5 rounded-2xl bg-stone-50 hover:bg-rose-50/70 border border-stone-200/70 transition-all text-center group">
                    <span class="text-xl block mb-1">⚙️</span>
                    <span class="text-xs font-bold text-stone-800 group-hover:text-rose-600 transition-colors">Settings</span>
                </a>
            </div>

            <!-- Recent Orders Section -->
            <div class="bg-white rounded-3xl border border-stone-200/80 shadow-2xs p-5 sm:p-7">
                <div class="flex items-center justify-between pb-4 border-b border-stone-100 mb-4">
                    <div>
                        <h2 class="font-extrabold font-display text-base sm:text-lg text-stone-900">Recent Orders</h2>
                        <p class="text-[11px] text-stone-400">Your latest purchases and shipment statuses.</p>
                    </div>
                    @if($orders->count() > 0)
                        <a href="{{ route('account.orders') }}" class="text-xs font-bold text-rose-600 hover:text-rose-700 transition-colors">
                            View All ({{ $totalOrders }}) →
                        </a>
                    @endif
                </div>

                @if($orders->count() > 0)
                    <!-- Desktop / Tablet Table View (hidden on small phones) -->
                    <div class="hidden sm:block overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="text-stone-400 font-bold uppercase tracking-wider border-b border-stone-100">
                                <tr>
                                    <th class="py-3 px-2">Order No</th>
                                    <th class="py-3 px-2">Date</th>
                                    <th class="py-3 px-2">Items</th>
                                    <th class="py-3 px-2">Total Amount</th>
                                    <th class="py-3 px-2">Status</th>
                                    <th class="py-3 px-2 text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-stone-100 text-stone-700">
                                @foreach($orders as $order)
                                    <tr class="hover:bg-stone-50/70 transition-colors">
                                        <td class="py-3.5 px-2 font-mono font-bold text-stone-900">{{ $order->order_no }}</td>
                                        <td class="py-3.5 px-2 text-stone-500">{{ $order->created_at->format('d M, Y') }}</td>
                                        <td class="py-3.5 px-2">{{ $order->orderItems->count() }} items</td>
                                        <td class="py-3.5 px-2 font-extrabold text-stone-900">{{ formatPrice($order->total) }}</td>
                                        <td class="py-3.5 px-2">@include('customer.account._status-badge')</td>
                                        <td class="py-3.5 px-2 text-right">
                                            <a href="{{ route('account.orderShow', $order->order_no) }}" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-rose-50 text-rose-600 font-bold text-[11px] hover:bg-rose-100 transition-all">
                                                <span>View</span>
                                                <span>→</span>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Mobile Card View (optimized for phones < 640px) -->
                    <div class="sm:hidden space-y-3">
                        @foreach($orders as $order)
                            <div class="p-3.5 rounded-2xl bg-stone-50 border border-stone-200/70 space-y-2.5">
                                <div class="flex items-center justify-between">
                                    <span class="font-mono font-bold text-xs text-stone-900">{{ $order->order_no }}</span>
                                    @include('customer.account._status-badge')
                                </div>
                                <div class="flex items-center justify-between text-xs text-stone-500 pt-1 border-t border-stone-200/50">
                                    <span>{{ $order->created_at->format('d M, Y') }} • {{ $order->orderItems->count() }} items</span>
                                    <span class="font-extrabold text-stone-900">{{ formatPrice($order->total) }}</span>
                                </div>
                                <a href="{{ route('account.orderShow', $order->order_no) }}" class="w-full block py-2 rounded-xl bg-white border border-stone-200 text-center text-xs font-bold text-rose-600 hover:bg-rose-50 transition-colors shadow-2xs">
                                    View Order Details →
                                </a>
                            </div>
                        @endforeach
                    </div>

                @else
                    <!-- Empty State -->
                    <div class="text-center py-12 px-4">
                        <div class="w-14 h-14 rounded-2xl bg-rose-50 text-rose-400 flex items-center justify-center mx-auto mb-3">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                        </div>
                        <h3 class="font-bold text-base text-stone-800 mb-1">No orders yet</h3>
                        <p class="text-xs text-stone-500 max-w-sm mx-auto mb-5">You have not placed any orders yet. Discover our premium original beauty collection today.</p>
                        <a href="{{ route('products.index') }}" class="inline-flex items-center gap-1.5 px-6 py-2.5 rounded-full bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs shadow-md transition-all">
                            Start Shopping Now
                        </a>
                    </div>
                @endif
            </div>

        </div>
    </div>
</div>
@endsection
