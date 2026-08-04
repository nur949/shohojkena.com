@props(['banners'])

@if($banners->count() > 0)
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
 }, 5000);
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
 this.handleSwipe();
 this.startAutoplay();
 }
 },
 handleSwipe() {
 const diff = this.touchStartX - this.touchEndX;
 if (Math.abs(diff) > 40) {
 if (diff > 0) {
 this.next();
 } else {
 this.prev();
 }
 }
 }
 }"
 x-init="startAutoplay()"
 @mouseenter="stopAutoplay()"
 @mouseleave="startAutoplay()"
 @touchstart.passive="handleTouchStart($event)"
 @touchend.passive="handleTouchEnd($event)"
 class="relative group select-none touch-pan-y"
>
 <style>
 #hero-slider {
 height: 200px;
 }
 @media (min-width: 480px) {
 #hero-slider {
 height: 240px;
 }
 }
 @media (min-width: 640px) {
 #hero-slider {
 height: 300px;
 }
 }
 @media (min-width: 768px) {
 #hero-slider {
 height: 400px;
 }
 }
 @media (min-width: 1024px) {
 #hero-slider {
 height: 520px;
 }
 }
 </style>
 <div id="hero-slider" class="relative overflow-hidden bg-stone-900 shadow-sm">
 @foreach($banners as $index => $banner)
 <div 
 x-show="active === {{ $index }}"
 @if($index > 0)
 x-transition:enter="transition opacity ease-out duration-500"
 x-transition:enter-start="opacity-0 scale-[1.02]"
 x-transition:enter-end="opacity-100 scale-100"
 x-transition:leave="transition opacity ease-in duration-300"
 x-transition:leave-start="opacity-100 scale-100"
 x-transition:leave-end="opacity-0 scale-95"
 @endif
 class="absolute inset-0 opacity-100"
 style="display: {{ $index === 0 ? 'block' : 'none' }};"
 >
 <a href="{{ $banner->link ? url($banner->link) : '#' }}" class="block w-full h-full">
 <div class="relative w-full h-full overflow-hidden">
 @php
  $bannerImg = $banner->image_url;
 @endphp
 <img src="{{ $bannerImg }}" alt="{{ $banner->title ?? 'ShohojKena Banner' }}"
      loading="{{ $index === 0 ? 'eager' : 'lazy' }}"
      fetchpriority="{{ $index === 0 ? 'high' : 'auto' }}"
      decoding="{{ $index === 0 ? 'sync' : 'async' }}"
      width="1200" height="520"
      class="w-full h-full object-cover">
 </div>
 </a>
 </div>
 @endforeach
 </div>

 <!-- Controls -->
 @if($banners->count() > 1)
 <!-- Navigation Arrows (< >) -->
 <button @click="prev()" aria-label="Previous Slide" class="hidden sm:flex absolute left-3 sm:left-5 top-1/2 -translate-y-1/2 w-9 h-9 sm:w-11 sm:h-11 rounded-full bg-stone-900/40 hover:bg-stone-900/80 text-white items-center justify-center backdrop-blur-sm transition-all duration-200 z-10 cursor-pointer shadow-md border border-white/10 hover:scale-105 active:scale-95">
 <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
 </button>

 <button @click="next()" aria-label="Next Slide" class="hidden sm:flex absolute right-3 sm:right-5 top-1/2 -translate-y-1/2 w-9 h-9 sm:w-11 sm:h-11 rounded-full bg-stone-900/40 hover:bg-stone-900/80 text-white items-center justify-center backdrop-blur-sm transition-all duration-200 z-10 cursor-pointer shadow-md border border-white/10 hover:scale-105 active:scale-95">
 <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
 </button>
 @endif
</section>
@endif

