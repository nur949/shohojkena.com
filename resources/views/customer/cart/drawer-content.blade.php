@if($cartItems->isEmpty())
<div class="flex flex-col h-full justify-between" x-init="subtotal = 0">
 <!-- Top Empty State -->
 <div class="text-center py-16 flex flex-col items-center justify-center flex-1">
 <div class="flex justify-center text-stone-300 mb-4">
 <svg class="w-16 h-16" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
 </div>
 <h3 class="font-bold text-stone-850 text-base mb-1">Your cart is empty</h3>
 <p class="text-xs text-stone-400 mb-6">Start adding items!</p>
 <button @click="closeDrawer()" class="btn-primary btn-sm justify-center">Continue Shopping</button>
 </div>

 <!-- Suggested Products (Always at the downside) -->
 @if(!$suggestions->isEmpty())
 <div class="border-t border-stone-100 pt-4 bg-white shrink-0">
 <h4 class="text-xs font-bold text-stone-850 uppercase tracking-wider mb-3">You May Also Like</h4>
 <div class="flex gap-3 overflow-x-auto pb-3 scrollbar-none shrink-0">
 @foreach($suggestions as $suggested)
 <div class="shrink-0 w-28 bg-stone-50 border border-stone-100/50 rounded-xl p-2 flex flex-col justify-between items-center text-center">
 <div class="w-14 h-14 rounded-lg overflow-hidden bg-stone-100 mb-2">
 <img src="{{ $suggested->thumb_image_url }}" alt="{{ $suggested->name }}" class="w-full h-full object-cover animate-fade-in" loading="lazy">
 </div>
 <div class="w-full mb-2">
 <h5 class="text-[10px] font-semibold text-stone-850 truncate leading-tight">{{ $suggested->name }}</h5>
 <p class="text-[10px] text-rose-600 font-bold mt-0.5">{{ formatPrice($suggested->display_price) }}</p>
 </div>
 <button @click="addToCartFromDrawer({{ $suggested->id }})" class="w-full btn bg-rose-500 hover:bg-rose-600 text-white rounded-lg py-1 px-2 text-[10px] flex items-center justify-center gap-1 font-bold transition-all hover:scale-103">
 <span>+ Add</span>
 </button>
 </div>
 @endforeach
 </div>
 </div>
 @endif
</div>
@else
<div class="flex flex-col h-full justify-between" x-init="subtotal = {{ $subtotal }}">
 <!-- Free Shipping Progress Bar -->
 @php
 $freeShippingAbove = getSetting('free_shipping_above', 3000);
 @endphp
 <div class="bg-rose-50/40 border border-rose-100/60 rounded-xl p-3 mb-2 text-stone-700 shrink-0 mx-1"
 x-data="{ freeShippingAbove: {{ $freeShippingAbove }} }">
 <p class="text-xs font-semibold flex items-center gap-1.5 mb-1.5" x-show="subtotal < freeShippingAbove">
 <svg class="w-4 h-4 text-rose-500 flex-shrink-0 animate-bounce" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.12-1.243l1.105-9.4A1.125 1.125 0 0 1 4.485 7.5h11.03a1.125 1.125 0 0 1 1.12.977l1.105 9.4a1.125 1.125 0 0 1-1.12 1.243m-6.315 0h.008m-3.435-3.435h.008M21 12H9"/></svg>
 <span>Add <strong class="text-rose-600" x-text="formatPrice(freeShippingAbove - subtotal)"></strong> more for Free Delivery!</span>
 </p>
 <p class="text-xs font-bold flex items-center gap-1.5 mb-1.5 animate-pulse" style="color: #047857;" x-show="subtotal >= freeShippingAbove" x-cloak>
 <svg class="w-4 h-4 flex-shrink-0 text-emerald-500" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 0 1-1.043 3.296 3.745 3.745 0 0 1-3.296 1.043A3.745 3.745 0 0 1 12 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 0 1-3.296-1.043 3.745 3.745 0 0 1-1.043-3.296A3.745 3.745 0 0 1 3 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 0 1 1.043-3.296 3.746 3.746 0 0 1 3.296-1.043A3.746 3.746 0 0 1 12 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 0 1 3.296 1.043 3.746 3.746 0 0 1 1.043 3.296A3.745 3.745 0 0 1 21 12Z"/></svg>
 <span>Congratulations! You get <strong class="uppercase font-extrabold">Free Delivery</strong>!</span>
 </p>
 <div class="w-full bg-stone-200 rounded-full h-1.5 overflow-hidden">
 <div class="h-1.5 rounded-full transition-all duration-500" 
 :class="subtotal < freeShippingAbove ? 'bg-rose-500' : 'bg-emerald-500'"
 :style="'width: ' + Math.min(100, (subtotal / freeShippingAbove) * 100) + '%'"></div>
 </div>
 </div>

 <!-- Items List (Scrolls Independently) -->
 <div class="space-y-4 divide-y divide-stone-100 overflow-y-auto pr-1 flex-1">
 @foreach($cartItems as $index => $item)
 <div class="flex gap-4 pt-4 first:pt-0 transition-opacity duration-300"
 x-data="{ currentQty: {{ $item->quantity }} }"
 x-show="!removingItemIds.includes({{ $item->id }})">
 <!-- Product image -->
 <div class="w-16 h-16 rounded-lg overflow-hidden bg-stone-100 shrink-0">
 <img src="{{ $item->product->thumb_image_url }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
 </div>

 <!-- Product info -->
 <div class="flex-1 min-w-0">
 <a href="{{ route('product.show', $item->product->slug) }}" class="block font-semibold text-stone-850 hover:text-rose-500 text-xs line-clamp-2 leading-snug">{{ $item->product->name }}</a>
 <p class="text-[10px] text-stone-400 mt-0.5">{{ $item->product->brand?->name }}</p>
 <div class="flex items-center justify-between mt-2">
 <!-- Qty adjuster -->
 <div class="flex items-center border border-stone-200 rounded-full h-7">
 <button @click="if(currentQty > 1) { currentQty--; updateQty({{ $item->id }}, currentQty, -1, {{ $item->product->display_price }}) }" 
 class="w-6 text-stone-500 hover:text-rose-500 font-bold text-xs" 
 :disabled="currentQty <= 1 || loading || updatingItemIds.includes({{ $item->id }}) || removingItemIds.includes({{ $item->id }})">-</button>
 <span class="w-6 text-center text-xs font-semibold text-stone-850" x-text="currentQty"></span>
 <button @click="if(currentQty < {{ $item->product->stock_quantity }}) { currentQty++; updateQty({{ $item->id }}, currentQty, 1, {{ $item->product->display_price }}) }" 
 class="w-6 text-stone-500 hover:text-rose-500 font-bold text-xs" 
 :disabled="currentQty >= {{ $item->product->stock_quantity }} || loading || updatingItemIds.includes({{ $item->id }}) || removingItemIds.includes({{ $item->id }})">+</button>
 </div>
 <!-- Price -->
 <span class="text-xs font-bold text-stone-800" x-text="formatPrice({{ $item->product->display_price }} * currentQty)">{{ formatPrice($item->product->display_price * $item->quantity) }}</span>
 </div>
 </div>

 <!-- Remove Button -->
 <button @click="removeItem({{ $item->id }}, {{ $item->product->display_price }} * currentQty)" 
 class="text-stone-300 hover:text-rose-500 self-start p-1"
 :disabled="loading || removingItemIds.includes({{ $item->id }})"
 title="Remove Item">
 <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
 </button>
 </div>
 @endforeach
 </div>

 <!-- Footer Summary (Always Sticky at the downside) -->
 <div class="border-t border-stone-100 pt-4 mt-4 bg-white shrink-0">
 <!-- Suggested Products (Always visible at downside) -->
 @if(!$suggestions->isEmpty())
 <div class="mb-4">
 <h4 class="text-xs font-bold text-stone-850 uppercase tracking-wider mb-2">You May Also Like</h4>
 <div class="flex gap-3 overflow-x-auto pb-2 scrollbar-none shrink-0">
 @foreach($suggestions as $suggested)
 <div class="shrink-0 w-28 bg-stone-50 border border-stone-100/50 rounded-xl p-2 flex flex-col justify-between items-center text-center">
 <div class="w-14 h-14 rounded-lg overflow-hidden bg-stone-100 mb-2">
 <img src="{{ $suggested->thumb_image_url }}" alt="{{ $suggested->name }}" class="w-full h-full object-cover animate-fade-in" loading="lazy">
 </div>
 <div class="w-full mb-2">
 <h5 class="text-[10px] font-semibold text-stone-850 truncate leading-tight">{{ $suggested->name }}</h5>
 <p class="text-[10px] text-rose-600 font-bold mt-0.5">{{ formatPrice($suggested->display_price) }}</p>
 </div>
 <button @click="addToCartFromDrawer({{ $suggested->id }})" class="w-full btn bg-rose-500 hover:bg-rose-600 text-white rounded-lg py-1 px-2 text-[10px] flex items-center justify-center gap-1 font-bold transition-all hover:scale-103">
 <span>+ Add</span>
 </button>
 </div>
 @endforeach
 </div>
 </div>
 @endif

 <div class="flex justify-between items-center mb-4 border-t border-stone-100 pt-3">
 <span class="text-xs font-semibold text-stone-700">Subtotal</span>
 <span class="text-base font-bold text-rose-600" x-text="formatPrice(subtotal)">{{ formatPrice($subtotal) }}</span>
 </div>
 <div class="grid grid-cols-2 gap-3">
 <a href="{{ route('cart.index') }}" class="btn-outline btn-sm justify-center py-2.5">View Cart</a>
 <a href="{{ route('checkout.index') }}" class="btn-primary btn-sm justify-center py-2.5">Checkout</a>
 </div>
 </div>
</div>
@endif
