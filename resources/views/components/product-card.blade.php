@props(['product', 'lazy' => true, 'index' => null])

@php
 $isLcp = ($index !== null && $index < 2) || !$lazy;
@endphp

<div class="product-card flex flex-col justify-between h-full group relative overflow-hidden bg-white border border-stone-200/80 rounded-2xl shadow-2xs hover:shadow-xl hover:border-rose-300 hover:-translate-y-1 transition-all duration-300"
     data-p-id="{{ $product->id }}"
     data-p-name="{{ e($product->name) }}"
     data-p-slug="{{ $product->slug }}"
     data-p-price="{{ formatPrice($product->display_price) }}"
     data-p-raw-price="{{ formatPrice($product->price) }}"
     data-p-disc-price="{{ $product->discount_price }}"
     data-p-disc-pct="{{ $product->discount_percentage }}"
     data-p-img="{{ $product->card_image_url }}"
     data-p-brand="{{ e($product->brand?->name ?? 'SHO HOJ KENA') }}"
     data-p-desc="{{ e($product->short_description ?? 'Premium high-quality genuine cosmetic care product.') }}"
     data-p-stock="{{ $product->stock_quantity }}"
     data-p-rating="{{ round($product->average_rating, 1) ?: 5.0 }}"
     data-p-reviews="{{ $product->reviews?->count() ?: 12 }}"
     onmouseenter="if(window.innerWidth>=768) window.showProductTooltip(this)"
     onmousemove="if(window.innerWidth>=768) window.dispatchEvent(new CustomEvent('mousemove', event))"
     onmouseleave="if(window.innerWidth>=768) window.dispatchEvent(new CustomEvent('hide-product-tooltip'))">
 <div>
 <!-- Image Container -->
 <div class="relative overflow-hidden aspect-square bg-stone-50/80 rounded-t-2xl">
  @php
    $imgAltText = e($product->name . ($product->brand ? ' by ' . $product->brand->name : '') . ' — Buy Online in Bangladesh');
  @endphp
 <a href="{{ route('product.show', $product->slug) }}" class="block w-full h-full">
 <img src="{{ $product->card_image_url }}" 
      srcset="{{ $product->primary_srcset }}" 
      sizes="(max-width: 640px) 50vw, (max-width: 1024px) 33vw, 300px" 
      alt="{{ $imgAltText }}" 
      title="{{ $imgAltText }}"
      decoding="async"
 @if($isLcp)
 loading="eager" fetchpriority="high"
 @else
 loading="lazy"
 @endif
 width="300" height="300" 
 class="w-full h-full object-cover group-hover:scale-108 transition-transform duration-500 ease-out">
 </a>

 <!-- Badges -->
 <div class="absolute top-2 left-2 flex flex-col gap-1 z-10 max-w-[70%]">
 @if($product->activeLandingPage)
 <a href="{{ route('landing.show', $product->activeLandingPage->slug) }}" onclick="event.stopPropagation();" class="bg-gradient-to-r from-rose-600 via-pink-600 to-rose-700 text-white text-[9px] sm:text-[10px] font-black px-2 py-0.5 rounded-full shadow-md tracking-tight w-fit flex items-center gap-1 animate-pulse hover:scale-105 transition-transform">
 <span>🔥 Deal Page</span>
 </a>
 @endif
 @if($product->discount_percentage > 0)
 <span class="bg-gradient-to-r from-rose-600 to-pink-600 text-white text-[9px] sm:text-[10px] font-bold px-2 py-0.5 rounded-full shadow-sm tracking-tight w-fit">
 -{{ $product->discount_percentage }}% OFF
 </span>
 @endif
 @if($product->is_new_arrival)
 <span class="bg-amber-500 text-white text-[9px] sm:text-[10px] font-bold px-2 py-0.5 rounded-full shadow-sm tracking-tight w-fit">
 NEW
 </span>
 @endif
 @if($product->is_best_selling)
 <span class="bg-stone-900 text-amber-300 border border-amber-400/30 text-[9px] sm:text-[10px] font-bold px-2 py-0.5 rounded-full shadow-sm tracking-tight w-fit">
 BEST SELLER
 </span>
 @endif
 </div>

 <!-- Wishlist Button -->
 <button onclick="event.preventDefault(); event.stopPropagation(); toggleWishlist({{ $product->id }}, this)"
 class="absolute top-2 right-2 w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-white/90 backdrop-blur-md shadow-sm flex items-center justify-center hover:bg-rose-50 hover:text-rose-600 active:scale-90 transition-all z-10 {{ auth()->check() && \App\Models\Wishlist::where('user_id', auth()->id())->where('product_id', $product->id)->exists() ? 'text-rose-500' : 'text-stone-400' }}"
 title="Add to Wishlist" aria-label="Add {{ $product->name }} to Wishlist">
 <svg width="14" height="14" class="sm:w-[15px] sm:h-[15px]" fill="currentColor"><use href="#svg-heart"/></svg>
 </button>
 </div>

 <!-- Product Body Details -->
 <div class="p-2.5 sm:p-4">
 <p class="text-[9px] sm:text-[10px] uppercase font-bold tracking-widest text-rose-600 mb-1 font-sans truncate">
 {{ $product->brand?->name ?? 'SHO HOJ KENA' }}
 </p>
 <a href="{{ route('product.show', $product->slug) }}" class="block" title="{{ $product->name }}">
 <h3 class="font-bold text-stone-900 text-xs sm:text-sm line-clamp-2 leading-snug group-hover:text-rose-600 transition-colors min-h-[2.2rem] sm:min-h-[2.5rem] break-words">
 {{ $product->name }}
 </h3>
 </a>

 <!-- Price & Offer -->
 <div class="flex flex-wrap items-baseline gap-1.5 sm:gap-2 mt-2 sm:mt-3">
 <span class="text-sm sm:text-base md:text-lg font-black text-rose-600 font-sans tracking-tight">
 {{ formatPrice($product->display_price) }}
 </span>
 @if($product->discount_price)
 <span class="text-[11px] sm:text-xs text-stone-600 line-through font-semibold">
 {{ formatPrice($product->price) }}
 </span>
 @endif
 </div>

 <!-- Stock Pill (Only shown if Stock Out) -->
 @if($product->stock_quantity <= 0)
 <div class="mt-2 sm:mt-3 flex items-center justify-between border-t border-stone-100 pt-2">
 <span class="inline-flex items-center gap-1 text-[9px] sm:text-[10px] font-bold text-rose-600 bg-rose-50 px-2 py-0.5 rounded-full border border-rose-200/60">
 Out of Stock
 </span>
 </div>
 @endif
 </div>
 </div>

 <!-- Action Row (2 Buttons: Order Now & Add to Cart) -->
 <div class="p-2 sm:p-3.5 pt-0">
 @if($product->stock_quantity > 0)
 <div class="grid grid-cols-2 gap-1.5 sm:gap-2">
   <!-- Order Now Button (Direct Checkout) -->
   <button type="button" onclick="event.stopPropagation(); window.orderNow({{ $product->id }}, 1, this);"
   class="w-full bg-rose-600 hover:bg-rose-700 active:bg-rose-800 text-white font-extrabold py-2 sm:py-2.5 rounded-xl text-[11px] sm:text-xs flex items-center justify-center gap-1 shadow-xs active:scale-95 transition-all cursor-pointer tracking-tight">
   <span>Order Now</span>
   </button>
   <!-- Add to Cart Button (Drawer) -->
   <button type="button" onclick="event.stopPropagation(); window.addToCart({{ $product->id }}, 1, this);"
   class="w-full bg-stone-900 hover:bg-stone-800 active:bg-stone-950 text-white font-extrabold py-2 sm:py-2.5 rounded-xl text-[11px] sm:text-xs flex items-center justify-center gap-1 shadow-xs active:scale-95 transition-all cursor-pointer tracking-tight">
   <svg width="13" height="13" class="sm:w-3.5 sm:h-3.5" fill="currentColor"><use href="#svg-cart"/></svg>
   <span>Add to Cart</span>
   </button>
 </div>
 @else
 <button type="button" disabled
 class="w-full bg-stone-100 text-stone-400 font-bold py-2 sm:py-2.5 rounded-xl text-xs flex items-center justify-center gap-1.5 cursor-not-allowed">
 Out of Stock
 </button>
 @endif
 </div>
</div>

