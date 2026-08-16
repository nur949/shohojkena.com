<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
 <meta charset="utf-8">
 <meta name="viewport" content="width=device-width, initial-scale=1">
 <meta name="csrf-token" content="{{ csrf_token() }}">
 <meta name="base-url" content="{{ url('/') }}">

 <!-- Meta Robots Policy -->
 @if(request()->routeIs(['search', 'cart.index', 'checkout.index', 'wishlist.index']) || request()->is('account*') || request()->is('admin*'))
 <meta name="robots" content="noindex, nofollow">
 @else
 <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
 @endif

 <script>
 window.isAuthenticated = @json(auth()->check());
 window.jsErrors = [];
 window.onerror = function(message, source, lineno, colno, error) {
 window.jsErrors.push({message: message, lineno: lineno, source: source});
 console.error("Captured early JS Error:", message, "at", source, ":", lineno);
 return false;
 };
 window.showProductTooltip = function(el) {
    if (!el || !el.dataset) return;
    const d = el.dataset;
    window.dispatchEvent(new CustomEvent('show-product-tooltip', { detail: {
      id: d.pId,
      name: d.pName,
      slug: d.pSlug,
      display_price: d.pPrice,
      raw_price: d.pRawPrice,
      discount_price: d.pDiscPrice,
      discount_percentage: d.pDiscPct,
      primary_image_url: d.pImg,
      brand_name: d.pBrand,
      short_description: d.pDesc,
      stock_quantity: parseInt(d.pStock || 0),
      average_rating: d.pRating,
      reviews_count: d.pReviews
    }}));
  };
  window.buyComboNow = window.buyComboNow || function(productIds, btnElement = null) {
    if (!Array.isArray(productIds) || productIds.length === 0) return;
    if (btnElement) { btnElement.disabled = true; }
    const baseUrl = document.querySelector('meta[name="base-url"]')?.content || '';
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
    fetch(baseUrl + '/buy-combo', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
      body: JSON.stringify({ product_ids: productIds })
    })
    .then(res => res.json())
    .then(data => {
      if (data.redirect) {
        window.location.href = data.redirect;
      } else {
        window.location.href = baseUrl + '/checkout';
      }
    })
    .catch(() => {
      window.location.href = baseUrl + '/checkout';
    });
  };
 </script>

 @php
 $reqPath = request()->getPathInfo();
 $cleanPath = ($reqPath === '/' || $reqPath === '') ? '' : '/' . trim($reqPath, '/');
 $canonicalUrl = rtrim(config('app.url'), '/') . $cleanPath;
 @endphp
 <title>@yield('title', getSetting('site_name', 'ShohojKena'))</title>
 <meta name="description" content="@yield('meta_description', getSetting('site_tagline', 'Premium cosmetics & beauty products online'))">
 <link rel="canonical" href="@yield('canonical', $canonicalUrl)">
 <link rel="search" type="application/opensearchdescription+xml" title="{{ getSetting('site_name', 'ShohojKena') }}" href="{{ url('/opensearch.xml') }}">


 <!-- JSON-LD Structured Data for Organization and Website -->
 @php
 $orgSchema = [
     '@context' => 'https://schema.org',
     '@type' => 'Organization',
     '@id' => url('/') . '/#organization',
     'name' => getSetting('site_name', 'ShohojKena'),
     'url' => url('/'),
 ];
 if ($logo = getSetting('site_logo')) {
     $orgSchema['logo'] = asset('storage/' . $logo);
 }
 if ($phone = getSetting('site_phone')) {
     $orgSchema['contactPoint'] = [
         '@type' => 'ContactPoint',
         'telephone' => $phone,
         'contactType' => 'customer service',
         'areaServed' => 'BD',
         'availableLanguage' => ['bn', 'en'],
     ];
 }
 $socials = array_values(array_filter([
     getSetting('facebook_url'),
     getSetting('instagram_url'),
     getSetting('youtube_url'),
     getSetting('twitter_url')
 ]));
 if (!empty($socials)) {
     $orgSchema['sameAs'] = $socials;
 }
 @endphp
 <script type="application/ld+json">
 {!! json_encode($orgSchema, JSON_UNESCAPED_SLASHES) !!}
 </script>

 @if(request()->routeIs('home'))
 @php
 $storeSchema = [
     '@context' => 'https://schema.org',
     '@type' => 'OnlineStore',
     '@id' => url('/') . '/#store',
     'name' => getSetting('site_name', 'ShohojKena'),
     'url' => url('/'),
     'description' => getSetting('site_tagline', 'Buy 100% original cosmetics, skincare, haircare & beauty products online in Bangladesh with Cash on Delivery.'),
     'currenciesAccepted' => 'BDT',
     'paymentAccepted' => 'Cash on Delivery, bKash, Nagad, Online Payment',
     'priceRange' => '৳100 - ৳5000',
     'address' => [
         '@type' => 'PostalAddress',
         'addressCountry' => 'BD',
         'addressLocality' => 'Dhaka',
     ],
     'potentialAction' => [
         '@type' => 'SearchAction',
         'target' => [
             '@type' => 'EntryPoint',
             'urlTemplate' => route('search') . '?q={search_term_string}',
         ],
         'query-input' => 'required name=search_term_string',
     ]
 ];
 if ($logo = getSetting('site_logo')) {
     $storeSchema['image'] = asset('storage/' . $logo);
     $storeSchema['logo'] = asset('storage/' . $logo);
 }
 if ($phone = getSetting('site_phone')) {
     $storeSchema['telephone'] = $phone;
 }
 if (!empty($socials)) {
     $storeSchema['sameAs'] = $socials;
 }

 $websiteSchema = [
     '@context' => 'https://schema.org',
     '@type' => 'WebSite',
     '@id' => url('/') . '/#website',
     'url' => url('/'),
     'name' => getSetting('site_name', 'ShohojKena'),
     'description' => getSetting('site_tagline', 'Premium cosmetics & beauty products online'),
     'publisher' => [
         '@id' => url('/') . '/#organization'
     ],
     'potentialAction' => [
         '@type' => 'SearchAction',
         'target' => [
             '@type' => 'EntryPoint',
             'urlTemplate' => route('search') . '?q={search_term_string}',
         ],
         'query-input' => 'required name=search_term_string',
     ]
 ];
 @endphp
 <script type="application/ld+json">
 {!! json_encode($storeSchema, JSON_UNESCAPED_SLASHES) !!}
 </script>
 <script type="application/ld+json">
 {!! json_encode($websiteSchema, JSON_UNESCAPED_SLASHES) !!}
 </script>
 @endif

 <!-- Open Graph / Facebook -->
 <meta property="og:site_name" content="{{ getSetting('site_name', 'ShohojKena') }}">
 <meta property="og:title" content="@yield('title', getSetting('site_name', 'ShohojKena'))">
 <meta property="og:description" content="@yield('meta_description', getSetting('site_tagline', 'Premium cosmetics & beauty products online'))">
 <meta property="og:url" content="{{ $canonicalUrl }}">
 <meta property="og:type" content="website">
 <meta property="og:locale" content="bn_BD">
 <meta name="theme-color" content="#ffffff">
 <meta property="og:image" content="@yield('meta_image', getSetting('site_logo') ? asset('storage/' . getSetting('site_logo')) : '')">

 <!-- Twitter -->
 <meta name="twitter:card" content="summary_large_image">
 <meta name="twitter:title" content="@yield('title', getSetting('site_name', 'ShohojKena'))">
 <meta name="twitter:description" content="@yield('meta_description', getSetting('site_tagline', 'Premium cosmetics & beauty products online'))">
 <meta name="twitter:image" content="@yield('meta_image', getSetting('site_logo') ? asset('storage/' . getSetting('site_logo')) : '')">

  <!-- Favicons for Google Search, Desktop & Mobile PWA -->
  @php
    $siteFavicon = getSetting('site_favicon') ? asset('storage/' . getSetting('site_favicon')) : url('/favicon.ico');
  @endphp
  <link rel="shortcut icon" href="{{ $siteFavicon }}">
  <link rel="icon" href="{{ $siteFavicon }}" sizes="any">
  @if(getSetting('site_favicon'))
  <link rel="apple-touch-icon" href="{{ $siteFavicon }}">
  @else
  <link rel="icon" type="image/png" sizes="48x48" href="{{ url('/favicon.png') }}">
  <link rel="icon" type="image/png" sizes="96x96" href="{{ url('/favicon-96x96.png') }}">
  <link rel="icon" type="image/png" sizes="192x192" href="{{ url('/icon-192.png') }}">
  <link rel="apple-touch-icon" sizes="180x180" href="{{ url('/apple-touch-icon.png') }}">
  @endif
  <link rel="manifest" href="{{ url('/manifest.json') }}">

    <!-- Preconnect & DNS Prefetch External domains -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="dns-prefetch" href="https://connect.facebook.net">
    <link rel="dns-prefetch" href="https://www.googletagmanager.com">
    <link rel="dns-prefetch" href="https://images.unsplash.com">

    <!-- Fonts -->
    <link rel="preload" href="{{ asset('fonts/kalaa/kalaa-regular.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@500;600;700;800&display=swap">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">
    </noscript>

    <!-- Scripts & Tailwind CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        @font-face {
            font-family: 'Kalaa';
            src: url('{{ asset('fonts/kalaa/kalaa-regular.woff2') }}') format('woff2');
            font-weight: 400 700;
            font-style: normal;
            font-display: swap;
        }
        body { font-family: 'Inter', 'Kalaa', system-ui, -apple-system, sans-serif; color: #0f172a; background-color: #fafaf9; }
        .font-display { font-family: 'Outfit', 'Kalaa', sans-serif; }
        .text-gradient { background: linear-gradient(135deg, #e11d48 0%, #be185d 50%, #9f1239 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .text-gradient-gold { background: linear-gradient(135deg, #d97706 0%, #f59e0b 50%, #b45309 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
    </style>

    <!-- Meta Pixel Code (Async Non-Blocking) -->
    @if(getSetting('facebook_pixel_id'))
    <script>
        !function(f,b,e,v,n,t,s)
        {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
        n.callMethod.apply(n,arguments):n.queue.push(arguments)};
        if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
        n.queue=[];t=b.createElement(e);t.async=!0;
        t.src=v;s=b.getElementsByTagName(e)[0];
        s.parentNode.insertBefore(t,s)}(window, document,'script',
        'https://connect.facebook.net/en_US/fbevents.js');
        fbq('init', '{{ getSetting('facebook_pixel_id') }}');
        fbq('track', 'PageView');
    </script>
    <noscript>
        <img height="1" width="1" style="display:none"
             src="https://www.facebook.com/tr?id={{ getSetting('facebook_pixel_id') }}&ev=PageView&noscript=1"/>
    </noscript>
    @endif
    <!-- End Meta Pixel Code -->

    <!-- Google Analytics Tracking Script -->
    @if(getSetting('google_analytics_id'))
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ getSetting('google_analytics_id') }}"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', '{{ getSetting('google_analytics_id') }}');
    </script>
    @endif

    <!-- Google Site Verification -->
    @if(getSetting('google_site_verification'))
    <meta name="google-site-verification" content="{{ getSetting('google_site_verification') }}">
    @endif

    <!-- Custom Head Script / Meta Tags -->
    @if(getSetting('custom_head_tags'))
    {!! getSetting('custom_head_tags') !!}
    @endif
    @stack('head')
</head>
<body class="min-h-screen flex flex-col bg-stone-50 pb-16 lg:pb-0">
 <!-- Top bar -->
 <div class="bg-stone-900 text-stone-300 text-xs">
 <div class="container-app flex items-center justify-between py-2">
 <p class="hidden sm:block">
 <svg class="inline-block w-3.5 h-3.5 mr-1 align-text-bottom" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M14 18H6a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h11a2 2 0 0 1 2 2v10"/><path d="M19 10h3a2 2 0 0 1 2 2v5h-5V10Z"/><circle cx="7.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
 Free shipping on orders above Tk {{ getSetting('free_shipping_above', 3000) }}
 </p>
 <div class="flex items-center gap-4 ml-auto">
 <a href="tel:{{ getSetting('site_phone') }}" class="hover:text-rose-400 flex items-center gap-1">
 <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.1-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
 {{ getSetting('site_phone') }}
 </a>
 <span class="hidden sm:inline">|</span>
 <a href="mailto:{{ getSetting('site_email') }}" class="hidden sm:flex hover:text-rose-400 items-center gap-1">
 <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
 {{ getSetting('site_email') }}
 </a>
 </div>
 </div>
 </div>

 @include('components.header')

 <main class="flex-1">
 @yield('content')
 </main>

 @include('components.footer')
 @include('components.cart-drawer')



  <!-- Toast Container & Alpine Notification Component -->
  <x-toast-notification />
  <div id="toast-container"></div>

  <script>
  if (typeof window.flash !== 'function') {
    window.flash = function(message, type = 'success') {
      if (!message) return;
      if (window._toastComponent && typeof window._toastComponent.addToast === 'function') {
        window._toastComponent.addToast(message, type);
      } else {
        window._pendingToasts = window._pendingToasts || [];
        window._pendingToasts.push({ message, type });
      }
      const evt = new CustomEvent('toast', { detail: { message, type }, bubbles: true, composed: true });
      window.dispatchEvent(evt);
    };
    window.showToast = window.flash;
  }
  @if(session('success')) window.flash(@json(session('success')), 'success'); @endif
  @if(session('error')) window.flash(@json(session('error')), 'error'); @endif
  @if(session('warning')) window.flash(@json(session('warning')), 'warning'); @endif
  @if(session('info')) window.flash(@json(session('info')), 'info'); @endif

  // Flash any captured load-time errors
  if (window.jsErrors && window.jsErrors.length > 0) {
    window.jsErrors.forEach(function(err) {
      window.flash("Early JS Error: " + err.message + " (Line " + err.lineno + ")", "error");
    });
  }



  // Ultra-Fast SPA-like AJAX Router with Loading Animations & Memory Cache
  (function() {
    let loadingBar = document.getElementById('spa-loading-bar');
    if (!loadingBar) {
      loadingBar = document.createElement('div');
      loadingBar.id = 'spa-loading-bar';
      loadingBar.className = 'fixed top-0 left-0 h-[3.5px] top-loading-bar-animated z-[9999] transition-all duration-200 ease-out';
      loadingBar.style.width = '0%';
      loadingBar.style.opacity = '0';
      document.body.appendChild(loadingBar);
    }

    let loadingBadge = document.getElementById('spa-loading-badge');
    if (!loadingBadge) {
      loadingBadge = document.createElement('div');
      loadingBadge.id = 'spa-loading-badge';
      loadingBadge.className = 'fixed top-3 left-1/2 -translate-x-1/2 z-[9999] bg-stone-900/95 text-white text-xs font-semibold px-4 py-2 rounded-full shadow-2xl flex items-center gap-2.5 backdrop-blur-md opacity-0 pointer-events-none transition-all duration-200 scale-90 border border-stone-700/50';
      loadingBadge.innerHTML = `
        <svg class="animate-spin h-3.5 w-3.5 text-rose-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
          <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
        <span class="tracking-wide text-[11px] font-bold">Loading...</span>
      `;
      document.body.appendChild(loadingBadge);
    }

    const pageCache = new Map();
    const CACHE_TTL = 180000; // 3 minutes in memory

    window.clearPageCache = function() {
      pageCache.clear();
    };

    function isDynamicOrExcluded(path) {
      if (!path) return true;
      return path.startsWith('/admin') ||
             path.startsWith('/cart') ||
             path.startsWith('/checkout') ||
             path.startsWith('/buy-now') ||
             path.startsWith('/buy-combo') ||
             path.startsWith('/account') ||
             path.startsWith('/wishlist') ||
             path.startsWith('/login') ||
             path.startsWith('/register') ||
             path.startsWith('/password') ||
             path.startsWith('/storage') ||
             path.startsWith('/uploads') ||
             path.includes('/invoice') ||
             path === '/logout';
    }

    function getCleanUrl(rawUrl) {
      try {
        const u = new URL(rawUrl, window.location.origin);
        return u.origin + u.pathname + u.search;
      } catch (e) {
        return rawUrl;
      }
    }

    async function prefetchPage(url) {
      const targetUrl = getCleanUrl(url);
      const path = new URL(targetUrl).pathname;
      if (isDynamicOrExcluded(path)) return;
      if (pageCache.has(targetUrl)) return;

      try {
        const response = await fetch(targetUrl, {
          headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });
        if (response.ok) {
          const html = await response.text();
          pageCache.set(targetUrl, { html, timestamp: Date.now() });
        }
      } catch (e) {
        // Fail silently for prefetch
      }
    }

    function updateNavActiveState(newPath) {
      const desktopLinks = document.querySelectorAll('aside.hidden.lg\\:block nav a');
      const mobileLinks = document.querySelectorAll('.lg\\:hidden.mb-6 a');

      desktopLinks.forEach(link => {
        const linkPath = new URL(link.href).pathname;
        if (linkPath === newPath) {
          link.className = 'flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition-colors bg-rose-50 text-rose-600';
        } else {
          link.className = 'flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition-colors text-stone-600 hover:bg-stone-50';
        }
      });

      mobileLinks.forEach(link => {
        if (link.closest('form')) return;
        const linkPath = new URL(link.href).pathname;
        if (linkPath === newPath) {
          link.className = 'inline-flex items-center gap-2 px-4 py-2.5 rounded-full text-xs font-semibold border transition-all bg-rose-500 text-white border-rose-500 shadow-sm shadow-rose-200';
        } else {
          link.className = 'inline-flex items-center gap-2 px-4 py-2.5 rounded-full text-xs font-semibold border transition-all bg-white text-stone-600 border-stone-200 hover:bg-stone-50';
        }
      });
    }

    let badgeTimeout = null;

    async function loadPage(url, pushState = true) {
      const currentMain = document.querySelector('main');
      if (!currentMain) {
        window.location.href = url;
        return;
      }

      const targetUrl = getCleanUrl(url);
      const targetPath = new URL(targetUrl).pathname;
      if (isDynamicOrExcluded(targetPath)) {
        window.location.href = url;
        return;
      }

      let html = null;

      // Visual Loading Feedback: Immediate Top Bar & Dimming
      loadingBar.style.width = '15%';
      loadingBar.style.opacity = '1';
      currentMain.style.opacity = '0.55';
      currentMain.style.pointerEvents = 'none';
      currentMain.style.transition = 'opacity 0.15s ease';

      clearTimeout(badgeTimeout);
      badgeTimeout = setTimeout(() => {
        loadingBadge.style.opacity = '1';
        loadingBadge.style.transform = 'translate(-50%, 0) scale(1)';
      }, 70);

      // Check client memory cache
      if (pageCache.has(targetUrl)) {
        const cached = pageCache.get(targetUrl);
        if (Date.now() - cached.timestamp < CACHE_TTL) {
          html = cached.html;
        } else {
          pageCache.delete(targetUrl);
        }
      }

      // If not cached, fetch over AJAX
      if (!html) {
        loadingBar.style.width = '45%';
        setTimeout(() => { if (loadingBar.style.width !== '100%') loadingBar.style.width = '80%'; }, 150);

        try {
          const response = await fetch(targetUrl, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
          });
          if (!response.ok) throw new Error('Network error');
          html = await response.text();
          pageCache.set(targetUrl, { html, timestamp: Date.now() });
        } catch (err) {
          window.location.href = url;
          return;
        }
      }

      loadingBar.style.width = '100%';

      // Close drawers/menus
      window.dispatchEvent(new CustomEvent('close-cart'));
      const headerEl = document.querySelector('header');
      if (headerEl && window.Alpine && typeof window.Alpine.$data === 'function') {
        try {
          const headerData = window.Alpine.$data(headerEl);
          if (headerData) headerData.mobileMenuOpen = false;
          headerEl.querySelectorAll('form').forEach(form => {
            const formData = window.Alpine.$data(form);
            if (formData) formData.show = false;
          });
        } catch (e) {}
      }

      const parser = new DOMParser();
      const doc = parser.parseFromString(html, 'text/html');
      const newMain = doc.querySelector('main');

      if (newMain) {
        document.title = doc.title;

        // Update CSRF tokens
        const oldMeta = document.querySelector('meta[name="csrf-token"]');
        const newMeta = doc.querySelector('meta[name="csrf-token"]');
        if (oldMeta && newMeta) {
          const tokenVal = newMeta.getAttribute('content');
          oldMeta.setAttribute('content', tokenVal);
          document.querySelectorAll('input[name="_token"]').forEach(input => {
            input.value = tokenVal;
          });
        }

        // Update header content if auth status or menu changed
        const newHeader = doc.querySelector('header');
        const currentHeader = document.querySelector('header');
        if (newHeader && currentHeader && newHeader.innerHTML !== currentHeader.innerHTML) {
          if (window.Alpine && typeof window.Alpine.destroyTree === 'function') {
            try { window.Alpine.destroyTree(currentHeader); } catch(e) {}
          }
          currentHeader.innerHTML = newHeader.innerHTML;
          Array.from(newHeader.attributes).forEach(attr => currentHeader.setAttribute(attr.name, attr.value));
          if (window.Alpine && typeof window.Alpine.initTree === 'function') {
            try { window.Alpine.initTree(currentHeader); } catch(e) {}
          }
        }

        // Clean up Alpine tree
        if (window.Alpine && typeof window.Alpine.destroyTree === 'function') {
          try { window.Alpine.destroyTree(currentMain); } catch(e) {}
        }

        // Swap main content & trigger smooth entrance animation
        currentMain.innerHTML = newMain.innerHTML;
        currentMain.className = newMain.className;
        currentMain.classList.remove('pjax-fade-in');
        requestAnimationFrame(() => {
          currentMain.classList.add('pjax-fade-in');
        });

        Array.from(newMain.attributes).forEach(attr => currentMain.setAttribute(attr.name, attr.value));
        Array.from(currentMain.attributes).forEach(attr => {
          if (!newMain.hasAttribute(attr.name) && attr.name !== 'style') {
            currentMain.removeAttribute(attr.name);
          }
        });

        // Re-execute scripts safely
        Array.from(currentMain.querySelectorAll('script')).forEach(script => {
          const newScript = document.createElement('script');
          Array.from(script.attributes).forEach(attr => newScript.setAttribute(attr.name, attr.value));
          newScript.textContent = script.textContent;
          document.body.appendChild(newScript);
          newScript.remove();
        });

        // Re-initialize Alpine tree
        if (window.Alpine && typeof window.Alpine.initTree === 'function') {
          try { window.Alpine.initTree(currentMain); } catch(e) {}
        }

        const pathname = new URL(url).pathname;
        if (pathname.startsWith('/account') || pathname === '/wishlist') {
          updateNavActiveState(pathname);
        }

        if (pushState) {
          history.pushState({ url: url }, '', url);
        }

        window.scrollTo({ top: 0, behavior: 'instant' });
      } else {
        window.location.href = url;
      }

      // Hide loading indicators smoothly
      clearTimeout(badgeTimeout);
      loadingBadge.style.opacity = '0';
      loadingBadge.style.transform = 'translate(-50%, -10px) scale(0.95)';
      currentMain.style.opacity = '1';
      currentMain.style.pointerEvents = '';

      setTimeout(() => {
        loadingBar.style.opacity = '0';
        setTimeout(() => { loadingBar.style.width = '0%'; }, 200);
      }, 150);
    }

    // Hover & Touch Prefetching
    let prefetchTimeout = null;
    document.addEventListener('mouseover', function(e) {
      const anchor = e.target.closest('a');
      if (!anchor) return;
      const href = anchor.getAttribute('href');
      if (!href || href.startsWith('#') || href.startsWith('javascript:')) return;
      try {
        const url = new URL(anchor.href, window.location.origin);
        if (url.origin !== window.location.origin) return;
        const path = url.pathname;
        if (!isDynamicOrExcluded(path)) {
          clearTimeout(prefetchTimeout);
          prefetchTimeout = setTimeout(() => prefetchPage(url.href), 40);
        }
      } catch (err) {}
    });

    document.addEventListener('touchstart', function(e) {
      const anchor = e.target.closest('a');
      if (!anchor) return;
      const href = anchor.getAttribute('href');
      if (!href || href.startsWith('#') || href.startsWith('javascript:')) return;
      try {
        const url = new URL(anchor.href, window.location.origin);
        if (url.origin === window.location.origin) {
          const path = url.pathname;
          if (!isDynamicOrExcluded(path)) {
            prefetchPage(url.href);
          }
        }
      } catch (err) {}
    }, { passive: true });

    // Intercept Clicks
    document.addEventListener('click', function(e) {
      const anchor = e.target.closest('a');
      if (!anchor) return;
      if (e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
      if (anchor.target === '_blank') return;
      const href = anchor.getAttribute('href');
      if (!href || href.startsWith('#') || href.startsWith('javascript:')) return;

      try {
        const url = new URL(anchor.href, window.location.origin);
        if (url.origin !== window.location.origin) return;

        const path = url.pathname;
        if (!isDynamicOrExcluded(path)) {
          e.preventDefault();
          loadPage(url.href);
        }
      } catch (err) {}
    });

    // Intercept GET Form Submissions
    document.addEventListener('submit', function(e) {
      const form = e.target;
      if (form.method.toLowerCase() !== 'get') return;
      const action = form.action || window.location.href;

      try {
        const url = new URL(action, window.location.origin);
        if (url.origin !== window.location.origin) return;

        const formData = new FormData(form);
        const params = new URLSearchParams(formData);
        url.search = params.toString();

        const path = url.pathname;
        if (!isDynamicOrExcluded(path)) {
          e.preventDefault();
          loadPage(url.href);
        }
      } catch (err) {}
    });

    // Handle Back / Forward
    window.addEventListener('popstate', function() {
      const path = window.location.pathname;
      if (!isDynamicOrExcluded(path)) {
        loadPage(window.location.href, false);
      }
    });
  })();
 </script>
 
 <!-- Deferred Device Token Tracking Script (runs without blocking page render) -->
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

  <!-- Floating Short Info Tooltip Popover -->
  <x-product-floating-tooltip />

 @include('layouts.cookie-consent')

 <!-- Master SVG Symbols (reused in product cards/ratings to reduce DOM size and HTML weight) -->
 <svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
 <symbol id="svg-star" viewBox="0 0 24 24">
 <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>
 </symbol>
 <symbol id="svg-cart" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
 <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
 </symbol>
 <symbol id="svg-heart" viewBox="0 0 24 24">
 <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
 </symbol>
 </svg>
  <!-- Page Specific Scripts -->
  @stack('scripts')
</body>
</html>
