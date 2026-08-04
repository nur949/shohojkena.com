<!-- Floating Cursor Product Short Info Popover Component -->
<div x-data="{
        visible: false,
        product: {},
        posX: 0,
        posY: 0,
        openTooltip(prod) {
            if (!prod) return;
            this.product = prod;
            this.visible = true;
        },
        closeTooltip() {
            this.visible = false;
        },
        updatePos(e) {
            if (!this.visible) return;
            const cardWidth = 310;
            const cardHeight = 250;
            let x = e.clientX + 18;
            let y = e.clientY + 18;

            if (x + cardWidth > window.innerWidth - 10) {
                x = e.clientX - cardWidth - 18;
            }
            if (y + cardHeight > window.innerHeight - 10) {
                y = e.clientY - cardHeight - 18;
            }

            this.posX = Math.max(10, x);
            this.posY = Math.max(10, y);
        }
     }"
     @show-product-tooltip.window="openTooltip($event.detail)"
     @hide-product-tooltip.window="closeTooltip()"
     @mousemove.window="updatePos($event)"
     x-show="visible"
     x-cloak
     x-transition:enter="transition ease-out duration-200"
     x-transition:enter-start="opacity-0 scale-95"
     x-transition:enter-end="opacity-100 scale-100"
     x-transition:leave="transition ease-in duration-150"
     x-transition:leave-start="opacity-100 scale-100"
     x-transition:leave-end="opacity-0 scale-95"
     class="fixed z-[999999] pointer-events-none w-72 sm:w-80 rounded-2xl bg-white/95 backdrop-blur-xl border border-rose-100 shadow-[0_20px_50px_rgba(0,0,0,0.18)] overflow-hidden hidden md:block"
     :style="`left: ${posX}px; top: ${posY}px;`"
>
    <!-- Glowing Top Line Accent -->
    <div class="h-1.5 bg-gradient-to-r from-rose-600 via-pink-500 to-amber-400"></div>

    <div class="p-3.5 sm:p-4">
        <!-- Brand & Badges -->
        <div class="flex items-center justify-between gap-2 mb-2">
            <span class="text-[9px] uppercase font-extrabold tracking-widest text-rose-600 bg-rose-50/90 px-2.5 py-0.5 rounded-full border border-rose-200/60 truncate max-w-[60%]"
                  x-text="product.brand_name || 'SHO HOJ KENA'">
            </span>
            
            <template x-if="product.discount_percentage > 0">
                <span class="bg-gradient-to-r from-rose-600 to-pink-600 text-white text-[9px] font-black px-2 py-0.5 rounded-full shadow-xs"
                      x-text="`-${product.discount_percentage}% OFF`">
                </span>
            </template>
        </div>

        <!-- Product Thumbnail & Title -->
        <div class="flex gap-3 items-start mb-3">
            <img :src="product.primary_image_url" :alt="product.name" class="w-14 h-14 object-cover rounded-xl border border-stone-200 shrink-0 shadow-xs">
            <div class="min-w-0 flex-1">
                <h4 class="font-extrabold text-stone-900 text-xs sm:text-sm line-clamp-2 leading-snug" x-text="product.name"></h4>
                
                <div class="flex items-baseline gap-1.5 mt-1">
                    <span class="text-sm font-black text-rose-600 font-sans tracking-tight" x-text="product.display_price"></span>
                    <template x-if="product.discount_price">
                        <span class="text-[10px] text-stone-400 line-through font-semibold" x-text="product.raw_price"></span>
                    </template>
                </div>
            </div>
        </div>

        <!-- Product Short Info Box -->
        <div class="bg-stone-50/95 rounded-xl p-2.5 border border-stone-200/80 text-[11px] text-stone-700 leading-relaxed mb-3">
            <div class="flex items-center gap-1 font-bold text-stone-900 text-[10px] uppercase tracking-wider mb-1 text-rose-700">
                <svg class="w-3.5 h-3.5 text-amber-500 fill-current" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                <span>Product Short Info</span>
            </div>
            <p class="line-clamp-3 text-stone-600" x-text="product.short_description || 'Original genuine beauty care product. Formulated with high quality ingredients for best skincare and haircare results.'"></p>
        </div>

        <!-- Meta Footer: Stock + Reviews -->
        <div class="flex items-center justify-between pt-2 border-t border-stone-100 text-[10px]">
            <div class="flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full" :class="product.stock_quantity > 0 ? 'bg-emerald-500 animate-pulse' : 'bg-rose-500'"></span>
                <span class="font-bold" :class="product.stock_quantity > 0 ? 'text-emerald-700' : 'text-rose-600'"
                      x-text="product.stock_quantity > 0 ? `In Stock (${product.stock_quantity} left)` : 'Out of Stock'">
                </span>
            </div>

            <div class="flex items-center gap-1 text-amber-500 font-bold">
                <svg class="w-3 h-3 fill-current" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                <span x-text="`${product.average_rating || 5.0} (${product.reviews_count || 12} reviews)`"></span>
            </div>
        </div>
    </div>
</div>
