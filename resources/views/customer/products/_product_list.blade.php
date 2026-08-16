@if($products->count() > 0)
    <div class="grid grid-cols-2 md:grid-cols-3 gap-3 sm:gap-4 md:gap-6">
        @foreach($products as $product)
            <x-product-card :product="$product" :index="$loop->index" />
        @endforeach
    </div>
@else
    <div class="text-center py-16 sm:py-20 bg-stone-50/60 rounded-3xl border border-stone-200/60 p-6 sm:p-8">
        <div class="w-16 h-16 mx-auto mb-4 bg-white rounded-2xl p-3 shadow-xs flex items-center justify-center border border-stone-100">
            <svg class="w-8 h-8 text-stone-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"></path>
            </svg>
        </div>
        <h3 class="text-lg sm:text-xl font-bold font-display text-stone-900 mb-1.5">No products found</h3>
        <p class="text-xs sm:text-sm text-stone-500 max-w-sm mx-auto mb-5">We couldn't find any products matching your filter criteria. Try adjusting or clearing your filters.</p>
        <button type="button" onclick="window.productsFilter?.clearAllFilters()" class="btn-primary btn-sm px-6 py-2.5 rounded-xl cursor-pointer">
            Clear All Filters
        </button>
    </div>
@endif
