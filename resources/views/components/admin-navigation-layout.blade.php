@props([
 'active' => 'dashboard',
 'title' => 'Admin Panel'
])

<!DOCTYPE html>
<html lang="en" class="h-full bg-stone-50">
<head>
 <meta charset="utf-8">
 <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no, viewport-fit=cover">
 <meta name="csrf-token" content="{{ csrf_token() }}">

 <title>{{ $title }} | ShohojKena Admin</title>

 <!-- PWA Primary Meta Tags -->
 <meta name="theme-color" content="#f43f5e">
 <meta name="apple-mobile-web-app-capable" content="yes">
 <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
 <meta name="apple-mobile-web-app-title" content="ShohojKena">
 <link rel="apple-touch-icon" href="/images/icons/icon-192x192.png">
 <link rel="manifest" href="/manifest.json">

 <!-- Fonts -->
 <link rel="preconnect" href="https://fonts.googleapis.com">
 <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
 <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

 <!-- Scripts and CSS -->
 @vite(['resources/css/app.css', 'resources/js/app.js'])
 @livewireStyles

 <style>
 body { 
 font-family: 'Plus Jakarta Sans', system-ui, sans-serif; 
 padding-bottom: env(safe-area-inset-bottom);
 }
 [x-cloak] { display: none !important; }
 
 /* Hide scrollbars */
 .scrollbar-none::-webkit-scrollbar { display: none; }
 .scrollbar-none { -ms-overflow-style: none; scrollbar-width: none; }
 </style>
</head>
<body class="h-full text-stone-800 antialiased selection:bg-rose-500/10 selection:text-rose-600">

<div x-data="{ mobileMenuOpen: false }" class="min-h-screen bg-stone-50 flex flex-col md:flex-row">
 
 <!-- 1. DESKTOP SIDEBAR -->
 <aside class="hidden md:flex flex-col w-64 fixed inset-y-0 left-0 bg-stone-900 border-r border-stone-850 z-30">
 <!-- Brand/Header -->
 <div class="h-16 flex items-center px-6 border-b border-stone-850 bg-stone-950/40">
 <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 font-bold text-white text-lg tracking-tight group">
 <div class="w-8 h-8 rounded-lg bg-gradient-to-tr from-rose-500 to-amber-500 flex items-center justify-center shadow-lg shadow-rose-500/20 group-hover:scale-105 transition-transform duration-200">
 <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
 <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0112 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 013 12c0-.778.099-1.533.284-2.253"></path>
 </svg>
 </div>
 <span>ShohojKena</span>
 <span class="text-[9px] uppercase font-bold tracking-widest text-rose-500 bg-rose-500/10 px-1.5 py-0.5 rounded border border-rose-500/20">Pro</span>
 </a>
 </div>

 <!-- Navigation Items -->
 <nav class="flex-1 px-4 py-6 space-y-1.5 overflow-y-auto">
 <div class="px-3 mb-2 text-xs font-semibold text-stone-500 uppercase tracking-wider">Main Menu</div>
 
 <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all duration-200 {{ $active === 'dashboard' ? 'bg-gradient-to-r from-rose-500 to-rose-600 text-white shadow-md shadow-rose-500/15' : 'text-stone-400 hover:bg-stone-800/60 hover:text-white' }}">
 <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><rect x="3" y="3" width="7" height="9" rx="1"></rect><rect x="14" y="3" width="7" height="5" rx="1"></rect><rect x="14" y="12" width="7" height="9" rx="1"></rect><rect x="3" y="16" width="7" height="5" rx="1"></rect></svg>
 Dashboard
 </a>

 <a href="{{ route('admin.orders.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all duration-200 {{ $active === 'orders' ? 'bg-gradient-to-r from-rose-500 to-rose-600 text-white shadow-md shadow-rose-500/15' : 'text-stone-400 hover:bg-stone-800/60 hover:text-white' }}">
 <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"></path></svg>
 Orders
 </a>

 <a href="{{ route('admin.reports.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all duration-200 {{ $active === 'analytics' ? 'bg-gradient-to-r from-rose-500 to-rose-600 text-white shadow-md shadow-rose-500/15' : 'text-stone-400 hover:bg-stone-800/60 hover:text-white' }}">
 <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v5.25c0 .621-.504 1.125-1.125 1.125h-2.25A1.125 1.125 0 013 18.375v-5.25zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125v-9.75zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v14.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"></path></svg>
 Analytics & Reports
 </a>

 <div class="px-3 pt-4 mb-2 text-xs font-semibold text-stone-500 uppercase tracking-wider">Management</div>

 <a href="{{ route('admin.products.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all duration-200 {{ $active === 'products' ? 'bg-gradient-to-r from-rose-500 to-rose-600 text-white shadow-md shadow-rose-500/15' : 'text-stone-400 hover:bg-stone-800/60 hover:text-white' }}">
 <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9"></path></svg>
 Products
 </a>

 <a href="{{ route('admin.customers.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all duration-200 {{ $active === 'customers' ? 'bg-gradient-to-r from-rose-500 to-rose-600 text-white shadow-md shadow-rose-500/15' : 'text-stone-400 hover:bg-stone-800/60 hover:text-white' }}">
 <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"></path></svg>
 Customers
 </a>

 <a href="{{ route('admin.settings.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all duration-200 {{ $active === 'settings' ? 'bg-gradient-to-r from-rose-500 to-rose-600 text-white shadow-md shadow-rose-500/15' : 'text-stone-400 hover:bg-stone-800/60 hover:text-white' }}">
 <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.43l-1.003.828c-.293.241-.438.613-.43.992a7.723 7.723 0 010 .255c-.008.378.137.75.43.991l1.004.827c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.94-1.11.94h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.43l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.991l-1.004-.827a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.28z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
 Settings
 </a>
 </nav>

 <!-- Sidebar Footer -->
 <div class="p-4 border-t border-stone-800 bg-stone-950/60 flex items-center gap-3">
 <img src="{{ auth()->user() ? auth()->user()->profile_photo_url : 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user() ? auth()->user()->name : 'Admin') . '&color=F43F5E&background=FFE4E6' }}" 
 alt="Admin avatar" 
 class="w-10 h-10 rounded-full border border-stone-750 object-cover">
 <div class="flex-1 min-w-0">
 <p class="text-sm font-semibold text-white truncate">{{ auth()->user() ? auth()->user()->name : 'Admin Professional' }}</p>
 <p class="text-xs text-stone-500 truncate">{{ auth()->user() ? auth()->user()->email : 'admin@shohojkena.com' }}</p>
 </div>
 </div>
 </aside>

 <!-- 2. CONTENT CONTAINER -->
 <div class="flex-1 md:pl-64 flex flex-col pb-20 md:pb-0">
 <!-- Top header bar -->
 <header class="h-16 bg-white border-b border-stone-200/80 px-6 flex items-center justify-between sticky top-0 z-20">
 <div class="flex items-center gap-3">
 <div class="md:hidden w-8 h-8 rounded-lg bg-gradient-to-tr from-rose-500 to-amber-500 flex items-center justify-center shadow-md">
 <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
 <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0112 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 013 12c0-.778.099-1.533.284-2.253"></path>
 </svg>
 </div>
 <h1 class="text-lg font-bold text-stone-850 tracking-tight">
 {{ $title }}
 </h1>
 </div>
 
 <div class="flex items-center gap-3">
 <span class="text-xs font-bold text-emerald-600 bg-emerald-50 border border-emerald-250/50 px-2 py-0.5 rounded-full flex items-center gap-1.5">
 <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span> Live Site Active
 </span>
 <img src="{{ auth()->user() ? auth()->user()->profile_photo_url : 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user() ? auth()->user()->name : 'Admin') . '&color=F43F5E&background=FFE4E6' }}" 
 alt="Admin avatar" 
 class="w-9 h-9 rounded-full border border-stone-200 object-cover md:hidden">
 </div>
 </header>

 <!-- Main slot content -->
 <main class="flex-1 p-4 sm:p-6 lg:p-8">
 {{ $slot }}
 </main>
 </div>

 <!-- 3. MOBILE BOTTOM BAR -->
 <nav class="md:hidden fixed bottom-0 left-0 right-0 h-16 bg-white/95 backdrop-blur-lg border-t border-stone-200/60 z-40 flex items-center justify-around px-2 shadow-lg shadow-stone-900/5 pb-safe">
 <a href="{{ route('admin.dashboard') }}" 
 class="flex-1 h-full flex flex-col items-center justify-center text-center transition-colors duration-150 relative min-h-[48px] min-w-[48px] {{ $active === 'dashboard' ? 'text-rose-500 font-bold' : 'text-stone-400 hover:text-stone-600' }}">
 <svg class="w-6 h-6 mb-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><rect x="3" y="3" width="7" height="9" rx="1"></rect><rect x="14" y="3" width="7" height="5" rx="1"></rect><rect x="14" y="12" width="7" height="9" rx="1"></rect><rect x="3" y="16" width="7" height="5" rx="1"></rect></svg>
 <span class="text-[10px] tracking-tight">Dashboard</span>
 @if($active === 'dashboard')
 <span class="absolute bottom-0 w-5 h-0.5 bg-rose-500 rounded-full"></span>
 @endif
 </a>

 <a href="{{ route('admin.orders.index') }}" 
 class="flex-1 h-full flex flex-col items-center justify-center text-center transition-colors duration-150 relative min-h-[48px] min-w-[48px] {{ $active === 'orders' ? 'text-rose-500 font-bold' : 'text-stone-400 hover:text-stone-600' }}">
 <svg class="w-6 h-6 mb-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"></path></svg>
 <span class="text-[10px] tracking-tight">Orders</span>
 @if($active === 'orders')
 <span class="absolute bottom-0 w-5 h-0.5 bg-rose-500 rounded-full"></span>
 @endif
 </a>

 <a href="{{ route('admin.reports.index') }}" 
 class="flex-1 h-full flex flex-col items-center justify-center text-center transition-colors duration-150 relative min-h-[48px] min-w-[48px] {{ $active === 'analytics' ? 'text-rose-500 font-bold' : 'text-stone-400 hover:text-stone-600' }}">
 <svg class="w-6 h-6 mb-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v5.25c0 .621-.504 1.125-1.125 1.125h-2.25A1.125 1.125 0 013 18.375v-5.25zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125v-9.75zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v14.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"></path></svg>
 <span class="text-[10px] tracking-tight">Analytics</span>
 @if($active === 'analytics')
 <span class="absolute bottom-0 w-5 h-0.5 bg-rose-500 rounded-full"></span>
 @endif
 </a>

 <a href="{{ route('admin.settings.index') }}" 
 class="flex-1 h-full flex flex-col items-center justify-center text-center transition-colors duration-150 relative min-h-[48px] min-w-[48px] {{ $active === 'settings' ? 'text-rose-500 font-bold' : 'text-stone-400 hover:text-stone-600' }}">
 <svg class="w-6 h-6 mb-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.43l-1.003.828c-.293.241-.438.613-.43.992a7.723 7.723 0 010 .255c-.008.378.137.75.43.991l1.004.827c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.94-1.11.94h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.43l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.991l-1.004-.827a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.28z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
 <span class="text-[10px] tracking-tight">Settings</span>
 @if($active === 'settings')
 <span class="absolute bottom-0 w-5 h-0.5 bg-rose-500 rounded-full"></span>
 @endif
 </a>

 <button type="button" @click="mobileMenuOpen = true" 
 class="flex-1 h-full flex flex-col items-center justify-center text-center text-stone-400 hover:text-stone-600 transition-colors relative min-h-[48px] min-w-[48px] focus:outline-none">
 <svg class="w-6 h-6 mb-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"></path></svg>
 <span class="text-[10px] tracking-tight">More</span>
 </button>
 </nav>

 <!-- 4. ALPINE.JS BOTTOM SHEET -->
 <div x-show="mobileMenuOpen" 
 x-cloak
 x-transition:enter="transition ease-out duration-300"
 x-transition:enter-start="opacity-0"
 x-transition:enter-end="opacity-100"
 x-transition:leave="transition ease-in duration-200"
 x-transition:leave-start="opacity-100"
 x-transition:leave-end="opacity-0"
 @click="mobileMenuOpen = false" 
 class="fixed inset-0 bg-stone-950/60 backdrop-blur-xs z-50 md:hidden">
 </div>

 <div x-show="mobileMenuOpen" 
 x-cloak
 x-transition:enter="transition ease-out duration-300 transform"
 x-transition:enter-start="translate-y-full"
 x-transition:enter-end="translate-y-0"
 x-transition:leave="transition ease-in duration-200 transform"
 x-transition:leave-start="translate-y-0"
 x-transition:leave-end="translate-y-full"
 class="fixed bottom-0 left-0 right-0 bg-white rounded-t-[2.5rem] shadow-2xl border-t border-stone-150 z-50 md:hidden max-h-[85vh] overflow-y-auto pb-8">
 
 <div class="flex flex-col items-center pt-3 pb-2 cursor-pointer" @click="mobileMenuOpen = false">
 <div class="w-12 h-1.5 bg-stone-300 rounded-full"></div>
 <span class="text-[10px] text-stone-400 font-bold uppercase tracking-widest mt-2">Swipe down or tap close</span>
 </div>

 <div class="px-6 pt-2">
 <div class="flex items-center justify-between pb-4 border-b border-stone-100">
 <h3 class="text-base font-bold text-stone-850">Quick Navigation</h3>
 <button type="button" @click="mobileMenuOpen = false" class="w-8 h-8 rounded-full bg-stone-100 flex items-center justify-center text-stone-500 hover:bg-stone-200 focus:outline-none" style="min-width:32px; min-height:32px;">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path></svg>
 </button>
 </div>

 <div class="grid grid-cols-2 gap-4 py-6">
 <a href="{{ route('admin.products.index') }}" class="flex flex-col items-center justify-center p-4 rounded-2xl border border-stone-100 bg-stone-50 hover:bg-rose-50/50 hover:border-rose-200 hover:text-rose-600 transition-all text-stone-600 min-h-[80px]">
 <div class="w-10 h-10 rounded-xl bg-rose-500/10 text-rose-500 flex items-center justify-center mb-2">
 <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9"></path></svg>
 </div>
 <span class="text-xs font-bold">Products</span>
 </a>

 <a href="{{ route('admin.categories.index') }}" class="flex flex-col items-center justify-center p-4 rounded-2xl border border-stone-100 bg-stone-50 hover:bg-rose-50/50 hover:border-rose-200 hover:text-rose-600 transition-all text-stone-600 min-h-[80px]">
 <div class="w-10 h-10 rounded-xl bg-amber-500/10 text-amber-600 flex items-center justify-center mb-2">
 <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 13.5h3.86a2.25 2.25 0 012.008 1.24l.885 1.77a2.25 2.25 0 002.007 1.24h1.98a2.25 2.25 0 002.007-1.24l.885-1.77a2.25 2.25 0 012.007-1.24h3.86m-18 0h18a2.25 2.25 0 012.25 2.25v4.5A2.25 2.25 0 0118.75 21H5.25A2.25 2.25 0 013 18.75v-4.5A2.25 2.25 0 015.25 13.5zm8.4-11.25H6.62a2.25 2.25 0 00-2.25 2.25v3.375c0 .621.504 1.125 1.125 1.125h13c.621 0 1.125-.504 1.125-1.125V4.5a2.25 2.25 0 00-2.25-2.25h-3.88l-.75-1.5H9.65l-.75 1.5z"></path></svg>
 </div>
 <span class="text-xs font-bold">Categories</span>
 </a>

 <a href="{{ route('admin.brands.index') }}" class="flex flex-col items-center justify-center p-4 rounded-2xl border border-stone-100 bg-stone-50 hover:bg-rose-50/50 hover:border-rose-200 hover:text-rose-600 transition-all text-stone-600 min-h-[80px]">
 <div class="w-10 h-10 rounded-xl bg-blue-500/10 text-blue-600 flex items-center justify-center mb-2">
 <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M9.562 3.07l5.437 9.11-5.437 9.11M3.562 3.07l5.438 9.11-5.438 9.11M14.562 3.07l5.438 9.11-5.438 9.11"></path></svg>
 </div>
 <span class="text-xs font-bold">Brands</span>
 </a>

 <a href="{{ route('admin.customers.index') }}" class="flex flex-col items-center justify-center p-4 rounded-2xl border border-stone-100 bg-stone-50 hover:bg-rose-50/50 hover:border-rose-200 hover:text-rose-600 transition-all text-stone-600 min-h-[80px]">
 <div class="w-10 h-10 rounded-xl bg-emerald-500/10 text-emerald-600 flex items-center justify-center mb-2">
 <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"></path></svg>
 </div>
 <span class="text-xs font-bold">Customers</span>
 </a>
 </div>

 <div class="space-y-3 pt-2">
 <a href="{{ route('home') }}" target="_blank" class="flex items-center justify-between w-full p-4 rounded-2xl bg-stone-50 border border-stone-150 text-stone-700 hover:bg-stone-100 font-semibold transition-colors min-h-[48px]">
 <div class="flex items-center gap-3">
 <svg class="w-5 h-5 text-stone-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"></path></svg>
 <span>Visit Storefront</span>
 </div>
 <svg class="w-4 h-4 text-stone-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"></path></svg>
 </a>
 </div>
 </div>
 </div>
</div>

@livewireScripts
</body>
</html>
