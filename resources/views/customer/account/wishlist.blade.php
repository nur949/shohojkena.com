@extends('layouts.app')

@section('title', 'My Wishlist — ' . getSetting('site_name', 'ShohojKena'))

@section('content')
<div class="container-app py-6 sm:py-8" x-data="wishlistManager()">
    <div class="mb-6">
        <h1 class="text-2xl sm:text-3xl font-extrabold font-display text-stone-900 tracking-tight">Saved Wishlist</h1>
        <p class="text-xs sm:text-sm text-stone-500 mt-1">Your favorite saved cosmetics, skincare, and beauty items.</p>
    </div>

    <div class="grid lg:grid-cols-[240px_1fr] gap-6 lg:gap-8">
        <!-- Navigation -->
        @include('customer.account._nav', ['active' => 'wishlist'])

        <div>
            @if($items->count() > 0)
                <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-3 gap-3.5 sm:gap-5" id="wishlist-grid">
                    @foreach($items as $item)
                        @php
                            $product = $item->product;
                        @endphp
                        @if($product)
                            @php
                                $imgUrl = $product->primary_image_url ?? $product->images->first()?->image_path ?? '';
                            @endphp
                            <div class="bg-white rounded-2xl sm:rounded-3xl border border-stone-200/80 shadow-2xs hover:shadow-xs transition-all overflow-hidden flex flex-col justify-between group relative" 
                                 id="wishlist-row-{{ $item->id }}">
                                
                                <div>
                                    <!-- Image Container -->
                                    <div class="relative aspect-square bg-stone-50 overflow-hidden">
                                        <a href="{{ route('product.show', $product->slug) }}" class="block w-full h-full">
                                            @if($imgUrl)
                                                <img src="{{ $imgUrl }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" loading="lazy">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center text-stone-300 text-2xl font-bold">🛍️</div>
                                            @endif
                                        </a>

                                        <!-- Badges -->
                                        <div class="absolute top-2 left-2 flex flex-col gap-1 pointer-events-none">
                                            @if($product->discount_percentage > 0)
                                                <span class="px-2 py-0.5 rounded-full text-[9px] sm:text-[10px] font-black bg-rose-600 text-white shadow-2xs">
                                                    -{{ $product->discount_percentage }}%
                                                </span>
                                            @endif
                                            @if($product->is_new_arrival)
                                                <span class="px-2 py-0.5 rounded-full text-[9px] sm:text-[10px] font-bold bg-amber-400 text-stone-900 shadow-2xs">
                                                    New
                                                </span>
                                            @endif
                                        </div>

                                        <!-- Remove from Wishlist button -->
                                        <button type="button" 
                                                @click="removeItem({{ $item->id }}, '{{ route('wishlist.remove', $item->id) }}')" 
                                                class="absolute top-2 right-2 w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-white/95 backdrop-blur-sm border border-stone-200 shadow-sm flex items-center justify-center text-stone-400 hover:text-rose-600 hover:bg-rose-50 transition-all cursor-pointer select-none" 
                                                title="Remove from Wishlist">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                        </button>
                                    </div>

                                    <!-- Content -->
                                    <div class="p-3 sm:p-4">
                                        <p class="text-[9px] sm:text-[10px] font-extrabold uppercase tracking-wider text-stone-400 mb-1 truncate">
                                            {{ $product->brand?->name ?? $product->category?->name ?? 'Beauty' }}
                                        </p>
                                        <a href="{{ route('product.show', $product->slug) }}" class="block">
                                            <h3 class="font-bold text-xs sm:text-sm text-stone-800 line-clamp-2 hover:text-rose-600 transition-colors leading-snug min-h-[2rem]">
                                                {{ $product->name }}
                                            </h3>
                                        </a>

                                        <!-- Price Row -->
                                        <div class="flex items-baseline gap-1.5 mt-2">
                                            <span class="text-sm sm:text-base font-black text-rose-600">{{ formatPrice($product->display_price) }}</span>
                                            @if($product->discount_price)
                                                <span class="text-[10px] sm:text-xs text-stone-400 line-through">{{ formatPrice($product->price) }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <!-- Add to Cart Button -->
                                <div class="p-3 sm:p-4 pt-0">
                                    @if($product->stock_quantity > 0)
                                        <button type="button" 
                                                onclick="if(typeof addToCart === 'function') { addToCart({{ $product->id }}); } else { window.location.href='{{ route('product.show', $product->slug) }}'; }"
                                                class="w-full py-2 sm:py-2.5 rounded-xl bg-stone-900 hover:bg-stone-800 text-white font-bold text-[11px] sm:text-xs flex items-center justify-center gap-1.5 transition-all shadow-2xs active:scale-98 cursor-pointer">
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                                            <span>Add to Cart</span>
                                        </button>
                                    @else
                                        <button disabled class="w-full py-2 sm:py-2.5 rounded-xl bg-stone-100 text-stone-400 font-bold text-[11px] sm:text-xs cursor-not-allowed">
                                            Out of Stock
                                        </button>
                                    @endif
                                </div>

                            </div>
                        @endif
                    @endforeach
                </div>
            @else
                <div class="text-center py-16 px-4 bg-white rounded-3xl border border-stone-200/80 shadow-2xs">
                    <div class="w-16 h-16 rounded-full bg-rose-50 text-rose-400 flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                    </div>
                    <h3 class="text-lg font-bold text-stone-900 mb-1">Your wishlist is empty</h3>
                    <p class="text-xs sm:text-sm text-stone-500 max-w-sm mx-auto mb-6">Explore our catalog and click the heart icon on any product to save it for later.</p>
                    <a href="{{ route('products.index') }}" class="inline-flex items-center gap-1.5 px-6 py-2.5 rounded-full bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs shadow-md transition-all">
                        Browse Products
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
function wishlistManager() {
    return {
        async removeItem(itemId, removeUrl) {
            const row = document.getElementById('wishlist-row-' + itemId);
            if (row) {
                row.style.opacity = '0.4';
                row.style.pointerEvents = 'none';
            }

            try {
                const response = await fetch(removeUrl, {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                if (response.ok) {
                    if (row) {
                        row.style.transition = 'all 0.3s ease';
                        row.style.transform = 'scale(0.9)';
                        row.style.opacity = '0';
                        setTimeout(() => {
                            row.remove();
                            const grid = document.getElementById('wishlist-grid');
                            if (grid && grid.children.length === 0) {
                                window.location.reload();
                            }
                        }, 300);
                    }
                    if (typeof window.flash === 'function') window.flash('Item removed from wishlist.', 'success');
                } else {
                    if (row) {
                        row.style.opacity = '1';
                        row.style.pointerEvents = 'auto';
                    }
                    if (typeof window.flash === 'function') window.flash('Failed to remove item.', 'error');
                }
            } catch (e) {
                console.error(e);
                if (row) {
                    row.style.opacity = '1';
                    row.style.pointerEvents = 'auto';
                }
            }
        }
    };
}
</script>
@endsection
