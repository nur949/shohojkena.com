@extends('layouts.admin')

@section('title', 'View User Profile')
@section('page_title', 'User Profile Details')

@section('content')
<div class="mb-6">
 <a href="{{ route('admin.users.index') }}" class="text-sm font-semibold text-stone-500 hover:text-rose-500 transition-colors">
 ← Back to Users Directory
 </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
 <!-- Left Column: Profile Card & Actions -->
 <div class="space-y-6">
 <!-- Profile Card -->
 <div class="bg-white rounded-2xl border border-stone-200/60 shadow-sm p-6 text-center">
 <div class="relative w-32 h-32 mx-auto mb-4">
 @if($user->avatar)
 <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="w-full h-full rounded-full object-cover border-2 border-stone-150 shadow-sm">
 @else
 <div class="w-full h-full rounded-full bg-stone-50 text-stone-400 font-bold text-4xl flex items-center justify-center border border-stone-150 shadow-sm select-none">
 {{ strtoupper(substr($user->name, 0, 1)) }}
 </div>
 @endif
 <span class="absolute bottom-1 right-1 w-6 h-6 rounded-full border-4 border-white shadow-sm {{ $user->status ? 'bg-emerald-500' : 'bg-rose-500' }}" title="{{ $user->status ? 'Active Account' : 'Suspended Account' }}"></span>
 </div>

 <h2 class="text-xl font-bold text-stone-900 leading-tight mb-1">{{ $user->name }}</h2>
 
 @php
 $roleLabels = App\Models\User::getRoles();
 $roleClasses = [
 'super_admin' => 'bg-rose-50 text-rose-600',
 'admin' => 'bg-blue-50 text-blue-600',
 'manager' => 'bg-amber-50 text-amber-600',
 'customer' => 'bg-stone-100 text-stone-600',
 ];
 $class = $roleClasses[$user->role] ?? 'bg-stone-100 text-stone-600';
 @endphp
 <span class="inline-flex items-center px-3 py-0.5 rounded-full text-xs font-bold border capitalize {{ $class }} mb-6">
 {{ $roleLabels[$user->role] ?? $user->role }}
 </span>

 <div class="border-t border-stone-100 pt-5 mt-2 grid grid-cols-2 gap-4 text-left">
 <div>
 <p class="text-[10px] font-bold text-stone-400 uppercase tracking-wider">Joined Date</p>
 <p class="text-sm text-stone-700 font-bold mt-0.5">{{ $user->created_at->format('M d, Y') }}</p>
 </div>
 <div>
 <p class="text-[10px] font-bold text-stone-400 uppercase tracking-wider">Last Activity</p>
 <p class="text-sm text-stone-700 font-bold mt-0.5">{{ $user->last_login_at ? $user->last_login_at->diffForHumans() : 'Never' }}</p>
 </div>
 </div>
 </div>

 <!-- Connection / Device Log Card -->
 <div class="bg-white rounded-2xl border border-stone-200/60 shadow-sm p-6">
 <h3 class="text-xs font-bold text-stone-400 uppercase tracking-wider mb-4 flex items-center gap-1.5">
 <svg class="w-4 h-4 text-stone-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
 Identity Audits
 </h3>
 <div class="space-y-3.5 text-sm">
 <div class="flex justify-between border-b border-stone-50 pb-2.5">
 <span class="text-stone-400 font-semibold text-xs">Directory UID</span>
 <span class="text-stone-800 font-mono font-bold">#{{ $user->id }}</span>
 </div>
 <div class="flex justify-between border-b border-stone-50 pb-2.5">
 <span class="text-stone-400 font-semibold text-xs">Access Privilege</span>
 <span class="text-stone-850 font-bold text-xs uppercase">{{ $user->is_admin ? 'Staff Panel Enabled' : 'Customer Client' }}</span>
 </div>
 <div class="flex justify-between border-b border-stone-50 pb-2.5">
 <span class="text-stone-400 font-semibold text-xs">Last Login IP</span>
 <span class="text-stone-850 font-mono text-xs font-bold">{{ $user->last_login_ip ?? 'No sessions recorded' }}</span>
 </div>
 <div class="flex justify-between">
 <span class="text-stone-400 font-semibold text-xs">Account Status</span>
 <span class="font-bold text-xs uppercase {{ $user->status ? 'text-emerald-600' : 'text-rose-600' }}">
 {{ $user->status ? 'Active / Enabled' : 'Suspended / Blocked' }}
 </span>
 </div>
 </div>
 
 <div class="mt-6">
 @if(auth()->user()->isSuperAdmin() || (!auth()->user()->isSuperAdmin() && $user->role !== 'admin' && !$user->isSuperAdmin()))
 <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-primary btn-sm flex items-center justify-center gap-1.5 w-full py-2">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
 Modify Profile Settings
 </a>
 @endif
 </div>
 </div>
 </div>

 <!-- Right Columns: Profile Fields & Order History -->
 <div class="lg:col-span-2 space-y-6">
 <!-- Account Info Card -->
 <div class="bg-white rounded-2xl border border-stone-200/60 shadow-sm overflow-hidden">
 <div class="p-6 border-b border-stone-100 bg-stone-50/50">
 <h3 class="text-base font-bold text-stone-800">Personal Contact Profile</h3>
 </div>
 <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-6 text-sm">
 <div>
 <h4 class="text-xs font-bold text-stone-400 uppercase tracking-wider mb-1">Registered Email</h4>
 <p class="text-stone-800 font-bold">{{ $user->email }}</p>
 </div>
 <div>
 <h4 class="text-xs font-bold text-stone-400 uppercase tracking-wider mb-1">Phone Connection</h4>
 <p class="text-stone-800 font-bold">{{ $user->phone ?? 'Not declared' }}</p>
 </div>
 <div>
 <h4 class="text-xs font-bold text-stone-400 uppercase tracking-wider mb-1">City</h4>
 <p class="text-stone-800 font-bold">{{ $user->city ?? 'Not declared' }}</p>
 </div>
 <div>
 <h4 class="text-xs font-bold text-stone-400 uppercase tracking-wider mb-1">ZIP Code / Postcode</h4>
 <p class="text-stone-800 font-bold">{{ $user->postcode ?? 'Not declared' }}</p>
 </div>
 <div class="sm:col-span-2 border-t border-stone-100 pt-5 mt-2">
 <h4 class="text-xs font-bold text-stone-400 uppercase tracking-wider mb-1">Mailing & Billing Address</h4>
 <p class="text-stone-800 font-bold leading-relaxed">{{ $user->address ?? 'No mailing address declared.' }}</p>
 </div>
 </div>
 </div>

 @if($user->role === 'customer')
 <!-- Statistics Section for Customer (Matching dashboard stats design) -->
 <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
 <!-- Purchase Count -->
 <div class="bg-white rounded-2xl p-6 shadow-sm border border-stone-200/60 flex items-center justify-between transition-all hover:shadow-md">
 <div>
 <p class="text-[11px] font-semibold text-stone-500 uppercase tracking-wider mb-1">Purchase Count</p>
 <h3 class="text-2xl font-bold text-stone-900">{{ $ordersCount }}</h3>
 </div>
 <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-500 flex items-center justify-center">
 <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
 </div>
 </div>
 
 <!-- Delivered Value -->
 <div class="bg-white rounded-2xl p-6 shadow-sm border border-stone-200/60 flex items-center justify-between transition-all hover:shadow-md">
 <div>
 <p class="text-[11px] font-semibold text-stone-500 uppercase tracking-wider mb-1">Delivered Value</p>
 <h3 class="text-2xl font-bold text-stone-900">{{ formatPrice($totalSpent) }}</h3>
 </div>
 <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-500 flex items-center justify-center">
 <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M12 16v1m-4-7a4 4 0 00-4 4v3h16v-3a4 4 0 00-4-4H8z"/></svg>
 </div>
 </div>

 <!-- Reviews Posted -->
 <div class="bg-white rounded-2xl p-6 shadow-sm border border-stone-200/60 flex items-center justify-between transition-all hover:shadow-md">
 <div>
 <p class="text-[11px] font-semibold text-stone-500 uppercase tracking-wider mb-1">Reviews Posted</p>
 <h3 class="text-2xl font-bold text-stone-900">{{ $user->reviews()->count() }}</h3>
 </div>
 <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-500 flex items-center justify-center">
 <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
 </div>
 </div>
 </div>

 <!-- Orders History Table -->
 <div class="bg-white rounded-2xl border border-stone-200/60 shadow-sm overflow-hidden">
 <div class="p-6 border-b border-stone-100 bg-stone-50/50">
 <h3 class="text-base font-bold text-stone-800 font-display">Purchase History Logs</h3>
 </div>
 <div class="overflow-x-auto">
 <table class="w-full text-left border-collapse">
 <thead>
 <tr class="bg-stone-50 text-stone-500 text-xs font-semibold uppercase tracking-wider border-b border-stone-150">
 <th class="p-4 pl-6">Order ID</th>
 <th class="p-4">Placement Date</th>
 <th class="p-4">Paid Total</th>
 <th class="p-4">Gateway</th>
 <th class="p-4">Workflow Status</th>
 <th class="p-4 pr-6 text-right">Action</th>
 </tr>
 </thead>
 <tbody class="divide-y divide-stone-100 text-sm text-stone-700">
 @forelse($orders as $order)
 <tr class="hover:bg-stone-50/50 transition-colors">
 <td class="p-4 pl-6 font-bold text-stone-900 font-mono">
 #{{ $order->order_number }}
 </td>
 <td class="p-4">
 {{ $order->created_at->format('M d, Y') }}
 </td>
 <td class="p-4 font-bold text-stone-900">
 {{ formatPrice($order->total_amount) }}
 </td>
 <td class="p-4 font-semibold text-stone-600 text-xs uppercase">
 {{ $order->payment_method ?? 'COD' }}
 </td>
 <td class="p-4">
 @php
 $statuses = [
 'pending' => 'bg-amber-50 text-amber-600',
 'processing' => 'bg-blue-50 text-blue-600',
 'shipped' => 'bg-indigo-50 text-indigo-600',
 'delivered' => 'bg-emerald-50 text-emerald-600',
 'cancelled' => 'bg-rose-50 text-rose-600',
 ];
 $class = $statuses[$order->status] ?? 'bg-stone-50 text-stone-500';
 @endphp
 <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold capitalize {{ $class }}">
 {{ $order->status }}
 </span>
 </td>
 <td class="p-4 pr-6 text-right">
 <a href="{{ route('admin.orders.show', $order->id) }}" class="text-xs font-bold text-rose-500 hover:text-rose-600">
 View Details
 </a>
 </td>
 </tr>
 @empty
 <tr>
 <td colspan="6" class="p-8 text-center text-stone-400 italic">
 This customer profile has no recorded orders.
 </td>
 </tr>
 @endforelse
 </tbody>
 </table>
 </div>
 </div>
 @endif
 </div>
</div>
@endsection
