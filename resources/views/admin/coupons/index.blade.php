@extends('layouts.admin')

@section('title', 'Manage Coupons')
@section('page_title', 'Coupons Management')

@section('content')
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-6">
 <p class="text-xs sm:text-sm text-stone-500">Generate discount coupon codes for store customers.</p>
 <a href="{{ route('admin.coupons.create') }}" class="btn btn-primary btn-sm flex items-center gap-1.5 whitespace-nowrap">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path></svg>
 Add New Coupon
 </a>
</div>

<div class="bg-white rounded-2xl border border-stone-200/60 shadow-sm overflow-hidden">
 <!-- Desktop Table View -->
 <div class="hidden md:block overflow-x-auto">
 <table class="w-full text-left border-collapse">
 <thead>
 <tr class="bg-stone-50 text-stone-500 text-xs font-semibold uppercase tracking-wider border-b border-stone-150 whitespace-nowrap">
 <th class="p-4 pl-6">Coupon Code</th>
 <th class="p-4">Type</th>
 <th class="p-4">Value</th>
 <th class="p-4">Min Spend</th>
 <th class="p-4">Uses Limit</th>
 <th class="p-4">Expires At</th>
 <th class="p-4">Status</th>
 <th class="p-4 pr-6 text-right">Actions</th>
 </tr>
 </thead>
 <tbody class="divide-y divide-stone-100 text-sm text-stone-700">
 @forelse($coupons as $coupon)
 <tr class="hover:bg-stone-50/50 transition-colors">
 <td class="p-4 pl-6 font-mono font-bold text-rose-500 whitespace-nowrap">
 {{ $coupon->code }}
 </td>
 <td class="p-4 capitalize whitespace-nowrap">
 {{ $coupon->type }}
 </td>
 <td class="p-4 font-bold text-stone-900 whitespace-nowrap">
 {{ $coupon->type === 'percent' ? $coupon->value . '%' : formatPrice($coupon->value) }}
 </td>
 <td class="p-4 whitespace-nowrap">
 {{ $coupon->min_order_amount ? formatPrice($coupon->min_order_amount) : 'None' }}
 </td>
 <td class="p-4 whitespace-nowrap">
 {{ $coupon->used_count }} / {{ $coupon->max_uses ?? '∞' }} uses
 </td>
 <td class="p-4 text-stone-500 whitespace-nowrap">
 {{ $coupon->expires_at ? \Carbon\Carbon::parse($coupon->expires_at)->format('Y-m-d') : 'Never' }}
 </td>
 <td class="p-4 whitespace-nowrap">
 <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $coupon->isValid() ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600' }}">
 {{ $coupon->isValid() ? 'Active' : 'Expired/Inactive' }}
 </span>
 </td>
 <td class="p-4 pr-6 text-right space-x-1.5 whitespace-nowrap">
 <a href="{{ route('admin.coupons.edit', $coupon->id) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-stone-100 hover:bg-rose-50 hover:text-rose-500 transition-all text-stone-600" title="Edit">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
 </a>
 <form method="POST" action="{{ route('admin.coupons.destroy', $coupon->id) }}" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this coupon?');">
 @csrf
 @method('DELETE')
 <button type="submit" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-stone-100 hover:bg-rose-50 hover:text-rose-500 transition-all text-stone-600" title="Delete">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
 </button>
 </form>
 </td>
 </tr>
 @empty
 <tr>
 <td colspan="8" class="p-8 text-center text-stone-400">
 No coupons found.
 </td>
 </tr>
 @endforelse
 </tbody>
 </table>
 </div>

 <!-- Mobile Responsive Cards View -->
 <div class="md:hidden divide-y divide-stone-100">
 @forelse($coupons as $coupon)
 <div class="p-4 space-y-3">
 <div class="flex items-center justify-between gap-2">
 <span class="font-mono font-bold text-rose-500 text-base bg-rose-50 px-2.5 py-1 rounded-lg border border-rose-100 select-all">
 {{ $coupon->code }}
 </span>
 <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold shrink-0 {{ $coupon->isValid() ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600' }}">
 {{ $coupon->isValid() ? 'Active' : 'Expired/Inactive' }}
 </span>
 </div>

 <div class="bg-stone-50 rounded-xl p-3 grid grid-cols-2 gap-2 text-xs border border-stone-150">
 <div>
 <span class="text-stone-400 block text-[10px] uppercase font-bold">Discount</span>
 <span class="font-bold text-stone-900 text-sm">
 {{ $coupon->type === 'percent' ? $coupon->value . '%' : formatPrice($coupon->value) }}
 </span>
 </div>
 <div>
 <span class="text-stone-400 block text-[10px] uppercase font-bold">Min Spend</span>
 <span class="font-semibold text-stone-700">
 {{ $coupon->min_order_amount ? formatPrice($coupon->min_order_amount) : 'None' }}
 </span>
 </div>
 <div>
 <span class="text-stone-400 block text-[10px] uppercase font-bold">Uses Limit</span>
 <span class="font-semibold text-stone-700">
 {{ $coupon->used_count }} / {{ $coupon->max_uses ?? '∞' }}
 </span>
 </div>
 <div>
 <span class="text-stone-400 block text-[10px] uppercase font-bold">Expires At</span>
 <span class="font-semibold text-stone-700">
 {{ $coupon->expires_at ? \Carbon\Carbon::parse($coupon->expires_at)->format('Y-m-d') : 'Never' }}
 </span>
 </div>
 </div>

 <div class="flex items-center justify-end gap-2 pt-1 border-t border-stone-100">
 <a href="{{ route('admin.coupons.edit', $coupon->id) }}" class="flex-1 inline-flex items-center justify-center gap-1 py-1.5 rounded-xl bg-stone-100 text-stone-700 text-xs font-semibold hover:bg-stone-200 transition-colors">
 <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
 Edit
 </a>
 <form method="POST" action="{{ route('admin.coupons.destroy', $coupon->id) }}" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this coupon?');">
 @csrf
 @method('DELETE')
 <button type="submit" class="px-3 py-1.5 rounded-xl bg-rose-50 text-rose-600 text-xs font-semibold hover:bg-rose-100 transition-colors flex items-center gap-1">
 <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
 Delete
 </button>
 </form>
 </div>
 </div>
 @empty
 <div class="p-6 text-center text-stone-400 text-sm">
 No coupons found.
 </div>
 @endforelse
 </div>
</div>
@endsection
