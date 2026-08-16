<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="utf-8">
 <meta name="viewport" content="width=device-width, initial-scale=1">
 <meta name="csrf-token" content="{{ csrf_token() }}">

 <title>@yield('title', 'Admin Panel') | {{ getSetting('site_name', 'ShohojKena') }} Admin</title>

 <!-- Favicon -->
 @php
  $adminFavicon = getSetting('site_favicon') ? asset('storage/' . getSetting('site_favicon')) : url('/favicon.ico');
 @endphp
 <link rel="shortcut icon" href="{{ $adminFavicon }}">
 <link rel="icon" href="{{ $adminFavicon }}" sizes="any">

 <!-- Fonts -->
 <link rel="preconnect" href="https://fonts.googleapis.com">
 <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
 <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

 <!-- Scripts -->
 @vite(['resources/css/app.css', 'resources/js/app.js'])
 @stack('scripts')

 <style>
  html {
    overflow-y: scroll;
    scrollbar-gutter: stable;
    -webkit-text-size-adjust: 100%;
    text-size-adjust: 100%;
  }
  body {
    font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
    font-size: 14px;
    line-height: 1.5;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
    text-rendering: optimizeLegibility;
    font-synthesis: none;
  }
  .font-display { font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif; }

  /* PJAX Progress Bar */
  #pjax-progress {
    position: fixed;
    top: 0;
    left: 0;
    height: 3.5px;
    z-index: 99999;
    transition: width 0.3s ease, opacity 0.3s ease;
    width: 0;
    opacity: 0;
    pointer-events: none;
  }

  /* PJAX Page transitions */
  .pjax-fade-in {
    animation: pjaxFadeIn 0.18s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    will-change: opacity, transform;
  }
  @keyframes pjaxFadeIn {
    0% {
      opacity: 0;
      transform: translate3d(0, 6px, 0);
    }
    100% {
      opacity: 1;
      transform: translate3d(0, 0, 0);
    }
  }
  /* Custom Smooth Scrollbar for Sidebar & Mobile Tables */
  nav::-webkit-scrollbar {
    width: 6px;
    height: 6px;
  }
  nav::-webkit-scrollbar-track {
    background: transparent;
  }
  nav::-webkit-scrollbar-thumb {
    background: #44403c;
    border-radius: 9999px;
  }
  .overflow-x-auto {
    -webkit-overflow-scrolling: touch;
  }
  .overflow-x-auto::-webkit-scrollbar {
    height: 5px;
  }
  .overflow-x-auto::-webkit-scrollbar-track {
    background: #f5f5f4;
    border-radius: 9999px;
  }
  .overflow-x-auto::-webkit-scrollbar-thumb {
    background: #d6d3d1;
    border-radius: 9999px;
  }
  .scrollbar-none::-webkit-scrollbar {
    display: none;
  }
  .scrollbar-none {
    -ms-overflow-style: none;
    scrollbar-width: none;
  }
  [x-cloak] { display: none !important; }
 </style>
</head>
<body class="bg-stone-100 min-h-screen font-sans antialiased" x-data="{ mobileSidebarOpen: false }" @open-mobile-sidebar.window="mobileSidebarOpen = true" @close-mobile-sidebar.window="mobileSidebarOpen = false" @keydown.escape.window="mobileSidebarOpen = false">

 <!-- Desktop Sidebar (100% Fixed Position) -->
 <aside class="fixed inset-y-0 left-0 w-64 bg-stone-900 text-stone-300 hidden md:flex flex-col border-r border-stone-800 z-30 h-screen">
 <!-- Logo -->
 <div class="h-16 flex items-center px-6 border-b border-stone-800 bg-stone-950 flex-shrink-0">
 <a href="{{ route('admin.dashboard') }}" class="text-lg font-display font-bold text-white flex items-center gap-2">
 @if(getSetting('site_logo'))
 <img src="{{ asset('storage/' . getSetting('site_logo')) }}" alt="Logo" class="h-7 w-auto object-contain">
 @else
 <svg class="w-6 h-6 text-rose-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3Z"/></svg>
 @endif
 <span class="truncate">{{ getSetting('site_name', 'ShohojKena') }}</span>
 </a>
 </div>

 <!-- Navigation Links (Inner Scroll if sidebar items exceed height) -->
 <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
 <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-rose-500 text-white' : 'hover:bg-stone-800 hover:text-white' }}">
 <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><rect x="3" y="3" width="7" height="9" rx="1"></rect><rect x="14" y="3" width="7" height="5" rx="1"></rect><rect x="14" y="12" width="7" height="9" rx="1"></rect><rect x="3" y="16" width="7" height="5" rx="1"></rect></svg>
 Dashboard
 </a>

 @if(auth()->user()->hasPermission('manage_products') || auth()->user()->hasPermission('manage_categories') || auth()->user()->hasPermission('manage_brands'))
 <div class="pt-4 pb-2">
 <span class="px-4 text-xs font-semibold text-stone-500 uppercase tracking-wider">Catalog</span>
 </div>

 @permission('manage_products')
 <a href="{{ route('admin.products.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('admin.products.*') ? 'bg-rose-500 text-white' : 'hover:bg-stone-800 hover:text-white' }}">
 <svg class="w-5 h-5 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
 Products
 </a>
 @endpermission
 @permission('manage_categories')
 <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('admin.categories.*') ? 'bg-rose-500 text-white' : 'hover:bg-stone-800 hover:text-white' }}">
 <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M3 7v10a2 2 0 0 0-2 2h14a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-6l-2-2H5a2 2 0 0 0-2 2z"></path></svg>
 Categories
 </a>
 @endpermission
 @permission('manage_brands')
 <a href="{{ route('admin.brands.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('admin.brands.*') ? 'bg-rose-500 text-white' : 'hover:bg-stone-800 hover:text-white' }}">
 <svg class="w-5 h-5 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2H2v10l9.29 9.29a1 1 0 0 0 1.41 0l7.29-7.29a1 1 0 0 0 0-1.41L12 2z"></path><path d="M7 7h.01"></path></svg>
 Brands
 </a>
 @endpermission
 @endif

 @if(auth()->user()->hasPermission('manage_orders') || auth()->user()->hasPermission('manage_coupons') || auth()->user()->hasPermission('manage_banners') || auth()->user()->hasPermission('manage_landing_pages'))
 <div class="pt-4 pb-2">
 <span class="px-4 text-xs font-semibold text-stone-500 uppercase tracking-wider">Sales & Promotions</span>
 </div>

 @permission('manage_orders')
 <a href="{{ route('admin.orders.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('admin.orders.*') ? 'bg-rose-500 text-white' : 'hover:bg-stone-800 hover:text-white' }}">
 <svg class="w-5 h-5 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="8" cy="21" r="1"></circle><circle cx="19" cy="21" r="1"></circle><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"></path></svg>
 Orders
 </a>
 @endpermission
 @permission('manage_coupons')
 <a href="{{ route('admin.coupons.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('admin.coupons.*') ? 'bg-rose-500 text-white' : 'hover:bg-stone-800 hover:text-white' }}">
 <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 0 0-2 2v3a2 2 0 110 4v3a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-3a2 2 0 110-4V7a2 2 0 0 0-2-2H5z"></path></svg>
 Coupons
 </a>
 @endpermission
 @permission('manage_banners')
 <a href="{{ route('admin.banners.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('admin.banners.*') ? 'bg-rose-500 text-white' : 'hover:bg-stone-800 hover:text-white' }}">
 <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>
 Banners
 </a>
 <a href="{{ route('admin.reviews.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('admin.reviews.*') ? 'bg-rose-500 text-white' : 'hover:bg-stone-800 hover:text-white' }}">
 <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
 Customer Reviews
 </a>
 <a href="{{ route('admin.subscribers.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('admin.subscribers.*') ? 'bg-rose-500 text-white' : 'hover:bg-stone-800 hover:text-white' }}">
 <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
 Subscribers
 </a>
 @endpermission
 @permission('manage_landing_pages')
 <a href="{{ route('admin.landing_pages.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('admin.landing_pages.*') ? 'bg-rose-500 text-white' : 'hover:bg-stone-800 hover:text-white' }}">
 <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M19 20H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h10l4 4v10a2 2 0 0 1-2 2z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
 Landing Pages
 </a>
 @endpermission
 @endif

 @if(auth()->user()->hasPermission('manage_users') || auth()->user()->hasPermission('manage_reports') || auth()->user()->hasPermission('manage_settings'))
 <div class="pt-4 pb-2">
 <span class="px-4 text-xs font-semibold text-stone-500 uppercase tracking-wider">Users & Site</span>
 </div>

 @permission('manage_users')
 <a href="{{ route('admin.customers.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('admin.customers.*') ? 'bg-rose-500 text-white' : 'hover:bg-stone-800 hover:text-white' }}">
 <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 00-3-3.87"></path><path d="M16 3.13a4 4 0 010 7.75"></path></svg>
 Customers
 </a>
 <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('admin.users.*') ? 'bg-rose-500 text-white' : 'hover:bg-stone-800 hover:text-white' }}">
 <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z"/></svg>
 Users & Staff
 </a>
 @if(auth()->user()->isSuperAdmin())
 <a href="{{ route('admin.roles.permissions') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('admin.roles.permissions') ? 'bg-rose-500 text-white' : 'hover:bg-stone-800 hover:text-white' }}">
 <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.57-.598-3.75h-.152c-3.196 0-6.1-1.249-8.25-3.286zm0 3.036a3 3 0 100 6 3 3 0 000-6z"/></svg>
 Roles & Permissions
 </a>
 @endif
 @endpermission
 @permission('manage_reports')
 <a href="{{ route('admin.reports.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('admin.reports.*') ? 'bg-rose-500 text-white' : 'hover:bg-stone-800 hover:text-white' }}">
 <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M3 3v18h18"></path><path d="M18.7 8l-5.1 5.2-2.8-2.7L7 14.3"></path></svg>
 Reports
 </a>
 @endpermission
 @permission('manage_settings')
 <a href="{{ route('admin.contact-messages.index') }}" class="flex items-center justify-between px-4 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('admin.contact-messages.*') ? 'bg-rose-500 text-white' : 'hover:bg-stone-800 hover:text-white' }}">
   <div class="flex items-center gap-3">
     <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
     <span>Contact Messages</span>
   </div>
   @php $unreadMsgs = \App\Models\ContactMessage::unread()->count(); @endphp
   @if($unreadMsgs > 0)
     <span class="bg-rose-500 text-white text-[10px] font-extrabold px-2 py-0.5 rounded-full border border-white/30">{{ $unreadMsgs }}</span>
   @endif
 </a>
 <a href="{{ route('admin.settings.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('admin.settings.*') ? 'bg-rose-500 text-white' : 'hover:bg-stone-800 hover:text-white' }}">
 <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 11-2.83 2.83l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-4 0v-.09A1.65 1.65 0 008 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 11-2.83-2.83l.06-.06a1.65 1.65 0 00.33-1.82 1.65 1.65 0 00-1.51-1H3a2 2 0 010-4h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 112.83-2.83l.06.06a1.65 1.65 0 001.82.33H9a1.65 1.65 0 001-1.51V3a2 2 0 014 0v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 112.83 2.83l-.06.06a1.65 1.65 0 00-.33 1.82V9a1.65 1.65 0 001.51 1H21a2 2 0 010 4h-.09a1.65 1.65 0 00-1.51 1z"></path></svg>
 Settings
 </a>
 <a href="{{ route('admin.optimization.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('admin.optimization.*') ? 'bg-rose-500 text-white' : 'hover:bg-stone-800 hover:text-white' }}">
 <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z"/></svg>
 Server Optimization
 </a>
 <a href="{{ route('admin.activities.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('admin.activities.*') ? 'bg-rose-500 text-white' : 'hover:bg-stone-800 hover:text-white' }}">
 <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18c-2.305 0-4.408.867-6 2.292m0-14.25v14.25"></path></svg>
 Activity History
 </a>
 @endpermission
 @endif
 </nav>

 <!-- Sidebar Footer -->
 <div class="p-4 border-t border-stone-800 bg-stone-950 flex-shrink-0">
 <a href="{{ route('home') }}" class="flex items-center justify-center gap-2 w-full py-2 bg-stone-800 text-white rounded-lg hover:bg-stone-700 text-sm font-semibold transition-all">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
 View Live Store
 </a>
 </div>
 </aside>

 <!-- Right Main Content Area (Natural Page Scrollable Container) -->
 <div class="md:pl-64 min-h-screen flex flex-col w-full">
 <!-- Topbar (Sticky at top of right area) -->
 <header class="sticky top-0 h-16 bg-white border-b border-stone-200 flex items-center justify-between px-3 sm:px-6 z-20 flex-shrink-0 shadow-2xs">
 <div class="flex items-center gap-2 sm:gap-4 min-w-0">
 <!-- Mobile Nav Toggle using Alpine.js -->
 <button @click="mobileSidebarOpen = true" id="mobile-nav-toggle" class="md:hidden text-stone-600 hover:text-stone-900 focus:outline-none p-1.5 rounded-lg hover:bg-stone-100 transition-colors flex-shrink-0" aria-label="Open Navigation Menu">
 <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
 </svg>
 </button>
 <h1 class="text-base sm:text-lg font-bold text-stone-800 truncate max-w-[140px] xs:max-w-[200px] sm:max-w-none">@yield('page_title', 'Admin Dashboard')</h1>
 </div>

  <!-- Admin Profile / Logout -->
  <div class="flex items-center gap-2 sm:gap-4 flex-shrink-0">
 <div class="flex items-center gap-2">
 @if(auth()->user()->avatar)
 <img src="{{ auth()->user()->avatar_url }}" alt="avatar" class="h-8 w-8 rounded-full object-cover border border-stone-200 shadow-sm">
 @else
 <div class="h-8 w-8 rounded-full bg-stone-100 text-stone-600 font-bold flex items-center justify-center border border-stone-200 text-xs select-none">
 {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
 </div>
 @endif
 <span class="text-sm font-semibold text-stone-600 hidden md:inline">{{ auth()->user()->name }}</span>
 </div>
 <div class="h-4 w-px bg-stone-200 hidden sm:block"></div>
 <form method="POST" action="{{ route('logout') }}" data-no-pjax>
 @csrf
 <button type="submit" class="text-xs sm:text-sm font-semibold text-stone-500 hover:text-rose-500 transition-colors flex items-center gap-1 sm:gap-1.5 p-1 sm:p-0">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
 <span class="hidden xs:inline">Logout</span>
 </button>
 </form>
 </div>
 </header>

 <!-- Main Content (Scrolls 100% naturally with full page height!) -->
 <main class="flex-1 p-3.5 sm:p-6 animate-fade-in-up">
 @yield('content')
 </main>
 </div>

 <!-- Mobile Navigation Overlay (Alpine.js powered) -->
 <div id="mobile-sidebar"
 x-show="mobileSidebarOpen"
 x-cloak
 class="fixed inset-0 z-50 flex md:hidden"
 role="dialog"
 aria-modal="true">
 <!-- Backdrop -->
 <div x-show="mobileSidebarOpen"
 x-transition:enter="transition-opacity ease-linear duration-300"
 x-transition:enter-start="opacity-0"
 x-transition:enter-end="opacity-100"
 x-transition:leave="transition-opacity ease-linear duration-300"
 x-transition:leave-start="opacity-100"
 x-transition:leave-end="opacity-0"
 @click="mobileSidebarOpen = false"
 id="mobile-sidebar-backdrop"
 class="fixed inset-0 bg-stone-900/60 backdrop-blur-sm"></div>

 <!-- Sidebar Container -->
 <div x-show="mobileSidebarOpen"
 x-transition:enter="transition ease-in-out duration-300 transform"
 x-transition:enter-start="-translate-x-full"
 x-transition:enter-end="translate-x-0"
 x-transition:leave="transition ease-in-out duration-300 transform"
 x-transition:leave-start="translate-x-0"
 x-transition:leave-end="-translate-x-full"
 class="relative flex flex-col w-64 max-w-xs bg-stone-900 text-stone-300 h-full shadow-2xl">
 <div class="h-16 flex items-center justify-between px-6 border-b border-stone-800 bg-stone-950 flex-shrink-0">
 <a href="{{ route('admin.dashboard') }}" class="text-xl font-display font-bold text-white flex items-center gap-2">
 <svg class="w-6 h-6 text-rose-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3Z"/></svg>
 ShohojKena Admin
 </a>
 <button @click="mobileSidebarOpen = false" id="mobile-sidebar-close" class="text-stone-400 hover:text-white p-1 rounded-lg hover:bg-stone-800 transition-colors">
 <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
 </svg>
 </button>
 </div>
 <!-- Navigation Links -->
 <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
 <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('admin.dashboard') ? 'bg-rose-500 text-white' : 'hover:bg-stone-800' }}">
 <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><rect x="3" y="3" width="7" height="9" rx="1"></rect><rect x="14" y="3" width="7" height="5" rx="1"></rect><rect x="14" y="12" width="7" height="9" rx="1"></rect><rect x="3" y="16" width="7" height="5" rx="1"></rect></svg>
 Dashboard
 </a>
 @permission('manage_products')
 <a href="{{ route('admin.products.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('admin.products.*') ? 'bg-rose-500 text-white' : 'hover:bg-stone-800' }}">
 <svg class="w-5 h-5 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
 Products
 </a>
 @endpermission
 @permission('manage_categories')
 <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('admin.categories.*') ? 'bg-rose-500 text-white' : 'hover:bg-stone-800' }}">
 <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M3 7v10a2 2 0 0 0-2 2h14a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-6l-2-2H5a2 2 0 0 0-2 2z"></path></svg>
 Categories
 </a>
 @endpermission
 @permission('manage_brands')
 <a href="{{ route('admin.brands.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('admin.brands.*') ? 'bg-rose-500 text-white' : 'hover:bg-stone-800' }}">
 <svg class="w-5 h-5 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2H2v10l9.29 9.29a1 1 0 0 0 1.41 0l7.29-7.29a1 1 0 0 0 0-1.41L12 2z"></path><path d="M7 7h.01"></path></svg>
 Brands
 </a>
 @endpermission
 @permission('manage_orders')
 <a href="{{ route('admin.orders.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('admin.orders.*') ? 'bg-rose-500 text-white' : 'hover:bg-stone-800' }}">
 <svg class="w-5 h-5 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="8" cy="21" r="1"></circle><circle cx="19" cy="21" r="1"></circle><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"></path></svg>
 Orders
 </a>
 @endpermission
 @permission('manage_coupons')
 <a href="{{ route('admin.coupons.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('admin.coupons.*') ? 'bg-rose-500 text-white' : 'hover:bg-stone-800' }}">
 <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 0 0-2 2v3a2 2 0 110 4v3a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-3a2 2 0 110-4V7a2 2 0 0 0-2-2H5z"></path></svg>
 Coupons
 </a>
 @endpermission
 @permission('manage_banners')
 <a href="{{ route('admin.banners.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('admin.banners.*') ? 'bg-rose-500 text-white' : 'hover:bg-stone-800' }}">
 <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>
 Banners
 </a>
 <a href="{{ route('admin.reviews.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('admin.reviews.*') ? 'bg-rose-500 text-white' : 'hover:bg-stone-800' }}">
 <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
 Customer Reviews
 </a>
 <a href="{{ route('admin.subscribers.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('admin.subscribers.*') ? 'bg-rose-500 text-white' : 'hover:bg-stone-800' }}">
 <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
 Subscribers
 </a>
 @endpermission
 @permission('manage_landing_pages')
 <a href="{{ route('admin.landing_pages.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('admin.landing_pages.*') ? 'bg-rose-500 text-white' : 'hover:bg-stone-800' }}">
 <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M19 20H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h10l4 4v10a2 2 0 0 1-2 2z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
 Landing Pages
 </a>
 @endpermission
 @permission('manage_users')
 <a href="{{ route('admin.customers.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('admin.customers.*') ? 'bg-rose-500 text-white' : 'hover:bg-stone-800' }}">
 <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 00-3-3.87"></path><path d="M16 3.13a4 4 0 010 7.75"></path></svg>
 Customers
 </a>
 <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('admin.users.*') ? 'bg-rose-500 text-white' : 'hover:bg-stone-800' }}">
 <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z"/></svg>
 Users & Staff
 </a>
 @if(auth()->user()->isSuperAdmin())
 <a href="{{ route('admin.roles.permissions') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('admin.roles.permissions') ? 'bg-rose-500 text-white' : 'hover:bg-stone-800' }}">
 <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.57-.598-3.75h-.152c-3.196 0-6.1-1.249-8.25-3.286zm0 3.036a3 3 0 100 6 3 3 0 000-6z"/></svg>
 Roles & Permissions
 </a>
 @endif
 @endpermission
 @permission('manage_reports')
 <a href="{{ route('admin.reports.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('admin.reports.*') ? 'bg-rose-500 text-white' : 'hover:bg-stone-800' }}">
 <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M3 3v18h18"></path><path d="M18.7 8l-5.1 5.2-2.8-2.7L7 14.3"></path></svg>
 Reports
 </a>
 @endpermission
 @permission('manage_settings')
 <a href="{{ route('admin.settings.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('admin.settings.*') ? 'bg-rose-500 text-white' : 'hover:bg-stone-800' }}">
 <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 11-2.83 2.83l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-4 0v-.09A1.65 1.65 0 008 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 11-2.83-2.83l.06-.06a1.65 1.65 0 00.33-1.82 1.65 1.65 0 00-1.51-1H3a2 2 0 010-4h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 112.83-2.83l.06.06a1.65 1.65 0 001.82.33H9a1.65 1.65 0 001-1.51V3a2 2 0 014 0v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 112.83 2.83l-.06.06a1.65 1.65 0 00-.33 1.82V9a1.65 1.65 0 001.51 1H21a2 2 0 010 4h-.09a1.65 1.65 0 00-1.51 1z"></path></svg>
 Settings
 </a>
 <a href="{{ route('admin.optimization.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('admin.optimization.*') ? 'bg-rose-500 text-white' : 'hover:bg-stone-800' }}">
 <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z"/></svg>
 Server Optimization
 </a>
 <a href="{{ route('admin.activities.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('admin.activities.*') ? 'bg-rose-500 text-white' : 'hover:bg-stone-800' }}">
 <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18c-2.305 0-4.408.867-6 2.292m0-14.25v14.25"></path></svg>
 Activity History
 </a>
 @endpermission
 </nav>
 <div class="p-4 border-t border-stone-800 bg-stone-950">
 <a href="{{ route('home') }}" class="flex items-center justify-center gap-2 w-full py-2 bg-stone-800 text-white rounded-lg hover:bg-stone-700 text-sm font-semibold">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
 View Store
 </a>
 </div>
 </div>
 </div>

  <!-- Toast Container & Alpine Notification Component -->
  <x-toast-notification />
  <div id="toast-container"></div>

  <script>
  // Rebind Mobile Navigation
  function rebindMobileNav() {
    const toggleBtn = document.getElementById('mobile-nav-toggle');
    const backdrop = document.getElementById('mobile-sidebar-backdrop');
    const closeBtn = document.getElementById('mobile-sidebar-close');

    if(toggleBtn) {
      const newToggleBtn = toggleBtn.cloneNode(true);
      toggleBtn.parentNode.replaceChild(newToggleBtn, toggleBtn);
      newToggleBtn.addEventListener('click', () => window.dispatchEvent(new CustomEvent('open-mobile-sidebar')));
    }
    if(backdrop) {
      const newBackdrop = backdrop.cloneNode(true);
      backdrop.parentNode.replaceChild(newBackdrop, backdrop);
      newBackdrop.addEventListener('click', () => window.dispatchEvent(new CustomEvent('close-mobile-sidebar')));
    }
    if(closeBtn) {
      const newCloseBtn = closeBtn.cloneNode(true);
      closeBtn.parentNode.replaceChild(newCloseBtn, closeBtn);
      newCloseBtn.addEventListener('click', () => window.dispatchEvent(new CustomEvent('close-mobile-sidebar')));
    }
  }

  // Global Toast Notification Helper
  window.flash = function(message, type = 'success') {
    window.dispatchEvent(new CustomEvent('toast', { detail: { message, type } }));
    const container = document.getElementById('toast-container');
    if (!container) return;
    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.textContent = message;
    container.appendChild(toast);
    setTimeout(() => { 
      toast.style.opacity = '0'; 
      setTimeout(() => toast.remove(), 300); 
    }, 3000);
  };
  window.showToast = window.flash;

  // PJAX Progress Bar & Loading Indicator
  function startProgress() {
    let bar = document.getElementById('pjax-progress');
    if (!bar) {
      bar = document.createElement('div');
      bar.id = 'pjax-progress';
      bar.className = 'fixed top-0 left-0 h-[3.5px] top-loading-bar-animated z-[9999] transition-all duration-200 ease-out';
      document.body.appendChild(bar);
    }
    bar.style.width = '0%';
    bar.style.opacity = '1';
    requestAnimationFrame(() => {
      bar.style.width = '20%';
    });

    let badge = document.getElementById('admin-loading-badge');
    if (!badge) {
      badge = document.createElement('div');
      badge.id = 'admin-loading-badge';
      badge.className = 'fixed top-4 right-4 z-[9999] bg-stone-900/90 text-white text-xs font-semibold px-4 py-2 rounded-full shadow-2xl flex items-center gap-2 backdrop-blur-md opacity-0 pointer-events-none transition-all duration-200 border border-stone-700/50';
      badge.innerHTML = `
        <svg class="animate-spin h-3.5 w-3.5 text-rose-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
          <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
        <span class="tracking-wide text-[11px] font-bold">Loading Admin...</span>
      `;
      document.body.appendChild(badge);
    }

    clearTimeout(window.adminBadgeTimer);
    window.adminBadgeTimer = setTimeout(() => {
      badge.style.opacity = '1';
    }, 60);

    const mainEl = document.querySelector('main');
    if (mainEl) {
      mainEl.style.opacity = '0.6';
      mainEl.style.pointerEvents = 'none';
      mainEl.style.transition = 'opacity 0.15s ease';
    }

    if (window.pjaxInterval) clearInterval(window.pjaxInterval);
    window.pjaxInterval = setInterval(() => {
      let currentWidth = parseFloat(bar.style.width);
      if (currentWidth < 90) {
        bar.style.width = (currentWidth + (90 - currentWidth) * 0.1) + '%';
      }
    }, 150);
  }

  function endProgress() {
    if (window.pjaxInterval) clearInterval(window.pjaxInterval);
    clearTimeout(window.adminBadgeTimer);
    
    const bar = document.getElementById('pjax-progress');
    if (bar) {
      bar.style.width = '100%';
      setTimeout(() => {
        bar.style.opacity = '0';
        setTimeout(() => { bar.style.width = '0%'; }, 200);
      }, 100);
    }

    const badge = document.getElementById('admin-loading-badge');
    if (badge) {
      badge.style.opacity = '0';
    }

    const mainEl = document.querySelector('main');
    if (mainEl) {
      mainEl.style.opacity = '1';
      mainEl.style.pointerEvents = '';
    }
  }

  // In-Memory Page Cache for Instant Admin Navigation
  const adminPageCache = new Map();
  const CACHE_TTL = 180000; // 3 minutes

  function getCleanUrl(rawUrl) {
    try {
      const u = new URL(rawUrl, window.location.origin);
      return u.origin + u.pathname + u.search;
    } catch (e) {
      return rawUrl;
    }
  }

  async function prefetchAdminPage(url) {
    const clean = getCleanUrl(url);
    if (adminPageCache.has(clean)) return;
    try {
      const res = await fetch(clean, { headers: { 'X-PJAX': 'true' } });
      if (res.ok) {
        const html = await res.text();
        adminPageCache.set(clean, { html, timestamp: Date.now() });
      }
    } catch (e) {}
  }

  // Hover & Touch Prefetching for Admin Navigation
  let prefetchTimer = null;
  document.addEventListener('mouseover', function(e) {
    const anchor = e.target.closest('a');
    if (shouldInterceptLink(anchor)) {
      clearTimeout(prefetchTimer);
      prefetchTimer = setTimeout(() => prefetchAdminPage(anchor.href), 40);
    }
  });

  document.addEventListener('touchstart', function(e) {
    const anchor = e.target.closest('a');
    if (shouldInterceptLink(anchor)) {
      prefetchAdminPage(anchor.href);
    }
  }, { passive: true });

  // PJAX Intercept Rules
  function shouldInterceptLink(anchor) {
  if (!anchor || !anchor.href) return false;
  if (anchor.target === '_blank') return false;
  if (anchor.hasAttribute('download')) return false;
  if (anchor.hasAttribute('data-no-pjax')) return false;
  
  try {
  const url = new URL(anchor.href);
  if (url.hostname !== window.location.hostname) return false;
  if (!url.pathname.startsWith('/admin')) return false;
  if (url.pathname === window.location.pathname && url.hash) return false;
  
  // Exclude logout links if they exist as a tag
  if (url.pathname.endsWith('/logout')) return false;
  
  return true;
  } catch (e) {
  return false;
  }
  }

  function shouldInterceptForm(form) {
  if (!form || !form.action) return false;
  if (form.hasAttribute('data-no-pjax')) return false;
  
  try {
  const url = new URL(form.action);
  if (url.hostname !== window.location.hostname) return false;
  if (!url.pathname.startsWith('/admin')) return false;
  if (url.pathname.endsWith('/logout')) return false;
  
  return true;
  } catch (e) {
  return false;
  }
  }

  // Execute script with overridden addEventListener and sequential callback
  function executeScript(scriptElement, callback) {
  const newScript = document.createElement('script');
  
  // Copy attributes
  for (const attr of scriptElement.attributes) {
  newScript.setAttribute(attr.name, attr.value);
  }
  
  // Temporarily override addEventListener
  const originalDocAdd = document.addEventListener;
  const originalWinAdd = window.addEventListener;
  
  const mockAddListener = function(type, listener, options) {
  if (type === 'DOMContentLoaded' || type === 'load') {
  try { listener(); } catch(e) { console.error(e); }
  } else {
  originalDocAdd.call(document, type, listener, options);
  }
  };
  
  document.addEventListener = mockAddListener;
  window.addEventListener = function(type, listener, options) {
  if (type === 'DOMContentLoaded' || type === 'load') {
  try { listener(); } catch(e) { console.error(e); }
  } else {
  originalWinAdd.call(window, type, listener, options);
  }
  };
  
  if (scriptElement.src) {
  newScript.src = scriptElement.src;
  newScript.onload = function() {
  document.addEventListener = originalDocAdd;
  window.addEventListener = originalWinAdd;
  if (callback) callback();
  };
  newScript.onerror = function() {
  console.error('Failed to load script:', scriptElement.src);
  document.addEventListener = originalDocAdd;
  window.addEventListener = originalWinAdd;
  if (callback) callback();
  };
  document.body.appendChild(newScript);
  } else {
  newScript.textContent = scriptElement.textContent;
  document.body.appendChild(newScript);
  newScript.remove();
  
  document.addEventListener = originalDocAdd;
  window.addEventListener = originalWinAdd;
  if (callback) callback();
  }
  }

  function executeScriptsSequentially(scripts, index = 0, callback = null) {
  if (index >= scripts.length) {
  if (callback) callback();
  return;
  }
  executeScript(scripts[index], function() {
  executeScriptsSequentially(scripts, index + 1, callback);
  });
  }

  function runNewStyles(parsedDoc) {
  const currentStyles = Array.from(document.head.querySelectorAll('link[rel="stylesheet"]'));
  const newStyles = parsedDoc.head.querySelectorAll('link[rel="stylesheet"]');
  
  for (const style of newStyles) {
  const isDuplicate = currentStyles.some(curr => style.href === curr.href);
  if (!isDuplicate) {
  const newLink = document.createElement('link');
  newLink.rel = 'stylesheet';
  newLink.href = style.href;
  document.head.appendChild(newLink);
  }
  }
  }

  function runNewScripts(parsedDoc, callback = null) {
  const scriptsToRun = [];
  const allScripts = parsedDoc.querySelectorAll('script');
  const currentSrcs = Array.from(document.querySelectorAll('script[src]')).map(s => s.src);
  
  for (const script of allScripts) {
  // Ignore the layout's global PJAX script to prevent recursion
  if (!script.src && (script.textContent.includes('rebindMobileNav') || script.textContent.includes('window.flash'))) {
  continue;
  }
  
  if (script.src) {
  if (currentSrcs.includes(script.src)) {
  continue;
  }
  scriptsToRun.push(script);
  } else {
  scriptsToRun.push(script);
  }
  }
  
  executeScriptsSequentially(scriptsToRun, 0, callback);
  }

  function updateSidebarNavActive(newUrl) {
    try {
      const newPath = new URL(newUrl, window.location.origin).pathname;
      const allNavLinks = document.querySelectorAll('aside nav a, #mobile-sidebar nav a');
      allNavLinks.forEach(link => {
        const linkPath = new URL(link.href, window.location.origin).pathname;
        const isActive = (linkPath === newPath) || (newPath !== '/admin' && linkPath !== '/admin' && newPath.startsWith(linkPath));
        if (isActive) {
          link.classList.add('bg-rose-500', 'text-white');
          link.classList.remove('hover:bg-stone-800', 'hover:text-white');
        } else {
          link.classList.remove('bg-rose-500', 'text-white');
          link.classList.add('hover:bg-stone-800', 'hover:text-white');
        }
      });
    } catch(e) {}
  }

  // Update DOM elements
  function updateDOM(html, url, pushState = true) {
    const parser = new DOMParser();
    const doc = parser.parseFromString(html, 'text/html');
    
    document.title = doc.title;

    // Update CSRF token if changed
    const oldCsrf = document.querySelector('meta[name="csrf-token"]');
    const newCsrf = doc.querySelector('meta[name="csrf-token"]');
    if (oldCsrf && newCsrf) {
      const token = newCsrf.getAttribute('content');
      oldCsrf.setAttribute('content', token);
      document.querySelectorAll('input[name="_token"]').forEach(inp => inp.value = token);
    }
    
    // Smooth active link highlight without blowing away sidebar DOM tree
    updateSidebarNavActive(url);
    
    const currentMain = document.querySelector('main');
    const newMain = doc.querySelector('main');
    if (currentMain && newMain) {
      if (window.Alpine && typeof window.Alpine.destroyTree === 'function') {
        try { window.Alpine.destroyTree(currentMain); } catch(e) {}
      }
      currentMain.innerHTML = newMain.innerHTML;
      currentMain.className = newMain.className;
      
      // Trigger smooth hardware accelerated pjax entrance
      currentMain.classList.remove('pjax-fade-in');
      requestAnimationFrame(() => {
        currentMain.classList.add('pjax-fade-in');
      });
    }
  
  if (pushState && url !== window.location.href) {
  history.pushState({ pjaxUrl: url }, doc.title, url);
  }
  
  // Re-check and display flash messages from rendered document
  doc.querySelectorAll('[data-flash-message]').forEach(el => {
  window.flash(el.getAttribute('data-flash-message'), el.getAttribute('data-flash-type') || 'info');
  });
  
  rebindMobileNav();
  runNewStyles(doc);
  runNewScripts(doc, function() {
  if (window.Alpine && window.Alpine.initTree) {
  try { window.Alpine.initTree(document.body); } catch(e) {}
  }
  });
  
  if (currentMain) currentMain.scrollTop = 0;
  window.scrollTo(0, 0);
  }

  // Fetch and load page
  function loadPage(url, pushState = true) {
  const clean = getCleanUrl(url);
  if (adminPageCache.has(clean)) {
    const cached = adminPageCache.get(clean);
    if (Date.now() - cached.timestamp < CACHE_TTL) {
      updateDOM(cached.html, clean, pushState);
      return;
    } else {
      adminPageCache.delete(clean);
    }
  }

  startProgress();
  
  fetch(url, {
  headers: {
  'X-PJAX': 'true'
  }
  })
  .then(response => {
  return response.text().then(html => {
  if (response.ok) {
  adminPageCache.set(clean, { html, timestamp: Date.now() });
  updateDOM(html, response.url, pushState);
  } else {
  const contentType = response.headers.get('content-type');
  if (contentType && contentType.includes('text/html')) {
  updateDOM(html, response.url, pushState);
  } else {
  console.error('PJAX load error:', response.status);
  window.location.href = url;
  }
  }
  endProgress();
  });
  })
  .catch(err => {
  console.error('PJAX load error:', err);
  endProgress();
  window.location.href = url;
  });
  }

  // Global Event Interceptors
  document.addEventListener('click', function(event) {
  const anchor = event.target.closest('a');
  if (shouldInterceptLink(anchor)) {
  event.preventDefault();
  loadPage(anchor.href, true);
  }
  });

  document.addEventListener('submit', function(event) {
  const flash = window.flash;
  const form = event.target.closest('form');
  if (!shouldInterceptForm(form)) return;
  
  event.preventDefault();
  startProgress();
  
  const action = form.action;
  const method = (form.method || 'GET').toUpperCase();
  
  let fetchOptions = {
  headers: {
  'X-PJAX': 'true',
  'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
  }
  };
  
  if (method === 'GET') {
  const formData = new FormData(form);
  const searchParams = new URLSearchParams(formData);
  const url = new URL(action);
  for (const [key, value] of searchParams.entries()) {
  url.searchParams.set(key, value);
  }
  loadPage(url.toString(), true);
  return;
  }
  
  fetchOptions.method = 'POST';
  fetchOptions.body = new FormData(form);
  
  fetch(action, fetchOptions)
  .then(response => {
  const contentType = response.headers.get('content-type');
  if (response.ok) {
  return response.text().then(html => {
  // Clear cache on mutations (POST/PUT/DELETE) to force fresh content load
  adminPageCache.clear();
  updateDOM(html, response.url, true);
  endProgress();
  });
  } else {
  if (contentType && contentType.includes('application/json')) {
  return response.json().then(data => {
  endProgress();
  if (data.errors) {
  const errorMsgs = Object.values(data.errors).flat().join(' ');
  flash(errorMsgs || data.message || 'Validation failed.', 'error');
  } else {
  flash(data.message || 'Form submission failed. Please try again.', 'error');
  }
  });
  } else if (contentType && contentType.includes('text/html')) {
  return response.text().then(html => {
  adminPageCache.clear();
  updateDOM(html, response.url, true);
  endProgress();
  });
  } else {
  return response.text().then(text => {
  endProgress();
  console.error('PJAX submit error:', response.status, text);
  flash('Form submission failed (Status: ' + response.status + '). Please try again.', 'error');
  });
  }
  }
  })
  .catch(err => {
  console.error('PJAX submit error:', err);
  endProgress();
  flash('Form submission failed (' + err.message + '). Please try again.', 'error');
  });
  });

  window.addEventListener('popstate', function(event) {
  if (event.state && event.state.pjaxUrl) {
  loadPage(event.state.pjaxUrl, false);
  } else {
  loadPage(window.location.href, false);
  }
  });

 // Initialize state & elements
 if (!history.state) {
 history.replaceState({ pjaxUrl: window.location.href }, document.title, window.location.href);
 }
 rebindMobileNav();

 // Custom Confirmation Modal
 window.showConfirmModal = function(options) {
 const title = options.title || 'Are you sure?';
 const text = options.text || 'This action cannot be undone.';
 const confirmText = options.confirmText || 'Confirm';
 const cancelText = options.cancelText || 'Cancel';
 const variant = options.variant || 'danger'; // danger, warning, info
 
 let overlay = document.getElementById('custom-confirm-modal');
 if (!overlay) {
 overlay = document.createElement('div');
 overlay.id = 'custom-confirm-modal';
 overlay.className = 'fixed inset-0 z-[100] flex items-center justify-center p-4 bg-stone-900/60 backdrop-blur-sm transition-opacity duration-355 opacity-0 pointer-events-none';
 document.body.appendChild(overlay);
 }
 
 let iconColor = 'bg-red-50 text-red-600 border-red-100';
 let buttonColor = 'bg-red-600 hover:bg-red-700 text-white';
 let iconSvg = `<svg class="w-5 h-5 animate-pulse" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"/></svg>`;
 
 if (variant === 'warning') {
 iconColor = 'bg-amber-50 text-amber-600 border-amber-100';
 buttonColor = 'bg-amber-500 hover:bg-amber-600 text-white';
 iconSvg = `<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0-10.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.75c0 5.592 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.57-.598-3.75h-.152c-3.196 0-6.1-1.249-8.25-3.286Zm0 13.036h.008v.008H12v-.008Z"/></svg>`;
 } else if (variant === 'info') {
 iconColor = 'bg-blue-50 text-blue-600 border-blue-100';
 buttonColor = 'bg-blue-600 hover:bg-blue-700 text-white';
 iconSvg = `<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 111.063.852l-.708 2.836a.75.75 0 001.063.852l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"/></svg>`;
 }
 
 overlay.innerHTML = `
 <div id="custom-confirm-card" class="bg-white rounded-2xl border border-stone-200/60 shadow-xl max-w-md w-full overflow-hidden transform scale-95 opacity-0 transition-all duration-300">
 <div class="p-6">
 <div class="flex items-start gap-4">
 <div class="w-10 h-10 rounded-full flex items-center justify-center flex-shrink-0 shadow-sm border ${iconColor}">
 ${iconSvg}
 </div>
 <div class="flex-1 min-w-0">
 <h3 class="text-base font-bold text-stone-900 leading-6">${title}</h3>
 <p class="text-sm text-stone-500 mt-2">${text}</p>
 </div>
 </div>
 </div>
 <div class="bg-stone-50 px-6 py-4 flex items-center justify-end gap-3 border-t border-stone-100">
 <button type="button" id="confirm-modal-cancel-btn" class="px-4 py-2 border border-stone-200 rounded-xl text-xs font-semibold text-stone-600 hover:bg-stone-150 hover:text-stone-900 transition-colors">
 ${cancelText}
 </button>
 <button type="button" id="confirm-modal-confirm-btn" class="px-4 py-2 ${buttonColor} rounded-xl text-xs font-semibold shadow-sm transition-colors">
 ${confirmText}
 </button>
 </div>
 </div>
 `;
 
 // Show modal with animation
 setTimeout(() => {
 overlay.classList.remove('pointer-events-none', 'opacity-0');
 const card = document.getElementById('custom-confirm-card');
 if (card) card.classList.remove('scale-95', 'opacity-0');
 }, 10);
 
 return new Promise((resolve) => {
 const cancelBtn = document.getElementById('confirm-modal-cancel-btn');
 const confirmBtn = document.getElementById('confirm-modal-confirm-btn');
 
 function closeModal(result) {
 const card = document.getElementById('custom-confirm-card');
 if (card) card.classList.add('scale-95', 'opacity-0');
 overlay.classList.add('opacity-0');
 setTimeout(() => {
 overlay.classList.add('pointer-events-none');
 resolve(result);
 }, 300);
 }
 
 cancelBtn.addEventListener('click', () => closeModal(false));
 confirmBtn.addEventListener('click', () => closeModal(true));
 
 overlay.addEventListener('click', (e) => {
 if (e.target === overlay) closeModal(false);
 });
 
 const handleEsc = (e) => {
 if (e.key === 'Escape') {
 document.removeEventListener('keydown', handleEsc);
 closeModal(false);
 }
 };
 document.addEventListener('keydown', handleEsc);
 });
 };

 // Intercept form submissions demanding confirmation
 document.addEventListener('submit', function(event) {
 const form = event.target.closest('form');
 if (form && form.classList.contains('confirm-submit') && !form.dataset.confirmed) {
 event.preventDefault();
 event.stopImmediatePropagation();
 
 const title = form.getAttribute('data-title') || 'Are you sure?';
 const text = form.getAttribute('data-text') || 'This action cannot be undone.';
 const confirmText = form.getAttribute('data-confirm-text') || 'Confirm';
 const cancelText = form.getAttribute('data-cancel-text') || 'Cancel';
 const variant = form.getAttribute('data-variant') || 'danger';
 
 window.showConfirmModal({
 title: title,
 text: text,
 confirmText: confirmText,
 cancelText: cancelText,
 variant: variant
 }).then((confirmed) => {
 if (confirmed) {
 form.dataset.confirmed = 'true';
 
 if (typeof shouldInterceptForm === 'function' && shouldInterceptForm(form)) {
 form.dispatchEvent(new Event('submit', { bubbles: true, cancelable: true }));
 } else {
 form.submit();
 }
 }
 });
 }
 }, true);

  // 1-Click Global Server Optimization Handler
  window.runDashboardOptimization = async function(btn) {
    if (!btn || btn.disabled) return;
    const originalHtml = btn.innerHTML;
    btn.disabled = true;
    btn.classList.add('opacity-75', 'cursor-not-allowed');
  @if(session('success'))
  <div data-flash-message="{{ session('success') }}" data-flash-type="success"></div>
  <script>if (typeof window.flash === 'function') window.flash(@json(session('success')), 'success');</script>
  @endif
  @if(session('error'))
  <div data-flash-message="{{ session('error') }}" data-flash-type="error"></div>
  <script>if (typeof window.flash === 'function') window.flash(@json(session('error')), 'error');</script>
  @endif
  </script>
</body>
</html>
