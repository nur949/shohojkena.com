@extends('layouts.admin')

@section('title', 'Manage Landing Pages')
@section('page_title', 'Landing Pages')

@section('content')
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-6">
 <p class="text-xs sm:text-sm text-stone-500">Create, customize, and manage professional single-page landing pages for Facebook & TikTok ads.</p>
 <a href="{{ route('admin.landing_pages.create') }}" class="btn btn-primary btn-sm flex items-center gap-1.5 bg-rose-500 hover:bg-rose-600 text-white font-bold py-2 px-4 rounded-xl transition-all shadow-sm whitespace-nowrap">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path></svg>
 Create Landing Page
 </a>
</div>

<div class="bg-white rounded-2xl border border-stone-200/60 shadow-sm overflow-hidden">
 <!-- Desktop Table View -->
 <div class="hidden md:block overflow-x-auto">
 <table class="w-full text-left border-collapse">
 <thead>
 <tr class="bg-stone-50 text-stone-500 text-xs font-semibold uppercase tracking-wider border-b border-stone-150 whitespace-nowrap">
 <th class="p-4 pl-6">Page Title</th>
 <th class="p-4">Linked Product</th>
 <th class="p-4">Target Landing URL</th>
 <th class="p-4">Pixel IDs</th>
 <th class="p-4">Status</th>
 <th class="p-4 pr-6 text-right">Actions</th>
 </tr>
 </thead>
 <tbody class="divide-y divide-stone-100 text-sm text-stone-700">
 @forelse($landingPages as $lp)
 <tr class="hover:bg-stone-50/50 transition-colors">
 <td class="p-4 pl-6 whitespace-nowrap">
 <div class="font-bold text-stone-900">{{ $lp->title }}</div>
 <span class="text-xs text-stone-400 font-mono">Slug: /lp/{{ $lp->slug }}</span>
 </td>
 <td class="p-4 font-semibold text-stone-850 whitespace-nowrap">
 @if($lp->product)
 <a href="{{ route('admin.products.edit', $lp->product->id) }}" class="text-rose-500 hover:underline">
 {{ $lp->product->name }}
 </a>
 @else
 <span class="text-stone-400">None</span>
 @endif
 </td>
 <td class="p-4 whitespace-nowrap">
 <a href="{{ route('landing.show', $lp->slug) }}" target="_blank" class="inline-flex items-center gap-1 text-blue-600 hover:text-blue-800 font-medium hover:underline">
 <span>Preview Page</span>
 <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"></path></svg>
 </a>
 </td>
 <td class="p-4 text-xs text-stone-500 space-y-0.5 whitespace-nowrap">
 <div>FB: <span class="font-mono bg-stone-100 px-1 py-0.5 rounded text-[10px]">{{ $lp->fb_pixel_id ?? 'Not Set' }}</span></div>
 <div>TT: <span class="font-mono bg-stone-100 px-1 py-0.5 rounded text-[10px]">{{ $lp->tiktok_pixel_id ?? 'Not Set' }}</span></div>
 </td>
 <td class="p-4 whitespace-nowrap">
 <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $lp->status ? 'bg-emerald-50 text-emerald-600' : 'bg-stone-100 text-stone-600' }}">
 {{ $lp->status ? 'Active' : 'Inactive' }}
 </span>
 </td>
 <td class="p-4 pr-6 text-right space-x-1.5 whitespace-nowrap">
 <a href="{{ route('admin.landing_pages.edit', $lp->id) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-stone-100 hover:bg-rose-50 hover:text-rose-500 transition-all text-stone-600" title="Edit">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
 </a>
 <form method="POST" action="{{ route('admin.landing_pages.destroy', $lp->id) }}" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this landing page?');">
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
 <td colspan="6" class="p-8 text-center text-stone-400">
 No landing pages found. Click "Create Landing Page" to get started.
 </td>
 </tr>
 @endforelse
 </tbody>
 </table>
 </div>

 <!-- Mobile Responsive Cards View -->
 <div class="md:hidden divide-y divide-stone-100">
 @forelse($landingPages as $lp)
 <div class="p-4 space-y-3">
 <div class="flex items-center justify-between gap-2">
 <h4 class="font-bold text-stone-900 text-sm truncate">{{ $lp->title }}</h4>
 <span class="px-2 py-0.5 rounded-full text-[10px] font-bold shrink-0 {{ $lp->status ? 'bg-emerald-50 text-emerald-600' : 'bg-stone-100 text-stone-600' }}">
 {{ $lp->status ? 'Active' : 'Inactive' }}
 </span>
 </div>

 <div class="bg-stone-50 rounded-xl p-2.5 text-xs space-y-1.5 border border-stone-150">
 <div class="flex items-center justify-between">
 <span class="text-stone-400 font-semibold">Endpoint:</span>
 <span class="font-mono text-stone-700 font-semibold">/lp/{{ $lp->slug }}</span>
 </div>
 <div class="flex items-center justify-between">
 <span class="text-stone-400 font-semibold">Product:</span>
 <span class="font-semibold text-rose-500 truncate max-w-[180px]">
 {{ $lp->product ? $lp->product->name : 'None' }}
 </span>
 </div>
 <div class="flex items-center justify-between text-[11px] text-stone-500 pt-1 border-t border-stone-200/60">
 <span>FB Pixel: <strong class="font-mono text-stone-700">{{ $lp->fb_pixel_id ?? 'None' }}</strong></span>
 <span>TikTok: <strong class="font-mono text-stone-700">{{ $lp->tiktok_pixel_id ?? 'None' }}</strong></span>
 </div>
 </div>

 <div class="flex items-center justify-end gap-2 pt-1 border-t border-stone-100">
 <a href="{{ route('landing.show', $lp->slug) }}" target="_blank" class="px-3 py-1.5 rounded-xl bg-blue-50 text-blue-600 text-xs font-semibold hover:bg-blue-100 transition-colors flex items-center gap-1">
 <span>Preview</span>
 <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/></svg>
 </a>
 <a href="{{ route('admin.landing_pages.edit', $lp->id) }}" class="flex-1 inline-flex items-center justify-center gap-1 py-1.5 rounded-xl bg-stone-100 text-stone-700 text-xs font-semibold hover:bg-stone-200 transition-colors">
 <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
 Edit
 </a>
 <form method="POST" action="{{ route('admin.landing_pages.destroy', $lp->id) }}" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this landing page?');">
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
 No landing pages found. Click "Create Landing Page" to get started.
 </div>
 @endforelse
 </div>
</div>
@endsection
