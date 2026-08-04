@extends('layouts.admin')

@section('title', 'Manage Products')
@section('page_title', 'Products Management')

@section('content')
<div x-data="productManager()" x-init="init()" class="space-y-6">

  <!-- Overview Stats Summary (Dynamic Real-Time Alpine Data) -->
  <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
    <div class="bg-white p-4 rounded-2xl border border-stone-200/60 shadow-sm flex items-center gap-3">
      <div class="w-10 h-10 rounded-xl bg-stone-100 text-stone-600 flex items-center justify-center flex-shrink-0">
        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
      </div>
      <div>
        <p class="text-xs font-medium text-stone-400 uppercase tracking-wider">Total Items</p>
        <p class="text-lg font-bold text-stone-900" x-text="totalCount">{{ $products->total() }}</p>
      </div>
    </div>
    <div class="bg-white p-4 rounded-2xl border border-stone-200/60 shadow-sm flex items-center gap-3">
      <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center flex-shrink-0">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
      </div>
      <div>
        <p class="text-xs font-medium text-stone-400 uppercase tracking-wider">Active</p>
        <p class="text-lg font-bold text-emerald-600" x-text="activeCount">{{ \App\Models\Product::where('status', true)->count() }}</p>
      </div>
    </div>
    <div class="bg-white p-4 rounded-2xl border border-stone-200/60 shadow-sm flex items-center gap-3">
      <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center flex-shrink-0">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
      </div>
      <div>
        <p class="text-xs font-medium text-stone-400 uppercase tracking-wider">Low Stock</p>
        <p class="text-lg font-bold text-amber-600" x-text="lowStockCount">{{ \App\Models\Product::whereBetween('stock_quantity', [1, 5])->count() }}</p>
      </div>
    </div>
    <div class="bg-white p-4 rounded-2xl border border-stone-200/60 shadow-sm flex items-center gap-3">
      <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center flex-shrink-0">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
      </div>
      <div>
        <p class="text-xs font-medium text-stone-400 uppercase tracking-wider">Out of Stock</p>
        <p class="text-lg font-bold text-rose-600" x-text="outOfStockCount">{{ \App\Models\Product::where('stock_quantity', '<=', 0)->count() }}</p>
      </div>
    </div>
  </div>

  <!-- Filters & Action Bar (Live Real-Time Search & Filtering) -->
  <div class="bg-white rounded-2xl border border-stone-200/60 p-4 shadow-sm space-y-3">
    <form @submit.prevent="fetchProducts()" class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
      <!-- Search & Filters Grid -->
      <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-6 gap-2.5 flex-1">
        <!-- Live Real-Time Search Input -->
        <div class="relative">
          <input type="text"
                 x-model.debounce.150ms="search"
                 @input="fetchProducts()"
                 class="w-full pl-9 pr-8 py-2 text-xs rounded-xl border border-stone-300 focus:border-rose-500 focus:ring-rose-500"
                 placeholder="Search name, SKU, code...">
          <svg class="w-4 h-4 text-stone-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
          <button type="button" x-show="search" @click="search = ''; fetchProducts()" class="absolute right-2.5 top-2.5 text-stone-400 hover:text-stone-700 text-xs font-bold">✕</button>
        </div>

        <!-- Category Filter -->
        <select x-model="categoryId" @change="fetchProducts()" class="w-full py-2 px-3 text-xs rounded-xl border border-stone-300 focus:border-rose-500 focus:ring-rose-500">
          <option value="">All Categories</option>
          @foreach($categories as $cat)
          <option value="{{ $cat->id }}">{{ $cat->name }}</option>
          @endforeach
        </select>

        <!-- Brand Filter -->
        <select x-model="brandId" @change="fetchProducts()" class="w-full py-2 px-3 text-xs rounded-xl border border-stone-300 focus:border-rose-500 focus:ring-rose-500">
          <option value="">All Brands</option>
          @foreach($brands as $brand)
          <option value="{{ $brand->id }}">{{ $brand->name }}</option>
          @endforeach
        </select>

        <!-- Stock Filter -->
        <select x-model="stockFilter" @change="fetchProducts()" class="w-full py-2 px-3 text-xs rounded-xl border border-stone-300 focus:border-rose-500 focus:ring-rose-500">
          <option value="">All Stock Levels</option>
          <option value="in_stock">In Stock (> 5)</option>
          <option value="low_stock">Low Stock (1 - 5)</option>
          <option value="out_of_stock">Out of Stock (0)</option>
        </select>

        <!-- Status Filter -->
        <select x-model="statusFilter" @change="fetchProducts()" class="w-full py-2 px-3 text-xs rounded-xl border border-stone-300 focus:border-rose-500 focus:ring-rose-500">
          <option value="">All Statuses</option>
          <option value="active">Active Only</option>
          <option value="inactive">Inactive Only</option>
        </select>

        <!-- Sort Filter -->
        <select x-model="sortOrder" @change="fetchProducts()" class="w-full py-2 px-3 text-xs rounded-xl border border-stone-300 focus:border-rose-500 focus:ring-rose-500 font-semibold bg-stone-50">
          <option value="">Sort: Newest</option>
          <option value="price_low">Price: Low → High</option>
          <option value="price_high">Price: High → Low</option>
          <option value="name_asc">Name: A → Z</option>
          <option value="stock_low">Stock: Low → High</option>
        </select>
      </div>

      <!-- Action buttons -->
      <div class="flex items-center gap-2 shrink-0 justify-end">
        <button type="button" @click="resetFilters()" x-show="hasActiveFilters()" x-cloak class="px-3 py-2 text-xs font-semibold text-stone-600 bg-stone-100 hover:bg-stone-200 rounded-xl transition-colors">
          Reset Filters
        </button>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm whitespace-nowrap flex items-center gap-1.5 shadow-sm">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
          Add Product
        </a>
      </div>
    </form>
  </div>

  <!-- Products Table & Cards Wrapper (Live Real-Time Loader) -->
  <div class="relative bg-white rounded-2xl border border-stone-200/60 shadow-sm overflow-hidden">
    <!-- Loading Overlay -->
    <div x-show="loading" x-cloak class="absolute inset-0 bg-white/70 backdrop-blur-[1px] z-20 flex items-center justify-center">
      <div class="flex items-center gap-2 bg-stone-900 text-white px-4 py-2 rounded-xl text-xs font-semibold shadow-lg animate-pulse">
        <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
        <span>Searching products...</span>
      </div>
    </div>

    <!-- Dynamic Content Container -->
    <div id="products-content-container" @click="handlePaginationClick($event)">
      @include('admin.products._table')
    </div>
  </div>

  <!-- Quick View Alpine Modal -->
  <div x-show="quickViewModal"
       x-cloak
       class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-stone-900/60 backdrop-blur-sm"
       x-transition:enter="transition ease-out duration-200"
       x-transition:enter-start="opacity-0"
       x-transition:enter-end="opacity-100"
       x-transition:leave="transition ease-in duration-150"
       x-transition:leave-start="opacity-100"
       x-transition:leave-end="opacity-0">
    <div @click.away="quickViewModal = false" class="bg-white rounded-2xl border border-stone-200/60 shadow-2xl max-w-xl w-full overflow-hidden">
      <div class="p-4 border-b border-stone-100 flex items-center justify-between bg-stone-50/50">
        <h3 class="font-bold text-stone-900 text-sm" x-text="activeProduct?.name || 'Product Details'"></h3>
        <button type="button" @click="quickViewModal = false" class="text-stone-400 hover:text-stone-700">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
      </div>
      <div class="p-6 space-y-4 max-h-[80vh] overflow-y-auto">
        <div class="flex gap-4 items-start">
          <img :src="activeProduct?.primary_image_url || 'https://placehold.co/100'" class="w-24 h-24 rounded-xl object-cover border border-stone-200 flex-shrink-0">
          <div class="space-y-1 text-xs">
            <p class="font-bold text-stone-900 text-base" x-text="activeProduct?.name"></p>
            <p class="text-rose-500 font-mono font-bold">SKU: <span x-text="activeProduct?.sku"></span></p>
            <p class="text-stone-500">Category: <span class="font-semibold text-stone-700" x-text="activeProduct?.category?.name"></span></p>
            <p class="text-stone-500" x-show="activeProduct?.brand">Brand: <span class="font-semibold text-stone-700" x-text="activeProduct?.brand?.name"></span></p>
            <div class="pt-1 flex items-center gap-2">
              <span class="text-lg font-bold text-stone-900" x-text="'{{ getSetting('currency_symbol', 'Tk ') }}' + (activeProduct?.discount_price || activeProduct?.price)"></span>
              <span x-show="activeProduct?.discount_price" class="line-through text-stone-400 text-xs" x-text="'{{ getSetting('currency_symbol', 'Tk ') }}' + activeProduct?.price"></span>
            </div>
          </div>
        </div>

        <div class="border-t border-stone-100 pt-3 text-xs space-y-2">
          <p class="font-semibold text-stone-800">Short Description:</p>
          <p class="text-stone-600 leading-relaxed" x-text="activeProduct?.short_description || 'No short description provided.'"></p>
        </div>
      </div>
      <div class="p-4 border-t border-stone-100 bg-stone-50 flex justify-end gap-2">
        <button type="button" @click="quickViewModal = false" class="btn btn-ghost btn-sm">Close</button>
        <a :href="'/admin/products/' + activeProduct?.id + '/edit'" class="btn btn-primary btn-sm">Edit Full Details</a>
      </div>
    </div>
  </div>

</div>

<script>
  function productManager() {
    return {
      search: '{{ request('search') }}',
      categoryId: '{{ request('category_id') }}',
      brandId: '{{ request('brand_id') }}',
      stockFilter: '{{ request('stock_filter') }}',
      statusFilter: '{{ request('status_filter') }}',
      sortOrder: '{{ request('sort') }}',
      loading: false,

      totalCount: {{ $products->total() }},
      activeCount: {{ \App\Models\Product::where('status', true)->count() }},
      lowStockCount: {{ \App\Models\Product::whereBetween('stock_quantity', [1, 5])->count() }},
      outOfStockCount: {{ \App\Models\Product::where('stock_quantity', '<=', 0)->count() }},

      statusMap: {},
      stockMap: {},
      highlightMap: {},

      quickViewModal: false,
      activeProduct: null,

      init() {},

      hasActiveFilters() {
        return this.search || this.categoryId || this.brandId || this.stockFilter || this.statusFilter || this.sortOrder;
      },

      resetFilters() {
        this.search = '';
        this.categoryId = '';
        this.brandId = '';
        this.stockFilter = '';
        this.statusFilter = '';
        this.sortOrder = '';
        this.fetchProducts();
      },

      handlePaginationClick(e) {
        const link = e.target.closest('a');
        if (link && link.href && (link.closest('.pagination') || link.closest('nav'))) {
          e.preventDefault();
          this.fetchProducts(link.href);
        }
      },

      fetchProducts(overrideUrl = null) {
        this.loading = true;
        let url = overrideUrl;

        if (!url) {
          const params = new URLSearchParams({
            search: this.search || '',
            category_id: this.categoryId || '',
            brand_id: this.brandId || '',
            stock_filter: this.stockFilter || '',
            status_filter: this.statusFilter || '',
            sort: this.sortOrder || ''
          });
          url = `{{ route('admin.products.index') }}?${params.toString()}`;
        }

        fetch(url, {
          headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-Alpine-Ajax': '1'
          }
        })
        .then(res => res.json())
        .then(data => {
          this.loading = false;
          if (data.html) {
            const container = document.getElementById('products-content-container');
            if (container) {
              container.innerHTML = data.html;
              if (window.Alpine && window.Alpine.initTree) {
                window.Alpine.initTree(container);
              }
            }
            if (data.total !== undefined) this.totalCount = data.total;
            if (data.active_count !== undefined) this.activeCount = data.active_count;
            if (data.low_stock_count !== undefined) this.lowStockCount = data.low_stock_count;
            if (data.out_of_stock_count !== undefined) this.outOfStockCount = data.out_of_stock_count;

            window.history.pushState(null, '', url);
          }
        })
        .catch(err => {
          this.loading = false;
          console.error('Search fetch error:', err);
        });
      },

      // Instant AJAX status toggle
      toggleStatus(productId) {
        const current = this.statusMap[productId];
        this.statusMap[productId] = !current;

        fetch(`/admin/products/${productId}/toggle-status`, {
          method: 'POST',
          headers: {
            'Accept': 'application/json',
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
          }
        })
        .then(res => {
          if (!res.ok) throw new Error('HTTP error ' + res.status);
          return res.json();
        })
        .then(data => {
          if (data.success) {
            this.statusMap[productId] = data.status;
            if (data.status) {
              this.activeCount++;
            } else {
              this.activeCount = Math.max(0, this.activeCount - 1);
            }
            if (window.flash) window.flash(data.message, 'success');
          } else {
            this.statusMap[productId] = current;
            if (window.flash) window.flash(data.message || 'Failed to update status', 'error');
          }
        })
        .catch(err => {
          this.statusMap[productId] = current;
          console.error('Error updating status:', err);
        });
      },

      // Instant AJAX stock modifier
      updateStock(productId, delta) {
        const current = this.stockMap[productId] || 0;
        const newStock = Math.max(0, current + delta);
        this.stockMap[productId] = newStock;

        fetch(`/admin/products/${productId}/update-stock`, {
          method: 'POST',
          headers: {
            'Accept': 'application/json',
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
          },
          body: JSON.stringify({ delta: delta })
        })
        .then(res => {
          if (!res.ok) throw new Error('HTTP error ' + res.status);
          return res.json();
        })
        .then(data => {
          if (data.success) {
            this.stockMap[productId] = data.stock_quantity;
            if (window.flash) window.flash(data.message, 'success');
          } else {
            this.stockMap[productId] = current;
          }
        })
        .catch(err => {
          this.stockMap[productId] = current;
          console.error('Error updating stock:', err);
        });
      },

      // Instant AJAX Highlight toggle
      toggleHighlight(productId, field) {
        if (!this.highlightMap[productId]) {
          this.highlightMap[productId] = { is_featured: false, is_new_arrival: false, is_best_selling: false };
        }
        const current = this.highlightMap[productId][field];
        this.highlightMap[productId][field] = !current;

        fetch(`/admin/products/${productId}/toggle-highlight`, {
          method: 'POST',
          headers: {
            'Accept': 'application/json',
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
          },
          body: JSON.stringify({ field: field })
        })
        .then(res => {
          if (!res.ok) throw new Error('HTTP error ' + res.status);
          return res.json();
        })
        .then(data => {
          if (data.success) {
            this.highlightMap[productId][field] = data.value;
            if (window.flash) window.flash(data.message, 'success');
          } else {
            this.highlightMap[productId][field] = current;
          }
        })
        .catch(err => {
          this.highlightMap[productId][field] = current;
          console.error('Error updating highlight:', err);
        });
      },

      openQuickView(product) {
        this.activeProduct = product;
        this.quickViewModal = true;
      }
    }
  }
</script>
@endsection
