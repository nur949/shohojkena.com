@extends('layouts.app')

@section('title', 'HTML Sitemap — All Products & Categories | ' . getSetting('site_name', 'ShohojKena'))
@section('meta_description', 'Explore all authentic cosmetics, skincare, haircare, and beauty products available at ShohojKena Bangladesh. Complete directory of products and categories.')

@push('head')
@php
$breadcrumbJson = [
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
        [
            '@type' => 'ListItem',
            'position' => 1,
            'name' => 'Home',
            'item' => route('home'),
        ],
        [
            '@type' => 'ListItem',
            'position' => 2,
            'name' => 'Sitemap',
            'item' => url('/sitemap'),
        ],
    ]
];
@endphp
<script type="application/ld+json">
{!! json_encode($breadcrumbJson, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
@endpush

@section('content')
<!-- Breadcrumbs -->
<div class="bg-stone-100 border-b border-stone-200">
    <div class="container-app py-4">
        <nav class="flex items-center gap-2 text-xs md:text-sm text-stone-600">
            <a href="{{ route('home') }}" class="hover:text-rose-600 transition-colors">Home</a>
            <span>/</span>
            <span class="text-stone-900 font-medium">Sitemap Directory</span>
        </nav>
    </div>
</div>

<div class="container-app py-8 md:py-12">
    <!-- Header -->
    <div class="text-center max-w-2xl mx-auto mb-10">
        <span class="text-rose-600 font-bold text-xs uppercase tracking-wider block mb-1">Site Navigation</span>
        <h1 class="text-3xl md:text-4xl font-bold font-display text-stone-900 mb-3">Complete Website Sitemap</h1>
        <p class="text-stone-600 text-sm md:text-base">Browse all categories, brands, informational pages, and 100% genuine beauty products on ShohojKena.</p>
    </div>

    <!-- Main Navigation Pages -->
    <div class="bg-white rounded-2xl border border-stone-200 p-6 md:p-8 shadow-xs mb-8">
        <h2 class="text-xl font-bold font-display text-stone-900 mb-4 pb-2 border-b border-stone-100 flex items-center gap-2">
            <span class="w-2 h-2 rounded-full bg-rose-500"></span>
            Main & Informational Pages
        </h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-7 gap-3">
            <a href="{{ route('home') }}" class="p-3 rounded-xl bg-stone-50 hover:bg-rose-50 hover:text-rose-600 border border-stone-200/60 font-medium text-sm transition-all text-stone-800 flex items-center justify-between">
                <span>Home</span>
                <span class="text-stone-400 text-xs">→</span>
            </a>
            <a href="{{ route('products.index') }}" class="p-3 rounded-xl bg-stone-50 hover:bg-rose-50 hover:text-rose-600 border border-stone-200/60 font-medium text-sm transition-all text-stone-800 flex items-center justify-between">
                <span>All Products</span>
                <span class="text-stone-400 text-xs">→</span>
            </a>
            <a href="{{ route('page.about') }}" class="p-3 rounded-xl bg-stone-50 hover:bg-rose-50 hover:text-rose-600 border border-stone-200/60 font-medium text-sm transition-all text-stone-800 flex items-center justify-between">
                <span>About Us</span>
                <span class="text-stone-400 text-xs">→</span>
            </a>
            <a href="{{ route('page.contact') }}" class="p-3 rounded-xl bg-stone-50 hover:bg-rose-50 hover:text-rose-600 border border-stone-200/60 font-medium text-sm transition-all text-stone-800 flex items-center justify-between">
                <span>Contact Us</span>
                <span class="text-stone-400 text-xs">→</span>
            </a>
            <a href="{{ route('page.return-refund-policy') }}" class="p-3 rounded-xl bg-stone-50 hover:bg-rose-50 hover:text-rose-600 border border-stone-200/60 font-medium text-sm transition-all text-stone-800 flex items-center justify-between">
                <span>Return & Refund</span>
                <span class="text-stone-400 text-xs">→</span>
            </a>
            <a href="{{ route('page.privacy') }}" class="p-3 rounded-xl bg-stone-50 hover:bg-rose-50 hover:text-rose-600 border border-stone-200/60 font-medium text-sm transition-all text-stone-800 flex items-center justify-between">
                <span>Privacy Policy</span>
                <span class="text-stone-400 text-xs">→</span>
            </a>
            <a href="{{ route('page.terms') }}" class="p-3 rounded-xl bg-stone-50 hover:bg-rose-50 hover:text-rose-600 border border-stone-200/60 font-medium text-sm transition-all text-stone-800 flex items-center justify-between">
                <span>Terms</span>
                <span class="text-stone-400 text-xs">→</span>
            </a>
        </div>
    </div>

    <!-- Categories & Products Tree -->
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
        @foreach($categories as $cat)
        <div class="bg-white rounded-2xl border border-stone-200 p-5 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between pb-3 border-b border-stone-100 mb-3">
                    <a href="{{ route('category.show', $cat->slug) }}" class="font-bold font-display text-lg text-stone-900 hover:text-rose-600 transition-colors">
                        {{ $cat->name }}
                    </a>
                    <span class="text-xs font-semibold px-2 py-0.5 rounded-full bg-rose-50 text-rose-700">
                        {{ $cat->products->count() }} items
                    </span>
                </div>
                
                @if($cat->products->count() > 0)
                <ul class="space-y-2 mb-4">
                    @foreach($cat->products as $p)
                    <li>
                        <a href="{{ route('product.show', $p->slug) }}" class="text-xs md:text-sm text-stone-700 hover:text-rose-600 transition-colors flex items-start gap-1.5 py-0.5">
                            <span class="text-stone-400 mt-1 text-[10px]">•</span>
                            <span class="line-clamp-1">{{ $p->name }}</span>
                        </a>
                    </li>
                    @endforeach
                </ul>
                @else
                <p class="text-xs text-stone-500 italic py-2">No products in this category.</p>
                @endif
            </div>

            <a href="{{ route('category.show', $cat->slug) }}" class="mt-2 text-xs font-bold text-rose-600 hover:text-rose-700 flex items-center gap-1">
                <span>View all {{ $cat->name }}</span>
                <span>→</span>
            </a>
        </div>
        @endforeach
    </div>

    <!-- Complete Product Directory (A-Z) -->
    <div class="bg-white rounded-2xl border border-stone-200 p-6 md:p-8 shadow-xs mb-8">
        <div class="flex items-center justify-between pb-3 border-b border-stone-100 mb-6">
            <div>
                <h2 class="text-xl font-bold font-display text-stone-900">All Products Directory ({{ $allProducts->count() }})</h2>
                <p class="text-xs text-stone-500 mt-0.5">Direct links to all genuine beauty products available for fast nationwide delivery in Bangladesh.</p>
            </div>
            <a href="{{ route('products.index') }}" class="text-xs font-bold text-rose-600 hover:text-rose-700">Shop Catalog →</a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
            @foreach($allProducts as $prod)
            <div class="flex items-center gap-3 p-2.5 rounded-xl border border-stone-100 hover:border-rose-200 hover:bg-rose-50/30 transition-all group">
                <a href="{{ route('product.show', $prod->slug) }}" class="w-12 h-12 rounded-lg bg-stone-100 overflow-hidden shrink-0 block">
                    <img src="{{ $prod->thumb_image_url }}" alt="{{ $prod->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform" loading="lazy" width="48" height="48">
                </a>
                <div class="min-w-0 flex-1">
                    <a href="{{ route('product.show', $prod->slug) }}" class="text-xs font-semibold text-stone-850 group-hover:text-rose-600 transition-colors line-clamp-2 block leading-snug">
                        {{ $prod->name }}
                    </a>
                    <span class="text-[11px] text-rose-600 font-bold mt-0.5 block">
                        {{ formatPrice($prod->display_price) }}
                    </span>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Brands Directory -->
    @if($brands->count() > 0)
    <div class="bg-white rounded-2xl border border-stone-200 p-6 md:p-8 shadow-xs">
        <h2 class="text-xl font-bold font-display text-stone-900 mb-4 pb-2 border-b border-stone-100">
            Brand Directory
        </h2>
        <div class="flex flex-wrap gap-2.5">
            @foreach($brands as $brand)
            <a href="{{ route('products.index', ['brand' => $brand->slug]) }}" class="px-3.5 py-1.5 rounded-xl bg-stone-50 hover:bg-rose-50 hover:text-rose-600 border border-stone-200/60 text-xs font-semibold text-stone-800 transition-all">
                {{ $brand->name }} <span class="text-stone-400 font-normal">({{ $brand->products_count }})</span>
            </a>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
