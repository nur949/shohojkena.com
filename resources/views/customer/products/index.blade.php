@extends('layouts.app')

@php
    $siteName = getSetting('site_name', 'ShohojKena');
    $seoTitle = 'All Original Products Price in Bangladesh — Online Shopping | ' . $siteName;
    $seoDescription = 'Buy 100% original cosmetics, skincare, haircare & wellness products at best prices in Bangladesh from ' . $siteName . '. Authentic brands, fast nationwide shipping & Cash on Delivery.';
    $productsUrl = route('products.index');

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
                "name" => "All Products",
                "item" => $productsUrl,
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
        "name" => "All Original Products Collection",
        "url" => $productsUrl,
        "description" => $seoDescription,
        "mainEntity" => [
            "@type" => "ItemList",
            "itemListElement" => $itemList,
        ],
    ];
@endphp

@section('title', $seoTitle)
@section('meta_description', $seoDescription)

@push('head')
<script type="application/ld+json">
{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
<script type="application/ld+json">
{!! json_encode($collectionSchema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
@endpush

@section('content')
<!-- Page Header -->
<div class="bg-white border-b border-stone-200/80">
    <div class="container-app py-5 sm:py-6">
        <h1 class="text-2xl sm:text-3xl font-extrabold font-display text-stone-900 tracking-wide uppercase">All Products</h1>
        <nav class="text-xs text-stone-500 font-medium mt-1.5 flex items-center gap-1.5">
            <a href="{{ route('home') }}" class="hover:text-rose-600 transition-colors">Home</a>
            <span class="text-stone-300">/</span>
            <span class="text-stone-800 font-semibold">Products</span>
            @if(request('category'))
                <span class="text-stone-300">/</span>
                <span class="text-rose-600 font-bold capitalize">{{ str_replace('-', ' ', request('category')) }}</span>
            @endif
        </nav>
    </div>
</div>

<div class="container-app py-6 md:py-10" x-data="{ mobileFiltersOpen: false }">
    <div class="grid lg:grid-cols-[280px_1fr] gap-8 items-start">
        
        <!-- Desktop Sidebar Filters -->
        <aside class="hidden lg:block bg-white rounded-3xl border border-stone-200/80 p-5 shadow-xs sticky top-24">
            <div class="flex items-center justify-between pb-4 mb-4 border-b border-stone-100">
                <h2 class="font-extrabold font-display text-base text-stone-900 uppercase tracking-wider flex items-center gap-2">
                    <svg class="w-4 h-4 text-rose-500" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 1 1-3 0m3 0a1.5 1.5 0 1 0-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-9.75 0h9.75"/></svg>
                    Filter Products
                </h2>
                <button type="button" onclick="window.productsFilter?.clearAllFilters()" class="text-xs font-bold text-stone-400 hover:text-rose-600 transition-colors cursor-pointer">
                    Clear all
                </button>
            </div>
            <div id="desktop-filters-container">
                @include('customer.products._filters_content')
            </div>
        </aside>

        <!-- Mobile Filter Modal / Drawer -->
        <div x-show="mobileFiltersOpen" 
             x-cloak 
             class="fixed inset-0 z-50 lg:hidden"
             style="display: none;"
        >
            <!-- Backdrop overlay -->
            <div x-show="mobileFiltersOpen" 
                 x-transition:enter="transition-opacity ease-out duration-200"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition-opacity ease-in duration-150"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 @click="mobileFiltersOpen = false"
                 class="fixed inset-0 bg-stone-950/60 backdrop-blur-xs"></div>

            <!-- Drawer panel -->
            <div x-show="mobileFiltersOpen" 
                 x-transition:enter="transform transition ease-out duration-250"
                 x-transition:enter-start="translate-x-full"
                 x-transition:enter-end="translate-x-0"
                 x-transition:leave="transform transition ease-in duration-200"
                 x-transition:leave-start="translate-x-0"
                 x-transition:leave-end="translate-x-full"
                 class="fixed inset-y-0 right-0 max-w-full flex w-full sm:max-w-sm bg-white shadow-2xl flex-col h-full z-10">
                <div class="px-5 py-4 border-b border-stone-100 flex items-center justify-between shrink-0 bg-stone-50/60">
                    <h2 class="text-base font-extrabold font-display text-stone-900 flex items-center gap-2">
                        <svg class="w-4 h-4 text-rose-500" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 1 1-3 0m3 0a1.5 1.5 0 1 0-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-9.75 0h9.75"/></svg>
                        Filters
                    </h2>
                    <button @click="mobileFiltersOpen = false" class="p-1.5 rounded-full hover:bg-stone-200/60 text-stone-500 hover:text-stone-800 transition-all cursor-pointer">
                        <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <div class="flex-1 overflow-y-auto p-5" id="mobile-filters-container">
                    @include('customer.products._filters_content')
                </div>
                <div class="p-4 border-t border-stone-100 bg-stone-50/80 flex gap-3">
                    <button type="button" @click="window.productsFilter?.clearAllFilters(); mobileFiltersOpen = false;" class="btn-ghost btn-sm flex-1 font-bold text-stone-600">Reset</button>
                    <button type="button" @click="mobileFiltersOpen = false" class="btn-primary btn-sm flex-1 font-bold">Apply Filters</button>
                </div>
            </div>
        </div>

        <!-- Main Product Area -->
        <main class="min-w-0" id="products-main-area">
            <!-- Toolbar -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4 pb-3 border-b border-stone-100">
                <div class="flex items-center justify-between w-full sm:w-auto gap-3">
                    <p id="products-count-display" class="text-xs sm:text-sm font-semibold text-stone-600">
                        {{ $products->total() > 0 ? "Showing " . $products->firstItem() . "–" . $products->lastItem() . " of " . $products->total() . " products" : "Showing 0 products" }}
                    </p>
                    
                    <!-- Mobile Filter Trigger Button -->
                    <button type="button" @click="mobileFiltersOpen = true" 
                        class="lg:hidden inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl border border-stone-300/80 bg-white text-stone-800 text-xs font-bold shadow-2xs hover:border-stone-400 active:scale-95 transition-all cursor-pointer">
                        <svg class="w-3.5 h-3.5 text-rose-500" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 1 1-3 0m3 0a1.5 1.5 0 1 0-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-9.75 0h9.75"/></svg>
                        <span>Filter</span>
                        <span id="mobile-filter-badge" class="px-1.5 py-0.2 bg-rose-500 text-white rounded-full text-[10px] {{ count($activeFilters ?? []) > 0 ? '' : 'hidden' }}">
                            {{ count($activeFilters ?? []) }}
                        </span>
                    </button>
                </div>

                <!-- Sort Control -->
                <div class="flex items-center gap-2 self-end sm:self-auto">
                    <label for="products-sort-select" class="text-xs font-bold text-stone-500 uppercase tracking-wider whitespace-nowrap">Sort:</label>
                    <select id="products-sort-select" 
                        onchange="window.productsFilter?.onSortChange(this.value)" 
                        class="input py-1.5 px-3 text-xs sm:text-sm font-semibold rounded-xl bg-white border border-stone-200/80 shadow-2xs focus:border-rose-500 cursor-pointer">
                        <option value="" @selected(!request('sort'))>Newest Arrivals</option>
                        <option value="price_low" @selected(request('sort') === 'price_low')>Price: Low to High</option>
                        <option value="price_high" @selected(request('sort') === 'price_high')>Price: High to Low</option>
                        <option value="popularity" @selected(request('sort') === 'popularity')>Most Popular</option>
                    </select>
                </div>
            </div>

            <!-- Active Filter Chips -->
            <div id="active-chips-container">
                @include('customer.products._active_chips', ['activeFilters' => $activeFilters ?? []])
            </div>

            <!-- Products List Wrapper with Loading Indicator -->
            <div id="products-list-wrapper" class="relative min-h-[350px]">
                <!-- Loading Spinner Overlay (Silent & Smooth) -->
                <div id="products-loading-overlay" class="absolute inset-0 bg-white/75 backdrop-blur-xs flex flex-col justify-center items-center z-20 transition-opacity duration-200 opacity-0 pointer-events-none">
                    <div class="animate-spin rounded-full h-10 w-10 border-3 border-rose-600 border-t-transparent shadow-sm"></div>
                    <span class="text-xs font-bold text-stone-700 mt-3 tracking-wide">Updating products...</span>
                </div>

                <!-- Product Cards Grid -->
                <div id="products-grid-container" class="transition-opacity duration-150">
                    @include('customer.products._product_list', ['products' => $products])
                </div>

                <!-- Pagination Container -->
                <div id="products-pagination-container">
                    @include('customer.products._pagination', ['products' => $products])
                </div>
            </div>
        </main>
    </div>
</div>

<!-- High Performance 100% AJAX Filtering Script -->
<script>
(function() {
    class ProductsFilterManager {
        constructor() {
            this.baseUrl = '{{ route('products.index') }}';
            this.isLoading = false;
            this.initListeners();
        }

        initListeners() {
            // Intercept pagination link clicks via event delegation
            document.addEventListener('click', (e) => {
                const paginationLink = e.target.closest('.ajax-pagination-wrapper a, #products-pagination-container a');
                if (paginationLink && paginationLink.href) {
                    e.preventDefault();
                    e.stopPropagation();
                    const url = new URL(paginationLink.href);
                    this.fetchProducts(url.search);
                }
            });

            // Handle browser Back / Forward buttons
            window.addEventListener('popstate', () => {
                if (window.location.pathname.endsWith('/products')) {
                    this.fetchProducts(window.location.search, false);
                }
            });
        }

        getQueryParams() {
            return new URLSearchParams(window.location.search);
        }

        setFilter(key, value) {
            const params = this.getQueryParams();
            if (value === null || value === '' || value === undefined) {
                params.delete(key);
            } else {
                params.set(key, value);
            }
            params.delete('page'); // Reset to page 1 on filter change
            this.fetchProducts(params.toString());
        }

        onCategoryChange(categorySlug) {
            const params = this.getQueryParams();
            if (categorySlug) {
                params.set('category', categorySlug);
            } else {
                params.delete('category');
            }
            params.delete('sub_category');
            params.delete('page');
            this.fetchProducts(params.toString());
        }

        onSubCategoryChange(subCategorySlug) {
            const params = this.getQueryParams();
            if (subCategorySlug) {
                params.set('sub_category', subCategorySlug);
            } else {
                params.delete('sub_category');
            }
            params.delete('page');
            this.fetchProducts(params.toString());
        }

        onBrandChange(brandSlug, isChecked) {
            const params = this.getQueryParams();
            const currentBrands = params.getAll('brand[]');
            // Handle both brand[] and brand string
            let brands = currentBrands.length > 0 ? currentBrands : (params.get('brand') ? params.get('brand').split(',') : []);

            if (isChecked) {
                if (!brands.includes(brandSlug)) {
                    brands.push(brandSlug);
                }
            } else {
                brands = brands.filter(b => b !== brandSlug);
            }

            params.delete('brand[]');
            params.delete('brand');
            brands.forEach(b => params.append('brand[]', b));

            params.delete('page');
            this.fetchProducts(params.toString());
        }

        setPriceRange(min, max) {
            const params = this.getQueryParams();
            if (min !== null && min !== undefined && min !== '') {
                params.set('min_price', min);
            } else {
                params.delete('min_price');
            }

            if (max !== null && max !== undefined && max !== '') {
                params.set('max_price', max);
            } else {
                params.delete('max_price');
            }

            params.delete('page');
            this.fetchProducts(params.toString());
        }

        applyCustomPrice() {
            const minEl = document.getElementById('filter-min-price');
            const maxEl = document.getElementById('filter-max-price');
            const min = minEl ? minEl.value.trim() : '';
            const max = maxEl ? maxEl.value.trim() : '';
            this.setPriceRange(min, max);
        }

        clearPrice() {
            this.setPriceRange('', '');
        }

        clearBrands() {
            const params = this.getQueryParams();
            params.delete('brand[]');
            params.delete('brand');
            params.delete('page');
            this.fetchProducts(params.toString());
        }

        onSortChange(sortValue) {
            this.setFilter('sort', sortValue);
        }

        removeFilter(type, val) {
            const params = this.getQueryParams();
            if (type === 'q') params.delete('q');
            else if (type === 'category') {
                params.delete('category');
                params.delete('sub_category');
            }
            else if (type === 'sub_category') params.delete('sub_category');
            else if (type === 'brand') {
                const currentBrands = params.getAll('brand[]');
                let brands = currentBrands.length > 0 ? currentBrands : (params.get('brand') ? params.get('brand').split(',') : []);
                brands = brands.filter(b => b !== val);
                params.delete('brand[]');
                params.delete('brand');
                brands.forEach(b => params.append('brand[]', b));
            }
            else if (type === 'price') {
                params.delete('min_price');
                params.delete('max_price');
            }
            else if (type === 'in_stock') {
                params.delete('in_stock');
            }
            params.delete('page');
            this.fetchProducts(params.toString());
        }

        clearAllFilters() {
            this.fetchProducts('');
        }

        filterBrandList(query) {
            const q = (query || '').toLowerCase().trim();
            document.querySelectorAll('#brand-checkboxes-list .brand-item').forEach(item => {
                const name = item.dataset.brandName || '';
                item.style.display = (name.includes(q)) ? 'flex' : 'none';
            });
        }

        async fetchProducts(queryString, updatePushState = true) {
            if (this.isLoading) return;
            this.isLoading = true;

            const cleanQuery = queryString ? (queryString.startsWith('?') ? queryString.substring(1) : queryString) : '';
            const targetUrl = this.baseUrl + (cleanQuery ? '?' + cleanQuery : '');

            // Show Loading Indicator
            const overlay = document.getElementById('products-loading-overlay');
            const gridContainer = document.getElementById('products-grid-container');
            if (overlay) {
                overlay.style.opacity = '1';
                overlay.style.pointerEvents = 'auto';
            }
            if (gridContainer) {
                gridContainer.style.opacity = '0.4';
            }

            try {
                const response = await fetch(targetUrl, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                });

                if (!response.ok) throw new Error('Failed to fetch filtered products');

                const data = await response.json();
                if (data.success) {
                    // Update Products Grid
                    if (gridContainer && data.html_products !== undefined) {
                        gridContainer.innerHTML = data.html_products;
                        if (window.Alpine && typeof window.Alpine.initTree === 'function') {
                            try { window.Alpine.initTree(gridContainer); } catch(e) {}
                        }
                    }

                    // Update Pagination
                    const paginationContainer = document.getElementById('products-pagination-container');
                    if (paginationContainer && data.html_pagination !== undefined) {
                        paginationContainer.innerHTML = data.html_pagination;
                    }

                    // Update Sidebars (Desktop & Mobile)
                    const desktopFilters = document.getElementById('desktop-filters-container');
                    if (desktopFilters && data.html_filters !== undefined) {
                        desktopFilters.innerHTML = data.html_filters;
                    }
                    const mobileFilters = document.getElementById('mobile-filters-container');
                    if (mobileFilters && data.html_filters !== undefined) {
                        mobileFilters.innerHTML = data.html_filters;
                    }

                    // Update Active Chips
                    const chipsContainer = document.getElementById('active-chips-container');
                    if (chipsContainer && data.html_active_chips !== undefined) {
                        chipsContainer.innerHTML = data.html_active_chips;
                    }

                    // Update Count Display
                    const countDisplay = document.getElementById('products-count-display');
                    if (countDisplay && data.showing_text) {
                        countDisplay.textContent = data.showing_text;
                    }

                    // Update Mobile Badge Count
                    const mobileBadge = document.getElementById('mobile-filter-badge');
                    if (mobileBadge) {
                        const count = data.active_filters_count || 0;
                        mobileBadge.textContent = count;
                        if (count > 0) mobileBadge.classList.remove('hidden');
                        else mobileBadge.classList.add('hidden');
                    }

                    // Update Browser URL
                    if (updatePushState) {
                        window.history.pushState({ path: targetUrl }, '', targetUrl);
                    }

                    // Smooth Scroll to Top of grid on mobile or if scrolled down
                    const mainArea = document.getElementById('products-main-area');
                    if (mainArea && window.scrollY > mainArea.offsetTop + 100) {
                        window.scrollTo({ top: mainArea.offsetTop - 80, behavior: 'smooth' });
                    }
                }
            } catch (err) {
                console.error('Error fetching filtered products:', err);
                if (typeof window.flash === 'function') {
                    window.flash('Could not update products. Please try again.', 'error');
                }
            } finally {
                this.isLoading = false;
                if (overlay) {
                    overlay.style.opacity = '0';
                    overlay.style.pointerEvents = 'none';
                }
                if (gridContainer) {
                    gridContainer.style.opacity = '1';
                }
            }
        }
    }

    // Initialize globally
    window.productsFilter = new ProductsFilterManager();
})();
</script>
@endsection
