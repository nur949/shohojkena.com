@extends('layouts.app')

@section('title', getSetting('site_name', 'ShohojKena') . ' — Premium Cosmetics & Skincare')
@section('meta_description', 'Buy original cosmetics, skincare, haircare & beauty products at best prices in Bangladesh from ' . getSetting('site_name', 'ShohojKena') . '. 100% genuine brands & fast delivery.')

@section('content')

@if(isset($heroBanners) && $heroBanners->count() > 0)
 @php
  $firstBanner = $heroBanners->first();
  $heroImgUrl = $firstBanner->image_url;
 @endphp
 @push('head')
  <link rel="preload" as="image" href="{{ $heroImgUrl }}" fetchpriority="high">
 @endpush
@endif

<!-- Visually hidden H1 for SEO ranking -->
<h1 class="sr-only">{{ getSetting('site_name', 'ShohojKena') }} — {{ getSetting('site_tagline', 'Trusted Store for Premium Cosmetics & Beauty Products in Bangladesh') }}</h1>

<!-- Hero Slider -->
<x-hero-slider :banners="$heroBanners" />

<!-- Top Categories Bar -->
<section class="pt-4 pb-2 sm:pt-6 sm:pb-4 md:pt-8 md:pb-4 overflow-hidden">
 <div class="container-app px-0 sm:px-4">
 <div class="flex overflow-x-auto md:overflow-x-visible md:flex-wrap justify-start md:justify-center items-start gap-4 sm:gap-6 md:gap-10 lg:gap-14 px-4 sm:px-0 pb-3 md:pb-0 scrollbar-none snap-x snap-mandatory" style="-webkit-overflow-scrolling: touch;">
 @if(isset($categories) && $categories->count() > 0)
   @foreach($categories as $category)
   <div class="flex flex-col items-center text-center shrink-0 w-[82px] sm:w-[100px] md:w-[120px] snap-start">
     <a href="{{ route('category.show', $category->slug) }}" 
        class="group w-16 h-16 sm:w-20 sm:h-20 md:w-24 md:h-24 rounded-full overflow-hidden border border-stone-200 bg-white shadow-xs hover:shadow-md hover:border-rose-400 transition-all duration-300 flex items-center justify-center relative mb-2 sm:mb-3 shrink-0 aspect-square active:scale-95 cursor-pointer">
       <img src="{{ $category->image_url }}" alt="{{ $category->name }}" loading="lazy" width="96" height="96" class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-110" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1608248597279-f99d160bfcbc?fm=webp&q=70&w=150&fit=crop';">
     </a>
     <a href="{{ route('category.show', $category->slug) }}" 
        class="block text-center cursor-pointer">
       <h2 class="font-bold text-stone-850 hover:text-rose-600 transition-colors text-[11px] sm:text-xs md:text-sm font-display leading-snug line-clamp-2">{{ $category->name }}</h2>
     </a>
   </div>
   @endforeach
 @endif
 </div>
 </div>
</section>

<!-- Featured Products -->
@if($featuredProducts->count() > 0)
<section class="section py-6 md:py-10 bg-white">
 <div class="container-app">
 <div class="flex items-end justify-between mb-5 sm:mb-8">
 <div>
 <span class="text-gold-800 font-semibold text-xs sm:text-sm uppercase tracking-wider font-display block">Exclusive Collection</span>
 <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold font-display text-stone-900 leading-tight">Featured Products</h2>
 </div>
 <a href="{{ route('products.index') }}" class="text-xs sm:text-sm font-semibold text-rose-600 hover:text-rose-700 inline-flex items-center gap-1 group shrink-0">
 <span>View All</span>
 <span class="transition-transform group-hover:translate-x-1">→</span>
 </a>
 </div>
 <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-2.5 sm:gap-4 md:gap-6">
 @foreach($featuredProducts as $product)
 <x-product-card :product="$product" :index="$loop->index" />
 @endforeach
 </div>
 </div>
</section>
@endif

<!-- Promo banner -->
<section class="section py-4 sm:py-8">
  <div class="container-app">
  @if($promoBanners && $promoBanners->count() > 0)
    @php $promo = $promoBanners->first(); @endphp
    <a href="{{ $promo->link ? url($promo->link) : '#' }}" class="block rounded-2xl sm:rounded-3xl overflow-hidden shadow-sm hover:shadow-md transition-all duration-200 group">
      <div class="relative w-full bg-stone-100 overflow-hidden">
        <img src="{{ $promo->image_url }}" alt="{{ $promo->title ?? 'Promo Banner' }}" loading="lazy" class="w-full h-auto block">
      </div>
    </a>
  @endif
  </div>
</section>

<!-- Combo Offers Section -->
<section class="section py-6 md:py-12 bg-stone-100 border-t border-b border-stone-200">
  <div class="container-app">
    <div class="text-center mb-6 sm:mb-10">
      <span class="text-rose-700 font-bold text-xs sm:text-sm uppercase tracking-wider block">Best Value Deals</span>
      <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold font-display text-stone-950">Special Combo Offers</h2>
      <p class="text-stone-600 text-xs sm:text-sm mt-1">Bundle your favorite products and enjoy massive savings!</p>
    </div>

 <div class="grid md:grid-cols-2 gap-4 sm:gap-6 md:gap-8">
 <!-- Glow Combo Card -->
 @if(isset($glowComboProducts) && $glowComboProducts->count() > 0)
 <div class="relative overflow-hidden rounded-2xl sm:rounded-3xl bg-white border border-stone-200/80 shadow-sm hover:shadow-xl transition-all duration-500 flex flex-col justify-between p-4 sm:p-6 md:p-8">
 <!-- Top Accent Line -->
 <div class="absolute top-0 left-0 w-full h-1.5 sm:h-2 bg-gradient-to-r from-pink-400 to-rose-500"></div>
 
 <div>
 <!-- Badge & Title -->
 <div class="flex items-center justify-between gap-2 mb-3 sm:mb-4">
 <span class="bg-rose-50 text-rose-700 text-[10px] sm:text-xs font-bold px-2.5 py-0.5 sm:py-1 rounded-full border border-rose-150 uppercase tracking-wide">
 Organic Skincare
 </span>
 <span class="bg-rose-500 text-white text-[10px] sm:text-xs font-black px-2.5 py-0.5 sm:py-1 rounded-full animate-pulse shadow-sm">
 Save 15%
 </span>
 </div>
 
 <h3 class="text-lg sm:text-xl md:text-2xl font-bold text-stone-900 font-display mb-3 sm:mb-4">Glow Essentials Pack</h3>
 
 <!-- Products list -->
 <div class="space-y-2.5 sm:space-y-4 mb-6 sm:mb-8">
 @foreach($glowComboProducts as $product)
 @php
 $img = $product->primary_image_url;
 @endphp
 <div class="flex items-center gap-3 sm:gap-4 p-2.5 sm:p-3 rounded-xl sm:rounded-2xl bg-stone-50 hover:bg-stone-100/80 transition-colors border border-stone-100 group">
 <img src="{{ $img }}" alt="{{ $product->name }}" loading="lazy" class="w-10 h-10 sm:w-12 sm:h-12 object-cover rounded-lg sm:rounded-xl border border-stone-200 shrink-0 transition-transform duration-500 group-hover:scale-110">
 <div class="flex-1 min-w-0">
 <p class="text-[9px] font-bold text-stone-500 uppercase tracking-wider mb-0.5">{{ $product->brand?->name ?? 'Others' }}</p>
 <h4 class="text-xs font-semibold text-stone-800 truncate group-hover:text-rose-600 transition-colors">{{ $product->name }}</h4>
 </div>
 <div class="text-right shrink-0">
 <span class="text-xs font-bold text-stone-900">{{ formatPrice($product->display_price) }}</span>
 </div>
 </div>
 @endforeach
 </div>
 </div>

 <div>
 <!-- Pricing & CTA -->
 <div class="border-t border-dashed border-stone-200 pt-4 sm:pt-6 flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-4">
 <div>
 <span class="text-xs text-stone-500 block mb-0.5">Combo Market Price: <span class="line-through">{{ formatPrice($glowOriginalPrice) }}</span></span>
 <div class="flex items-baseline gap-2">
 <span class="text-xl sm:text-2xl font-black text-rose-600">{{ formatPrice($glowComboPrice) }}</span>
 <span class="text-[10px] sm:text-xs font-semibold bg-emerald-50 px-2 py-0.5 rounded border border-emerald-100" style="color: #047857;">
 {{ formatPrice($glowDisplayPrice - $glowComboPrice) }} Save
 </span>
 </div>
 </div>
 <a href="{{ route('checkout.buyComboNow', ['ids' => $glowComboProducts->pluck('id')->join(',')]) }}" 
 class="w-full sm:w-auto bg-stone-900 hover:bg-rose-600 active:bg-rose-700 text-white font-extrabold px-5 py-2.5 sm:py-3 rounded-xl inline-flex items-center justify-center gap-2 transition-all duration-300 shadow-md group text-xs sm:text-sm md:text-base btn-shimmer active:scale-95 tracking-wide">
 <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
 Order Combo
 </a>
 </div>
 </div>
 </div>
 @endif

 <!-- Body & Hair Combo Card -->
 @if(isset($bodyHairComboProducts) && $bodyHairComboProducts->count() > 0)
 <div class="relative overflow-hidden rounded-2xl sm:rounded-3xl bg-white border border-stone-200/80 shadow-sm hover:shadow-xl transition-all duration-500 flex flex-col justify-between p-4 sm:p-6 md:p-8">
 <!-- Top Accent Line -->
 <div class="absolute top-0 left-0 w-full h-1.5 sm:h-2 bg-gradient-to-r from-pink-500 to-rose-500"></div>
 
 <div>
 <!-- Badge & Title -->
 <div class="flex items-center justify-between gap-2 mb-3 sm:mb-4">
 <span class="bg-pink-50 text-pink-700 text-[10px] sm:text-xs font-bold px-2.5 py-0.5 sm:py-1 rounded-full border border-pink-150 uppercase tracking-wide">
 Nourishment & Care
 </span>
 <span class="bg-rose-500 text-white text-[10px] sm:text-xs font-black px-2.5 py-0.5 sm:py-1 rounded-full animate-pulse shadow-sm">
 Save 20%
 </span>
 </div>
 
 <h3 class="text-lg sm:text-xl md:text-2xl font-bold text-stone-900 font-display mb-3 sm:mb-4">Complete Body & Hair Pack</h3>
 
 <!-- Products list -->
 <div class="space-y-2.5 sm:space-y-4 mb-6 sm:mb-8">
 @foreach($bodyHairComboProducts as $product)
 @php
 $img = $product->primary_image_url;
 @endphp
 <div class="flex items-center gap-3 sm:gap-4 p-2.5 sm:p-3 rounded-xl sm:rounded-2xl bg-stone-50 hover:bg-stone-100 transition-colors border border-stone-100">
 <img src="{{ $img }}" alt="{{ $product->name }}" loading="lazy" class="w-10 h-10 sm:w-12 sm:h-12 object-cover rounded-lg sm:rounded-xl border border-stone-200 shrink-0">
 <div class="flex-1 min-w-0">
 <p class="text-[9px] font-bold text-stone-500 uppercase tracking-wider mb-0.5">{{ $product->brand?->name ?? 'Others' }}</p>
 <h4 class="text-xs font-semibold text-stone-800 truncate">{{ $product->name }}</h4>
 </div>
 <div class="text-right shrink-0">
 <span class="text-xs font-bold text-stone-900">{{ formatPrice($product->display_price) }}</span>
 </div>
 </div>
 @endforeach
 </div>
 </div>

 <div>
 <!-- Pricing & CTA -->
 <div class="border-t border-dashed border-stone-200 pt-4 sm:pt-6 flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-4">
 <div>
 <span class="text-xs text-stone-500 block mb-0.5">Combo Market Price: <span class="line-through">{{ formatPrice($bodyHairOriginalPrice) }}</span></span>
 <div class="flex items-baseline gap-2">
 <span class="text-xl sm:text-2xl font-black text-rose-600">{{ formatPrice($bodyHairComboPrice) }}</span>
 <span class="text-[10px] sm:text-xs font-semibold bg-emerald-50 px-2 py-0.5 rounded border border-emerald-100" style="color: #047857;">
 {{ formatPrice($bodyHairDisplayPrice - $bodyHairComboPrice) }} Save
 </span>
 </div>
 </div>
 <button type="button" onclick="buyComboNow([{{ $bodyHairComboProducts->pluck('id')->join(',') }}], this)" 
 class="w-full sm:w-auto bg-stone-900 hover:bg-rose-600 active:bg-rose-700 text-white font-extrabold px-5 py-2.5 sm:py-3 rounded-xl inline-flex items-center justify-center gap-2 transition-all duration-300 shadow-md group text-xs sm:text-sm md:text-base btn-shimmer active:scale-95 tracking-wide">
 <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
 Order Combo
 </button>
 </div>
 </div>
 </div>
 @endif
 </div>
 </div>
</section>

<!-- New Arrivals -->
@if($newArrivals->count() > 0)
<section class="section py-6 md:py-10 bg-white">
 <div class="container-app">
 <div class="flex items-end justify-between mb-5 sm:mb-8">
 <div>
 <span class="text-amber-800 font-semibold text-xs sm:text-sm uppercase tracking-wider block">Just Arrived</span>
 <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold font-display text-stone-900 leading-tight">New Arrivals</h2>
 </div>
 <a href="{{ route('products.index') }}" class="text-xs sm:text-sm font-semibold text-rose-700 hover:text-rose-800 inline-flex items-center gap-1 group shrink-0">
 <span>View All</span>
 <span class="transition-transform group-hover:translate-x-1">→</span>
 </a>
 </div>
 <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-2.5 sm:gap-4 md:gap-6">
 @foreach($newArrivals as $product)
 <x-product-card :product="$product" :index="$loop->index" />
 @endforeach
 </div>
 </div>
</section>
@endif

<!-- Best Selling -->
@if(isset($bestSelling) && $bestSelling && $bestSelling->count() > 0)
<section class="section py-6 md:py-10 bg-white">
  <div class="container-app">
    <div class="flex items-end justify-between mb-5 sm:mb-8">
      <div>
        <span class="text-rose-700 font-semibold text-xs sm:text-sm uppercase tracking-wider block font-display">Customer Favorites</span>
        <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold font-display text-stone-900 leading-tight">Best Sellers</h2>
      </div>
      <a href="{{ route('products.index') }}" class="text-xs sm:text-sm font-semibold text-rose-600 hover:text-rose-700 inline-flex items-center gap-1 group shrink-0">
        <span>View All</span>
        <span class="transition-transform group-hover:translate-x-1">→</span>
      </a>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-2.5 sm:gap-4 md:gap-6">
      @foreach($bestSelling as $product)
      <x-product-card :product="$product" :index="$loop->index" />
      @endforeach
    </div>
  </div>
</section>
@endif

@php
    $p1 = $hairProducts->first() ?? $featuredProducts->first();
    $p2 = $skinProducts->first() ?? $featuredProducts->skip(1)->first();
    $p3 = $lipsProducts->first() ?? $featuredProducts->skip(2)->first();
    $lookComboIds = array_values(array_filter([$p1?->id, $p2?->id, $p3?->id]));

    $lookTotalPrice = ($p1?->display_price ?? 0) + ($p2?->display_price ?? 0) + ($p3?->display_price ?? 0);
    $lookDiscountedPrice = round($lookTotalPrice * 0.90); // 10% OFF Combo Discount
    $lookSavings = $lookTotalPrice - $lookDiscountedPrice;

    // Helper closure to resolve category URL & display name
    $getCatData = function($product, $defaultName, $searchKey) {
        if ($product?->category) {
            return [
                'name' => $product->category->name,
                'url' => route('category.show', $product->category->slug)
            ];
        }
        $cat = \App\Models\Category::where('status', true)
            ->where(function($q) use ($searchKey, $defaultName) {
                $q->where('slug', 'LIKE', "%{$searchKey}%")
                  ->orWhere('name', 'LIKE', "%{$searchKey}%")
                  ->orWhere('name', 'LIKE', "%{$defaultName}%");
            })->first();
        if ($cat) {
            return [
                'name' => $cat->name,
                'url' => route('category.show', $cat->slug)
            ];
        }
        return [
            'name' => $defaultName,
            'url' => route('products.index', ['search' => $searchKey])
        ];
    };

    $p1Cat = $getCatData($p1, 'Hair Care', 'hair');
    $p2Cat = $getCatData($p2, 'Skin Care', 'skin');
    $p3Cat = $getCatData($p3, 'Lip Care', 'lip');
@endphp

<!-- Shop By Look Section -->
<section class="section py-12 md:py-20 bg-white border-t border-b border-stone-200/70"
    x-data="{
        activeItem: null,
        addSetToCart(event) {
            const ids = @json($lookComboIds);
            const btn = event ? event.currentTarget : null;
            if (typeof window.addComboToCart === 'function') {
                window.addComboToCart(ids, btn);
            }
        },
        buyNowCombo(event) {
            const ids = @json($lookComboIds);
            const btn = event ? event.currentTarget : null;
            if (typeof window.buyComboNow === 'function') {
                window.buyComboNow(ids, btn);
            } else if (typeof window.addComboToCart === 'function') {
                window.addComboToCart(ids, btn);
                setTimeout(() => { window.location.href = '{{ route('checkout.index') }}'; }, 500);
            }
        }
    }"
>
    <div class="container-app">
        <!-- Section Title -->
        <div class="text-center mb-8 md:mb-12">
            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-rose-50 border border-rose-200/80 text-rose-700 text-[10px] sm:text-xs font-extrabold uppercase tracking-widest mb-2">
                <span>Bundle & Save 10% OFF</span>
            </div>
            <h2 class="text-2xl sm:text-3xl md:text-4xl font-extrabold font-display text-stone-900 tracking-wider uppercase">
                Shop By Look
            </h2>
            <p class="text-xs sm:text-sm text-stone-500 font-medium mt-1">
                Hover over Hair, Skin & Lips hotspots to reveal floating product cards, or click to explore categories directly.
            </p>
        </div>

        <!-- Shop Container Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 md:gap-12 items-center max-w-5xl mx-auto">
            
            <!-- Left Side: Interactive Model Image & Hotspots -->
            <div class="relative w-full rounded-2xl shadow-[0_10px_30px_rgba(0,0,0,0.08)] group bg-stone-100">
                <img src="{{ asset('assets/images/beauty_model_portrait.webp') }}" 
                     alt="Model Look" 
                     loading="lazy"
                     decoding="async"
                     width="600"
                     height="750"
                     class="w-full h-auto object-cover rounded-2xl select-none"
                >
                <div class="absolute inset-0 bg-gradient-to-t from-black/20 via-transparent to-transparent rounded-2xl pointer-events-none"></div>

                <!-- Hotspot 1 (Hair Care) -->
                @if($p1)
                <div class="absolute z-30" style="top: 14%; left: 45%;">
                    <!-- Hotspot Pulse Circle -->
                    <a href="{{ $p1Cat['url'] }}"
                       class="relative flex items-center justify-center w-7 h-7 sm:w-8 sm:h-8 rounded-full border-2 border-white cursor-pointer -translate-x-1/2 -translate-y-1/2 transition-all duration-300 shadow-xl group/spot"
                       :class="activeItem === 'p1' ? 'bg-rose-600 scale-125 ring-4 ring-rose-400/50 z-40' : 'bg-black/60 hover:bg-rose-600 hover:scale-125'"
                       @mouseenter="activeItem = 'p1'"
                       @mouseleave="activeItem = null"
                       title="Click to explore {{ $p1Cat['name'] }} Category"
                    >
                        <span class="absolute -inset-2 rounded-full border-2 border-white/80 animate-ping opacity-75"></span>
                        <svg class="w-3.5 h-3.5 text-white transform group-hover/spot:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </a>

                    <!-- Professional Landscape Floating Card -->
                    <div x-show="activeItem === 'p1'"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 scale-95 translate-y-1"
                         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                         x-transition:leave-end="opacity-0 scale-95 translate-y-1"
                         @mouseenter="activeItem = 'p1'"
                         @mouseleave="activeItem = null"
                         class="absolute left-1/2 -translate-x-1/2 top-11 w-[320px] sm:w-[380px] md:w-[400px] bg-white/90 backdrop-blur-2xl rounded-2xl p-4 shadow-[0_20px_50px_rgba(0,0,0,0.15)] border border-white/80 ring-1 ring-black/5 z-50 pointer-events-auto flex flex-col gap-3"
                         style="display: none;"
                    >
                        <!-- Top Pointer Arrow -->
                        <div class="absolute -top-2 left-1/2 -translate-x-1/2 w-4 h-4 bg-white/90 border-t border-l border-white/80 rotate-45"></div>

                        <!-- Card Header -->
                        <div class="flex items-center justify-between gap-2 border-b border-stone-200/50 pb-2">
                            <span class="text-[11px] font-extrabold uppercase tracking-wider text-rose-700 bg-rose-50/90 px-2.5 py-0.5 rounded-md border border-rose-200/60 shadow-xs">
                                {{ $p1Cat['name'] }}
                            </span>
                            <span class="text-[10px] text-amber-700 font-bold bg-amber-50/90 border border-amber-200/60 px-2 py-0.5 rounded-full">★ 5.0 Rating</span>
                        </div>

                        <!-- Product Content Row -->
                        <div class="flex gap-3.5 items-center">
                            <a href="{{ route('product.show', $p1->slug) }}" class="shrink-0 rounded-xl overflow-hidden border border-stone-200/80 shadow-xs bg-white">
                                <img src="{{ $p1->primary_image_url }}" alt="{{ $p1->name }}" class="w-20 h-20 sm:w-24 sm:h-24 object-cover">
                            </a>
                            <div class="min-w-0 flex-1 flex flex-col justify-between py-0.5 gap-1.5">
                                <div>
                                    <a href="{{ route('product.show', $p1->slug) }}" class="text-xs sm:text-sm font-extrabold text-stone-900 hover:text-rose-600 line-clamp-2 leading-tight transition-colors">
                                        {{ $p1->name }}
                                    </a>
                                    <div class="text-[10px] text-stone-400 font-semibold uppercase tracking-wider mt-0.5">
                                        Brand: <span class="text-stone-700 font-bold">{{ $p1->brand?->name ?? 'Beauty' }}</span>
                                    </div>
                                </div>
                                <div class="flex items-baseline gap-2">
                                    <span class="text-sm sm:text-base font-black text-rose-600">Tk {{ formatPrice($p1->display_price) }}</span>
                                    @if($p1->discount_price && $p1->discount_price < $p1->price)
                                        <span class="text-[10px] text-stone-400 line-through">Tk {{ formatPrice($p1->price) }}</span>
                                    @endif
                                </div>

                                <!-- Action Buttons Row -->
                                <div class="flex items-center gap-2 pt-1">
                                    <a href="{{ $p1Cat['url'] }}" 
                                       class="flex-1 text-center py-2 px-3 bg-stone-950 hover:bg-black text-white rounded-xl text-xs font-extrabold transition-all shadow-xs flex items-center justify-center gap-1.5">
                                        <span>{{ $p1Cat['name'] }}</span>
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                                    </a>
                                    <a href="{{ route('product.show', $p1->slug) }}" 
                                       class="py-2 px-3.5 bg-stone-100 hover:bg-stone-200 text-stone-800 rounded-xl text-xs font-bold transition-colors">
                                        View
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Hotspot 2 (Skin Care) -->
                @if($p2)
                <div class="absolute z-30" style="top: 48%; left: 70%;">
                    <a href="{{ $p2Cat['url'] }}"
                       class="relative flex items-center justify-center w-7 h-7 sm:w-8 sm:h-8 rounded-full border-2 border-white cursor-pointer -translate-x-1/2 -translate-y-1/2 transition-all duration-300 shadow-xl group/spot"
                       :class="activeItem === 'p2' ? 'bg-rose-600 scale-125 ring-4 ring-rose-400/50 z-40' : 'bg-black/60 hover:bg-rose-600 hover:scale-125'"
                       @mouseenter="activeItem = 'p2'"
                       @mouseleave="activeItem = null"
                       title="Click to explore {{ $p2Cat['name'] }} Category"
                    >
                        <span class="absolute -inset-2 rounded-full border-2 border-white/80 animate-ping opacity-75"></span>
                        <svg class="w-3.5 h-3.5 text-white transform group-hover/spot:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </a>

                    <!-- Professional Landscape Floating Card -->
                    <div x-show="activeItem === 'p2'"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 scale-95 translate-y-1"
                         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                         x-transition:leave-end="opacity-0 scale-95 translate-y-1"
                         @mouseenter="activeItem = 'p2'"
                         @mouseleave="activeItem = null"
                         class="absolute right-0 sm:right-auto sm:left-1/2 sm:-translate-x-1/2 top-11 w-[320px] sm:w-[380px] md:w-[400px] bg-white/90 backdrop-blur-2xl rounded-2xl p-4 shadow-[0_20px_50px_rgba(0,0,0,0.15)] border border-white/80 ring-1 ring-black/5 z-50 pointer-events-auto flex flex-col gap-3"
                         style="display: none;"
                    >
                        <!-- Pointer Arrow -->
                        <div class="absolute -top-2 right-4 sm:right-auto sm:left-1/2 sm:-translate-x-1/2 w-4 h-4 bg-white/90 border-t border-l border-white/80 rotate-45"></div>

                        <!-- Card Header -->
                        <div class="flex items-center justify-between gap-2 border-b border-stone-200/50 pb-2">
                            <span class="text-[11px] font-extrabold uppercase tracking-wider text-rose-700 bg-rose-50/90 px-2.5 py-0.5 rounded-md border border-rose-200/60 shadow-xs">
                                {{ $p2Cat['name'] }}
                            </span>
                            <span class="text-[10px] text-amber-700 font-bold bg-amber-50/90 border border-amber-200/60 px-2 py-0.5 rounded-full">★ 5.0 Rating</span>
                        </div>

                        <!-- Product Content Row -->
                        <div class="flex gap-3.5 items-center">
                            <a href="{{ route('product.show', $p2->slug) }}" class="shrink-0 rounded-xl overflow-hidden border border-stone-200/80 shadow-xs bg-white">
                                <img src="{{ $p2->primary_image_url }}" alt="{{ $p2->name }}" class="w-20 h-20 sm:w-24 sm:h-24 object-cover">
                            </a>
                            <div class="min-w-0 flex-1 flex flex-col justify-between py-0.5 gap-1.5">
                                <div>
                                    <a href="{{ route('product.show', $p2->slug) }}" class="text-xs sm:text-sm font-extrabold text-stone-900 hover:text-rose-600 line-clamp-2 leading-tight transition-colors">
                                        {{ $p2->name }}
                                    </a>
                                    <div class="text-[10px] text-stone-400 font-semibold uppercase tracking-wider mt-0.5">
                                        Brand: <span class="text-stone-700 font-bold">{{ $p2->brand?->name ?? 'Beauty' }}</span>
                                    </div>
                                </div>
                                <div class="flex items-baseline gap-2">
                                    <span class="text-sm sm:text-base font-black text-rose-600">Tk {{ formatPrice($p2->display_price) }}</span>
                                    @if($p2->discount_price && $p2->discount_price < $p2->price)
                                        <span class="text-[10px] text-stone-400 line-through">Tk {{ formatPrice($p2->price) }}</span>
                                    @endif
                                </div>

                                <!-- Action Buttons Row -->
                                <div class="flex items-center gap-2 pt-1">
                                    <a href="{{ $p2Cat['url'] }}" 
                                       class="flex-1 text-center py-2 px-3 bg-stone-950 hover:bg-black text-white rounded-xl text-xs font-extrabold transition-all shadow-xs flex items-center justify-center gap-1.5">
                                        <span>{{ $p2Cat['name'] }}</span>
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                                    </a>
                                    <a href="{{ route('product.show', $p2->slug) }}" 
                                       class="py-2 px-3.5 bg-stone-100 hover:bg-stone-200 text-stone-800 rounded-xl text-xs font-bold transition-colors">
                                        View
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Hotspot 3 (Lips Care) -->
                @if($p3)
                <div class="absolute z-30" style="top: 58%; left: 56%;">
                    <a href="{{ $p3Cat['url'] }}"
                       class="relative flex items-center justify-center w-7 h-7 sm:w-8 sm:h-8 rounded-full border-2 border-white cursor-pointer -translate-x-1/2 -translate-y-1/2 transition-all duration-300 shadow-xl group/spot"
                       :class="activeItem === 'p3' ? 'bg-rose-600 scale-125 ring-4 ring-rose-400/50 z-40' : 'bg-black/60 hover:bg-rose-600 hover:scale-125'"
                       @mouseenter="activeItem = 'p3'"
                       @mouseleave="activeItem = null"
                       title="Click to explore {{ $p3Cat['name'] }} Category"
                    >
                        <span class="absolute -inset-2 rounded-full border-2 border-white/80 animate-ping opacity-75"></span>
                        <svg class="w-3.5 h-3.5 text-white transform group-hover/spot:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </a>

                    <!-- Professional Landscape Floating Card -->
                    <div x-show="activeItem === 'p3'"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 scale-95 translate-y-1"
                         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                         x-transition:leave-end="opacity-0 scale-95 translate-y-1"
                         @mouseenter="activeItem = 'p3'"
                         @mouseleave="activeItem = null"
                         class="absolute left-1/2 -translate-x-1/2 top-11 sm:-top-[175px] w-[320px] sm:w-[380px] md:w-[400px] bg-white/90 backdrop-blur-2xl rounded-2xl p-4 shadow-[0_20px_50px_rgba(0,0,0,0.15)] border border-white/80 ring-1 ring-black/5 z-50 pointer-events-auto flex flex-col gap-3"
                         style="display: none;"
                    >
                        <!-- Pointer Arrow -->
                        <div class="hidden sm:block absolute -bottom-2 left-1/2 -translate-x-1/2 w-4 h-4 bg-white/90 border-b border-r border-white/80 rotate-45"></div>
                        <div class="sm:hidden absolute -top-2 left-1/2 -translate-x-1/2 w-4 h-4 bg-white/90 border-t border-l border-white/80 rotate-45"></div>

                        <!-- Card Header -->
                        <div class="flex items-center justify-between gap-2 border-b border-stone-200/50 pb-2">
                            <span class="text-[11px] font-extrabold uppercase tracking-wider text-rose-700 bg-rose-50/90 px-2.5 py-0.5 rounded-md border border-rose-200/60 shadow-xs">
                                {{ $p3Cat['name'] }}
                            </span>
                            <span class="text-[10px] text-amber-700 font-bold bg-amber-50/90 border border-amber-200/60 px-2 py-0.5 rounded-full">★ 5.0 Rating</span>
                        </div>

                        <!-- Product Content Row -->
                        <div class="flex gap-3.5 items-center">
                            <a href="{{ route('product.show', $p3->slug) }}" class="shrink-0 rounded-xl overflow-hidden border border-stone-200/80 shadow-xs bg-white">
                                <img src="{{ $p3->primary_image_url }}" alt="{{ $p3->name }}" class="w-20 h-20 sm:w-24 sm:h-24 object-cover">
                            </a>
                            <div class="min-w-0 flex-1 flex flex-col justify-between py-0.5 gap-1.5">
                                <div>
                                    <a href="{{ route('product.show', $p3->slug) }}" class="text-xs sm:text-sm font-extrabold text-stone-900 hover:text-rose-600 line-clamp-2 leading-tight transition-colors">
                                        {{ $p3->name }}
                                    </a>
                                    <div class="text-[10px] text-stone-400 font-semibold uppercase tracking-wider mt-0.5">
                                        Brand: <span class="text-stone-700 font-bold">{{ $p3->brand?->name ?? 'Beauty' }}</span>
                                    </div>
                                </div>
                                <div class="flex items-baseline gap-2">
                                    <span class="text-sm sm:text-base font-black text-rose-600">Tk {{ formatPrice($p3->display_price) }}</span>
                                    @if($p3->discount_price && $p3->discount_price < $p3->price)
                                        <span class="text-[10px] text-stone-400 line-through">Tk {{ formatPrice($p3->price) }}</span>
                                    @endif
                                </div>

                                <!-- Action Buttons Row -->
                                <div class="flex items-center gap-2 pt-1">
                                    <a href="{{ $p3Cat['url'] }}" 
                                       class="flex-1 text-center py-2 px-3 bg-stone-950 hover:bg-black text-white rounded-xl text-xs font-extrabold transition-all shadow-xs flex items-center justify-center gap-1.5">
                                        <span>{{ $p3Cat['name'] }}</span>
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                                    </a>
                                    <a href="{{ route('product.show', $p3->slug) }}" 
                                       class="py-2 px-3.5 bg-stone-100 hover:bg-stone-200 text-stone-800 rounded-xl text-xs font-bold transition-colors">
                                        View
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <!-- Right Side: Product Breakdown List & Combo Offer -->
            <div class="flex flex-col gap-4">
                <div class="flex flex-col gap-3">
                    <!-- Item 1 -->
                    @if($p1)
                    <div class="flex items-center justify-between p-3.5 rounded-xl border transition-all duration-300 cursor-pointer"
                         :class="activeItem === 'p1' ? 'bg-rose-50/70 border-rose-300 shadow-md ring-2 ring-rose-200' : 'border-stone-200 bg-white hover:border-stone-300'"
                         @mouseenter="activeItem = 'p1'"
                         @mouseleave="activeItem = null"
                    >
                        <div class="flex items-center gap-3.5 min-w-0 flex-1">
                            <img src="{{ $p1->primary_image_url }}" alt="{{ $p1->name }}" class="w-12 h-12 object-cover rounded-lg border border-stone-200 shrink-0">
                            <div class="min-w-0 flex-1">
                                <a href="{{ route('product.show', $p1->slug) }}" class="text-xs sm:text-sm font-bold text-stone-900 hover:text-rose-600 truncate block leading-tight">
                                    {{ $p1->name }}
                                </a>
                                <div class="flex items-center gap-2 mt-1">
                                    <a href="{{ $p1Cat['url'] }}" class="inline-flex items-center gap-1 text-[10px] font-extrabold text-stone-700 hover:text-white bg-stone-100 hover:bg-stone-900 px-2 py-0.5 rounded-md transition-colors uppercase tracking-wider">
                                        <span>{{ $p1Cat['name'] }}</span>
                                        <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="text-rose-600 font-bold text-sm sm:text-base whitespace-nowrap ml-3">
                            Tk {{ formatPrice($p1->display_price) }}
                        </div>
                    </div>
                    @endif

                    <!-- Item 2 -->
                    @if($p2)
                    <div class="flex items-center justify-between p-3.5 rounded-xl border transition-all duration-300 cursor-pointer"
                         :class="activeItem === 'p2' ? 'bg-rose-50/70 border-rose-300 shadow-md ring-2 ring-rose-200' : 'border-stone-200 bg-white hover:border-stone-300'"
                         @mouseenter="activeItem = 'p2'"
                         @mouseleave="activeItem = null"
                    >
                        <div class="flex items-center gap-3.5 min-w-0 flex-1">
                            <img src="{{ $p2->primary_image_url }}" alt="{{ $p2->name }}" class="w-12 h-12 object-cover rounded-lg border border-stone-200 shrink-0">
                            <div class="min-w-0 flex-1">
                                <a href="{{ route('product.show', $p2->slug) }}" class="text-xs sm:text-sm font-bold text-stone-900 hover:text-rose-600 truncate block leading-tight">
                                    {{ $p2->name }}
                                </a>
                                <div class="flex items-center gap-2 mt-1">
                                    <a href="{{ $p2Cat['url'] }}" class="inline-flex items-center gap-1 text-[10px] font-extrabold text-stone-700 hover:text-white bg-stone-100 hover:bg-stone-900 px-2 py-0.5 rounded-md transition-colors uppercase tracking-wider">
                                        <span>{{ $p2Cat['name'] }}</span>
                                        <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="text-rose-600 font-bold text-sm sm:text-base whitespace-nowrap ml-3">
                            Tk {{ formatPrice($p2->display_price) }}
                        </div>
                    </div>
                    @endif

                    <!-- Item 3 -->
                    @if($p3)
                    <div class="flex items-center justify-between p-3.5 rounded-xl border transition-all duration-300 cursor-pointer"
                         :class="activeItem === 'p3' ? 'bg-rose-50/70 border-rose-300 shadow-md ring-2 ring-rose-200' : 'border-stone-200 bg-white hover:border-stone-300'"
                         @mouseenter="activeItem = 'p3'"
                         @mouseleave="activeItem = null"
                    >
                        <div class="flex items-center gap-3.5 min-w-0 flex-1">
                            <img src="{{ $p3->primary_image_url }}" alt="{{ $p3->name }}" class="w-12 h-12 object-cover rounded-lg border border-stone-200 shrink-0">
                            <div class="min-w-0 flex-1">
                                <a href="{{ route('product.show', $p3->slug) }}" class="text-xs sm:text-sm font-bold text-stone-900 hover:text-rose-600 truncate block leading-tight">
                                    {{ $p3->name }}
                                </a>
                                <div class="flex items-center gap-2 mt-1">
                                    <a href="{{ $p3Cat['url'] }}" class="inline-flex items-center gap-1 text-[10px] font-extrabold text-stone-700 hover:text-white bg-stone-100 hover:bg-stone-900 px-2 py-0.5 rounded-md transition-colors uppercase tracking-wider">
                                        <span>{{ $p3Cat['name'] }}</span>
                                        <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="text-rose-600 font-bold text-sm sm:text-base whitespace-nowrap ml-3">
                            Tk {{ formatPrice($p3->display_price) }}
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Combo Discount Price Card -->
                <div class="bg-rose-50/80 border border-rose-200/90 rounded-xl p-3.5 sm:p-4 flex items-center justify-between gap-3">
                    <div>
                        <span class="bg-rose-600 text-white text-[10px] font-black px-2 py-0.5 rounded-full uppercase tracking-wider block w-fit mb-1">
                            10% OFF COMBO DEAL
                        </span>
                        <div class="flex items-baseline gap-2">
                            <span class="text-xs text-stone-400 line-through font-medium">Tk {{ formatPrice($lookTotalPrice) }}</span>
                            <span class="text-lg sm:text-xl font-extrabold text-stone-950 font-sans">Tk {{ formatPrice($lookDiscountedPrice) }}</span>
                        </div>
                    </div>
                    <div class="text-right">
                        <span class="text-xs font-bold text-emerald-700 block">Save Tk {{ formatPrice($lookSavings) }}</span>
                        <span class="text-[10px] text-stone-500 font-medium">Complete Look Deal</span>
                    </div>
                </div>

                <!-- Action Buttons: Buy Now & Add To Cart -->
                <div class="flex flex-col sm:flex-row items-center gap-3">
                    <button @click="buyNowCombo($event)" 
                            class="w-full sm:flex-1 bg-stone-950 hover:bg-black text-white font-extrabold py-3.5 px-6 rounded-xl tracking-wider text-xs sm:text-sm uppercase transition-colors cursor-pointer shadow-md active:scale-98 text-center flex items-center justify-center gap-2">
                        <span>Buy Now</span>
                    </button>

                    <button @click="addSetToCart($event)" 
                            class="w-full sm:flex-1 bg-rose-600 hover:bg-rose-700 text-white font-extrabold py-3.5 px-6 rounded-xl tracking-wider text-xs sm:text-sm uppercase transition-colors cursor-pointer shadow-md active:scale-98 text-center flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                        <span>Add To Cart</span>
                    </button>
                </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Brand showcase -->
@if(isset($brands) && $brands->count() > 0)
<section class="section py-8 md:py-14 bg-stone-950 text-white">
  <div class="container-app">
    <div class="text-center mb-6 sm:mb-10">
      <span class="text-amber-400 font-semibold text-xs sm:text-sm uppercase tracking-wider font-display block">Top Brands</span>
      <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold font-display text-amber-500 leading-tight">Shop By Brand</h2>
    </div>
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-2.5 sm:gap-4">
      @foreach($brands as $index => $brand)
      <a href="{{ route('products.index', ['brand' => $brand->slug]) }}" 
         class="bg-stone-900 hover:bg-stone-850 active:scale-95 rounded-xl sm:rounded-2xl p-4 sm:p-6 text-center border border-stone-800 hover:border-amber-500/40 transition-all duration-300">
        <p class="font-display text-sm sm:text-base md:text-xl font-bold text-amber-400 truncate">{{ $brand->name }}</p>
      </a>
      @endforeach
    </div>
  </div>
</section>
@endif

<!-- Ohsogo Cloned SHOP BY INGREDIENTS Section (Fully Integrated) -->
<section class="ingredients-section py-12 md:py-16 bg-white border-t border-stone-200/60 overflow-hidden"
         x-data="{
             activeIngredient: 'niacinamide',
             ingredients: {
                 'niacinamide': {
                     title: 'NIACINAMIDE',
                     img: '{{ asset('assets/images/product-banner/ind1.webp') }}',
                     text: 'Niacinamide (Vitamin B3) helps control excess oil, minimize enlarged pores, and restore an even, radiant skin tone.',
                     url: '{{ route('products.index', ['search' => 'Niacinamide']) }}'
                 },
                 'hyaluronic-acid': {
                     title: 'HYALURONIC ACID',
                     img: '{{ asset('assets/images/product-banner/ind2.webp') }}',
                     text: 'Meet your skin\'s hydration MVP! It locks in moisture, smooths out fine lines, & gives you that lit dewy glow. Total skin game-changer!',
                     url: '{{ route('products.index', ['search' => 'Hyaluronic']) }}'
                 },
                 'aha-bha-pha': {
                     title: 'AHA BHA PHA',
                     img: '{{ asset('assets/images/product-banner/ind3.webp') }}',
                     text: 'This is your skincare dream team. They smooth skin, clear pores, & give you that fresh, lit-from-within glow. Get ready to slay!',
                     url: '{{ route('products.index', ['search' => 'AHA']) }}'
                 },
                 'retinol': {
                     title: 'RETINOL',
                     img: '{{ asset('assets/images/product-banner/ind4.webp') }}',
                     text: 'Your ticket to that youthful, glowing skin! It smooths fine lines, boosts collagen, and evens out your skin tone. Get ready for that flawless, fresh look!',
                     url: '{{ route('products.index', ['search' => 'Retinol']) }}'
                 },
                 'alpha-arbutin': {
                     title: 'ALPHA ARBUTIN',
                     img: '{{ asset('assets/images/product-banner/ind5.jpg') }}',
                     text: 'It is a game-changer! It fades dark spots, evens out your skin tone, and gives you that bright, flawless glow. Get ready to shine!',
                     url: '{{ route('products.index', ['search' => 'Arbutin']) }}'
                 }
             }
         }"
>
    <style>
        .ingredient-card-box {
            background-color: #c6e3c3;
            border-radius: 20px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }
        .ingredient-list-item h4 {
            font-size: 1.35rem;
            font-weight: 700;
            line-height: 1.4;
            color: #ffffff;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.25s ease;
        }
        @media (min-width: 768px) {
            .ingredient-list-item h4 {
                font-size: 1.6rem;
            }
        }
        .ingredient-list-item.active h4 {
            color: #111111 !important;
            font-weight: 900;
            transform: translateX(4px);
        }
        .ingredient-desc-text {
            font-size: 1.05rem;
            line-height: 1.6;
            color: #212326;
            font-weight: 500;
        }
    </style>

    <div class="container-app">
        <h2 class="text-2xl sm:text-3xl md:text-4xl font-extrabold font-display text-center text-stone-900 tracking-wider uppercase mb-8 md:mb-12">
            SHOP BY INGREDIENTS
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-10 items-stretch">
            <!-- Left Side Image -->
            <div class="flex items-center justify-center bg-stone-50 rounded-2xl p-4 border border-stone-150">
                <img :src="ingredients[activeIngredient].img" 
                     :alt="ingredients[activeIngredient].title" 
                     class="w-full max-h-[440px] object-cover rounded-xl shadow-md transition-all duration-500 ease-out transform"
                />
            </div>

            <!-- Right Side Card & Content -->
            <div class="ingredient-card-box p-6 sm:p-8 lg:p-10 flex flex-col justify-between">
                <!-- Ingredients List -->
                <ul class="space-y-3 sm:space-y-4">
                    <template x-for="(item, key) in ingredients" :key="key">
                        <li class="ingredient-list-item select-none cursor-pointer"
                            :class="{ 'active': activeIngredient === key }"
                            @click="activeIngredient = key"
                            @mouseenter="activeIngredient = key"
                        >
                            <h4 x-text="item.title" class="hover:text-stone-950"></h4>
                        </li>
                    </template>
                </ul>

                <!-- Description & Collection Link -->
                <div class="mt-6 pt-6 border-t border-stone-400/30">
                    <p class="ingredient-desc-text mb-6 transition-all duration-300" x-text="ingredients[activeIngredient].text"></p>
                    <a :href="ingredients[activeIngredient].url"
                       class="inline-block bg-stone-950 hover:bg-black text-white font-extrabold text-xs sm:text-sm uppercase tracking-wider py-3.5 px-7 rounded-xl transition-all shadow-md active:scale-95">
                        VIEW COLLECTION &gt;&gt;
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- #BEAUTY SPEAKS Testimonial Section (20+ Authentic Reviews with Interactive Slider & Alpine.js AJAX) -->
<section class="beautybff-testimonial-section py-8 sm:py-12 md:py-16 bg-stone-50/50 border-b border-stone-200/60 w-full overflow-hidden block"
         x-data="homeReviewsSlider()"
         x-init="initComponent()"
>
    <style>
        .custom-review-container {
            display: flex !important;
            flex-wrap: nowrap !important;
            gap: 18px; 
            overflow-x: auto !important;
            padding: 48px 16px 20px 16px !important; 
            scrollbar-width: none;
            -ms-overflow-style: none;
            scroll-snap-type: x mandatory;
            scroll-behavior: smooth;
            -webkit-overflow-scrolling: touch;
            width: 100%;
        }
        .custom-review-container::-webkit-scrollbar {
            display: none;
        }
        .custom-review-card {
            position: relative; 
            background: #ffffff;
            border-radius: 20px; 
            padding: 32px 20px 20px 20px; 
            min-width: 275px;
            width: 275px;
            max-width: 82vw;
            flex: 0 0 auto !important;
            border: 1px solid #eaeaea;
            box-shadow: 0 8px 20px rgba(0,0,0,0.05);
            display: flex;
            flex-direction: column;
            scroll-snap-align: start;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        @media (min-width: 640px) {
            .custom-review-container {
                gap: 35px;
                padding: 55px 25px 25px 35px !important;
            }
            .custom-review-card {
                border-radius: 28px;
                padding: 40px 30px 30px 30px;
                min-width: 330px;
                width: 330px;
                max-width: 330px;
            }
        }
        .custom-review-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.08);
        }
        .custom-review-header {
            display: flex;
            align-items: center;
            margin-bottom: 18px;
            position: relative;
        }
        .custom-avatar {
            position: absolute;
            top: -26px; 
            left: 0px; 
            width: 70px; 
            height: 70px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #ffffff;
            box-shadow: 0 6px 16px rgba(0,0,0,0.12);
            z-index: 2;
            background-color: #ffffff;
        }
        @media (min-width: 640px) {
            .custom-avatar {
                top: -35px;
                left: -10px;
                width: 100px;
                height: 100px;
                border-width: 5px;
            }
        }
        .custom-review-person-name {
            margin-left: 78px; 
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
        }
        @media (min-width: 640px) {
            .custom-review-person-name {
                margin-left: 100px;
            }
        }
        .author-name-text span {
            display: inline-block;
            font-size: 14px; 
            font-weight: 700;
            text-transform: uppercase;
            color: #111111;
            line-height: 1.2;
        }
        @media (min-width: 640px) {
            .author-name-text span {
                font-size: 16px;
            }
        }
        .custom-review-rating {
            margin-bottom: 10px;
        }
        .custom-review-text {
            font-size: 13px; 
            line-height: 1.5;
            color: #444444;
            flex-grow: 1; 
        }
        @media (min-width: 640px) {
            .custom-review-text {
                font-size: 14px;
                line-height: 1.6;
            }
        }
        .custom-review-product {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 16px;
            border-top: 1px solid #f0f0f0; 
            padding-top: 12px;
        }
        .custom-product-img {
            width: 48px; 
            height: 48px;
            border-radius: 8px;
            object-fit: cover;
            flex-shrink: 0;
        }
        @media (min-width: 640px) {
            .custom-product-img {
                width: 58px;
                height: 58px;
            }
        }
        .custom-review-product-info p {
            margin-bottom: 2px;
            font-size: 10px;
            font-weight: 700;
            color: #6c757d;
        }
        @media (min-width: 640px) {
            .custom-review-product-info p {
                font-size: 11px;
                margin-bottom: 4px;
            }
        }
        .shop-now-btn {
            color: #eb3986; 
            font-size: 11px;
            font-weight: 800;
            text-decoration: none;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: inline-block;
            transition: color 0.2s ease;
        }
        @media (min-width: 640px) {
            .shop-now-btn {
                font-size: 12px;
            }
        }
        .shop-now-btn:hover {
            color: #d62b75;
        }
    </style>

    <div class="container-app relative">
        <!-- Section Title with Navigation & Rating Filters -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4 px-2">
            <div>
                <h2 class="text-xl sm:text-3xl md:text-4xl font-extrabold font-display text-stone-900 tracking-wider uppercase">
                    #BEAUTY SPEAKS
                </h2>
            </div>

            <!-- Controls: Filter Badges & Navigation Buttons -->
            <div class="flex items-center gap-3 justify-between sm:justify-end shrink-0">
                <div class="flex items-center gap-1.5 bg-stone-200/60 p-1 rounded-xl">
                    <button @click="activeFilter = 'all'" 
                            :class="activeFilter === 'all' ? 'bg-white text-stone-900 shadow-xs font-bold' : 'text-stone-600 hover:text-stone-900 font-semibold'"
                            class="px-2.5 py-1 text-xs rounded-lg transition-all">
                        All (<span x-text="reviews.length"></span>)
                    </button>
                    <button @click="activeFilter = '5'" 
                            :class="activeFilter === '5' ? 'bg-white text-rose-600 shadow-xs font-bold' : 'text-stone-600 hover:text-stone-900 font-semibold'"
                            class="px-2.5 py-1 text-xs rounded-lg transition-all flex items-center gap-1">
                        5★ Only
                    </button>
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    <button @click="slide('left')" 
                            aria-label="Previous Reviews"
                            class="w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-white border border-stone-200 text-stone-900 shadow-xs hover:bg-stone-900 hover:text-white transition-all flex items-center justify-center cursor-pointer active:scale-90">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
                    </button>
                    <button @click="slide('right')" 
                            aria-label="Next Reviews"
                            class="w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-white border border-stone-200 text-stone-900 shadow-xs hover:bg-stone-900 hover:text-white transition-all flex items-center justify-center cursor-pointer active:scale-90">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                    </button>
                </div>
            </div>
        </div>
        
        <div class="testimonials custom-feels-good-layout w-full block">
            <!-- Dynamic Alpine.js Reviews List -->
            <div x-ref="reviewTrack" class="custom-review-container">
                <template x-for="review in filteredReviews" :key="review.id">
                    <div class="custom-review-card">
                        <div class="custom-review-header">
                            <img :src="review.avatar" :alt="review.full_name" class="custom-avatar" onerror="this.onerror=null; this.src='{{ asset('assets/images/testimonial/customer-1.webp') }}'" />
                            <div class="custom-review-person-name">
                                <div class="author-name-text">
                                    <span x-text="review.full_name"></span>
                                </div>
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="17" viewBox="0 0 18 17" fill="none" class="shrink-0" title="Verified Customer">
                                    <path d="M6.50511 16.6685L5.0139 14.204L2.17794 13.6052L2.45564 10.7362L0.542969 8.58774L2.45564 6.43929L2.17794 3.57031L5.01479 2.97148L6.506 0.506104L9.16338 1.60747L11.8216 0.506104L13.3129 2.97148L16.1488 3.57031L15.8711 6.43929L17.7838 8.58774L15.8711 10.7362L16.1488 13.6052L13.312 14.204L11.8208 16.6694L9.16338 15.568L6.50511 16.6685ZM8.22579 11.0899L12.653 6.74921L12.0208 6.11886L8.22579 9.83968L6.30598 7.96789L5.67378 8.58774L8.22579 11.0899Z" fill="#3898EF"></path>
                                </svg>
                            </div>
                        </div>

                        <div class="custom-review-rating">
                            <span class="text-amber-400 text-lg">
                                <template x-for="star in 5" :key="star">
                                    <span x-text="star <= Number(review.rating || 5) ? '★' : '☆'"></span>
                                </template>
                            </span>
                        </div>

                        <div class="custom-review-text">
                            <p x-text="'“' + review.text + '”'"></p>
                        </div>

                        <div class="custom-review-product">
                            <img :src="review.product_image" :alt="review.product_name" class="custom-product-img" onerror="this.onerror=null; this.src='{{ asset('assets/images/product-banner/or1.jpg') }}'" />
                            <div class="custom-review-product-info min-w-0">
                                <p class="truncate" x-text="(review.first_name || review.full_name || 'Customer') + ' Recommends This Product'"></p>
                                <a :href="review.product_url" class="shop-now-btn">SHOP NOW &gt;&gt;</a>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script>
 window.homeReviewsSlider = function() {
     return {
         reviews: @json($customerReviews ?? []),
         loading: false,
         activeFilter: 'all',

         get filteredReviews() {
             let list = Array.isArray(this.reviews) ? this.reviews : [];
             if (this.activeFilter === '5') {
                 list = list.filter(r => Number(r.rating) === 5);
             }
             const seenIds = new Set();
             const seenTexts = new Set();
             return list.filter(r => {
                 if (!r || !r.id || seenIds.has(r.id)) return false;
                 const textKey = (r.text || '').trim().toLowerCase();
                 if (textKey && seenTexts.has(textKey)) return false;
                 seenIds.add(r.id);
                 if (textKey) seenTexts.add(textKey);
                 return true;
             });
         },

         initComponent() {
             if (!this.reviews || this.reviews.length === 0) {
                 this.loading = true;
                 this.fetchReviews();
             }
         },

         fetchReviews() {
             this.loading = true;
             fetch('{{ route("home.reviews.api") }}', {
                 headers: {
                     'Accept': 'application/json',
                     'X-Requested-With': 'XMLHttpRequest'
                 }
             })
             .then(r => r.json())
             .then(data => {
                 if (data && data.success && Array.isArray(data.reviews)) {
                     this.reviews = data.reviews;
                 }
             })
             .catch(e => console.error('Error fetching home reviews:', e))
             .finally(() => {
                 this.loading = false;
             });
         },

         slide(dir) {
             const container = this.$refs.reviewTrack;
             if (!container) return;
             const firstCard = container.querySelector('.custom-review-card');
             const gap = window.innerWidth < 640 ? 18 : 35;
             const cardWidth = firstCard ? (firstCard.offsetWidth + gap) : (window.innerWidth < 640 ? 293 : 365);
             container.scrollBy({ left: dir === 'left' ? -cardWidth : cardWidth, behavior: 'smooth' });
         }
     };
 };

 window.addComboToCart = function(productIds, btnElement = null) {
     if (!Array.isArray(productIds) || productIds.length === 0) return;
     
     let origHtml = '';
     if (btnElement) {
         origHtml = btnElement.innerHTML;
         btnElement.disabled = true;
         btnElement.innerHTML = `<svg class="animate-spin h-4 w-4 text-white inline-block shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Adding...`;
     }
     
     if (typeof window.flash === 'function') {
         window.flash('Adding combo products to cart...', 'info');
     }
     
     const baseUrl = document.querySelector('meta[name="base-url"]')?.content || '';
     const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

     fetch(baseUrl + '/cart/add-combo', {
         method: 'POST',
         headers: {
             'Content-Type': 'application/json',
             'X-CSRF-TOKEN': csrfToken,
             'Accept': 'application/json',
         },
         body: JSON.stringify({ product_ids: productIds }),
     })
     .then(r => r.json())
     .then(res => {
         if (btnElement) {
             btnElement.disabled = false;
             btnElement.innerHTML = origHtml;
         }

         if (res && res.cart_count !== undefined) {
             if (typeof window.updateCartBadge === 'function') {
                 window.updateCartBadge(res.cart_count);
             }
         }

         if (res && res.success) {
             if (typeof window.flash === 'function') {
                 window.flash(res.message || 'Combo offer successfully added to your cart!', 'success');
             }
             if (window.cartDrawerInstance) {
                 if (res.drawer_html) {
                     window.cartDrawerInstance.updateDrawerHtml(res.drawer_html);
                 } else {
                     window.cartDrawerInstance.loadCart(true);
                 }
                 window.cartDrawerInstance.openDrawer(true);
             } else {
                 window.dispatchEvent(new CustomEvent('open-cart'));
             }
         } else {
             if (typeof window.flash === 'function') {
                 window.flash(res.message || 'Some combo products are currently out of stock.', 'warning');
             }
             if (window.cartDrawerInstance) {
                 window.cartDrawerInstance.loadCart(true);
                 window.cartDrawerInstance.openDrawer(true);
             } else {
                 window.dispatchEvent(new CustomEvent('open-cart'));
             }
         }
     })
     .catch(err => {
         if (btnElement) {
             btnElement.disabled = false;
             btnElement.innerHTML = origHtml;
         }
         if (typeof window.flash === 'function') {
             window.flash('Error adding combo to cart. Please try again.', 'error');
         }
     });
 };

 window.buyComboNow = function(productIds, btnElement = null) {
     if (!Array.isArray(productIds) || productIds.length === 0) return;
     
     let origHtml = '';
     if (btnElement) {
         origHtml = btnElement.innerHTML;
         btnElement.disabled = true;
         btnElement.innerHTML = `<svg class="animate-spin h-4 w-4 text-white inline-block shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Processing...`;
     }

     if (typeof window.flash === 'function') {
         window.flash('Redirecting to checkout...', 'info');
     }

     const baseUrl = document.querySelector('meta[name="base-url"]')?.content || '';
     const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

     fetch(baseUrl + '/buy-combo', {
         method: 'POST',
         headers: {
             'Content-Type': 'application/json',
             'X-CSRF-TOKEN': csrfToken,
             'Accept': 'application/json',
         },
         body: JSON.stringify({ product_ids: productIds }),
     })
     .then(res => res.json())
     .then(data => {
         if (data.redirect) {
             window.location.href = data.redirect;
         } else if (data.success) {
             window.location.href = baseUrl + '/checkout';
         } else {
             if (btnElement) {
                 btnElement.disabled = false;
                 btnElement.innerHTML = origHtml;
             }
             if (typeof window.flash === 'function') {
                 window.flash(data.message || 'Error processing request.', 'error');
             }
         }
     })
     .catch(() => {
         window.location.href = baseUrl + '/checkout';
     });
 };
</script>
@endpush

@endsection
