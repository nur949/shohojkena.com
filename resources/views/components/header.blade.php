<header x-data="{ 
  mobileMenuOpen: false, 
  categories: [], 
  categoriesLoaded: false, 
  categoriesLoading: false,
  fetchCategories() {
    if (this.categoriesLoaded) return;
    this.categoriesLoading = true;
    fetch('{{ route('categories.ajax') }}')
      .then(res => res.json())
      .then(data => {
        this.categories = data;
        this.categoriesLoaded = true;
        this.categoriesLoading = false;
      })
      .catch(() => { this.categoriesLoading = false; });
  }
}" class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-stone-100 shadow-sm sticky-header">
 <div class="container-app">
  <div class="flex items-center justify-between h-16 gap-4">
   <!-- Logo -->
   <a href="{{ route('home') }}" class="flex items-center gap-2 shrink-0">
     @if(getSetting('site_logo'))
     <img src="{{ asset('storage/' . getSetting('site_logo')) }}" alt="{{ getSetting('site_name', 'ShohojKena') }}" class="h-7 sm:h-8 w-auto object-contain">
     @else
     <span class="text-xl sm:text-2xl font-display font-black text-stone-950 tracking-tight">{{ getSetting('site_name', 'ShohojKena') }}<span class="text-rose-600">.</span></span>
     @endif
   </a>

  <!-- Search bar (desktop) -->
  <form action="{{ route('search') }}" method="GET" class="hidden md:flex flex-1 max-w-xl mx-4"
  x-data="{ 
  query: '{{ request('q') }}', 
  suggestions: [], 
  show: false,
  loading: false,
  searchCache: {},
  fetchSuggestions() {
  const q = this.query.trim().toLowerCase();
  if (q.length < 2) {
  this.suggestions = [];
  this.show = false;
  return;
  }
  if (this.searchCache[q]) {
  this.suggestions = this.searchCache[q];
  this.show = true;
  return;
  }
  this.loading = true;
  fetch('{{ route('search.ajax') }}?q=' + encodeURIComponent(q))
  .then(res => res.json())
  .then(data => {
  this.searchCache[q] = data;
  this.suggestions = data;
  this.show = true;
  this.loading = false;
  })
  .catch(() => { this.loading = false; });
  }
  }"
  @click.away="show = false"
  >
  <div class="relative w-full">
  <input type="text" name="q" x-model="query" @input.debounce.150ms="fetchSuggestions()" @focus="if(query.trim().length >= 2) fetchSuggestions()" placeholder="Search products or brands..."
  class="input pl-4 pr-12 py-2.5 rounded-full bg-stone-100 border-transparent focus:bg-white" autocomplete="off">
  <button type="submit" aria-label="Search" class="absolute right-1 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-rose-500 text-white flex items-center justify-center hover:bg-rose-600 transition-all">
  <svg x-show="!loading" xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
  <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
  </svg>
  <svg x-show="loading" x-cloak class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
  </svg>
  </button>
  <!-- Suggestions container -->
  <div x-show="show && (loading || suggestions.length > 0)" x-transition
  class="absolute left-0 right-0 top-full mt-2.5 bg-white rounded-2xl shadow-2xl border border-stone-200 overflow-hidden z-50"
  style="display: none;"
  >
  <!-- Loading Skeleton -->
  <div x-show="loading" class="p-4 space-y-3">
  <div class="flex items-center gap-3 animate-pulse">
  <div class="w-12 h-12 rounded-xl skeleton-shimmer flex-shrink-0"></div>
  <div class="flex-1 space-y-2">
  <div class="h-3.5 skeleton-shimmer rounded w-3/4"></div>
  <div class="h-3 skeleton-shimmer rounded w-1/2"></div>
  </div>
  </div>
  <div class="flex items-center gap-3 animate-pulse">
  <div class="w-12 h-12 rounded-xl skeleton-shimmer flex-shrink-0"></div>
  <div class="flex-1 space-y-2">
  <div class="h-3.5 skeleton-shimmer rounded w-2/3"></div>
  <div class="h-3 skeleton-shimmer rounded w-1/3"></div>
  </div>
  </div>
  </div>
  <!-- Results List -->
  <div x-show="!loading" class="py-2 divide-y divide-stone-100 max-h-[380px] overflow-y-auto">
  <template x-for="item in suggestions" :key="item.id">
  <a :href="item.url" class="flex items-center gap-4 px-5 py-3 hover:bg-stone-50 transition-colors text-left block group">
  <img :src="item.image" :alt="item.name" class="w-14 h-14 object-cover rounded-xl border border-stone-200 flex-shrink-0 shadow-sm group-hover:scale-105 transition-transform duration-200">
  <div class="flex-1 min-w-0">
  <p class="text-[10px] font-bold text-stone-600 uppercase tracking-wider mb-0.5" x-text="item.brand"></p>
  <div class="text-sm font-bold text-stone-850 group-hover:text-rose-500 transition-colors truncate" x-text="item.name"></div>
  <div class="flex items-center gap-2.5 mt-0.5">
  <span class="text-sm font-extrabold text-rose-500" x-text="item.price"></span>
  <template x-if="item.original_price">
  <span class="text-xs line-through text-stone-600 font-semibold" x-text="item.original_price"></span>
  </template>
  </div>
  </div>
  </a>
  </template>
  </div>
  <div x-show="!loading && suggestions.length > 0" class="bg-stone-50 border-t border-stone-100 p-3 text-center">
  <a :href="'{{ route('search') }}?q=' + encodeURIComponent(query)" class="text-xs font-bold text-rose-500 hover:text-rose-650 transition-colors">
  View all results for "<span x-text="query"></span>" →
  </a>
  </div>
  </div>
  </div>
  </form>

  <!-- Nav links (desktop) -->
  <nav class="hidden lg:flex items-center gap-6 text-sm font-medium text-stone-700">
  <div class="relative" 
  x-data="{ open: false }" 
  @click.away="open = false"
  @mouseenter="open = true; fetchCategories()"
  @mouseleave="open = false"
  >
  <button @click="open = !open; if(open) fetchCategories();" class="flex items-center gap-1 hover:text-rose-500 py-2 focus:outline-none">
  Categories
  <svg class="w-4 h-4 transition-transform duration-200" :class="{'rotate-180': open}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
  <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
  </svg>
  </button>
  <div x-show="open" 
  x-transition:enter="transition ease-out duration-300" 
  x-transition:enter-start="opacity-0 translate-y-3 scale-95" 
  x-transition:enter-end="opacity-100 translate-y-0 scale-100" 
  x-transition:leave="transition ease-in duration-200" 
  x-transition:leave-start="opacity-100 translate-y-0 scale-100" 
  x-transition:leave-end="opacity-0 translate-y-3 scale-95"
  class="absolute left-1/2 -translate-x-1/2 top-full pt-2 z-50" 
  style="display: none;"
  >
  <div class="bg-white rounded-2xl shadow-xl border border-stone-100/80 p-4 w-[360px]">
  <div x-show="categoriesLoading" class="flex items-center justify-center py-8">
  <svg class="animate-spin h-6 w-6 text-rose-500" fill="none" viewBox="0 0 24 24">
  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
  </svg>
  </div>
  <div x-show="!categoriesLoading">
  <div class="grid grid-cols-2 gap-2">
  <template x-for="cat in categories" :key="cat.id">
  <a :href="cat.url" class="flex items-center gap-2.5 p-2 rounded-xl hover:bg-rose-50/70 group transition-all duration-200">
  <div class="w-10 h-10 rounded-lg overflow-hidden bg-rose-50 flex-shrink-0 flex items-center justify-center border border-rose-100/30 group-hover:scale-105 transition-transform duration-200">
  <template x-if="cat.image">
  <img :src="cat.image" :alt="cat.name" class="w-full h-full object-cover">
  </template>
  <template x-if="!cat.image">
  <svg class="w-5 h-5 text-rose-400 group-hover:text-rose-500 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
  <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
  </svg>
  </template>
  </div>
  <span class="text-xs font-semibold text-stone-700 group-hover:text-rose-650 transition-colors truncate" x-text="cat.name"></span>
  </a>
  </template>
  </div>
  <div class="mt-3 pt-3 border-t border-stone-100 flex justify-center">
  <a href="{{ route('products.index') }}" class="text-xs font-bold text-rose-500 hover:text-rose-650 transition-colors flex items-center gap-1 group">
  View All Categories 
  <svg class="w-3.5 h-3.5 transform group-hover:translate-x-0.5 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
  <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
  </svg>
  </a>
  </div>
  </div>
  </div>
  </div>
  </div>
  <a href="{{ route('products.index') }}" class="hover:text-rose-500">All Products</a>
  @php $headerLandingPages = \App\Models\LandingPage::where('status', true)->get(); @endphp
  @if($headerLandingPages->count() > 0)
  <div class="relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
  <button class="hover:text-rose-500 flex items-center gap-1 font-bold text-rose-600">
  <span>🔥 Special Deals</span>
  <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
  </button>
  <div x-show="open" x-cloak class="absolute left-0 top-full mt-1 w-60 bg-white rounded-2xl shadow-2xl border border-stone-200 py-2 z-50">
  @foreach($headerLandingPages as $lp)
  <a href="{{ route('landing.show', $lp->slug) }}" class="flex items-center gap-2 px-4 py-2.5 text-xs font-bold text-stone-800 hover:bg-rose-50 hover:text-rose-600 transition-colors">
  <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
  <span class="truncate">{{ $lp->title }}</span>
  </a>
  @endforeach
  </div>
  </div>
  @endif
  <a href="{{ route('page.about') }}" class="hover:text-rose-500">About Us</a>
  <a href="{{ route('page.contact') }}" class="hover:text-rose-500">Contact Us</a>
  </nav>

  <!-- Icons -->
  <div class="flex items-center gap-1 sm:gap-2 shrink-0">
  <!-- Wishlist -->
  <a href="{{ route('wishlist.index') }}" class="relative p-2 rounded-full hover:bg-stone-100 transition-colors" title="Wishlist">
  <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" class="text-stone-700 hover:text-rose-500">
  <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
  </svg>
  @if(wishlistCount() > 0)
  <span class="absolute -top-0.5 -right-0.5 bg-rose-500 text-white text-[10px] font-bold w-4 h-4 rounded-full flex items-center justify-center">{{ wishlistCount() }}</span>
  @endif
  </a>

  <!-- Cart -->
  <a href="{{ route('cart.index') }}" onclick="event.preventDefault(); event.stopPropagation(); window.dispatchEvent(new CustomEvent('open-cart'));" class="relative p-2 rounded-full hover:bg-stone-100 transition-colors" title="Cart" aria-label="Cart">
  <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" class="text-stone-700 hover:text-rose-500">
  <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
  </svg>
  @if(cartCount() > 0)
  <span class="absolute -top-0.5 -right-0.5 bg-rose-500 text-white text-[10px] font-bold w-4 h-4 rounded-full flex items-center justify-center">{{ cartCount() }}</span>
  @endif
  </a>

  @auth
  <div class="relative" x-data="{ open: false }" @click.away="open = false">
  <button @click="open = !open" aria-label="User Account Menu" class="flex items-center gap-1 p-1.5 rounded-full hover:bg-stone-100 transition-colors">
  @if(auth()->user()->avatar)
  <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}" class="header-user-avatar w-8 h-8 rounded-full object-cover border border-stone-200">
  @else
  <div class="header-user-avatar-placeholder w-8 h-8 rounded-full bg-rose-100 text-rose-600 font-semibold flex items-center justify-center text-sm">
  {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
  </div>
  @endif
  </button>
  <div x-show="open" x-transition class="absolute right-0 top-full pt-2 z-50" style="display: none;">
  <div class="bg-white rounded-xl shadow-xl border border-stone-100 py-2 w-52">
  <div class="px-4 py-2 border-b border-stone-100">
  <p class="header-user-name font-semibold text-sm text-stone-800 truncate">{{ auth()->user()->name }}</p>
  <p class="text-xs text-stone-500 truncate">{{ auth()->user()->email }}</p>
  </div>
  <a href="{{ route('account.dashboard') }}" class="flex items-center gap-2.5 px-4 py-2 text-sm text-stone-700 hover:bg-rose-50 hover:text-rose-650 transition-colors">
  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
  Dashboard
  </a>
  <a href="{{ route('account.orders') }}" class="flex items-center gap-2.5 px-4 py-2 text-sm text-stone-700 hover:bg-rose-50 hover:text-rose-650 transition-colors">
  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
  My Orders
  </a>
  <a href="{{ route('account.profile') }}" class="flex items-center gap-2.5 px-4 py-2 text-sm text-stone-700 hover:bg-rose-50 hover:text-rose-650 transition-colors">
  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
  Profile
  </a>
  @if(auth()->user()->is_admin)
  <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 px-4 py-2 text-sm text-stone-700 hover:bg-rose-50 hover:text-rose-650 transition-colors">
  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
  Admin Panel
  </a>
  @endif
  <div class="border-t border-stone-100 mt-1"></div>
  <form method="POST" action="{{ route('logout') }}" data-no-pjax onsubmit="if(window.pageCache) window.pageCache.clear();">
  @csrf
  <button type="submit" class="flex w-full items-center gap-2.5 px-4 py-2 text-sm hover:bg-rose-50 hover:text-rose-650 text-rose-500 transition-colors">
  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
  Logout
  </button>
  </form>
  </div>
  </div>
  </div>
  @else
  <!-- Guest User Account Dropdown Icon -->
  <div class="relative" x-data="{ open: false }" @click.away="open = false">
  <button @click="open = !open" aria-label="Account Login or Register" class="p-2 rounded-full hover:bg-stone-100 text-stone-700 hover:text-rose-600 transition-colors flex items-center justify-center cursor-pointer" title="Account">
  <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
  <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
  </svg>
  </button>
  
  <div x-show="open" 
  x-transition:enter="transition ease-out duration-200"
  x-transition:enter-start="opacity-0 scale-95"
  x-transition:enter-end="opacity-100 scale-100"
  x-transition:leave="transition ease-in duration-150"
  x-transition:leave-start="opacity-100 scale-100"
  x-transition:leave-end="opacity-0 scale-95"
  class="absolute right-0 top-full pt-2 z-50 min-w-[190px]" 
  style="display: none;">
  <div class="bg-white rounded-2xl shadow-xl border border-stone-200/80 p-3.5 space-y-2">
  <a href="{{ route('login') }}" class="btn-outline btn-sm w-full text-center flex items-center justify-center gap-2">
  <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l3 3m0 0l-3 3m3-3H2.25"/></svg>
  Login
  </a>
  <a href="{{ route('register') }}" class="btn-primary btn-sm w-full text-center flex items-center justify-center gap-2">
  <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM4 19.235v-.11a6.375 6.375 0 0112.75 0v.109A12.318 12.318 0 0110.374 21c-2.331 0-4.512-.645-6.374-1.765z"/></svg>
  Register
  </a>
  </div>
  </div>
  </div>
  @endauth

  <!-- Mobile menu toggle -->
  <button @click="mobileMenuOpen = !mobileMenuOpen; if(mobileMenuOpen) fetchCategories();" class="lg:hidden p-2 rounded-full hover:bg-stone-100 text-stone-800 transition-colors flex items-center justify-center cursor-pointer" title="Menu" aria-label="Toggle Mobile Menu">
    <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
      <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
    </svg>
  </button>
  </div>

  </div>
  </div>

  <!-- Mobile search (Inline bar visible directly on mobile) -->
  <form action="{{ route('search') }}" method="GET" class="md:hidden pb-3"
        x-data="{ 
            query: '{{ request('q') }}', 
            suggestions: [], 
            show: false,
            loading: false,
            searchCache: {},
            fetchSuggestions() {
                const q = this.query.trim().toLowerCase();
                if (q.length < 2) {
                    this.suggestions = [];
                    this.show = false;
                    return;
                }
                if (this.searchCache[q]) {
                    this.suggestions = this.searchCache[q];
                    this.show = true;
                    return;
                }
                this.loading = true;
                fetch('{{ route('search.ajax') }}?q=' + encodeURIComponent(q))
                    .then(res => res.json())
                    .then(data => {
                        this.searchCache[q] = data;
                        this.suggestions = data;
                        this.show = true;
                        this.loading = false;
                    })
                    .catch(() => { this.loading = false; });
            }
        }"
        @click.away="show = false"
  >
      <div class="relative w-full">
          <input type="text" name="q" x-model="query" @input.debounce.150ms="fetchSuggestions()" @focus="if(query.trim().length >= 2) fetchSuggestions()" placeholder="Search products or brands..." class="input pl-4 pr-12 py-2.5 rounded-full bg-stone-100 border-transparent focus:bg-white text-sm" autocomplete="off">
          <button type="submit" aria-label="Search" class="absolute right-1 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-rose-500 text-white flex items-center justify-center hover:bg-rose-600 transition-all">
              <svg x-show="!loading" xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
              </svg>
              <svg x-show="loading" x-cloak class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
              </svg>
          </button>
          <!-- Suggestions container -->
          <div x-show="show && (loading || suggestions.length > 0)" x-transition
               class="absolute left-0 right-0 top-full mt-2 bg-white rounded-2xl shadow-2xl border border-stone-200 overflow-hidden z-50"
               style="display: none;"
          >
              <!-- Loading Skeleton -->
              <div x-show="loading" class="p-4 space-y-3">
                  <div class="flex items-center gap-3 animate-pulse">
                      <div class="w-10 h-10 rounded-xl bg-stone-200 shrink-0"></div>
                      <div class="flex-1 space-y-2">
                          <div class="h-3.5 bg-stone-200 rounded w-3/4"></div>
                          <div class="h-3 bg-stone-200 rounded w-1/2"></div>
                      </div>
                  </div>
              </div>
              <!-- Results List -->
              <div x-show="!loading" class="py-2 divide-y divide-stone-100 max-h-[380px] overflow-y-auto">
                  <template x-for="item in suggestions" :key="item.id">
                      <a :href="item.url" class="flex items-center gap-3 px-4 py-2.5 hover:bg-stone-50 transition-colors text-left block group">
                          <img :src="item.image" :alt="item.name" class="w-10 h-10 object-cover rounded-lg border border-stone-200 shrink-0">
                          <div class="flex-1 min-w-0">
                              <p class="text-[10px] font-bold text-stone-600 uppercase tracking-wider mb-0.5" x-text="item.brand"></p>
                              <div class="text-sm font-bold text-stone-850 group-hover:text-rose-500 transition-colors truncate" x-text="item.name"></div>
                              <div class="flex items-center gap-2 mt-0.5">
                                  <span class="text-xs font-extrabold text-rose-500" x-text="item.price"></span>
                                  <template x-if="item.original_price">
                                      <span class="text-[10px] line-through text-stone-600 font-semibold" x-text="item.original_price"></span>
                                  </template>
                              </div>
                          </div>
                      </a>
                  </template>
              </div>
              <div x-show="!loading && suggestions.length > 0" class="bg-stone-50 border-t border-stone-100 p-2.5 text-center">
                  <a :href="'{{ route('search') }}?q=' + encodeURIComponent(query)" class="text-xs font-bold text-rose-500 hover:text-rose-650 transition-colors">
                      View all results for "<span x-text="query"></span>" →
                  </a>
              </div>
          </div>
      </div>
  </form>

  <!-- Mobile menu -->
  <div id="mobile-menu" x-show="mobileMenuOpen" x-transition class="lg:hidden border-t border-stone-100 bg-white" style="display: none;">
  <div class="container-app py-4 space-y-1">
  <a href="{{ route('products.index') }}" class="block px-3 py-2 rounded-lg hover:bg-rose-50 font-medium">All Products</a>
  <div x-show="categoriesLoading" class="py-2 pl-6 flex items-center gap-2 text-stone-650 text-xs">
  <svg class="animate-spin h-4 w-4 text-rose-500" fill="none" viewBox="0 0 24 24">
  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
  </svg>
  <span>Loading categories...</span>
  </div>
  <template x-for="cat in categories" :key="cat.id">
  <a :href="cat.url" class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-rose-50 text-stone-600 pl-6 group transition-colors">
  <div class="w-8 h-8 rounded-lg overflow-hidden bg-rose-50 flex-shrink-0 flex items-center justify-center border border-rose-100/30">
  <template x-if="cat.image">
  <img :src="cat.image" :alt="cat.name" class="w-full h-full object-cover">
  </template>
  <template x-if="!cat.image">
  <svg class="w-4.5 h-4.5 text-rose-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
  <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
  </svg>
  </template>
  </div>
  <span class="text-sm font-semibold text-stone-700 group-hover:text-rose-650 transition-colors" x-text="cat.name"></span>
  </a>
  </template>
  <div class="border-t border-stone-100 my-2"></div>
  <a href="{{ route('page.about') }}" class="block px-3 py-2 rounded-lg hover:bg-rose-50">About Us</a>
  <a href="{{ route('page.contact') }}" class="block px-3 py-2 rounded-lg hover:bg-rose-50">Contact Us</a>
  
  <div class="border-t border-stone-100 my-2"></div>
  @guest
  <div class="flex gap-2 pt-2">
  <a href="{{ route('login') }}" class="btn-outline btn-sm flex-1">Login</a>
  <a href="{{ route('register') }}" class="btn-primary btn-sm flex-1">Register</a>
  </div>
  @else
  <div class="flex flex-col gap-1 pt-1">
  <div class="px-3 py-1.5 border-b border-stone-100 mb-1">
  <p class="text-xs text-stone-600 font-bold uppercase tracking-wider">Account</p>
  <p class="header-user-name text-sm font-bold text-stone-850 truncate mt-0.5">{{ auth()->user()->name }}</p>
  </div>
  <a href="{{ route('account.profile') }}" class="flex items-center gap-2.5 px-3 py-2 text-sm text-stone-700 hover:bg-rose-50 hover:text-rose-650 rounded-xl transition-all font-semibold">
  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
  Profile
  </a>
  @if(auth()->user()->is_admin)
  <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 px-3 py-2 text-sm text-stone-700 hover:bg-rose-50 hover:text-rose-650 rounded-xl transition-all font-semibold">
  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
  Admin Panel
  </a>
  @endif
  <div class="border-t border-stone-100 my-1"></div>
  <form method="POST" action="{{ route('logout') }}" data-no-pjax class="block" onsubmit="if(window.pageCache) window.pageCache.clear();">
  @csrf
  <button type="submit" class="flex w-full items-center gap-2.5 px-3 py-2 text-sm text-rose-500 hover:bg-rose-50 rounded-xl transition-all font-semibold">
  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
  Logout
  </button>
  </form>
  </div>
  @endguest
  </div>
  </div>
</header>
