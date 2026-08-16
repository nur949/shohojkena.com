@php
    $user = auth()->user();
    $wishCount = wishlistCount();
    $ordersCount = \App\Models\Order::where('user_id', $user->id)->count();

    $navItems = [
        'dashboard' => [
            'label' => 'Dashboard',
            'route' => route('account.dashboard'),
            'icon' => '<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>',
            'badge' => null
        ],
        'orders' => [
            'label' => 'My Orders',
            'route' => route('account.orders'),
            'icon' => '<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>',
            'badge' => $ordersCount > 0 ? $ordersCount : null
        ],
        'wishlist' => [
            'label' => 'Wishlist',
            'route' => route('wishlist.index'),
            'icon' => '<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>',
            'badge' => $wishCount > 0 ? $wishCount : null
        ],
        'profile' => [
            'label' => 'Profile',
            'route' => route('account.profile'),
            'icon' => '<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>',
            'badge' => null
        ],
        'password' => [
            'label' => 'Password',
            'route' => route('account.password'),
            'icon' => '<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>',
            'badge' => null
        ],
        'settings' => [
            'label' => 'Settings',
            'route' => route('account.settings'),
            'icon' => '<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>',
            'badge' => null
        ],
    ];
@endphp

<!-- Mobile Horizontal Scroll Tabs (<1024px) -->
<div class="lg:hidden mb-6 -mx-4 px-4 overflow-x-auto scrollbar-none snap-x snap-mandatory py-1">
    <div class="inline-flex items-center gap-1.5 min-w-max p-1 bg-stone-100/80 rounded-2xl border border-stone-200/80 shadow-2xs">
        @foreach($navItems as $key => $item)
            @php $isActive = ($active ?? 'dashboard') === $key; @endphp
            <a href="{{ $item['route'] }}" 
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold transition-all snap-start select-none whitespace-nowrap {{ $isActive ? 'bg-white text-rose-600 shadow-sm border border-stone-200/80' : 'text-stone-600 hover:text-stone-900 hover:bg-white/60' }}">
                {!! $item['icon'] !!}
                <span>{{ $item['label'] }}</span>
                @if(!empty($item['badge']))
                    <span class="px-1.5 py-0.5 rounded-full text-[10px] font-extrabold {{ $isActive ? 'bg-rose-100 text-rose-700' : 'bg-stone-200 text-stone-700' }}">
                        {{ $item['badge'] }}
                    </span>
                @endif
            </a>
        @endforeach
        
        <form method="POST" action="{{ route('logout') }}" data-no-pjax class="inline-flex">
            @csrf
            <button type="submit" class="inline-flex items-center gap-1 px-3 py-2 rounded-xl text-xs font-bold text-stone-500 hover:text-rose-600 hover:bg-rose-50 transition-colors">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                <span>Logout</span>
            </button>
        </form>
    </div>
</div>

<!-- Desktop Sidebar Navigation (>=1024px) -->
<aside class="hidden lg:block">
    <div class="bg-white rounded-2xl border border-stone-200/80 shadow-2xs p-3.5 sticky top-24 space-y-3">
        <!-- User Badge Box -->
        <div class="p-3 rounded-xl bg-stone-50/80 border border-stone-200/60 flex items-center gap-3">
            <div class="w-10 h-10 rounded-full overflow-hidden shrink-0 border border-stone-200 bg-white">
                <img src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}" class="header-user-avatar w-full h-full object-cover">
            </div>
            <div class="min-w-0 flex-1">
                <p class="nav-user-name font-bold text-sm text-stone-900 truncate leading-snug">{{ $user->name }}</p>
                <p class="text-[11px] text-stone-400 truncate">{{ $user->email }}</p>
            </div>
        </div>

        <!-- Navigation Menu -->
        <nav class="space-y-1">
            @foreach($navItems as $key => $item)
                @php $isActive = ($active ?? 'dashboard') === $key; @endphp
                <a href="{{ $item['route'] }}" 
                   class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-bold transition-all {{ $isActive ? 'bg-rose-50 text-rose-600 shadow-2xs border border-rose-200/60' : 'text-stone-600 hover:text-stone-900 hover:bg-stone-50' }}">
                    <span class="flex items-center gap-2.5">
                        <span class="{{ $isActive ? 'text-rose-600' : 'text-stone-400 group-hover:text-stone-600' }}">{!! $item['icon'] !!}</span>
                        <span>{{ $item['label'] }}</span>
                    </span>
                    @if(!empty($item['badge']))
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold {{ $isActive ? 'bg-rose-200/70 text-rose-800' : 'bg-stone-100 text-stone-600 border border-stone-200' }}">
                            {{ $item['badge'] }}
                        </span>
                    @endif
                </a>
            @endforeach
        </nav>

        <!-- Logout Action -->
        <div class="pt-2 border-t border-stone-100">
            <form method="POST" action="{{ route('logout') }}" data-no-pjax onsubmit="if(window.pageCache) window.pageCache.clear();">
                @csrf
                <button type="submit" class="w-full flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-bold text-stone-500 hover:text-rose-600 hover:bg-rose-50 transition-all cursor-pointer">
                    <svg class="w-4 h-4 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    <span>Sign Out</span>
                </button>
            </form>
        </div>
    </div>
</aside>
