@extends('layouts.app')

@php
    $siteName = getSetting('site_name', 'ShohojKena');
    $seoTitle = $category->name . ' Price in Bangladesh — Buy 100% Original | ' . $siteName;
    $seoDescription = 'Buy 100% original ' . $category->name . ' products online in Bangladesh at best prices from ' . $siteName . '. Wide range of authentic items with cash on delivery & fast shipping across BD.';
    $categoryUrl = route('category.show', $category->slug);

    $breadcrumbSchema = [
        "@context" => "https://schema.org",
        "@type" => "BreadcrumbList",
        "itemListElement" => [
            [
                "@type" => "ListItem",
                "position" => 1,
                "name" => "Home",
                "item" => url('/'),
            ],
            [
                "@type" => "ListItem",
                "position" => 2,
                "name" => $category->name,
                "item" => $categoryUrl,
            ],
        ],
    ];

    $itemList = [];
    foreach ($products as $idx => $prod) {
        $itemList[] = [
            "@type" => "ListItem",
            "position" => $idx + 1,
            "url" => route('product.show', $prod->slug),
            "name" => $prod->name,
            "image" => $prod->primary_image_url ?? '',
        ];
    }

    $collectionSchema = [
        "@context" => "https://schema.org",
        "@type" => "CollectionPage",
        "name" => $category->name . " in Bangladesh",
        "url" => $categoryUrl,
        "description" => $seoDescription,
        "mainEntity" => [
            "@type" => "ItemList",
            "itemListElement" => $itemList,
        ],
    ];
@endphp

@section('title', $seoTitle)
@section('meta_description', $seoDescription)
@section('meta_image', $category->image ? asset($category->image) : null)

@push('head')
<script type="application/ld+json">
{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
<script type="application/ld+json">
{!! json_encode($collectionSchema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
@endpush

@section('content')
<div class="bg-gradient-to-r from-rose-50 to-pink-50 border-b border-stone-100">
 <div class="container-app py-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
 <div class="max-w-2xl">
 <nav class="text-sm text-stone-500 mb-2">
 <a href="{{ route('home') }}" class="hover:text-rose-500">Home</a> / <span class="text-stone-800">{{ $category->name }}</span>
 </nav>
 <h1 class="text-3xl md:text-4xl font-bold font-display text-stone-900">{{ $category->name }}</h1>
 @if($category->description)
 <p class="text-stone-600 mt-2 text-sm leading-relaxed">{{ $category->description }}</p>
 @endif
 </div>
 @if($category->image)
 <img src="{{ $category->image_url }}" alt="{{ $category->name }}" class="w-24 h-24 md:w-32 md:h-32 object-cover rounded-2xl border border-rose-100/50 shadow-md">
 @endif
 </div>
</div>

<div class="container-app py-8">
 @if($category->subCategories->count() > 0)
 <div class="flex flex-wrap gap-2 mb-6">
 <a href="{{ route('category.show', [$category->slug] + request()->except('sub_category')) }}" class="badge {{ !request('sub_category') ? 'bg-rose-500 text-white' : 'bg-stone-100 text-stone-600 hover:bg-rose-50' }}">All</a>
 @foreach($category->subCategories as $sub)
 <a href="{{ route('category.show', [$category->slug, 'sub_category' => $sub->slug] + request()->except('sub_category')) }}" class="badge {{ request('sub_category') === $sub->slug ? 'bg-rose-500 text-white' : 'bg-stone-100 text-stone-600 hover:bg-rose-50' }}">{{ $sub->name }}</a>
 @endforeach
 </div>
 @endif

 <!-- Mobile brands filter toggle -->
 <div class="lg:hidden mb-4" x-data="{ open: false }">
 <button @click="open = !open" class="btn-outline w-full flex items-center justify-center gap-1.5">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M22 3H2l8 9.46V19l4 2v-8.54L22 3z"></path></svg>
 Filters
 </button>
 <div x-show="open" x-transition class="mt-4 card p-4" style="display: none;">
 <form method="GET" id="brand-form-mobile" class="space-y-6">
 @foreach(request()->except(['brand', 'min_price', 'max_price']) as $key => $val)
 @if(is_array($val)) @foreach($val as $v) <input type="hidden" name="{{ $key }}[]" value="{{ $v }}"> @endforeach
 @else <input type="hidden" name="{{ $key }}" value="{{ $val }}"> @endif
 @endforeach

 <!-- Price Range -->
 <div>
 <h3 class="font-semibold text-stone-800 mb-3">Price Range</h3>
 <div class="flex items-center gap-2">
 <input type="number" name="min_price" placeholder="Min" value="{{ request('min_price') }}" class="input py-1.5 text-xs w-full" min="0">
 <span class="text-stone-400">—</span>
 <input type="number" name="max_price" placeholder="Max" value="{{ request('max_price') }}" class="input py-1.5 text-xs w-full" min="0">
 </div>
 <button type="submit" class="btn-primary btn-sm w-full mt-3">Apply Filter</button>
 </div>

 <!-- Brands -->
 <div>
 <h3 class="font-semibold text-stone-800 mb-3">Brands</h3>
 <div class="space-y-1.5">
 @php 
 $selectedBrands = request('brand');
 if (!is_array($selectedBrands)) {
 $selectedBrands = $selectedBrands ? explode(',', $selectedBrands) : [];
 }
 @endphp
 @foreach($brands as $brand)
 <label class="flex items-center gap-2 cursor-pointer hover:text-rose-500 text-sm py-1">
 <input type="checkbox" name="brand[]" value="{{ $brand->slug }}" class="rounded text-rose-500 focus:ring-rose-400" @checked(in_array($brand->slug, $selectedBrands)) onchange="this.form.requestSubmit()">
 {{ $brand->name }}
 </label>
 @endforeach
 </div>
 </div>

 <a href="{{ route('category.show', $category->slug) }}" class="btn-ghost btn-sm w-full text-center block mt-3">Filter Delete</a>
 </form>
 </div>
 </div>

 <div class="grid lg:grid-cols-[260px_1fr] gap-8">
 <aside class="hidden lg:block">
 <div class="card p-5">
 <form method="GET" id="brand-form" class="space-y-6">
 @foreach(request()->except(['brand', 'min_price', 'max_price']) as $key => $val)
 @if(is_array($val)) @foreach($val as $v) <input type="hidden" name="{{ $key }}[]" value="{{ $v }}"> @endforeach
 @else <input type="hidden" name="{{ $key }}" value="{{ $val }}"> @endif
 @endforeach

 <!-- Price Range -->
 <div>
 <h3 class="font-semibold text-stone-800 mb-3">Price Range</h3>
 <div class="flex items-center gap-2">
 <input type="number" name="min_price" placeholder="Min" value="{{ request('min_price') }}" class="input py-1.5 text-xs w-full" min="0">
 <span class="text-stone-400">—</span>
 <input type="number" name="max_price" placeholder="Maximum" value="{{ request('max_price') }}" class="input py-1.5 text-xs w-full" min="0">
 </div>
 <button type="submit" class="btn-primary btn-sm w-full mt-3">Apply</button>
 </div>

 <!-- Brands -->
 <div>
 <h3 class="font-semibold text-stone-800 mb-3">Brand</h3>
 <div class="space-y-1.5">
 @php 
 $selectedBrands = request('brand');
 if (!is_array($selectedBrands)) {
 $selectedBrands = $selectedBrands ? explode(',', $selectedBrands) : [];
 }
 @endphp
 @foreach($brands as $brand)
 <label class="flex items-center gap-2 cursor-pointer hover:text-rose-500 text-sm py-1">
 <input type="checkbox" name="brand[]" value="{{ $brand->slug }}" class="rounded text-rose-500 focus:ring-rose-400" @checked(in_array($brand->slug, $selectedBrands)) onchange="this.form.requestSubmit()">
 {{ $brand->name }}
 </label>
 @endforeach
 </div>
 </div>

 <a href="{{ route('category.show', $category->slug) }}" class="btn-ghost btn-sm w-full text-center block mt-3">Filter Delete</a>
 </form>
 </div>
 </aside>

 <div>
 <div class="flex items-center justify-between mb-6">
 <p class="text-sm text-stone-500">Total {{ $products->total() }} items</p>
 <form method="GET" id="sort-form">
 @foreach(request()->except('sort') as $key => $val)
 @if(is_array($val)) @foreach($val as $v) <input type="hidden" name="{{ $key }}[]" value="{{ $v }}"> @endforeach
 @else <input type="hidden" name="{{ $key }}" value="{{ $val }}"> @endif
 @endforeach
 <select name="sort" onchange="this.form.requestSubmit()" class="input py-2 text-sm w-auto">
 <option value="">Sort: New Products</option>
 <option value="price_low" @selected(request('sort') === 'price_low')>Price: Low to High</option>
 <option value="price_high" @selected(request('sort') === 'price_high')>Price: High to Low</option>
 <option value="popularity" @selected(request('sort') === 'popularity')>By Popularity</option>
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
 <h3 class="text-xl font-bold text-stone-800 mb-2">No Products Found</h3>
 <p class="text-stone-500">Try applying other filters.</p>
 </div>
 @endif
 </div>
 </div>
</div>
@endsection
