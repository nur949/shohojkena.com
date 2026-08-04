@extends('layouts.admin')

@section('title', 'Brand Management')
@section('page_title', 'Brand Management')

@section('content')
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-6">
 <p class="text-xs sm:text-sm text-stone-500">Add, edit, or manage store brands.</p>
 <a href="{{ route('admin.brands.create') }}" class="btn btn-primary btn-sm flex items-center gap-1.5 whitespace-nowrap">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path></svg>
 Add New Brand
 </a>
</div>

<div class="bg-white rounded-2xl border border-stone-200/60 shadow-sm overflow-hidden">
 <!-- Desktop Table View -->
 <div class="hidden md:block overflow-x-auto">
 <table class="w-full text-left border-collapse">
 <thead>
 <tr class="bg-stone-50 text-stone-500 text-xs font-semibold uppercase tracking-wider border-b border-stone-150 whitespace-nowrap">
 <th class="p-4 pl-6">Brand Name</th>
 <th class="p-4">Description</th>
 <th class="p-4">Total Products</th>
 <th class="p-4">Status</th>
 <th class="p-4 pr-6 text-right">Actions</th>
 </tr>
 </thead>
 <tbody class="divide-y divide-stone-100 text-sm text-stone-700">
 @forelse($brands as $brand)
 <tr class="hover:bg-stone-50/50 transition-colors">
 <td class="p-4 pl-6 font-bold text-stone-900 whitespace-nowrap">
 {{ $brand->name }}
 </td>
 <td class="p-4">
 <span class="line-clamp-2 text-stone-500 max-w-sm">{{ $brand->description ?? 'No description available' }}</span>
 </td>
 <td class="p-4 font-semibold text-rose-500 whitespace-nowrap">
 {{ $brand->products_count }} {{ Str::plural('Product', $brand->products_count) }}
 </td>
 <td class="p-4 whitespace-nowrap">
 <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $brand->status ? 'bg-emerald-50 text-emerald-600' : 'bg-stone-100 text-stone-600' }}">
 {{ $brand->status ? 'Active' : 'Inactive' }}
 </span>
 </td>
 <td class="p-4 pr-6 text-right space-x-1.5 whitespace-nowrap">
 <a href="{{ route('admin.brands.edit', $brand->id) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-stone-100 hover:bg-rose-50 hover:text-rose-500 transition-all text-stone-600" title="Edit">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
 </a>
 <form method="POST" action="{{ route('admin.brands.destroy', $brand->id) }}" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this brand?');">
 @csrf
 @method('DELETE')
 <button type="submit" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-stone-100 hover:bg-rose-50 hover:text-rose-500 transition-all text-stone-600" title="Delete">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
 </button>
 </form>
 </td>
 </tr>
 @empty
 <tr>
 <td colspan="5" class="p-8 text-center text-stone-400">
 No brands found.
 </td>
 </tr>
 @endforelse
 </tbody>
 </table>
 </div>

 <!-- Mobile Responsive Cards View -->
 <div class="md:hidden divide-y divide-stone-100">
 @forelse($brands as $brand)
 <div class="p-4 space-y-3">
 <div class="flex items-center justify-between gap-2">
 <h4 class="font-bold text-stone-900 text-sm truncate">{{ $brand->name }}</h4>
 <span class="px-2 py-0.5 rounded-full text-[10px] font-bold shrink-0 {{ $brand->status ? 'bg-emerald-50 text-emerald-600' : 'bg-stone-100 text-stone-600' }}">
 {{ $brand->status ? 'Active' : 'Inactive' }}
 </span>
 </div>

 <p class="text-xs text-stone-500 line-clamp-2">{{ $brand->description ?? 'No description available' }}</p>

 <div class="flex items-center justify-between text-xs pt-1">
 <span class="text-stone-400">Total Products:</span>
 <span class="font-bold text-rose-500">{{ $brand->products_count }} {{ Str::plural('Product', $brand->products_count) }}</span>
 </div>

 <div class="flex items-center justify-end gap-2 pt-2 border-t border-stone-100">
 <a href="{{ route('admin.brands.edit', $brand->id) }}" class="flex-1 inline-flex items-center justify-center gap-1 py-1.5 rounded-xl bg-stone-100 text-stone-700 text-xs font-semibold hover:bg-stone-200 transition-colors">
 <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
 Edit
 </a>
 <form method="POST" action="{{ route('admin.brands.destroy', $brand->id) }}" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this brand?');">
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
 No brands found.
 </div>
 @endforelse
 </div>
</div>
@endsection
