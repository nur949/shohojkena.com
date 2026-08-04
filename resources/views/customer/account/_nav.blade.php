@php
 $navItems = [
 'dashboard' => [
 'label' => 'Dashboard',
 'route' => route('account.dashboard'),
 'icon' => '<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>'
 ],
 'orders' => [
 'label' => 'My Orders',
 'route' => route('account.orders'),
 'icon' => '<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>'
 ],
 'wishlist' => [
 'label' => 'Wishlist',
 'route' => route('wishlist.index'),
 'icon' => '<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>'
 ],
 'profile' => [
 'label' => 'Profile',
 'route' => route('account.profile'),
 'icon' => '<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>'
 ],
 'password' => [
 'label' => 'Change Password',
 'route' => route('account.password'),
 'icon' => '<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2m-2 4h.01M19 12a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>'
 ],
 'settings' => [
 'label' => 'Settings',
 'route' => route('account.settings'),
 'icon' => '<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>'
 ],
 ];
@endphp

<div class="lg:hidden mb-6 overflow-x-auto whitespace-nowrap -mx-4 px-4 py-1">
 <div class="inline-flex gap-2">
 @foreach($navItems as $key => $item)
 <a href="{{ $item['route'] }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-full text-xs font-semibold border transition-all {{ ($active ?? 'dashboard') === $key ? 'bg-rose-700 text-white border-rose-700 shadow-sm shadow-rose-200' : 'bg-white text-stone-600 border-stone-200 hover:bg-stone-50' }}" style="{{ ($active ?? 'dashboard') === $key ? 'background-color: #be123c; border-color: #be123c; color: #ffffff;' : '' }}">
 {!! $item['icon'] !!} {{ $item['label'] }}
 </a>
 @endforeach
 <form method="POST" action="{{ route('logout') }}" data-no-pjax class="inline" onsubmit="if(window.pageCache) window.pageCache.clear();">
 @csrf
 <button type="submit" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-full text-xs font-semibold bg-white text-rose-700 border border-stone-200 hover:bg-rose-50 transition-colors">
 <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
 Logout
 </button>
 </form>
 </div>
</div>

<aside class="hidden lg:block">
 <div class="card p-2 sticky top-24">
 <div class="px-4 py-3 border-b border-stone-100 mb-1">
 <p class="nav-user-name font-bold text-stone-800">{{ auth()->user()->name }}</p>
 <p class="text-xs text-stone-400 truncate">{{ auth()->user()->email }}</p>
 </div>
 <nav class="space-y-0.5">
 @foreach($navItems as $key => $item)
 <a href="{{ $item['route'] }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition-colors {{ ($active ?? 'dashboard') === $key ? 'bg-rose-50 text-rose-700 font-bold' : 'text-stone-600 hover:bg-stone-50' }}" style="{{ ($active ?? 'dashboard') === $key ? 'background-color: #fff1f2; color: #be123c;' : '' }}">
 {!! $item['icon'] !!} {{ $item['label'] }}
 </a>
 @endforeach
 </nav>
 <div class="border-t border-stone-100 mt-1 pt-1">
 <form method="POST" action="{{ route('logout') }}" data-no-pjax onsubmit="if(window.pageCache) window.pageCache.clear();">
 @csrf
 <button type="submit" class="w-full flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium text-rose-700 hover:bg-rose-50 transition-colors">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
 Logout
 </button>
 </form>
 </div>
 </div>
</aside>
