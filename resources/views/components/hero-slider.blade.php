@props(['banners'])

@if($banners && $banners->count() > 0)
<section 
    x-data="{ 
        active: 0, 
        total: {{ $banners->count() }},
        touchStartX: 0,
        touchEndX: 0,
        autoplayTimer: null,
        startAutoplay() {
            this.stopAutoplay();
            if (this.total > 1) {
                this.autoplayTimer = setInterval(() => {
                    this.next();
                }, 4000);
            }
        },
        stopAutoplay() {
            if (this.autoplayTimer) clearInterval(this.autoplayTimer);
        },
        next() {
            this.active = (this.active + 1) % this.total;
        },
        prev() {
            this.active = (this.active - 1 + this.total) % this.total;
        },
        handleTouchStart(e) {
            if (e.changedTouches && e.changedTouches.length > 0) {
                this.touchStartX = e.changedTouches[0].screenX;
                this.stopAutoplay();
            }
        },
        handleTouchEnd(e) {
            if (e.changedTouches && e.changedTouches.length > 0) {
                this.touchEndX = e.changedTouches[0].screenX;
                if (Math.abs(this.touchStartX - this.touchEndX) > 40) {
                    if (this.touchStartX - this.touchEndX > 0) this.next();
                    else this.prev();
                }
                this.startAutoplay();
            }
        }
    }"
    x-init="startAutoplay()"
    @mouseenter="stopAutoplay()"
    @mouseleave="startAutoplay()"
    @touchstart.passive="handleTouchStart($event)"
    @touchend.passive="handleTouchEnd($event)"
    class="relative group select-none overflow-hidden bg-stone-900"
>
    <style>
        .hero-banner-container {
            position: relative;
            width: 100%;
            height: 220px;
            overflow: hidden;
        }
        @media (min-width: 480px) {
            .hero-banner-container { height: 280px; }
        }
        @media (min-width: 640px) {
            .hero-banner-container { height: 380px; }
        }
        @media (min-width: 768px) {
            .hero-banner-container { height: 480px; }
        }
        @media (min-width: 1024px) {
            .hero-banner-container { height: 580px; }
        }
        @keyframes zoomOutLite {
            0% { transform: scale(1.08); }
            100% { transform: scale(1); }
        }
        .animate-zoom-lite {
            animation: zoomOutLite 1.2s ease-in-out forwards;
        }
    </style>

    <div class="hero-banner-container">
        @foreach($banners as $index => $banner)
        <div 
            x-show="active === {{ $index }}"
            x-transition:enter="transition opacity ease-out duration-700"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition opacity ease-in duration-400"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="absolute inset-0 w-full h-full"
            style="display: {{ $index === 0 ? 'block' : 'none' }};"
        >
            <a href="{{ $banner->link ? url($banner->link) : '#' }}" class="block w-full h-full">
                <img src="{{ $banner->image_url }}" alt="{{ $banner->title ?? getSetting('site_name', 'ShohojKena') . ' Banner' }}"
                     loading="{{ $index === 0 ? 'eager' : 'lazy' }}"
                     fetchpriority="{{ $index === 0 ? 'high' : 'auto' }}"
                     class="w-full h-full object-cover animate-zoom-lite">
            </a>
        </div>
        @endforeach
    </div>

    <!-- Carousel Indicators / Dots (Ohsogo Style) -->
    @if($banners->count() > 1)
    <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex items-center gap-2 z-20">
        @foreach($banners as $index => $banner)
        <button 
            @click="active = {{ $index }}" 
            aria-label="Slide {{ $index + 1 }}"
            class="h-2.5 rounded-full transition-all duration-300 cursor-pointer"
            :class="active === {{ $index }} ? 'w-8 bg-rose-600' : 'w-2.5 bg-white/70 hover:bg-white'"
        ></button>
        @endforeach
    </div>

    <!-- Navigation Arrows -->
    <button @click="prev()" aria-label="Previous Slide" class="hidden sm:flex absolute left-4 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-black/30 hover:bg-black/70 text-white items-center justify-center backdrop-blur-xs transition-all duration-200 z-20 cursor-pointer border border-white/20 hover:scale-105 active:scale-95">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
    </button>
    <button @click="next()" aria-label="Next Slide" class="hidden sm:flex absolute right-4 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-black/30 hover:bg-black/70 text-white items-center justify-center backdrop-blur-xs transition-all duration-200 z-20 cursor-pointer border border-white/20 hover:scale-105 active:scale-95">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
    </button>
    @endif
</section>

<!-- Ohsogo Cloned Benefit Bar Section -->
<section class="benefit-section py-6 md:py-8 bg-stone-50/80 border-b border-stone-200/70">
    <div class="container-app px-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-6">
            <!-- Box 1 -->
            <div class="benefit-box bg-white rounded-2xl p-5 border border-stone-200/80 shadow-xs hover:shadow-md transition-all duration-300 flex items-center justify-center gap-4 text-center sm:text-left">
                <img src="{{ asset('assets/images/icon/bf1.png') }}" alt="100% Original" class="w-12 h-12 object-contain shrink-0" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?w=80';" />
                <div>
                    <h4 class="font-extrabold text-stone-900 text-sm sm:text-base leading-tight">100% Original</h4>
                    <p class="text-xs text-stone-500 font-medium mb-0 mt-0.5">All Products Sourced Directly</p>
                </div>
            </div>

            <!-- Box 2 -->
            <div class="benefit-box bg-white rounded-2xl p-5 border border-stone-200/80 shadow-xs hover:shadow-md transition-all duration-300 flex items-center justify-center gap-4 text-center sm:text-left">
                <img src="{{ asset('assets/images/icon/bf2.png') }}" alt="Free Shipping" class="w-12 h-12 object-contain shrink-0" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?w=80';" />
                <div>
                    <h4 class="font-extrabold text-stone-900 text-sm sm:text-base leading-tight">Free Shipping</h4>
                    <p class="text-xs text-stone-500 font-medium mb-0 mt-0.5">On Orders Above Tk. 999</p>
                </div>
            </div>

            <!-- Box 3 -->
            <div class="benefit-box bg-white rounded-2xl p-5 border border-stone-200/80 shadow-xs hover:shadow-md transition-all duration-300 flex items-center justify-center gap-4 text-center sm:text-left">
                <img src="{{ asset('assets/images/icon/bf3.png') }}" alt="Easy Returns" class="w-12 h-12 object-contain shrink-0" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?w=80';" />
                <div>
                    <h4 class="font-extrabold text-stone-900 text-sm sm:text-base leading-tight">Easy Returns</h4>
                    <p class="text-xs text-stone-500 font-medium mb-0 mt-0.5">Hassle-Free Pick-ups & Returns</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endif
