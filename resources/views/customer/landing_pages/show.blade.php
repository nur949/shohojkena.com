<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <meta name="csrf-token" content="{{ csrf_token() }}">
 
 @php
  $reqPath = request()->getPathInfo();
  $cleanPath = ($reqPath === '/' || $reqPath === '') ? '' : '/' . trim($reqPath, '/');
  $canonicalUrl = rtrim(config('app.url'), '/') . $cleanPath;
  $firstImage = (!empty($images) && is_array($images)) ? (array_values($images)[0] ?? null) : null;
  @endphp
 <title>{{ $landingPage->meta_title ?? $landingPage->title }}</title>
 <meta name="description" content="{{ $landingPage->meta_description }}">
 <link rel="canonical" href="{{ $canonicalUrl }}">

 <!-- Open Graph / Facebook -->
 <meta property="og:site_name" content="{{ getSetting('site_name', 'ShohojKena') }}">
 <meta property="og:title" content="{{ $landingPage->meta_title ?? $landingPage->title }}">
 <meta property="og:description" content="{{ $landingPage->meta_description }}">
 <meta property="og:url" content="{{ $canonicalUrl }}">
 <meta property="og:type" content="website">
 <meta property="og:image" content="{{ $landingPage->banner ? asset('storage/' . $landingPage->banner) : ($landingPage->product ? $landingPage->product->primary_image_url : '') }}">

 <!-- Twitter -->
 <meta name="twitter:card" content="summary_large_image">
 <meta name="twitter:title" content="{{ $landingPage->meta_title ?? $landingPage->title }}">
 <meta name="twitter:description" content="{{ $landingPage->meta_description }}">
 <meta name="twitter:image" content="{{ $landingPage->banner ? asset('storage/' . $landingPage->banner) : ($landingPage->product ? $landingPage->product->primary_image_url : '') }}">

 <!-- BreadcrumbList Schema -->
 <script type="application/ld+json">
 {
 "@@context": "https://schema.org",
 "@type": "BreadcrumbList",
 "itemListElement": [
 {
 "@type": "ListItem",
 "position": 1,
 "name": "Home",
 "item": "{{ route('home') }}"
 },
 {
 "@type": "ListItem",
 "position": 2,
 "name": "{{ $landingPage->title }}",
 "item": "{{ $canonicalUrl }}"
 }
 ]
 }
 </script>

 <!-- Product Schema for Landing Page -->
 @if($landingPage->product)
 <script type="application/ld+json">
 {
 "@@context": "https://schema.org/",
 "@type": "Product",
 "name": "{{ addslashes($landingPage->product->name) }}",
 "image": "{{ $landingPage->banner ? asset('storage/' . $landingPage->banner) : $landingPage->product->primary_image_url }}",
 "description": "{{ addslashes($landingPage->meta_description ?? $landingPage->product->short_description) }}",
 "sku": "{{ $landingPage->product->sku ?? 'SKU-'.$landingPage->product->id }}",
 "mpn": "{{ $landingPage->product->product_code ?? 'MPN-'.$landingPage->product->id }}",
 "brand": {
 "@type": "Brand",
 "name": "{{ $landingPage->product->brand?->name ?? getSetting('site_name', 'ShohojKena') }}"
 },
 @if(!empty($landingPage->reviews))
 "aggregateRating": {
 "@type": "AggregateRating",
 "ratingValue": "{{ count($landingPage->reviews) > 0 ? (array_sum(array_column($landingPage->reviews, 'rating')) / count($landingPage->reviews)) : 5 }}",
 "reviewCount": "{{ count($landingPage->reviews) }}"
 },
 "review": [
 @foreach($landingPage->reviews as $index => $rev)
 {
 "@type": "Review",
 "author": {
 "@type": "Person",
 "name": "{{ $rev['name'] ?? 'Customer' }}"
 },
 "datePublished": "{{ date('Y-m-d') }}",
 "description": "{{ addslashes($rev['comment'] ?? '') }}",
 "reviewRating": {
 "@type": "Rating",
 "bestRating": "5",
 "ratingValue": "{{ $rev['rating'] ?? 5 }}",
 "worstRating": "1"
 }
 }{{ $index < count($landingPage->reviews) - 1 ? ',' : '' }}
 @endforeach
 ],
 @endif
 "offers": {
 "@type": "Offer",
 "url": "{{ request()->fullUrl() }}",
 "priceCurrency": "BDT",
 "price": "{{ $landingPage->display_price }}",
 "priceValidUntil": "{{ date('Y-12-31', strtotime('+1 year')) }}",
 "itemCondition": "https://schema.org/NewCondition",
 "availability": "{{ $landingPage->product->stock_quantity > 0 ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock' }}",
 "seller": {
 "@type": "Organization",
 "name": "{{ getSetting('site_name', 'ShohojKena') }}"
 }
 }
 }
 </script>
 @endif

 <!-- FAQPage Schema -->
 @if(!empty($landingPage->faqs))
 <script type="application/ld+json">
 {
 "@@context": "https://schema.org",
 "@type": "FAQPage",
 "mainEntity": [
 @foreach($landingPage->faqs as $fidx => $faq)
 {
 "@type": "Question",
 "name": "{{ addslashes($faq['q']) }}",
 "acceptedAnswer": {
 "@type": "Answer",
 "text": "{{ addslashes($faq['a']) }}"
 }
 }{{ $fidx < count($landingPage->faqs) - 1 ? ',' : '' }}
 @endforeach
 ]
 }
 </script>
 @endif

 <!-- Google Fonts -->
 <link rel="preconnect" href="https://fonts.googleapis.com">
 <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
 <link rel="preload" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@400;500;600;700;800;900&display=swap" as="style" onload="this.onload=null;this.rel='stylesheet'">
 <noscript>
 <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
 </noscript>
 
 <!-- Tailwind CSS & Alpine JS (Vite Production Build) -->
 @vite(['resources/css/app.css', 'resources/js/app.js'])

 <!-- Custom CSS variables based on admin color selection -->
 <style>
 body {
 font-family: 'Inter', sans-serif;
 }
 .font-outfit {
 font-family: 'Outfit', sans-serif;
 }
 :root {
 --primary-color: {{ $landingPage->theme_color ?? '#e11d48' }};
 --primary-rgb: {{ implode(',', sscanf($landingPage->theme_color ?? '#e11d48', "#%02x%02x%02x")) }};
 }
 .bg-primary {
 background-color: var(--primary-color);
 }
 .text-primary {
 color: var(--primary-color);
 }
 .border-primary {
 border-color: var(--primary-color);
 }
 .focus-ring-primary:focus {
 --tw-ring-color: rgba(var(--primary-rgb), 0.5);
 border-color: var(--primary-color);
 }
 
 /* Smooth scrolling */
 html {
 scroll-behavior: smooth;
 }

 /* Pulse animation for order button */
 @keyframes pulse-btn {
 0%, 100% { transform: scale(1); }
 50% { transform: scale(1.04); box-shadow: 0 10px 25px -5px rgba(var(--primary-rgb), 0.6); }
 }
 .pulse-button {
 animation: pulse-btn 2s infinite ease-in-out;
 }

 /* Fade-in for popup toast */
 @keyframes slide-in-popup {
 0% { transform: translateY(100px); opacity: 0; }
 10% { transform: translateY(0); opacity: 1; }
 90% { transform: translateY(0); opacity: 1; }
 100% { transform: translateY(100px); opacity: 0; }
 }
 .purchase-popup-toast {
 animation: slide-in-popup 6s forwards ease-in-out;
 }
 </style>

  <!-- Facebook Pixel -->
  @php $activeFbPixelId = $landingPage->fb_pixel_id ?: getSetting('facebook_pixel_id'); @endphp
  @if($activeFbPixelId)
  <script>
  !function(f,b,e,v,n,t,s)
  {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
  n.callMethod.apply(n,arguments):n.queue.push(arguments)};
  if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
  n.queue=[];t=b.createElement(e);t.async=!0;
  t.src=v;s=b.getElementsByTagName(e)[0];
  s.parentNode.insertBefore(t,s)}(window, document,'script',
  'https://connect.facebook.net/en_US/fbevents.js');
  fbq('init', '{{ $activeFbPixelId }}');
  fbq('track', 'PageView');
  </script>
  <noscript>
  <img height="1" width="1" style="display:none" src="https://www.facebook.com/tr?id={{ $activeFbPixelId }}&ev=PageView&noscript=1"/>
  </noscript>
  @endif

 <!-- TikTok Pixel -->
 @if($landingPage->tiktok_pixel_id)
 <script>
 !function (w, d, t) {
 w.TiktokAnalyticsObject=t;var ttq=w[t]=w[t]||[];ttq.methods=["page","track","identify","instances","debug","on","off","once","ready","alias","group","enableCookie","disableCookie"],ttq.setAndDefer=ttq.setAndDefer||function(t,e){t[e]=function(){t.push([e].concat(Array.prototype.slice.call(arguments,0)))}};for(var i=0;i<ttq.methods.length;i++)ttq.setAndDefer(ttq,ttq.methods[i]);ttq.instance=function(t){for(var e=ttq._i[t]||[],n=0;n<ttq.methods.length;n++)ttq.setAndDefer(e,ttq.methods[n]);return e},ttq.load=function(e,n){var i="https://analytics.tiktok.com/i18n/pixel/events.js";ttq._i=ttq._i||{},ttq._i[e]=[],ttq._i[e]._u=i,ttq._t=ttq._t||{},ttq._t[e]=+new Date,ttq._o=ttq._o||{},ttq._o[e]=n||{};var o=d.createElement("script");o.type="text/javascript",o.async=!0,o.src=i;var a=d.getElementsByTagName("script")[0];a.parentNode.insertBefore(o,a)};
 ttq.load('{{ $landingPage->tiktok_pixel_id }}');
 ttq.page();
 }(window, document, 'ttq');
 </script>
 @endif
  @if($firstImage)
  <link rel="preload" as="image" href="{{ asset($firstImage) }}">
  @endif
</head>
<body class="bg-slate-50 font-sans text-slate-800 antialiased">

  <!-- Top Announcement Alert Bar -->
  @if($landingPage->alert_text)
  <div class="bg-emerald-700 text-white text-center py-2.5 px-4 text-xs md:text-sm font-bold tracking-wide shadow-sm overflow-hidden relative">
    <div>
      {{ $landingPage->alert_text }}
    </div>
  </div>
  @endif

  <x-toast-notification />

  <!-- Header Navigation -->
  <header class="bg-white/95 backdrop-blur-md sticky top-0 z-40 border-b border-stone-200 shadow-sm py-3.5">
    <div class="max-w-6xl mx-auto px-4 flex justify-between items-center">
      <a href="{{ url('/') }}" class="flex items-center gap-2 group" title="Return to Main Store">
        <span class="text-xl md:text-2xl font-black font-outfit text-stone-950 tracking-tight">
          {{ getSetting('site_name', 'SHOHOJKENA') }}
        </span>
        <span class="text-[10px] font-extrabold uppercase bg-stone-100 text-stone-600 px-2 py-0.5 rounded-full border border-stone-200 group-hover:bg-rose-50 group-hover:text-rose-600 transition-colors">Main Store</span>
      </a>
      <div class="flex items-center gap-3">
        <a href="{{ route('product.show', $product->slug) }}" class="hidden sm:inline-flex items-center gap-1 text-stone-600 hover:text-rose-600 font-bold text-xs transition-colors">
          <span>Main Product Page</span>
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/></svg>
        </a>
        <a href="#order-form-section" class="bg-rose-600 hover:bg-rose-700 text-white font-extrabold px-6 py-2.5 rounded-full shadow-sm text-xs md:text-sm transition-all">
          অর্ডার করুন
        </a>
      </div>
    </div>
  </header>

  <!-- Main Funnel Container -->
  <main class="max-w-4xl mx-auto px-4 py-6 md:py-8 space-y-8 md:space-y-12">
    
    <!-- Hero Section -->
    <section class="bg-white rounded-3xl border border-stone-200 shadow-sm overflow-hidden p-5 md:p-10 space-y-6 md:space-y-8">
      <div class="text-center space-y-3">
        <span class="inline-flex items-center bg-rose-50 text-rose-700 border border-rose-200 text-xs font-extrabold px-4 py-1.5 rounded-full uppercase tracking-wider">
          আজকের বিশেষ অফার
        </span>
        <h1 class="text-2xl md:text-4xl font-extrabold font-outfit text-stone-950 leading-tight">
          {{ $landingPage->title }}
        </h1>
        @if($landingPage->subtitle)
        <p class="text-stone-700 text-sm md:text-lg max-w-2xl mx-auto font-medium leading-relaxed">
          {{ $landingPage->subtitle }}
        </p>
        @endif
      </div>

      <!-- Media Section (Youtube Video or Carousel) -->
      <div class="w-full">
        @if($landingPage->video_url)
          @php
            $videoId = null;
            if (preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/||user/.+/|embed/)|youtu\.be/)([^"&?/\s]{11})%i', $landingPage->video_url, $match)) {
              $videoId = $match[1];
            }
          @endphp
          @if($videoId)
          <div class="relative w-full aspect-video rounded-2xl overflow-hidden shadow-sm border border-stone-200">
            <iframe class="absolute top-0 left-0 w-full h-full" src="https://www.youtube.com/embed/{{ $videoId }}?autoplay=1&mute=1" title="Product Video" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
          </div>
          @endif
        @else
          <!-- Carousel Image Gallery -->
          <div class="relative w-full aspect-[4/3] md:aspect-[16/9] rounded-2xl overflow-hidden shadow-sm border border-stone-200 bg-stone-900 group">
            <div id="carousel-container" class="w-full h-full flex transition-transform duration-500 ease-out">
              @foreach($images as $img)
              <div class="w-full h-full flex-shrink-0">
                <img src="{{ asset($img) }}" class="w-full h-full object-cover" alt="Product Image">
              </div>
              @endforeach
            </div>
            
            @if(count($images) > 1)
            <!-- Nav Arrows -->
            <button onclick="prevSlide()" aria-label="Previous slide" class="absolute left-4 top-1/2 -translate-y-1/2 bg-white/90 hover:bg-white text-stone-900 p-2.5 rounded-full shadow-md transition-all">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
            </button>
            <button onclick="nextSlide()" aria-label="Next slide" class="absolute right-4 top-1/2 -translate-y-1/2 bg-white/90 hover:bg-white text-stone-900 p-2.5 rounded-full shadow-md transition-all">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
            </button>
            @endif
          </div>
        @endif
      </div>

      <!-- Price & Buy Button Widget -->
      <div class="bg-stone-50 border border-stone-200 rounded-2xl p-5 md:p-6 flex flex-col md:flex-row justify-between items-center gap-5">
        <div class="space-y-1 text-center md:text-left">
          <span class="text-xs text-stone-500 font-bold uppercase tracking-wider block">বিশেষ অফার মূল্য</span>
          <div class="flex items-center justify-center md:justify-start gap-3">
            <span class="text-3xl md:text-4xl font-black text-rose-600 font-outfit">
              Tk {{ number_format($displayPrice, 0) }}
            </span>
            @if($originalPrice > $displayPrice)
            <span class="text-lg md:text-xl text-stone-400 line-through font-semibold">
              Tk {{ number_format($originalPrice, 0) }}
            </span>
            <span class="bg-rose-100 text-rose-700 text-xs font-bold px-2.5 py-0.5 rounded-md border border-rose-200">
              {{ $discountPercentage }}% ছাড়
            </span>
            @endif
          </div>
        </div>

        <div class="w-full md:w-auto">
          <a href="#order-form-section" class="w-full md:w-auto inline-flex justify-center items-center gap-2 bg-rose-600 hover:bg-rose-700 text-white font-extrabold font-outfit text-base md:text-lg px-8 py-3.5 rounded-xl shadow-md transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z"/></svg>
            <span>অর্ডার করুন</span>
          </a>
        </div>
      </div>

    </section>

    <!-- Trust Badges Section -->
    <section class="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6">
      <div class="bg-white rounded-2xl border border-stone-200 p-5 flex items-center gap-4 shadow-2xs">
        <span class="p-3 bg-emerald-50 text-emerald-700 rounded-xl">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.129-1.125V11.25c0-.446-.13-.85-.353-1.189l-2.037-3.057A1.5 1.5 0 0017.65 6.375h-2.181a1.125 1.125 0 00-1.125 1.125v11.25m-1.125-11.25h1.125m-11.25 4.5h11.25M6 10.25h11.25M6 14.25h11.25"/></svg>
        </span>
        <div>
          <h4 class="font-bold text-stone-900 text-sm">সারা বাংলাদেশে হোম ডেলিভারি</h4>
          <p class="text-xs text-stone-500 font-medium">২-৩ দিনের মধ্যে দ্রুত ডেলিভারি</p>
        </div>
      </div>
      <div class="bg-white rounded-2xl border border-stone-200 p-5 flex items-center gap-4 shadow-2xs">
        <span class="p-3 bg-emerald-50 text-emerald-700 rounded-xl">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5h.007m-.007 3h.007m-.007 3h.007m-.007 3h.007m15-9h.007m-.007 3h.007m-.007 3h.007m-.007 3h.007m-11.25-3h.007m-.007 3h.007m-.007 3h.007m-.007 3h.007m-1.5-3h.007m-.007 3h.007m-.007 3h.007m-.007 3h.007m12-12h.007m-.007 3h.007m-.007 3h.007m-.007 3h.007m-1.5-3h.007m-.007 3h.007m-.007 3h.007m-.007 3h.007m-3-12h.007m-.007 3h.007m-.007 3h.007m-.007 3h.007m-1.5-3h.007m-.007 3h.007m-.007 3h.007m-.007 3h.007"/></svg>
        </span>
        <div>
          <h4 class="font-bold text-stone-900 text-sm">ক্যাশ অন ডেলিভারি</h4>
          <p class="text-xs text-stone-500 font-medium">পণ্য হাতে পেয়ে দেখে টাকা দিন</p>
        </div>
      </div>
      <div class="bg-white rounded-2xl border border-stone-200 p-5 flex items-center gap-4 shadow-2xs">
        <span class="p-3 bg-emerald-50 text-emerald-700 rounded-xl">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.635 2.349-1.6 2.972a.75.75 0 0 0-.287.419C18.6 16.7 17.65 17.65 16 18c-.294.07-.514.283-.588.582l-.177.712a10.08 10.08 0 0 1-6.47 0l-.178-.712c-.074-.3-.294-.513-.588-.582-1.649-.35-2.6-1.3-2.513-2.6a.75.75 0 0 0-.287-.419C4.635 14.349 4 13.268 4 12c0-1.268.635-2.349 1.6-2.972a.75.75 0 0 0 .287-.419C5.783 7.3 6.74 6.36 8.35 6a.75.75 0 0 0 .588-.582l.178-.712a10.085 10.085 0 0 1 6.47 0l.178.712c.074.3.294.513.588.582 1.609.351 2.6 1.3 2.513 2.6a.75.75 0 0 0 .287.419c.965.623 1.6 1.704 1.6 2.972z"/></svg>
        </span>
        <div>
          <h4 class="font-bold text-stone-900 text-sm">১০০% অরিজিনাল পণ্য</h4>
          <p class="text-xs text-stone-500 font-medium">আসল সিয়াল প্যাকের শতভাগ নিশ্চয়তা</p>
        </div>
      </div>
    </section>

    <!-- Product Description & Benefits -->
    <section class="bg-white rounded-3xl border border-stone-200 shadow-sm p-6 md:p-10 space-y-6">
      <h3 class="text-xl md:text-2xl font-black font-outfit text-stone-950 border-l-4 border-emerald-600 pl-4">
        পণ্যের বিবরণ ও কার্যকারিতা
      </h3>
      
      <div class="prose prose-stone max-w-none text-stone-700 text-sm md:text-base leading-relaxed">
        {!! $landingPage->description ?? $product->full_description !!}
      </div>
    </section>

    <!-- Product Feature Highlights Grid -->
    @if(!empty($landingPage->features))
    <section class="space-y-6">
      <div class="text-center space-y-2">
        <h2 class="text-xl md:text-2xl font-black font-outfit text-stone-950">
          কেন আমাদের থেকে এই পণ্যটি কিনবেন?
        </h2>
        <p class="text-xs md:text-sm text-stone-500">আমাদের বিশেষ সুবিধাসমূহ নিচে দেওয়া হলো</p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach($landingPage->features as $feat)
        <div class="bg-white rounded-2xl border border-stone-200 shadow-2xs p-6 flex gap-4 hover:border-emerald-500/40 transition-colors">
          @if(!empty($feat['image']))
          <div class="w-12 h-12 rounded-xl overflow-hidden flex-shrink-0 border border-stone-200 bg-stone-50">
            <img src="{{ asset($feat['image']) }}" class="w-full h-full object-cover" loading="lazy" alt="icon">
          </div>
          @else
          <span class="w-12 h-12 rounded-xl flex items-center justify-center bg-emerald-50 text-emerald-700 flex-shrink-0 border border-emerald-100">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.635 2.349-1.6 2.972a.75.75 0 0 0-.287.419C18.6 16.7 17.65 17.65 16 18c-.294.07-.514.283-.588.582l-.177.712a10.08 10.08 0 0 1-6.47 0l-.178-.712c-.074-.3-.294-.513-.588-.582-1.649-.35-2.6-1.3-2.513-2.6a.75.75 0 0 0-.287-.419C4.635 14.349 4 13.268 4 12c0-1.268.635-2.349 1.6-2.972a.75.75 0 0 0 .287-.419C5.783 7.3 6.74 6.36 8.35 6a.75.75 0 0 0 .588-.582l.178-.712a10.085 10.085 0 0 1 6.47 0l.178.712c.074.3.294.513.588.582 1.609.351 2.6 1.3 2.513 2.6a.75.75 0 0 0 .287.419c.965.623 1.6 1.704 1.6 2.972z"/></svg>
          </span>
          @endif
          <div class="space-y-1">
            <h4 class="font-bold text-stone-950 text-sm md:text-base">{{ $feat['title'] }}</h4>
            <p class="text-xs md:text-sm text-stone-600 leading-relaxed">{{ $feat['desc'] }}</p>
          </div>
        </div>
        @endforeach
      </div>
    </section>
    @endif

    <!-- Customer Testimonials -->
    @if(!empty($landingPage->reviews))
    <section class="space-y-6">
      <div class="text-center space-y-2">
        <h2 class="text-xl md:text-2xl font-black font-outfit text-stone-950">
          সম্মানিত গ্রাহকদের মতামত
        </h2>
        <p class="text-xs md:text-sm text-stone-500">আমাদের পণ্য ব্যবহার করে যেসকল ক্রেতারা সন্তুষ্ট</p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach($landingPage->reviews as $rev)
        <div class="bg-white rounded-2xl border border-stone-200 p-6 space-y-4 shadow-2xs">
          <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
              <div class="w-10 h-10 rounded-full overflow-hidden bg-stone-100 flex items-center justify-center font-bold text-stone-800 text-xs">
                @if(!empty($rev['avatar']))
                <img src="{{ asset($rev['avatar']) }}" class="w-full h-full object-cover" loading="lazy" alt="avatar">
                @else
                {{ substr($rev['name'] ?? 'U', 0, 1) }}
                @endif
              </div>
              <div>
                <h4 class="font-bold text-stone-950 text-xs md:text-sm">{{ $rev['name'] }}</h4>
                <span class="text-[10px] text-emerald-700 font-bold bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-100">যাচাইকৃত ক্রেতা</span>
              </div>
            </div>
            <div class="flex text-amber-400 text-xs">
              ★★★★★
            </div>
          </div>
          <p class="text-xs md:text-sm text-stone-700 italic leading-relaxed">
            "{{ $rev['comment'] }}"
          </p>
        </div>
        @endforeach
      </div>
    </section>
    @endif

    <!-- Accordion FAQs -->
    @if(!empty($landingPage->faqs))
    <section class="space-y-6">
      <h3 class="text-xl md:text-2xl font-black font-outfit text-stone-950 text-center">
        সাধারণ কিছু প্রশ্ন ও উত্তর (FAQ)
      </h3>

      <div class="max-w-2xl mx-auto space-y-4">
        @foreach($landingPage->faqs as $fidx => $faq)
        <div class="bg-white border border-stone-200 rounded-2xl overflow-hidden shadow-2xs">
          <button onclick="toggleAccordion('faq-ans-{{ $fidx }}', 'faq-icon-{{ $fidx }}')" class="w-full px-6 py-4 flex justify-between items-center text-left hover:bg-stone-50 transition-colors">
            <span class="font-bold text-stone-950 text-sm md:text-base">{{ $faq['q'] }}</span>
            <svg id="faq-icon-{{ $fidx }}" class="w-5 h-5 text-stone-500 transition-transform duration-300" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
          </button>
          <div id="faq-ans-{{ $fidx }}" class="max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
            <div class="p-6 border-t border-stone-100 text-stone-600 text-xs md:text-sm leading-relaxed bg-stone-50/50">
              {{ $faq['a'] }}
            </div>
          </div>
        </div>
        @endforeach
      </div>
    </section>
    @endif

    <!-- DIRECT CHECKOUT ORDER FORM SECTION (High Conversion Form) -->
    <section id="order-form-section" class="bg-white rounded-3xl border-2 border-rose-600 shadow-xl overflow-hidden">
      <!-- Form Header -->
      <div class="bg-rose-600 text-white text-center py-6 px-6 space-y-1.5">
        <h2 class="text-xl md:text-2xl font-black font-outfit">অর্ডার করতে নিচের ফর্মে সঠিক তথ্য দিন</h2>
        <p class="text-xs md:text-sm text-rose-100 font-medium">পণ্য হাতে পেয়ে টাকা পরিশোধ করুন। কোনো অগ্রিম টাকা দেওয়া লাগবে না।</p>
      </div>

      <!-- Form Body -->
      <form id="landing-order-form" class="p-5 md:p-10 grid grid-cols-1 md:grid-cols-2 gap-8">
        
        <!-- Left Form Inputs -->
        <div class="space-y-5">
          <h3 class="text-base font-bold text-stone-950 border-b border-stone-200 pb-2">ডেলিভারির ঠিকানা</h3>
          
          <!-- Alert wrapper -->
          <div id="form-error-alert" class="bg-rose-50 border-2 border-rose-600 p-4 rounded-2xl hidden text-xs md:text-sm text-rose-950 font-bold flex items-center gap-3 shadow-md">
            <div class="w-8 h-8 rounded-full bg-rose-600 text-white flex items-center justify-center font-black shrink-0 text-base">⚠️</div>
            <div id="form-error-alert-text" class="flex-1"></div>
          </div>

          <!-- Customer Name -->
          <div class="space-y-1.5">
            <label for="name" class="text-xs md:text-sm font-bold text-stone-800">আপনার নাম <span class="text-red-500">*</span></label>
            <input type="text" name="name" id="name" required class="w-full rounded-xl border border-stone-300 px-4 py-3 text-sm focus:border-rose-600 focus:ring-2 focus:ring-rose-600/30 focus:outline-none" placeholder="আপনার সম্পূর্ণ নাম লিখুন">
          </div>

          <!-- Customer Phone -->
          <div class="space-y-1.5">
            <label for="phone" class="text-xs md:text-sm font-bold text-stone-800">মোবাইল নম্বর <span class="text-red-500">*</span></label>
            <input type="tel" name="phone" id="phone" required class="w-full rounded-xl border border-stone-300 px-4 py-3 text-sm focus:border-rose-600 focus:ring-2 focus:ring-rose-600/30 focus:outline-none" placeholder="১১ ডিজিটের সচল মোবাইল নম্বর">
          </div>

          <!-- Full Delivery Address -->
          <div class="space-y-1.5">
            <label for="address" class="text-xs md:text-sm font-bold text-stone-800">সম্পূর্ণ ঠিকানা <span class="text-red-500">*</span></label>
            <textarea name="address" id="address" rows="3" required class="w-full rounded-xl border border-stone-300 px-4 py-3 text-sm focus:border-rose-600 focus:ring-2 focus:ring-rose-600/30 focus:outline-none" placeholder="গ্রাম/থানা/জেলা সহ সম্পূর্ণ ঠিকানা লিখুন"></textarea>
          </div>

          <!-- Special notes -->
          <div class="space-y-1.5">
            <label for="notes" class="text-xs md:text-sm font-semibold text-stone-600">বিশেষ নির্দেশনা (ঐচ্ছিক)</label>
            <input type="text" name="notes" id="notes" class="w-full rounded-xl border border-stone-300 px-4 py-3 text-sm focus:border-rose-600 focus:ring-2 focus:ring-rose-600/30 focus:outline-none" placeholder="যেমন: বিকালে ডেলিভারি দিলে ভালো হয়">
          </div>
        </div>

        <!-- Right Form Calculator & Pricing Summary -->
        <div class="flex flex-col justify-between bg-stone-50 border border-stone-200 rounded-2xl p-5 md:p-6 space-y-6">
          <h3 class="text-base font-bold text-stone-950 border-b border-stone-200 pb-2">অর্ডারের সারসংক্ষেপ</h3>

          <!-- Product detail row -->
          <div class="flex items-center gap-4 bg-white border border-stone-200 p-3.5 rounded-xl">
            <div class="w-14 h-14 rounded-lg overflow-hidden bg-stone-100 border border-stone-200">
              <img src="{{ $firstImage ? asset($firstImage) : $product->primary_image_url }}" class="w-full h-full object-cover" loading="lazy">
            </div>
            <div class="flex-1 space-y-0.5">
              <h4 class="font-bold text-stone-900 text-xs md:text-sm line-clamp-1">{{ $product->name }}</h4>
              <span class="text-xs text-rose-600 font-bold">Tk {{ number_format($displayPrice, 0) }}</span>
            </div>
          </div>

          <!-- Quantity counter -->
          <div class="flex items-center justify-between border-t border-b border-stone-200 py-3">
            <span class="text-xs md:text-sm font-bold text-stone-800">পরিমাণ (Quantity)</span>
            <div class="flex items-center border border-stone-300 rounded-xl bg-white overflow-hidden shadow-2xs">
              <button type="button" onclick="decrementQty()" class="px-3.5 py-2 text-lg font-bold text-stone-600 hover:bg-stone-100 transition-colors">-</button>
              <input type="number" name="quantity" id="quantity" value="1" min="1" max="10" readonly class="w-12 text-center font-black font-outfit text-sm focus:outline-none">
              <button type="button" onclick="incrementQty()" class="px-3.5 py-2 text-lg font-bold text-stone-600 hover:bg-stone-100 transition-colors">+</button>
            </div>
          </div>

          <!-- Shipping Area selection -->
          <div class="space-y-2">
            <span class="text-xs md:text-sm font-bold text-stone-800 block">ডেলিভারি এলাকা নির্বাচন করুন <span class="text-red-500">*</span></span>
            <div class="grid grid-cols-2 gap-3">
              <!-- Inside Dhaka -->
              <label class="relative flex flex-col items-center justify-center p-3 rounded-xl border-2 border-stone-300 bg-white cursor-pointer hover:border-rose-500 transition-all select-none">
                <input type="radio" name="shipping_area" value="inside" checked class="sr-only" onchange="calculateTotalSummary()">
                <span class="text-xs md:text-sm font-bold text-stone-900">ঢাকার ভেতরে</span>
                <span class="text-[10px] text-stone-500 font-bold mt-0.5">ডেলিভারি চার্জ Tk {{ number_format($shippingInside, 0) }}</span>
              </label>
              <!-- Outside Dhaka -->
              <label class="relative flex flex-col items-center justify-center p-3 rounded-xl border-2 border-stone-300 bg-white cursor-pointer hover:border-rose-500 transition-all select-none">
                <input type="radio" name="shipping_area" value="outside" class="sr-only" onchange="calculateTotalSummary()">
                <span class="text-xs md:text-sm font-bold text-stone-900">ঢাকার বাইরে</span>
                <span class="text-[10px] text-stone-500 font-bold mt-0.5">ডেলিভারি চার্জ Tk {{ number_format($shippingOutside, 0) }}</span>
              </label>
            </div>
          </div>

          <!-- Price computation breakdown -->
          <div class="space-y-2 border-t border-stone-200 pt-4 text-xs md:text-sm">
            <div class="flex justify-between text-stone-600 font-medium">
              <span>পণ্যের মূল্য</span>
              <span class="font-bold font-outfit text-stone-900" id="summary-subtotal">Tk 0.00</span>
            </div>
            <div class="flex justify-between text-stone-600 font-medium">
              <span>ডেলিভারি চার্জ</span>
              <span class="font-bold font-outfit text-stone-900" id="summary-shipping">Tk 0.00</span>
            </div>
            <div class="flex justify-between text-stone-950 border-t border-stone-200 pt-3 text-base md:text-lg font-black">
              <span>সর্বমোট মূল্য</span>
              <span class="text-rose-600 font-outfit" id="summary-total">Tk 0.00</span>
            </div>
          </div>

          <!-- Payment Mode -->
          <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-3 flex items-center gap-2 text-[11px] md:text-xs text-emerald-800 font-bold">
            <svg class="w-4 h-4 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.635 2.349-1.6 2.972a.75.75 0 0 0-.287.419C18.6 16.7 17.65 17.65 16 18c-.294.07-.514.283-.588.582l-.177.712a10.08 10.08 0 0 1-6.47 0l-.178-.712c-.074-.3-.294-.513-.588-.582-1.649-.35-2.6-1.3-2.513-2.6a.75.75 0 0 0-.287-.419C4.635 14.349 4 13.268 4 12c0-1.268.635-2.349 1.6-2.972a.75.75 0 0 0 .287-.419C5.783 7.3 6.74 6.36 8.35 6a.75.75 0 0 0 .588-.582l.178-.712a10.085 10.085 0 0 1 6.47 0l.178.712c.074.3.294.513.588.582 1.609.351 2.6 1.3 2.513 2.6a.75.75 0 0 0 .287.419c.965.623 1.6 1.704 1.6 2.972z"/></svg>
            <span>ক্যাশ অন ডেলিভারি! পণ্য হাতে পেয়ে দেখে টাকা দিন।</span>
          </div>

          <!-- Confirm Order Button -->
          <button type="submit" id="btn-submit-order" class="w-full bg-rose-600 hover:bg-rose-700 text-white font-extrabold py-3.5 px-6 rounded-2xl shadow-md transition-all text-base md:text-lg text-center cursor-pointer">
            অর্ডার করুন
          </button>
        </div>
      </form>
    </section>
  </main>

 <!-- Footer -->
 <footer class="bg-slate-900 text-slate-400 py-12 border-t border-slate-800 text-center text-xs md:text-sm mt-12">
 <div class="max-w-6xl mx-auto px-4 space-y-4">
 <span class="text-base font-black font-outfit text-white">SHOHOJ<span class="text-primary">KENA</span></span>
 <p class="max-w-md mx-auto">Reliable e-commerce shop for authentic beauty and skincare products. Fast home delivery nationwide.</p>
 <div class="flex justify-center gap-6 py-2">
 <a href="/about" class="hover:text-white transition-colors">About Us</a>
 <a href="/contact" class="hover:text-white transition-colors">Contact Us</a>
 <a href="/privacy" class="hover:text-white transition-colors">Privacy Policy</a>
 <a href="/terms" class="hover:text-white transition-colors">Terms of Service</a>
 </div>
 <p class="border-t border-slate-800/60 pt-4">&copy; {{ date('Y') }} ShohojKena. All rights reserved.</p>
 </div>
 </footer>

  <!-- Duplicate Order Warning Modal Container -->
  <div id="duplicate-order-modal" class="fixed inset-0 z-50 flex items-center justify-center bg-stone-950/80 backdrop-blur-sm p-4 hidden">
    <div class="bg-white rounded-3xl border-2 border-rose-600 shadow-2xl max-w-md w-full p-6 text-center space-y-5">
      <div class="w-16 h-16 bg-rose-100 text-rose-600 rounded-full flex items-center justify-center mx-auto text-3xl font-black shadow-sm">
        ⚠️
      </div>
      <div class="space-y-2">
        <span class="bg-rose-50 text-rose-700 font-extrabold text-xs px-3 py-1 rounded-full border border-rose-200 inline-block">
          অর্ডার গ্রহণ করা সম্ভব হয়নি
        </span>
        <h3 class="text-xl md:text-2xl font-black font-outfit text-stone-950">একই দিনে একাধিক অর্ডার গ্রহণযোগ্য নয়</h3>
        <p id="duplicate-modal-msg" class="text-xs md:text-sm text-stone-700 font-bold leading-relaxed bg-rose-50/70 p-3.5 rounded-xl border border-rose-200">
          আজকে এই মোবাইল নম্বর বা ডিভাইস থেকে ইতিমধ্যে একটি অর্ডার করা হয়েছে।
        </p>
      </div>
      <div class="pt-2">
        <button type="button" onclick="document.getElementById('duplicate-order-modal').classList.add('hidden')" class="w-full bg-stone-900 hover:bg-stone-800 text-white font-extrabold py-3 px-5 rounded-xl shadow-md text-sm transition-all cursor-pointer">
          ঠিক আছে, বুঝতে পেরেছি
        </button>
      </div>
    </div>
  </div>

  <!-- Order Success Modal Container -->
  <div id="order-success-modal" class="fixed inset-0 z-50 flex items-center justify-center bg-stone-950/80 backdrop-blur-md p-4 hidden" style="display: none;">
    <div class="bg-white rounded-3xl border-2 border-emerald-500 shadow-2xl max-w-md w-full p-6 text-center space-y-5">
      <!-- Success Icon with Pulse -->
      <div class="w-16 h-16 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mx-auto text-3xl font-black shadow-md relative">
        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-30"></span>
        ✓
      </div>
      
      <div class="space-y-2">
        <span class="bg-emerald-50 text-emerald-700 font-extrabold text-xs px-3.5 py-1 rounded-full border border-emerald-200 inline-block uppercase tracking-wider">
          🎉 অর্ডার সফলভাবে সম্পন্ন হয়েছে!
        </span>
        <h3 class="text-xl md:text-2xl font-black font-outfit text-stone-950">ধন্যবাদ, আপনার অর্ডারটি কনফার্ম হয়েছে</h3>
        <p class="text-xs md:text-sm text-stone-600 font-medium leading-relaxed">আমাদের প্রতিনিধি আপনার নাম্বারে কল করে ডেলিভারি কনফার্ম করবেন।</p>
      </div>

      <!-- Order summary box -->
      <div class="bg-stone-50 border border-stone-200 rounded-2xl p-4 text-left space-y-2.5 text-xs">
        <div class="flex justify-between border-b border-stone-200/80 pb-2">
          <span class="text-stone-500 font-semibold">অর্ডার নম্বর:</span>
          <span id="modal-order-no" class="font-extrabold text-rose-600 font-mono"></span>
        </div>
        <div class="flex justify-between border-b border-stone-200/80 pb-2">
          <span class="text-stone-500 font-semibold">কাস্টমারের নাম:</span>
          <span id="modal-cust-name" class="font-bold text-stone-950"></span>
        </div>
        <div class="flex justify-between border-b border-stone-200/80 pb-2">
          <span class="text-stone-500 font-semibold">মোবাইল নম্বর:</span>
          <span id="modal-cust-phone" class="font-bold text-stone-950"></span>
        </div>
        <div class="flex justify-between border-b border-stone-200/80 pb-2">
          <span class="text-stone-500 font-semibold">সর্বমোট মূল্য:</span>
          <span id="modal-order-total" class="font-extrabold text-emerald-700"></span>
        </div>
        <div class="flex justify-between">
          <span class="text-stone-500 font-semibold">পেমেন্ট মেথড:</span>
          <span class="font-bold text-emerald-700">ক্যাশ অন ডেলিভারি (COD)</span>
        </div>
      </div>

      <!-- Action Button -->
      <div class="pt-2">
        <button type="button" id="modal-redirect-btn" class="w-full bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 text-white font-extrabold py-3.5 px-5 rounded-xl shadow-lg text-sm transition-all cursor-pointer flex items-center justify-center gap-2">
          <span>অর্ডার রসিদ দেখুন →</span>
        </button>
      </div>
    </div>
  </div>

 <!-- Fake Recent Purchase Notification Popup Container -->
 <div id="recent-purchase-popup-container" class="fixed bottom-6 left-6 z-50 pointer-events-none max-w-sm"></div>

 <!-- JS Logic: Carousel, Accordion, Countdown, Math Calculator, AJAX submission -->
 <script>
 // 1. CAROUSEL SLIDER LOGIC
 let currentSlide = 0;
 const slides = {{ count($images ?? []) }};
 const carousel = document.getElementById('carousel-container');

 function updateCarousel() {
 if (carousel) {
 carousel.style.transform = `translateX(-${currentSlide * 100}%)`;
 }
 }

 function nextSlide() {
 currentSlide = (currentSlide + 1) % slides;
 updateCarousel();
 }

 function prevSlide() {
 currentSlide = (currentSlide - 1 + slides) % slides;
 updateCarousel();
 }

 // Auto play carousel if active
 if (slides > 1) {
 setInterval(nextSlide, 5000);
 }

 // 2. ACCORDION ACCORDION ACCORDION ACCORDION
 function toggleAccordion(id, iconId) {
 const content = document.getElementById(id);
 const icon = document.getElementById(iconId);
 
 if (content.style.maxHeight && content.style.maxHeight !== '0px') {
 content.style.maxHeight = '0px';
 icon.style.transform = 'rotate(0deg)';
 } else {
 content.style.maxHeight = content.scrollHeight + 'px';
 icon.style.transform = 'rotate(180deg)';
 }
 }

 // 3. COUNTDOWN COUNTDOWN COUNTDOWN
 @if($landingPage->show_countdown && $landingPage->countdown_datetime)
 const countTo = new Date('{{ $landingPage->countdown_datetime->toIso8601String() }}').getTime();
 
 function updateCountdown() {
 const now = new Date().getTime();
 const diff = countTo - now;

 if (diff <= 0) {
 document.getElementById('timer-hours').innerText = '00';
 document.getElementById('timer-minutes').innerText = '00';
 document.getElementById('timer-seconds').innerText = '00';
 return;
 }

 const hours = Math.floor((diff / (1000 * 60 * 60)));
 const mins = Math.floor((diff % (1000 * 60 * 60) / (1000 * 60)));
 const secs = Math.floor((diff % (1000 * 60)) / 1000);

 document.getElementById('timer-hours').innerText = String(hours).padStart(2, '0');
 document.getElementById('timer-minutes').innerText = String(mins).padStart(2, '0');
 document.getElementById('timer-seconds').innerText = String(secs).padStart(2, '0');
 }
 setInterval(updateCountdown, 1000);
 updateCountdown();
 @endif

 // 4. LIVE QUANTITY AND PRICING CALCULATOR
 const itemPrice = {{ $displayPrice }};
 const shipInside = {{ $shippingInside }};
 const shipOutside = {{ $shippingOutside }};
 const freeShipLimit = {{ $freeShippingAbove }};

 function incrementQty() {
 const qtyInput = document.getElementById('quantity');
 let val = parseInt(qtyInput.value);
 if (val < 10) {
 qtyInput.value = val + 1;
 calculateTotalSummary();
 }
 }

 function decrementQty() {
 const qtyInput = document.getElementById('quantity');
 let val = parseInt(qtyInput.value);
 if (val > 1) {
 qtyInput.value = val - 1;
 calculateTotalSummary();
 }
 }

 function calculateTotalSummary() {
 const qty = parseInt(document.getElementById('quantity').value);
 const area = document.querySelector('input[name="shipping_area"]:checked').value;
 
 // Highlight active radio design wrapper
 document.querySelectorAll('input[name="shipping_area"]').forEach(input => {
 const label = input.parentElement;
 if (input.checked) {
 label.classList.add('border-primary', 'bg-primary/5');
 label.classList.remove('border-slate-200', 'bg-white');
 } else {
 label.classList.remove('border-primary', 'bg-primary/5');
 label.classList.add('border-slate-200', 'bg-white');
 }
 });

 // Subtotal
 const subtotal = itemPrice * qty;
 
 // Shipping
 let shipping = area === 'outside' ? shipOutside : shipInside;
 if (subtotal >= freeShipLimit) {
 shipping = 0; // Free delivery override!
 }

 // Total
 const total = subtotal + shipping;

 // Render
 document.getElementById('summary-subtotal').innerText = 'Tk ' + subtotal.toLocaleString();
 document.getElementById('summary-shipping').innerText = shipping === 0 ? 'Free Delivery' : 'Tk ' + shipping.toLocaleString();
 document.getElementById('summary-total').innerText = 'Tk ' + total.toLocaleString();
 }

 // Run summary computation on initial load
 calculateTotalSummary();

 // 5. LIVE RECENT PURCHASES ALERTS OVER AJAX (BOOST SOCIAL PROOF)
  let purchaseList = {!! json_encode($landingPage->recent_purchases ?? []) !!};
  let purchasePointer = 0;

  function fetchLiveOrders() {
    fetch('{{ route("landing.live_orders", $landingPage->slug) }}')
      .then(res => res.json())
      .then(data => {
        if (Array.isArray(data) && data.length > 0) {
          purchaseList = data;
          triggerPopupAlert();
        }
      })
      .catch(() => {});
  }

  function triggerPopupAlert() {
    if (!purchaseList || purchaseList.length === 0) return;
    
    const item = purchaseList[purchasePointer];
    const container = document.getElementById('recent-purchase-popup-container');
    if (!container) return;
    
    container.innerHTML = '';
    
    const toastHtml = `
      <div class="bg-white border-2 border-emerald-600 text-stone-950 p-4 rounded-2xl shadow-2xl flex items-center gap-3.5 pointer-events-auto purchase-popup-toast">
        <div class="flex-shrink-0 w-10 h-10 rounded-full bg-emerald-600 text-white flex items-center justify-center font-black text-base shadow-sm">✓</div>
        <div class="text-xs space-y-1">
          <div class="font-black text-stone-950 text-sm tracking-tight">${item.name} (${item.location})</div>
          <div class="text-emerald-700 font-extrabold text-xs">এইমাত্র পণ্যটি অর্ডার করেছেন!</div>
          <div class="inline-block bg-stone-100 text-stone-900 font-black text-[11px] px-2.5 py-0.5 rounded-md border border-stone-300 shadow-2xs">${item.time}</div>
        </div>
      </div>
    `;
    
    container.innerHTML = toastHtml;
    purchasePointer = (purchasePointer + 1) % purchaseList.length;
  }

  // Initial AJAX fetch & recurring 10-second polling
  setTimeout(fetchLiveOrders, 1500);
  setInterval(fetchLiveOrders, 10000);

 // 6. ORDER FORM AJAX SUBMISSION WITH EVENT TRACKING
 document.getElementById('landing-order-form').addEventListener('submit', function(e) {
 e.preventDefault();
 
 const btnSubmit = document.getElementById('btn-submit-order');
 const alertEl = document.getElementById('form-error-alert');
 
 alertEl.classList.add('hidden');
 btnSubmit.disabled = true;
 btnSubmit.innerText = 'অর্ডার প্রসেসিং হচ্ছে... অনুগ্রহ করে অপেক্ষা করুন';
 
 const formData = new FormData(this);
 const payload = {
 name: formData.get('name'),
 phone: formData.get('phone'),
 address: formData.get('address'),
 notes: formData.get('notes'),
 quantity: formData.get('quantity'),
 shipping_area: formData.get('shipping_area')
 };

  // Trigger FB Checkout event if pixel exists
  @if($activeFbPixelId)
  if (typeof fbq !== 'undefined') {
    fbq('track', 'InitiateCheckout');
  }
  @endif

 fetch('{{ route("landing.order", $landingPage->slug) }}', {
 method: 'POST',
 headers: {
 'Content-Type': 'application/json',
 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
 'Accept': 'application/json'
 },
 body: JSON.stringify(payload)
 })
 .then(async response => {
 const data = await response.json();
 if (response.ok && data.success) {
 
  // Trigger Pixel Purchase Tracking
  @if($activeFbPixelId)
  if (typeof fbq !== 'undefined') {
    fbq('track', 'Purchase', {
      value: (itemPrice * payload.quantity),
      currency: 'BDT'
    });
  }
  @endif
 @if($landingPage->tiktok_pixel_id)
 ttq.track('CompletePayment', {
 value: (itemPrice * payload.quantity),
 currency: 'BDT'
 });
 @endif
 
        // Play success chime Audio
        try {
          const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
          const osc = audioCtx.createOscillator();
          const gain = audioCtx.createGain();
          osc.type = 'sine';
          osc.frequency.setValueAtTime(587.33, audioCtx.currentTime);
          osc.frequency.setValueAtTime(880, audioCtx.currentTime + 0.15);
          gain.gain.setValueAtTime(0.3, audioCtx.currentTime);
          gain.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + 0.6);
          osc.connect(gain);
          gain.connect(audioCtx.destination);
          osc.start();
          osc.stop(audioCtx.currentTime + 0.6);
        } catch(e) {}

        // Populate and display Order Success Modal
        const nameEl = document.getElementById("modal-cust-name");
        const phoneEl = document.getElementById("modal-cust-phone");
        const orderNoEl = document.getElementById("modal-order-no");
        const totalEl = document.getElementById("modal-order-total");
        const modalEl = document.getElementById("order-success-modal");

        if (nameEl) nameEl.innerText = payload.name;
        if (phoneEl) phoneEl.innerText = payload.phone;
        if (orderNoEl) orderNoEl.innerText = data.order_no || 'N/A';
        if (totalEl) totalEl.innerText = data.total || 'N/A';

        if (modalEl) {
          modalEl.classList.remove("hidden");
          modalEl.style.display = "flex";
        }

        // Trigger Toast Notification
        if (typeof window.flash === 'function') {
          window.flash(data.message || 'আপনার অর্ডারটি সফলভাবে সম্পন্ন হয়েছে!', 'success');
        }

        const redirectBtn = document.getElementById("modal-redirect-btn");
        if (redirectBtn) {
          redirectBtn.onclick = function() {
            window.location.href = data.redirect;
          };
        }

        // Smooth redirect to invoice after 3.2 seconds
        setTimeout(function() {
          if (data.redirect) {
            window.location.href = data.redirect;
          }
        }, 3200);
      } else {
        const errMsg = data.message || (data.errors ? Object.values(data.errors).flat().join(' ') : "অর্ডার করতে সমস্যা হয়েছে, আবার চেষ্টা করুন।");
        throw new Error(errMsg);
      }
    })
    .catch(error => {
      // Trigger Toast notification
      if (typeof window.flash === 'function') {
        window.flash(error.message, 'error');
      }
      
      const alertTextEl = document.getElementById('form-error-alert-text');
      if (alertTextEl) {
        alertTextEl.innerText = error.message;
      } else {
        alertEl.innerText = error.message;
      }
      alertEl.classList.remove('hidden');
      
      // If error relates to duplicate order or daily limit, popup Duplicate Order Warning Modal
      if (error.message.includes('ইতিমধ্যে') || error.message.includes('ডিভাইস') || error.message.includes('নম্বর') || error.message.includes('ইন্টারনেট')) {
        const dupMsgEl = document.getElementById('duplicate-modal-msg');
        if (dupMsgEl) dupMsgEl.innerText = error.message;
        const dupModal = document.getElementById('duplicate-order-modal');
        if (dupModal) dupModal.classList.remove('hidden');
      }

      btnSubmit.disabled = false;
      btnSubmit.innerText = 'অর্ডার করুন';
      
      // Scroll to order form
      document.getElementById('order-form-section').scrollIntoView({ behavior: 'smooth' });
    });
 });
 </script>
 <script>
 window.addEventListener('load', function() {
 setTimeout(function() {
 let deviceToken = localStorage.getItem('device_token');
 if (!deviceToken) {
 const array = new Uint32Array(4);
 window.crypto.getRandomValues(array);
 deviceToken = Array.from(array, dec => ('0' + dec.toString(16)).substr(-8)).join('');
 localStorage.setItem('device_token', deviceToken);
 }
 const d = new Date();
 d.setTime(d.getTime() + (365*24*60*60*1000));
 document.cookie = "device_token=" + deviceToken + ";expires=" + d.toUTCString() + ";path=/;SameSite=Lax";
 }, 50);
 });
 </script>
</body>
</html>
