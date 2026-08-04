@extends('layouts.admin')

@section('title', 'Manage Customers')
@section('page_title', 'Customers Directory')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
 <div>
 <p class="text-xs sm:text-sm text-stone-500">View and manage registered website customers.</p>
 </div>
 <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 w-full sm:w-auto">
 <form method="GET" action="{{ route('admin.customers.index') }}" class="flex gap-2 w-full sm:w-auto">
 <input type="text" name="search" value="{{ request('search') }}" class="input flex-1 sm:w-64" placeholder="Search by name or email...">
 <button type="submit" class="btn btn-dark btn-sm px-4 whitespace-nowrap">Search</button>
 </form>
 <a href="{{ route('admin.customers.create') }}" class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-stone-900 hover:bg-stone-850 text-white text-xs font-semibold shadow-sm transition-colors whitespace-nowrap">
 <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
 Add Customer
 </a>
 </div>
</div>

<div class="bg-white rounded-2xl border border-stone-200/60 shadow-sm overflow-hidden">
 <!-- Desktop Table View -->
 <div class="hidden md:block overflow-x-auto">
 <table class="w-full text-left border-collapse">
 <thead>
 <tr class="bg-stone-50 text-stone-500 text-xs font-semibold uppercase tracking-wider border-b border-stone-150 whitespace-nowrap">
 <th class="p-4 pl-6">Customer Name</th>
 <th class="p-4">Phone</th>
 <th class="p-4">City</th>
 <th class="p-4">Registered Date</th>
 <th class="p-4 text-center">Total Orders</th>
 <th class="p-4">Status</th>
 <th class="p-4 pr-6 text-right">Actions</th>
 </tr>
 </thead>
 <tbody class="divide-y divide-stone-100 text-sm text-stone-700">
 @forelse($customers as $customer)
 <tr class="hover:bg-stone-50/50 transition-colors">
 <td class="p-4 pl-6 whitespace-nowrap">
 <p class="font-bold text-stone-900">{{ $customer->name }}</p>
 <p class="text-xs text-stone-400 font-mono">{{ $customer->email }}</p>
 </td>
 <td class="p-4 whitespace-nowrap">
 {{ $customer->phone ?? 'Not provided' }}
 </td>
 <td class="p-4 whitespace-nowrap">
 {{ $customer->city ?? 'Not provided' }}
 </td>
 <td class="p-4 whitespace-nowrap">
 {{ $customer->created_at->format('M d, Y') }}
 </td>
 <td class="p-4 text-center font-bold text-rose-500 whitespace-nowrap">
 {{ $customer->orders_count }} orders
 </td>
 <td class="p-4 whitespace-nowrap">
 <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $customer->status ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600' }}">
 {{ $customer->status ? 'Active' : 'Banned' }}
 </span>
 </td>
 <td class="p-4 pr-6 text-right whitespace-nowrap">
 <div class="flex items-center justify-end gap-1.5">
 <a href="{{ route('admin.customers.show', $customer->id) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-stone-100 hover:bg-stone-200 text-stone-600 transition-all" title="View details">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
 </a>
 <a href="{{ route('admin.customers.edit', $customer->id) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-stone-100 hover:bg-rose-50 hover:text-rose-500 transition-all text-stone-600" title="Edit customer">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.863 4.487zm0 0L19.5 7.125"/></svg>
 </a>
 <form action="{{ route('admin.customers.destroy', $customer->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this customer? This will delete all order references!')">
 @csrf
 @method('DELETE')
 <button type="submit" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-stone-100 hover:bg-red-50 hover:text-red-650 transition-all text-stone-600" title="Delete customer">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
 </button>
 </form>
 </div>
 </td>
 </tr>
 @empty
 <tr>
 <td colspan="7" class="p-8 text-center text-stone-400">
 No customers found matching that query.
 </td>
 </tr>
 @endforelse
 </tbody>
 </table>
 </div>

 <!-- Mobile Responsive Cards View -->
 <div class="md:hidden divide-y divide-stone-100">
 @forelse($customers as $customer)
 <div class="p-4 space-y-3">
 <div class="flex items-center justify-between gap-2">
 <div>
 <h4 class="font-bold text-stone-900 text-sm">{{ $customer->name }}</h4>
 <p class="text-xs text-stone-400 font-mono select-all">{{ $customer->email }}</p>
 </div>
 <span class="px-2 py-0.5 rounded-full text-[10px] font-bold shrink-0 {{ $customer->status ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600' }}">
 {{ $customer->status ? 'Active' : 'Banned' }}
 </span>
 </div>

 <div class="bg-stone-50 rounded-xl p-2.5 text-xs grid grid-cols-2 gap-2 border border-stone-150">
 <div>
 <span class="text-stone-400 block text-[10px] uppercase font-bold">Phone</span>
 <span class="font-semibold text-stone-700">{{ $customer->phone ?? 'N/A' }}</span>
 </div>
 <div>
 <span class="text-stone-400 block text-[10px] uppercase font-bold">City</span>
 <span class="font-semibold text-stone-700">{{ $customer->city ?? 'N/A' }}</span>
 </div>
 <div>
 <span class="text-stone-400 block text-[10px] uppercase font-bold">Registered</span>
 <span class="font-semibold text-stone-700">{{ $customer->created_at->format('M d, Y') }}</span>
 </div>
 <div>
 <span class="text-stone-400 block text-[10px] uppercase font-bold">Total Orders</span>
 <span class="font-bold text-rose-500">{{ $customer->orders_count }} orders</span>
 </div>
 </div>

 <div class="flex items-center justify-end gap-2 pt-1 border-t border-stone-100">
 <a href="{{ route('admin.customers.show', $customer->id) }}" class="flex-1 inline-flex items-center justify-center gap-1 py-1.5 rounded-xl bg-stone-100 text-stone-700 text-xs font-semibold hover:bg-stone-200 transition-colors">
 <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
 Profile
 </a>
 <a href="{{ route('admin.customers.edit', $customer->id) }}" class="px-3 py-1.5 rounded-xl bg-stone-100 text-stone-700 text-xs font-semibold hover:bg-stone-200 transition-colors flex items-center gap-1">
 <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
 Edit
 </a>
 <form action="{{ route('admin.customers.destroy', $customer->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this customer? This will delete all order references!')">
 @csrf
 @method('DELETE')
 <button type="submit" class="px-3 py-1.5 rounded-xl bg-rose-50 text-rose-600 text-xs font-semibold hover:bg-rose-100 transition-colors flex items-center gap-1">
 <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></button>
 </form>
 </div>
 </div>
 @empty
 <div class="p-6 text-center text-stone-400 text-sm">
 No customers found matching that query.
 </div>
 @endforelse
 </div>

 @if($customers->hasPages())
 <div class="p-4 border-t border-stone-100">
 {{ $customers->links() }}
 </div>
 @endif
</div>
@endsection
