@extends('layouts.app')

@section('title', 'Search: ' . ($keyword ?? '') . ' — ' . getSetting('site_name', 'ShohojKena'))

@section('content')
<div class="bg-white border-b border-stone-100">
 <div class="container-app py-6">
 <h1 class="text-2xl md:text-3xl font-bold font-display">Search Results</h1>
 @if($keyword)
 <p class="text-stone-500 mt-1">"<strong class="text-stone-800">{{ $keyword }}</strong>" Search Results — Total {{ $products->total() }} items found</p>
 @endif
 </div>
</div>

<div class="container-app py-8">
 @if($products->count() > 0)
 <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6">
 @foreach($products as $product)
 <x-product-card :product="$product" :index="$loop->index" />
 @endforeach
 </div>
 <div class="mt-8">{{ $products->links() }}</div>
 @else
 <div class="text-center py-20">
 <div class="text-stone-300 w-16 h-16 mx-auto mb-4">
 <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
 <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"></path>
 </svg>
 </div>
 <h3 class="text-xl font-bold text-stone-800 mb-2">No Products Found</h3>
 <p class="text-stone-500 mb-4">No products matched your search criteria.</p>
 <a href="{{ route('products.index') }}" class="btn-primary">View All Products</a>
 </div>
 @endif
</div>
@endsection
