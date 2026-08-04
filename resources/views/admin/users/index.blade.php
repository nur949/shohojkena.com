@extends('layouts.admin')

@section('title', 'Manage Users')
@section('page_title', 'Users & Staff Directory')

@section('content')
<!-- Stats Cards (Consistent with Main Dashboard) -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-6 mb-6 sm:mb-8">
 <!-- Total Users -->
 <div class="bg-white rounded-2xl p-4 sm:p-6 shadow-sm border border-stone-200/60 flex items-center justify-between transition-all hover:shadow-md">
 <div>
 <p class="text-[10px] sm:text-xs font-semibold text-stone-500 uppercase tracking-wider mb-1">Total Users</p>
 <h3 class="text-lg sm:text-2xl font-bold text-stone-900">{{ \App\Models\User::count() }}</h3>
 </div>
 <div class="w-9 h-9 sm:w-12 sm:h-12 rounded-xl bg-stone-100 text-stone-600 flex items-center justify-center shrink-0">
 <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.109A11.978 11.978 0 0112.25 21c-2.02 0-3.864-.497-5.48-1.378a4.5 4.5 0 016.48-6.13M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z"></path></svg>
 </div>
 </div>

 <!-- Active Accounts -->
 <div class="bg-white rounded-2xl p-4 sm:p-6 shadow-sm border border-stone-200/60 flex items-center justify-between transition-all hover:shadow-md">
 <div>
 <p class="text-[10px] sm:text-xs font-semibold text-stone-500 uppercase tracking-wider mb-1">Active Users</p>
 <h3 class="text-lg sm:text-2xl font-bold text-stone-900">{{ \App\Models\User::where('status', 1)->count() }}</h3>
 </div>
 <div class="w-9 h-9 sm:w-12 sm:h-12 rounded-xl bg-emerald-50 text-emerald-500 flex items-center justify-center shrink-0">
 <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.746 3.746 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z"></path></svg>
 </div>
 </div>

 <!-- Staff Accounts -->
 <div class="bg-white rounded-2xl p-4 sm:p-6 shadow-sm border border-stone-200/60 flex items-center justify-between transition-all hover:shadow-md">
 <div>
 <p class="text-[10px] sm:text-xs font-semibold text-stone-500 uppercase tracking-wider mb-1">Staff / Admins</p>
 <h3 class="text-lg sm:text-2xl font-bold text-stone-900">{{ \App\Models\User::whereIn('role', ['super_admin', 'admin', 'manager'])->count() }}</h3>
 </div>
 <div class="w-9 h-9 sm:w-12 sm:h-12 rounded-xl bg-blue-50 text-blue-500 flex items-center justify-center shrink-0">
 <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
 </div>
 </div>

 <!-- Suspended -->
 <div class="bg-white rounded-2xl p-4 sm:p-6 shadow-sm border border-stone-200/60 flex items-center justify-between transition-all hover:shadow-md">
 <div>
 <p class="text-[10px] sm:text-xs font-semibold text-stone-500 uppercase tracking-wider mb-1">Suspended</p>
 <h3 class="text-lg sm:text-2xl font-bold text-stone-900">{{ \App\Models\User::where('status', 0)->count() }}</h3>
 </div>
 <div class="w-9 h-9 sm:w-12 sm:h-12 rounded-xl bg-rose-50 text-rose-500 flex items-center justify-center shrink-0">
 <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path></svg>
 </div>
 </div>
</div>

<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
 <p class="text-xs sm:text-sm text-stone-500">Add, edit, or delete users and staff from the {{ getSetting('site_name', 'ShohojKena') }} directory.</p>
 <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 w-full sm:w-auto">
 <form method="GET" action="{{ route('admin.users.index') }}" class="flex gap-2 w-full sm:w-auto">
 <input type="text" name="search" value="{{ request('search') }}" class="input flex-1 sm:w-64" placeholder="Search by name, email...">
 <button type="submit" class="btn btn-dark btn-sm px-4 whitespace-nowrap">Search</button>
 </form>
 @if($currentUser->isSuperAdmin() || $currentUser->role === 'admin')
 <a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-sm whitespace-nowrap flex items-center justify-center gap-1.5 py-2.5 px-4">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path></svg>
 Add New User
 </a>
 @endif
 </div>
</div>

<!-- Filters Panel -->
<div class="bg-white rounded-2xl border border-stone-200/60 shadow-sm p-4 mb-6">
 <form method="GET" action="{{ route('admin.users.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4 items-end">
 <!-- Maintain search query when filtering -->
 @if(request()->filled('search'))
 <input type="hidden" name="search" value="{{ request('search') }}">
 @endif
 
 <div>
 <label class="block text-xs font-semibold text-stone-500 uppercase tracking-wider mb-2">Filter by Role</label>
 <select name="role" class="input w-full">
 <option value="">All Roles</option>
 @foreach($roles as $key => $label)
 <option value="{{ $key }}" {{ request('role') === $key ? 'selected' : '' }}>{{ $label }}</option>
 @endforeach
 </select>
 </div>
 <div>
 <label class="block text-xs font-semibold text-stone-500 uppercase tracking-wider mb-2">Filter by Status</label>
 <select name="status" class="input w-full">
 <option value="">All Statuses</option>
 <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
 <option value="blocked" {{ request('status') === 'blocked' ? 'selected' : '' }}>Suspended</option>
 </select>
 </div>
 <div class="flex gap-2">
 <button type="submit" class="btn btn-primary btn-sm flex-1">Apply Filters</button>
 @if(request()->anyFilled(['search', 'role', 'status']))
 <a href="{{ route('admin.users.index') }}" class="btn btn-outline btn-sm flex items-center justify-center px-4">Reset</a>
 @endif
 </div>
 </form>
</div>

<!-- Users Directory List -->
<div class="bg-white rounded-2xl border border-stone-200/60 shadow-sm overflow-hidden">
 <!-- Desktop Table View -->
 <div class="hidden md:block overflow-x-auto">
 <table class="w-full text-left border-collapse">
 <thead>
 <tr class="bg-stone-50 text-stone-500 text-xs font-semibold uppercase tracking-wider border-b border-stone-150 whitespace-nowrap">
 <th class="p-4 pl-6">User / Staff</th>
 <th class="p-4">Contact info</th>
 <th class="p-4">Role</th>
 <th class="p-4">Last Login</th>
 <th class="p-4">Status</th>
 <th class="p-4 pr-6 text-right">Actions</th>
 </tr>
 </thead>
 <tbody class="divide-y divide-stone-100 text-sm text-stone-700">
 @forelse($users as $user)
 <tr class="hover:bg-stone-50/50 transition-colors">
 <!-- User Profile Info -->
 <td class="p-4 pl-6 whitespace-nowrap">
 <div class="flex items-center gap-3">
 @if($user->avatar)
 <img src="{{ $user->avatar_url }}" alt="avatar" class="h-10 w-10 rounded-lg object-cover border border-stone-100 flex-shrink-0">
 @else
 <div class="h-10 w-10 rounded-lg bg-stone-100 text-stone-500 font-bold flex items-center justify-center border border-stone-200 text-sm flex-shrink-0 select-none">
 {{ strtoupper(substr($user->name, 0, 1)) }}
 </div>
 @endif
 <div class="min-w-0">
 <a href="{{ route('admin.users.show', $user->id) }}" class="font-bold text-stone-900 hover:text-rose-500 transition-colors text-sm block">{{ $user->name }}</a>
 <p class="text-xs text-stone-400">Joined: {{ $user->created_at->format('M d, Y') }}</p>
 </div>
 </div>
 </td>
 <!-- Contact Info -->
 <td class="p-4 text-stone-500 whitespace-nowrap">
 <span class="font-semibold text-stone-850 block">{{ $user->email }}</span>
 <span class="text-xs text-stone-400 block">{{ $user->phone ?? 'No phone' }}</span>
 </td>
 <!-- Role -->
 <td class="p-4 whitespace-nowrap">
 @php
 $roleClasses = [
 'super_admin' => 'bg-rose-50 text-rose-600',
 'admin' => 'bg-blue-50 text-blue-600',
 'manager' => 'bg-amber-50 text-amber-600',
 'customer' => 'bg-stone-100 text-stone-600',
 ];
 $class = $roleClasses[$user->role] ?? 'bg-stone-100 text-stone-600';
 @endphp
 <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold capitalize {{ $class }}">
 {{ $roles[$user->role] ?? $user->role }}
 </span>
 </td>
 <!-- Last Login -->
 <td class="p-4 text-stone-500 whitespace-nowrap">
 @if($user->last_login_at)
 <span class="font-semibold text-xs block text-stone-700">{{ $user->last_login_at->diffForHumans() }}</span>
 <span class="text-[10px] text-stone-400 font-mono block">{{ $user->last_login_ip }}</span>
 @else
 <span class="text-xs text-stone-400 italic">Never logged in</span>
 @endif
 </td>
 <!-- Account Status Toggle -->
 <td class="p-4 whitespace-nowrap">
 @if($currentUser->id === $user->id)
 <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-600">
 Active (You)
 </span>
 @else
 <button type="button" 
 onclick="toggleUserStatus({{ $user->id }}, this)"
 class="relative inline-flex h-5 w-9 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-250 ease-in-out focus:outline-none {{ $user->status ? 'bg-emerald-500' : 'bg-stone-200' }}" 
 role="switch" 
 aria-checked="{{ $user->status ? 'true' : 'false' }}">
 <span aria-hidden="true" class="pointer-events-none inline-block h-4 w-4 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out {{ $user->status ? 'translate-x-4' : 'translate-x-0' }}"></span>
 </button>
 @endif
 </td>
 <!-- Operations -->
 <td class="p-4 pr-6 text-right space-x-1.5 whitespace-nowrap">
 <a href="{{ route('admin.users.show', $user->id) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-stone-100 hover:bg-rose-50 hover:text-rose-500 transition-all text-stone-600" title="View details">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
 </a>
 
 @if($currentUser->isSuperAdmin() || (!$user->isSuperAdmin() && $user->role !== 'admin'))
 <a href="{{ route('admin.users.edit', $user->id) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-stone-100 hover:bg-rose-50 hover:text-rose-500 transition-all text-stone-600" title="Edit">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
 </a>
 @endif

 @if($currentUser->id !== $user->id && ($currentUser->isSuperAdmin() || (!$user->isSuperAdmin() && $user->role !== 'admin')))
 <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this user? This will also remove any order/wishlist links.')">
 @csrf
 @method('DELETE')
 <button type="submit" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-stone-100 hover:bg-rose-50 hover:text-rose-500 transition-all text-stone-600" title="Delete">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
 </button>
 </form>
 @endif
 </td>
 </tr>
 @empty
 <tr>
 <td colspan="6" class="p-8 text-center text-stone-400">
 No users found matching that query.
 </td>
 </tr>
 @endforelse
 </tbody>
 </table>
 </div>

 <!-- Mobile Responsive Cards View -->
 <div class="md:hidden divide-y divide-stone-100">
 @forelse($users as $user)
 @php
 $roleClasses = [
 'super_admin' => 'bg-rose-50 text-rose-600 border-rose-100',
 'admin' => 'bg-blue-50 text-blue-600 border-blue-100',
 'manager' => 'bg-amber-50 text-amber-600 border-amber-100',
 'customer' => 'bg-stone-100 text-stone-600 border-stone-200',
 ];
 $roleClass = $roleClasses[$user->role] ?? 'bg-stone-100 text-stone-600 border-stone-200';
 @endphp
 <div class="p-4 space-y-3">
 <div class="flex items-center justify-between gap-3">
 <div class="flex items-center gap-2.5 min-w-0">
 @if($user->avatar)
 <img src="{{ $user->avatar_url }}" alt="avatar" class="h-10 w-10 rounded-lg object-cover border border-stone-100 shrink-0">
 @else
 <div class="h-10 w-10 rounded-lg bg-stone-100 text-stone-500 font-bold flex items-center justify-center border border-stone-200 text-sm shrink-0 select-none">
 {{ strtoupper(substr($user->name, 0, 1)) }}
 </div>
 @endif
 <div class="min-w-0">
 <a href="{{ route('admin.users.show', $user->id) }}" class="font-bold text-stone-900 text-sm truncate block">{{ $user->name }}</a>
 <p class="text-xs text-stone-400 font-mono truncate select-all">{{ $user->email }}</p>
 </div>
 </div>
 <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border shrink-0 {{ $roleClass }}">
 {{ $roles[$user->role] ?? $user->role }}
 </span>
 </div>

 <div class="bg-stone-50 rounded-xl p-2.5 text-xs grid grid-cols-2 gap-2 border border-stone-150">
 <div>
 <span class="text-stone-400 block text-[10px] uppercase font-bold">Phone</span>
 <span class="font-semibold text-stone-700">{{ $user->phone ?? 'N/A' }}</span>
 </div>
 <div>
 <span class="text-stone-400 block text-[10px] uppercase font-bold">Joined</span>
 <span class="font-semibold text-stone-700">{{ $user->created_at->format('M d, Y') }}</span>
 </div>
 <div class="col-span-2 flex items-center justify-between pt-1 border-t border-stone-200/60">
 <span class="text-stone-400 text-[10px] uppercase font-bold">Account Access</span>
 @if($currentUser->id === $user->id)
 <span class="text-[11px] font-bold text-emerald-600">Active (You)</span>
 @else
 <button type="button" 
 onclick="toggleUserStatus({{ $user->id }}, this)"
 class="relative inline-flex h-5 w-9 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-250 ease-in-out focus:outline-none {{ $user->status ? 'bg-emerald-500' : 'bg-stone-200' }}" 
 role="switch" 
 aria-checked="{{ $user->status ? 'true' : 'false' }}">
 <span aria-hidden="true" class="pointer-events-none inline-block h-4 w-4 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out {{ $user->status ? 'translate-x-4' : 'translate-x-0' }}"></span>
 </button>
 @endif
 </div>
 </div>

 <div class="flex items-center justify-end gap-2 pt-1 border-t border-stone-100">
 <a href="{{ route('admin.users.show', $user->id) }}" class="flex-1 inline-flex items-center justify-center gap-1 py-1.5 rounded-xl bg-stone-100 text-stone-700 text-xs font-semibold hover:bg-stone-200 transition-colors">
 <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
 Profile
 </a>
 @if($currentUser->isSuperAdmin() || (!$user->isSuperAdmin() && $user->role !== 'admin'))
 <a href="{{ route('admin.users.edit', $user->id) }}" class="px-3 py-1.5 rounded-xl bg-stone-100 text-stone-700 text-xs font-semibold hover:bg-stone-200 transition-colors flex items-center gap-1">
 <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
 Edit
 </a>
 @endif

 @if($currentUser->id !== $user->id && ($currentUser->isSuperAdmin() || (!$user->isSuperAdmin() && $user->role !== 'admin')))
 <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this user? This will also remove any order/wishlist links.')">
 @csrf
 @method('DELETE')
 <button type="submit" class="px-3 py-1.5 rounded-xl bg-rose-50 text-rose-600 text-xs font-semibold hover:bg-rose-100 transition-colors flex items-center gap-1">
 <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></button>
 </form>
 @endif
 </div>
 </div>
 @empty
 <div class="p-6 text-center text-stone-400 text-sm">
 No users found matching that query.
 </div>
 @endforelse
 </div>

 @if($users->hasPages())
 <div class="p-4 border-t border-stone-100">
 {{ $users->links() }}
 </div>
 @endif
</div>

@push('scripts')
<script>
 function toggleUserStatus(userId, button) {
 if (!confirm('Are you sure you want to change this user\'s status?')) return;

 const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
 
 button.style.opacity = '0.5';
 button.disabled = true;

 fetch(`/admin/users/${userId}/toggle-status`, {
 method: 'POST',
 headers: {
 'Content-Type': 'application/json',
 'X-CSRF-TOKEN': csrfToken,
 'Accept': 'application/json'
 }
 })
 .then(response => response.json())
 .then(data => {
 button.style.opacity = '1';
 button.disabled = false;

 if (data.success) {
 const dot = button.querySelector('span');
 if (data.active) {
 button.className = "relative inline-flex h-5 w-9 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-250 ease-in-out focus:outline-none bg-emerald-500";
 dot.className = "pointer-events-none inline-block h-4 w-4 transform translate-x-4 rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out";
 button.setAttribute('aria-checked', 'true');
 } else {
 button.className = "relative inline-flex h-5 w-9 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-250 ease-in-out focus:outline-none bg-stone-200";
 dot.className = "pointer-events-none inline-block h-4 w-4 transform translate-x-0 rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out";
 button.setAttribute('aria-checked', 'false');
 }
 
 if (window.flash) {
 window.flash(data.message, 'success');
 }
 } else {
 alert(data.message || 'An error occurred.');
 }
 })
 .catch(error => {
 button.style.opacity = '1';
 button.disabled = false;
 console.error('Error:', error);
 alert('An error occurred while updating the status.');
 });
 }
</script>
@endpush
@endsection
