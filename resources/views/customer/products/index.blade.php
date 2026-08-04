@extends('layouts.app')

@section('title', 'All Original Product Collection — ShohojKena')
@section('meta_description', 'Buy original cosmetics, skincare, haircare & beauty products at best prices in Bangladesh from ShohojKena. 100% genuine brands & fast delivery.')

@push('scripts')
<script type="application/ld+json">
{
 "@@context": "https://schema.org",
 "@type": "BreadcrumbList",
 "itemListElement": [
 {
 "@type": "ListItem",
 "position": 1,
 "name": "Home",
 "item": "{{ route('home') }}"
 },
 {
 "@type": "ListItem",
 "position": 2,
 "name": "All Products",
 "item": "{{ route('products.index') }}"
 }
 ]
}
</script>
<script type="application/ld+json">
{
 "@@context": "https://schema.org",
 "@type": "CollectionPage",
 "name": "All Original Product Collection",
 "url": "{{ route('products.index') }}",
 "description": "Buy original cosmetics, skincare, haircare & beauty products at best prices in Bangladesh from ShohojKena.",
 "mainEntity": {
 "@type": "ItemList",
 "itemListElement": [
 @foreach($products as $idx => $prod)
 {
 "@type": "ListItem",
 "position": {{ $idx + 1 }},
 "url": "{{ route('product.show', $prod->slug) }}",
 "name": "{{ addslashes($prod->name) }}",
 "image": "{{ $prod->primary_image_url }}"
 }@if(!$loop->last),@endif
 @endforeach
 ]
 }
}
</script>
@endpush

@section('content')
<div class="bg-white border-b border-stone-100">
 <div class="container-app py-6">
 <h1 class="text-2xl md:text-3xl font-bold font-display">All Products</h1>
 <nav class="text-sm text-stone-500 mt-1">
 <a href="{{ route('home') }}" class="hover:text-rose-500">Home</a> / <span class="text-stone-800">Products</span>
 </nav>
 </div>
</div>

<div class="container-app py-8">
 <div class="grid lg:grid-cols-[260px_1fr] gap-8">
 <!-- Sidebar Filters -->
 <aside class="hidden lg:block">
 @include('customer.products._filters')
 </aside>

 <!-- Mobile filter toggle -->
 <div class="lg:hidden mb-4" x-data="{ open: false }">
 <button @click="open = !open" class="btn-outline w-full flex items-center justify-center gap-1.5">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M22 3H2l8 9.46V19l4 2v-8.54L22 3z"></path></svg>
 Filters
 </button>
 <div x-show="open" x-transition class="mt-4 card p-4" style="display: none;">
 @include('customer.products._filters')
 </div>
 </div>

 <!-- Products -->
 <div>
 <!-- Toolbar -->
 <div class="flex items-center justify-between mb-6">
 <p class="text-sm text-stone-500">Showing {{ $products->total() }} products</p>
 <form method="GET" class="flex items-center gap-2" id="sort-form">
 @foreach(request()->except('sort') as $key => $val)
 @if(is_array($val)) @foreach($val as $v) <input type="hidden" name="{{ $key }}[]" value="{{ $v }}"> @endforeach
 @else <input type="hidden" name="{{ $key }}" value="{{ $val }}"> @endif
 @endforeach
 <select name="sort" onchange="document.getElementById('sort-form').requestSubmit()" class="input py-2 text-sm w-auto">
 <option value="">Sort by: Newest</option>
 <option value="price_low" @selected(request('sort') === 'price_low')>Price: Low to High</option>
 <option value="price_high" @selected(request('sort') === 'price_high')>Price: High to Low</option>
 <option value="popularity" @selected(request('sort') === 'popularity')>Popularity</option>
 </select>
 </form>
 </div>

 @if($products->count() > 0)
 <div class="grid grid-cols-2 md:grid-cols-3 gap-4 md:gap-6">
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
 <h3 class="text-xl font-bold text-stone-800 mb-2">No products found</h3>
 <p class="text-stone-500 mb-4">Try adjusting your filters or search terms.</p>
 <a href="{{ route('products.index') }}" class="btn-primary">Clear Filters</a>
 </div>
 @endif
 </div>
 </div>
</div>
@endsection
