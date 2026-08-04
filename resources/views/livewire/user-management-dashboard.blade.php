<div class="space-y-6">
 <!-- Header Controls (Thumb Optimized & High Contrast) -->
 <div class="bg-white rounded-2xl p-5 border border-stone-200/80 shadow-xs space-y-4">
 
 <!-- Search bar - Min 48px height, clear input icon -->
 <div class="relative">
 <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
 <svg class="h-5 w-5 text-stone-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
 <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.602 10.602z"></path>
 </svg>
 </div>
 
 <input type="text" 
 wire:model.live.debounce.300ms="search" 
 placeholder="Search by name, email, or phone..." 
 class="w-full pl-11 pr-12 py-3.5 rounded-xl border border-stone-200 focus:outline-none focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 bg-stone-50/50 hover:bg-stone-50 transition-all text-base text-stone-850 font-medium placeholder-stone-400 min-h-[48px] shadow-inner-sm"
 autocapitalize="none"
 autocorrect="off"
 inputmode="search">

 <!-- Clear search button -->
 @if($search)
 <button type="button" 
 wire:click="$set('search', '')" 
 class="absolute inset-y-0 right-0 pr-4 flex items-center text-stone-400 hover:text-rose-500 transition-colors focus:outline-none min-h-[48px] min-w-[48px] justify-center">
 <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path></svg>
 </button>
 @endif
 </div>

 <!-- Horizontal Scrollable Tabs / Filtering (Mobile Thumb friendly) -->
 <div class="flex items-center gap-2 overflow-x-auto scrollbar-none -mx-5 px-5 md:mx-0 md:px-0 pb-1">
 <!-- All Users -->
 <button type="button" 
 wire:click="$set('status', 'all')"
 class="flex-shrink-0 px-5 py-3 rounded-full text-sm font-bold border transition-all duration-200 min-h-[48px] min-w-[80px] flex items-center justify-center {{ $status === 'all' ? 'bg-stone-900 border-stone-900 text-white shadow-md' : 'bg-white border-stone-200 text-stone-600 hover:border-stone-300' }}">
 All Users
 <span class="ml-1.5 px-2 py-0.5 rounded-full text-xs {{ $status === 'all' ? 'bg-stone-800 text-white' : 'bg-stone-100 text-stone-500' }}">
 {{ \App\Models\User::count() }}
 </span>
 </button>

 <!-- Active -->
 <button type="button" 
 wire:click="$set('status', 'active')"
 class="flex-shrink-0 px-5 py-3 rounded-full text-sm font-bold border transition-all duration-200 min-h-[48px] min-w-[80px] flex items-center justify-center {{ $status === 'active' ? 'bg-emerald-600 border-emerald-600 text-white shadow-md' : 'bg-white border-stone-200 text-stone-600 hover:border-emerald-200 hover:text-emerald-600' }}">
 Active
 <span class="ml-1.5 px-2 py-0.5 rounded-full text-xs {{ $status === 'active' ? 'bg-emerald-700/80 text-white' : 'bg-emerald-50 text-emerald-600' }}">
 {{ \App\Models\User::where('status', 1)->count() }}
 </span>
 </button>

 <!-- Suspended -->
 <button type="button" 
 wire:click="$set('status', 'suspended')"
 class="flex-shrink-0 px-5 py-3 rounded-full text-sm font-bold border transition-all duration-200 min-h-[48px] min-w-[80px] flex items-center justify-center {{ $status === 'suspended' ? 'bg-rose-600 border-rose-600 text-white shadow-md' : 'bg-white border-stone-200 text-stone-600 hover:border-rose-200 hover:text-rose-600' }}">
 Suspended
 <span class="ml-1.5 px-2 py-0.5 rounded-full text-xs {{ $status === 'suspended' ? 'bg-rose-700/80 text-white' : 'bg-rose-50 text-rose-600' }}">
 {{ \App\Models\User::where('status', 0)->count() }}
 </span>
 </button>

 <!-- Clear filters (shows only when filters applied) -->
 @if($search || $status !== 'all')
 <button type="button" 
 wire:click="clearFilters"
 class="text-xs font-bold text-rose-500 hover:text-rose-600 px-3 py-2 rounded-lg transition-colors flex items-center gap-1 ml-auto min-h-[48px]">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99"></path></svg>
 Reset Filters
 </button>
 @endif
 </div>
 </div>

 <!-- DATA CONTAINER (SKELETON SWITCH) -->
 <div class="relative min-h-[250px]">
 
 <!-- 2. BEAUTIFUL SKELETON LOADER -->
 <!-- Shown only while Livewire is fetching data (wire:loading) -->
 <div wire:loading.delay.shortest class="absolute inset-0 bg-stone-50/70 z-10">
 <!-- Desktop Table Skeleton (Hidden on Mobile) -->
 <div class="hidden md:block overflow-hidden bg-white rounded-2xl border border-stone-150 shadow-xs">
 <div class="h-12 bg-stone-50 border-b border-stone-100 flex items-center px-6">
 <div class="h-3 w-28 bg-stone-200 rounded-full animate-pulse"></div>
 <div class="h-3 w-40 bg-stone-200 rounded-full animate-pulse ml-28"></div>
 <div class="h-3 w-20 bg-stone-200 rounded-full animate-pulse ml-32"></div>
 <div class="h-3 w-24 bg-stone-200 rounded-full animate-pulse ml-24"></div>
 <div class="h-3 w-10 bg-stone-200 rounded-full animate-pulse ml-auto"></div>
 </div>
 <div class="divide-y divide-stone-100">
 @for($i = 0; $i < 5; $i++)
 <div class="p-6 flex items-center px-6">
 <div class="flex items-center gap-3">
 <div class="w-10 h-10 rounded-full bg-stone-200 animate-pulse"></div>
 <div class="space-y-2">
 <div class="h-3.5 w-32 bg-stone-200 rounded-full animate-pulse"></div>
 <div class="h-2.5 w-16 bg-stone-150 rounded-full animate-pulse"></div>
 </div>
 </div>
 <div class="h-3 w-44 bg-stone-200 rounded-full animate-pulse ml-20"></div>
 <div class="h-6 w-20 bg-stone-200 rounded-full animate-pulse ml-16"></div>
 <div class="h-4 w-16 bg-stone-200 rounded-full animate-pulse ml-20"></div>
 <div class="w-10 h-10 rounded-full bg-stone-100 animate-pulse ml-auto"></div>
 </div>
 @endfor
 </div>
 </div>

 <!-- Mobile Card Stack Skeleton (Hidden on Desktop) -->
 <div class="md:hidden space-y-4">
 @for($i = 0; $i < 3; $i++)
 <div class="bg-white rounded-2xl p-5 border border-stone-150 shadow-xs flex items-start gap-4">
 <div class="w-12 h-12 rounded-full bg-stone-200 animate-pulse flex-shrink-0"></div>
 <div class="flex-1 space-y-3 min-w-0">
 <div class="flex justify-between items-center">
 <div class="h-4 w-32 bg-stone-200 rounded-full animate-pulse"></div>
 <div class="h-6 w-6 bg-stone-100 rounded-full animate-pulse"></div>
 </div>
 <div class="h-3.5 w-44 bg-stone-150 rounded-full animate-pulse"></div>
 <div class="pt-3 border-t border-stone-100 flex items-center gap-2">
 <div class="h-5 w-16 bg-stone-200 rounded-full animate-pulse"></div>
 <div class="h-4 w-12 bg-stone-150 rounded-full animate-pulse"></div>
 <div class="h-3.5 w-24 bg-stone-100 rounded-full animate-pulse ml-auto"></div>
 </div>
 </div>
 </div>
 @endfor
 </div>
 </div>

 <!-- 3. ACTUAL USERS LIST -->
 <!-- Loaded dynamically. Faded/hidden when loading for seamless replacement -->
 <div wire:loading.class="opacity-15 pointer-events-none" class="transition-opacity duration-200">
 <div class="w-full">
 <!-- Desktop View Table (Uses adaptive columns) -->
 <div class="hidden md:block overflow-hidden bg-white rounded-2xl border border-stone-200 shadow-sm">
 <table class="w-full text-left border-collapse">
 <thead>
 <tr class="bg-stone-50 border-b border-stone-200/80 text-stone-500 text-xs font-bold uppercase tracking-wider">
 <th class="p-4 pl-6">User</th>
 <th class="p-4">Email</th>
 <th class="p-4">Status</th>
 <th class="p-4">Role</th>
 <th class="p-4">Joined Date</th>
 <th class="p-4 pr-6 text-right">Actions</th>
 </tr>
 </thead>
 <tbody class="divide-y divide-stone-100 text-sm text-stone-700">
 @forelse($users as $user)
 <tr class="hover:bg-stone-50/50 transition-colors">
 <td class="p-4 pl-6">
 <div class="flex items-center gap-3">
 <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&color=F43F5E&background=FFE4E6" 
 alt="{{ $user->name }}" 
 class="w-10 h-10 rounded-full border border-stone-200 object-cover">
 <div>
 <p class="font-bold text-stone-900 leading-snug">{{ $user->name }}</p>
 <p class="text-xs text-stone-400">ID: #{{ str_pad($user->id, 5, '0', STR_PAD_LEFT) }}</p>
 </div>
 </div>
 </td>
 <td class="p-4">
 <span class="text-stone-650 font-medium">{{ $user->email }}</span>
 </td>
 <td class="p-4">
 <button type="button" 
 wire:click="toggleUserStatus({{ $user->id }})"
 wire:confirm="Are you sure you want to change this user's status?"
 class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold border transition-all duration-150 focus:outline-none {{ $user->status ? 'bg-emerald-50 text-emerald-700 border-emerald-200 hover:bg-emerald-100/60' : 'bg-rose-50 text-rose-700 border-rose-200 hover:bg-rose-100/60' }}"
 title="Click to toggle status">
 <span class="w-1.5 h-1.5 rounded-full mr-1.5 {{ $user->status ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
 {{ $user->status ? 'Active' : 'Suspended' }}
 </button>
 </td>
 <td class="p-4">
 <span class="px-2 py-0.5 rounded text-xs font-bold bg-stone-100 text-stone-600 uppercase tracking-wide">
 {{ $user->role }}
 </span>
 </td>
 <td class="p-4 text-stone-500">
 {{ $user->created_at ? $user->created_at->format('M d, Y') : 'Jul 11, 2026' }}
 </td>
 <td class="p-4 pr-6 text-right">
 <div class="relative inline-block text-left" x-data="{ open: false }" @click.outside="open = false">
 <button type="button" @click="open = !open" 
 class="w-10 h-10 rounded-full hover:bg-stone-100 flex items-center justify-center text-stone-500 hover:text-stone-850 transition-colors focus:outline-none" style="min-width: 40px; min-height: 40px;">
 <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M12 8c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm0 2c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zm0 6c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2z"></path></svg>
 </button>
 
 <div x-show="open" 
 x-cloak
 x-transition:enter="transition ease-out duration-100"
 x-transition:enter-start="opacity-0 scale-95"
 x-transition:enter-end="opacity-100 scale-100"
 x-transition:leave="transition ease-in duration-75"
 x-transition:leave-start="opacity-100 scale-100"
 x-transition:leave-end="opacity-0 scale-95"
 class="absolute right-0 mt-1 w-36 rounded-xl bg-white border border-stone-200 shadow-lg py-1 z-30">
 <a href="#" class="block px-4 py-2 text-sm text-stone-700 hover:bg-stone-50">View Details</a>
 <a href="#" class="block px-4 py-2 text-sm text-stone-700 hover:bg-stone-50">Edit User</a>
 <div class="border-t border-stone-100 my-1"></div>
 <button type="button" class="w-full text-left block px-4 py-2 text-sm text-rose-600 hover:bg-rose-50 font-bold">Delete</button>
 </div>
 </div>
 </td>
 </tr>
 @empty
 <tr>
 <td colspan="6" class="p-8 text-center text-stone-400">
 No users found. Try adjusting search or filter.
 </td>
 </tr>
 @endforelse
 </tbody>
 </table>
 </div>

 <!-- Mobile Card Stack View (Morphs structure completely) -->
 <div class="md:hidden space-y-4">
 @forelse($users as $user)
 <div class="bg-white rounded-2xl p-5 shadow-xs border border-stone-200 hover:border-stone-300 transition-all flex items-start gap-4">
 <!-- High resolution profile avatar -->
 <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&color=F43F5E&background=FFE4E6" 
 alt="{{ $user->name }}" 
 class="w-12 h-12 rounded-full object-cover border border-stone-200 flex-shrink-0">

 <!-- User info block -->
 <div class="flex-1 min-w-0">
 <div class="flex items-center justify-between gap-2">
 <h4 class="font-bold text-stone-900 text-base leading-snug truncate">{{ $user->name }}</h4>
 
 <!-- Action Dots menu (Min touch target 48x48px) -->
 <div class="relative" x-data="{ open: false }" @click.outside="open = false">
 <button type="button" @click="open = !open" 
 class="w-12 h-12 -mt-3.5 -mr-3.5 flex items-center justify-center text-stone-400 hover:text-stone-700 transition-colors focus:outline-none rounded-full"
 style="min-width: 48px; min-height: 48px;">
 <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M12 8c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm0 2c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zm0 6c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2z"></path></svg>
 </button>
 
 <!-- Actions Dropdown List -->
 <div x-show="open" 
 x-cloak
 x-transition:enter="transition ease-out duration-100"
 x-transition:enter-start="opacity-0 scale-95"
 x-transition:enter-end="opacity-100 scale-100"
 x-transition:leave="transition ease-in duration-75"
 x-transition:leave-start="opacity-100 scale-100"
 x-transition:leave-end="opacity-0 scale-95"
 class="absolute right-0 mt-1 w-40 rounded-2xl bg-white border border-stone-200 shadow-xl py-1 z-30">
 <a href="#" class="flex items-center gap-2.5 px-4 py-3 text-sm text-stone-750 hover:bg-stone-50 font-semibold min-h-[48px]">
 <svg class="w-4 h-4 text-stone-450" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.43 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
 View Profile
 </a>
 <a href="#" class="flex items-center gap-2.5 px-4 py-3 text-sm text-stone-750 hover:bg-stone-50 font-semibold min-h-[48px]">
 <svg class="w-4 h-4 text-stone-450" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-3.285.885.885-3.285a4.5 4.5 0 011.13-1.897L16.863 4.487zm0 0L19.5 7.125"></path></svg>
 Edit Details
 </a>
 <div class="border-t border-stone-100 my-1"></div>
 <button type="button" 
 wire:click="toggleUserStatus({{ $user->id }})"
 class="w-full flex items-center gap-2.5 px-4 py-3 text-sm text-stone-750 hover:bg-stone-50 font-semibold min-h-[48px]">
 <svg class="w-4 h-4 text-stone-450" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path></svg>
 Toggle status
 </button>
 </div>
 </div>
 </div>
 
 <p class="text-sm text-stone-500 font-medium mt-0.5 truncate">{{ $user->email }}</p>
 
 <!-- Meta row & badges -->
 <div class="flex flex-wrap items-center gap-2.5 mt-3 pt-3 border-t border-stone-100">
 <button type="button" 
 wire:click="toggleUserStatus({{ $user->id }})"
 class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold border transition-all duration-150 {{ $user->status ? 'bg-emerald-50 text-emerald-700 border-emerald-250/70' : 'bg-rose-50 text-rose-700 border-rose-250/70' }}">
 <span class="w-1.5 h-1.5 rounded-full mr-1 {{ $user->status ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
 {{ $user->status ? 'Active' : 'Suspended' }}
 </button>

 <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-stone-100 text-stone-600 uppercase tracking-wide">
 {{ $user->role }}
 </span>

 <span class="text-xs text-stone-400 ml-auto font-mono">
 Joined: {{ $user->created_at ? $user->created_at->format('M d, Y') : 'Jul 11, 2026' }}
 </span>
 </div>
 </div>
 </div>
 @empty
 <div class="bg-white rounded-2xl p-8 border border-stone-200 text-center text-stone-450">
 <p class="text-sm font-medium">No users found matching search criteria.</p>
 </div>
 @endforelse
 </div>

 <!-- Custom Pagination Links, styled for mobile thumbs (large clickable areas) -->
 <div class="mt-6">
 {{ $users->links() }}
 </div>
 </div>
 </div>
 </div>
</div>
