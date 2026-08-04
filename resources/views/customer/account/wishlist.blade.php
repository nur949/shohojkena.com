@extends('layouts.app')

@section('title', 'Wishlist — ShohojKena')

@section('content')
<div class="container-app py-8">
 <h1 class="text-2xl md:text-3xl font-bold font-display mb-6">Wishlist</h1>
 
 <div class="grid lg:grid-cols-[240px_1fr] gap-8">
 @include('customer.account._nav', ['active' => 'wishlist'])
 
 <div>
 @if($items->count() > 0)
 <div class="grid grid-cols-2 md:grid-cols-3 gap-4 md:gap-6">
 @foreach($items as $item)
 @php
 $product = $item->product;
 @endphp
 @if($product)
 <div class="product-card flex flex-col justify-between h-full relative" id="wishlist-item-{{ $item->id }}">
 <div>
 <div class="relative overflow-hidden aspect-square bg-stone-100">
 <a href="{{ route('product.show', $product->slug) }}">
 @php
 $primaryImage = $product->primaryImage?->image_path ?? ($product->images->first()?->image_path ?? 'https://picsum.photos/seed/' . $product->id . '/600/600');
 @endphp
 <img src="{{ $primaryImage }}" alt="{{ $product->name }}" loading="lazy" class="w-full h-full object-cover">
 </a>

 <!-- Badges -->
 <div class="absolute top-2 left-2 flex flex-col gap-1">
 @if($product->discount_percentage > 0)
 <span class="badge bg-rose-500 text-white">-{{ $product->discount_percentage }}%</span>
 @endif
 @if($product->is_new_arrival)
 <span class="badge bg-amber-400 text-white">New</span>
 @endif
 @if($product->is_best_selling)
 <span class="badge bg-stone-900 text-white">Popular</span>
 @endif
 </div>

 <!-- Remove from Wishlist button -->
 <a href="{{ route('wishlist.remove', $item->id) }}" class="absolute top-2 right-2 w-8 h-8 rounded-full bg-white shadow flex items-center justify-center text-stone-400 hover:text-rose-500 transition-colors" title="Remove from Wishlist">
 <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24">
 <path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/>
 </svg>
 </a>
 </div>

 <div class="p-3">
 <p class="text-[10px] uppercase font-bold tracking-wider text-stone-400 mb-0.5">{{ $product->brand?->name ?? 'Others' }}</p>
 <a href="{{ route('product.show', $product->slug) }}" class="block">
 <h3 class="font-semibold text-stone-800 text-xs line-clamp-2 leading-tight hover:text-rose-500 min-h-[2rem]">{{ $product->name }}</h3>
 </a>

 <!-- Price -->
 <div class="flex items-baseline gap-1.5 mt-1.5">
 <span class="text-sm font-bold text-rose-600">{{ formatPrice($product->display_price) }}</span>
 @if($product->discount_price)
 <span class="text-[10px] text-stone-400 line-through">{{ formatPrice($product->price) }}</span>
 @endif
 </div>

 <!-- Stock -->
 @if($product->stock_quantity > 0)
 <p class="text-[10px] mt-1 font-semibold flex items-center gap-1" style="color: #047857;">
 <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 inline-block"></span> In Stock
 </p>
 @else
 <p class="text-[10px] text-rose-700 mt-1 font-semibold flex items-center gap-1">
 <span class="w-1.5 h-1.5 rounded-full bg-rose-700 inline-block"></span> Out of Stock
 </p>
 @endif
 </div>
 </div>

 <!-- Always visible add to cart button -->
 <div class="p-3 pt-0">
 @if($product->stock_quantity > 0)
 <button onclick="addToCart({{ $product->id }})"
 class="w-full bg-stone-900 hover:bg-stone-850 text-white font-bold py-2 rounded-lg text-[11px] flex items-center justify-center gap-1.5 transition-colors">
 <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
 Place Order
 </button>
 @else
 <button disabled
 class="w-full bg-stone-100 text-stone-400 font-bold py-2 rounded-lg text-[11px] flex items-center justify-center gap-1.5 cursor-not-allowed">
 Out of Stock
 </button>
 @endif
 </div>
 </div>
 @endif
 @endforeach
 </div>
 @else
 <div class="text-center py-20 card bg-white">
 <div class="flex justify-center text-stone-300 mb-4">
 <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
 </div>
 <h3 class="text-xl font-bold text-stone-800 mb-2">Your wishlist is empty</h3>
 <p class="text-stone-500 mb-6">Save your favorite products to buy later.</p>
 <a href="{{ route('products.index') }}" class="btn-primary">View Products</a>
 </div>
 @endif
 </div>
 </div>
</div>
@endsection
