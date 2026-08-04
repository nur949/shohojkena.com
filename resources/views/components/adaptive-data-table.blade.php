@props([
 'users' => []
])

<div class="w-full">
 <!-- 1. DESKTOP VIEW: CLEAN STRUCTURED DATA TABLE (Hidden below md) -->
 <div class="hidden md:block overflow-hidden bg-white rounded-2xl border border-stone-200/85 shadow-sm">
 <table class="w-full text-left border-collapse">
 <thead>
 <tr class="bg-stone-50/70 border-b border-stone-150 text-stone-500 text-xs font-semibold uppercase tracking-wider">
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
 <tr class="hover:bg-stone-50/40 transition-colors">
 <!-- User avatar and name -->
 <td class="p-4 pl-6">
 <div class="flex items-center gap-3">
 <img src="{{ $user->profile_photo_url ?? 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&color=F43F5E&background=FFE4E6' }}" 
 alt="{{ $user->name }}" 
 class="w-10 h-10 rounded-full object-cover border border-stone-200/60 shadow-xs">
 <div>
 <p class="font-bold text-stone-900 leading-snug">{{ $user->name }}</p>
 <p class="text-xs text-stone-400">ID: #{{ str_pad($user->id, 5, '0', STR_PAD_LEFT) }}</p>
 </div>
 </div>
 </td>
 <!-- Email -->
 <td class="p-4">
 <span class="text-stone-650 font-medium">{{ $user->email }}</span>
 </td>
 <!-- Status Badge -->
 <td class="p-4">
 @php
 $status = strtolower($user->status ?? 'active');
 $statusColor = match($status) {
 'active' => 'bg-emerald-50 text-emerald-700 border-emerald-200/60',
 'pending' => 'bg-amber-50 text-amber-700 border-amber-250/60',
 'suspended' => 'bg-rose-50 text-rose-700 border-rose-200/60',
 default => 'bg-stone-50 text-stone-650 border-stone-200/60',
 };
 @endphp
 <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold border {{ $statusColor }} capitalize">
 <span class="w-1.5 h-1.5 rounded-full mr-1.5 {{ str_contains($statusColor, 'emerald') ? 'bg-emerald-500' : (str_contains($statusColor, 'amber') ? 'bg-amber-500' : 'bg-rose-500') }}"></span>
 {{ $status }}
 </span>
 </td>
 <!-- Role -->
 <td class="p-4">
 <span class="px-2 py-0.5 rounded text-xs font-bold bg-stone-100 text-stone-600 uppercase tracking-wide">
 {{ $user->role ?? 'User' }}
 </span>
 </td>
 <!-- Joined Date -->
 <td class="p-4 text-stone-500">
 {{ $user->created_at ? $user->created_at->format('M d, Y') : 'Jul 11, 2026' }}
 </td>
 <!-- Actions Dropdown -->
 <td class="p-4 pr-6 text-right">
 <div class="relative inline-block text-left" x-data="{ open: false }" @click.outside="open = false">
 <button type="button" @click="open = !open" 
 class="w-10 h-10 rounded-full hover:bg-stone-100 flex items-center justify-center text-stone-500 hover:text-stone-800 transition-colors focus:outline-none" style="min-width: 40px; min-height: 40px;">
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
 class="absolute right-0 mt-1 w-36 rounded-xl bg-white border border-stone-200/80 shadow-lg py-1 z-30">
 <a href="#" class="block px-4 py-2.5 text-sm text-stone-750 hover:bg-stone-50 font-medium">View</a>
 <a href="#" class="block px-4 py-2.5 text-sm text-stone-750 hover:bg-stone-50 font-medium">Edit</a>
 <div class="border-t border-stone-100 my-1"></div>
 <a href="#" class="block px-4 py-2.5 text-sm text-rose-600 hover:bg-rose-50 font-bold">Delete</a>
 </div>
 </div>
 </td>
 </tr>
 @empty
 <tr>
 <td colspan="6" class="p-8 text-center text-stone-400">
 No users matching filter found.
 </td>
 </tr>
 @endforelse
 </tbody>
 </table>
 </div>

 <!-- 2. MOBILE VIEW: STACKED CARD LAYOUT (Visible below md) -->
 <div class="block md:hidden space-y-4">
 @forelse($users as $user)
 <div class="bg-white rounded-2xl p-5 shadow-xs border border-stone-200/70 hover:border-stone-300 transition-all flex items-start gap-4">
 <!-- User Avatar (High resolution) -->
 <img src="{{ $user->profile_photo_url ?? 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&color=F43F5E&background=FFE4E6' }}" 
 alt="{{ $user->name }}" 
 class="w-12 h-12 rounded-full object-cover border border-stone-200/50 flex-shrink-0">

 <!-- User Details -->
 <div class="flex-1 min-w-0">
 <div class="flex items-center justify-between gap-2">
 <h4 class="font-bold text-stone-900 text-base leading-snug truncate">{{ $user->name }}</h4>
 
 <!-- Actions Dropdown: Min Touch target 48x48px -->
 <div class="relative" x-data="{ open: false }" @click.outside="open = false">
 <button type="button" @click="open = !open" 
 class="w-12 h-12 -mt-3.5 -mr-3.5 flex items-center justify-center text-stone-400 hover:text-stone-700 transition-colors focus:outline-none rounded-full hover:bg-stone-50"
 style="min-width: 48px; min-height: 48px;">
 <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M12 8c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm0 2c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zm0 6c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2z"></path></svg>
 </button>
 
 <!-- Slide in or Scale in drop menu -->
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
 <a href="#" class="flex items-center gap-2.5 px-4 py-3 text-sm text-rose-600 hover:bg-rose-50 font-bold min-h-[48px]">
 <svg class="w-4 h-4 text-rose-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"></path></svg>
 Delete User
 </a>
 </div>
 </div>
 </div>
 
 <!-- Email address -->
 <p class="text-sm text-stone-500 font-medium mt-0.5 truncate">{{ $user->email }}</p>
 
 <!-- Meta info & badges row -->
 <div class="flex flex-wrap items-center gap-2.5 mt-3 pt-3 border-t border-stone-100">
 @php
 $status = strtolower($user->status ?? 'active');
 $statusColor = match($status) {
 'active' => 'bg-emerald-50 text-emerald-700 border-emerald-250/65',
 'pending' => 'bg-amber-50 text-amber-700 border-amber-250/65',
 'suspended' => 'bg-rose-50 text-rose-700 border-rose-250/65',
 default => 'bg-stone-50 text-stone-600 border-stone-200',
 };
 @endphp
 <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold border {{ $statusColor }} capitalize">
 <span class="w-1.5 h-1.5 rounded-full mr-1 {{ str_contains($statusColor, 'emerald') ? 'bg-emerald-500' : (str_contains($statusColor, 'amber') ? 'bg-amber-500' : 'bg-rose-500') }}"></span>
 {{ $status }}
 </span>

 <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-stone-100 text-stone-600 uppercase tracking-wide">
 {{ $user->role ?? 'User' }}
 </span>

 <span class="text-xs text-stone-400 ml-auto font-mono">
 Joined: {{ $user->created_at ? $user->created_at->format('M d, Y') : 'Jul 11, 2026' }}
 </span>
 </div>
 </div>
 </div>
 @empty
 <div class="bg-white rounded-2xl p-8 border border-stone-200 text-center text-stone-450">
 <svg class="w-12 h-12 text-stone-300 mx-auto mb-3" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"></path></svg>
 <p class="text-sm font-medium">No users matching filter found.</p>
 </div>
 @endforelse
 </div>
</div>
