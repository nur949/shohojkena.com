<div class="space-y-6">
    <!-- Categories Section -->
    <div class="border-b border-stone-100 pb-5">
        <div class="flex items-center justify-between mb-3">
            <h3 class="font-extrabold text-stone-900 text-sm font-display uppercase tracking-wider flex items-center gap-2">
                <svg class="w-4 h-4 text-rose-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h7"/></svg>
                Categories
            </h3>
            @if(request('category') || request('sub_category'))
                <button type="button" onclick="window.productsFilter?.setFilter('category', ''); window.productsFilter?.setFilter('sub_category', '');" class="text-[11px] font-bold text-rose-500 hover:underline cursor-pointer">
                    Reset
                </button>
            @endif
        </div>
        
        <div class="space-y-1 max-h-64 overflow-y-auto pr-1 scrollbar-thin">
            @php
                $activeCategorySlug = request('category');
                if (!$activeCategorySlug && request('sub_category')) {
                    $subCat = \App\Models\SubCategory::where('slug', request('sub_category'))->first();
                    if ($subCat) {
                        $activeCategorySlug = $subCat->category->slug;
                    }
                }
            @endphp

            <!-- All Categories -->
            <label class="flex items-center justify-between gap-2 px-2.5 py-1.5 rounded-xl cursor-pointer hover:bg-stone-50 text-xs font-semibold transition-colors {{ !$activeCategorySlug ? 'bg-rose-50/70 text-rose-700 font-bold' : 'text-stone-700' }}">
                <div class="flex items-center gap-2.5 min-w-0">
                    <input type="radio" name="category" value="" 
                        @checked(!$activeCategorySlug) 
                        onchange="window.productsFilter?.onCategoryChange('')"
                        class="text-rose-500 focus:ring-rose-400 cursor-pointer">
                    <span class="truncate">All Categories</span>
                </div>
            </label>

            @foreach($categories as $category)
                @php
                    $isCatActive = ($activeCategorySlug === $category->slug);
                @endphp
                <div>
                    <label class="flex items-center justify-between gap-2 px-2.5 py-1.5 rounded-xl cursor-pointer hover:bg-stone-50 text-xs font-semibold transition-colors {{ $isCatActive ? 'bg-rose-50/70 text-rose-700 font-bold' : 'text-stone-700' }}">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <input type="radio" name="category" value="{{ $category->slug }}" class="text-rose-500 focus:ring-rose-400" @checked($isCatActive) onchange="window.productsFilter?.onCategoryChange('{{ $category->slug }}')">
                            <span class="truncate">{{ $category->name }}</span>
                        </div>
                        <span class="text-[10px] font-bold px-1.5 py-0.5 rounded-full {{ $isCatActive ? 'bg-rose-200/60 text-rose-800' : 'bg-stone-100 text-stone-500' }}">
                            {{ $category->products_count }}
                        </span>
                    </label>

                    @if($isCatActive && $category->activeSubCategories->count() > 0)
                        <div class="ml-5 my-1 pl-2.5 border-l-2 border-rose-200 space-y-1">
                            @foreach($category->activeSubCategories as $sub)
                                @php $isSubActive = (request('sub_category') === $sub->slug); @endphp
                                <label class="flex items-center justify-between gap-2 px-2 py-1 rounded-lg cursor-pointer hover:bg-stone-50 text-[11px] font-medium transition-colors {{ $isSubActive ? 'text-rose-600 font-bold' : 'text-stone-600' }}">
                                    <div class="flex items-center gap-2 min-w-0">
                                        <input type="radio" name="sub_category" value="{{ $sub->slug }}" 
                                            @checked($isSubActive) 
                                            onchange="window.productsFilter?.onSubCategoryChange('{{ $sub->slug }}')"
                                            class="text-rose-500 focus:ring-rose-400 cursor-pointer">
                                        <span class="truncate">{{ $sub->name }}</span>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    <!-- Price Range Section -->
    <div class="border-b border-stone-100 pb-5">
        <div class="flex items-center justify-between mb-3">
            <h3 class="font-extrabold text-stone-900 text-sm font-display uppercase tracking-wider flex items-center gap-2">
                <svg class="w-4 h-4 text-rose-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                Price (Tk)
            </h3>
            @if(request('min_price') || request('max_price'))
                <button type="button" onclick="window.productsFilter?.clearPrice()" class="text-[11px] font-bold text-rose-500 hover:underline cursor-pointer">
                    Reset
                </button>
            @endif
        </div>

        <!-- Quick Price Range Pills -->
        <div class="grid grid-cols-2 gap-1.5 mb-3">
            <button type="button" onclick="window.productsFilter?.setPriceRange(0, 500)" 
                class="px-2 py-1 rounded-lg text-[11px] font-bold border transition-colors cursor-pointer {{ (request('min_price') === '0' || request('min_price') === 0 || !request('min_price')) && request('max_price') == 500 ? 'bg-rose-500 text-white border-rose-500' : 'bg-stone-50 text-stone-700 border-stone-200/80 hover:bg-stone-100' }}">
                Under Tk 500
            </button>
            <button type="button" onclick="window.productsFilter?.setPriceRange(500, 1500)" 
                class="px-2 py-1 rounded-lg text-[11px] font-bold border transition-colors cursor-pointer {{ request('min_price') == 500 && request('max_price') == 1500 ? 'bg-rose-500 text-white border-rose-500' : 'bg-stone-50 text-stone-700 border-stone-200/80 hover:bg-stone-100' }}">
                Tk 500–1,500
            </button>
            <button type="button" onclick="window.productsFilter?.setPriceRange(1500, 3000)" 
                class="px-2 py-1 rounded-lg text-[11px] font-bold border transition-colors cursor-pointer {{ request('min_price') == 1500 && request('max_price') == 3000 ? 'bg-rose-500 text-white border-rose-500' : 'bg-stone-50 text-stone-700 border-stone-200/80 hover:bg-stone-100' }}">
                Tk 1,500–3,000
            </button>
            <button type="button" onclick="window.productsFilter?.setPriceRange(3000, null)" 
                class="px-2 py-1 rounded-lg text-[11px] font-bold border transition-colors cursor-pointer {{ request('min_price') == 3000 && !request('max_price') ? 'bg-rose-500 text-white border-rose-500' : 'bg-stone-50 text-stone-700 border-stone-200/80 hover:bg-stone-100' }}">
                Over Tk 3,000
            </button>
        </div>

        <div class="flex items-center gap-2">
            <input type="number" name="min_price" id="filter-min-price" placeholder="Min" value="{{ request('min_price') }}" 
                class="input py-1.5 px-2.5 text-xs w-full rounded-xl bg-stone-50 focus:bg-white" min="0"
                onkeydown="if(event.key==='Enter'){event.preventDefault(); window.productsFilter?.applyCustomPrice();}">
            <span class="text-stone-400 font-bold">—</span>
            <input type="number" name="max_price" id="filter-max-price" placeholder="Max" value="{{ request('max_price') }}" 
                class="input py-1.5 px-2.5 text-xs w-full rounded-xl bg-stone-50 focus:bg-white" min="0"
                onkeydown="if(event.key==='Enter'){event.preventDefault(); window.productsFilter?.applyCustomPrice();}">
            <button type="button" onclick="window.productsFilter?.applyCustomPrice()" 
                class="btn-primary btn-sm px-3 py-1.5 text-xs rounded-xl cursor-pointer">
                Go
            </button>
        </div>
    </div>

    <!-- Brands Section -->
    <div class="border-b border-stone-100 pb-5">
        <div class="flex items-center justify-between mb-3">
            <h3 class="font-extrabold text-stone-900 text-sm font-display uppercase tracking-wider flex items-center gap-2">
                <svg class="w-4 h-4 text-rose-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6Z"/></svg>
                Brands
            </h3>
            @if(request('brand'))
                <button type="button" onclick="window.productsFilter?.clearBrands()" class="text-[11px] font-bold text-rose-500 hover:underline cursor-pointer">
                    Reset
                </button>
            @endif
        </div>

        @php 
            $selectedBrands = request('brand');
            if (!is_array($selectedBrands)) {
                $selectedBrands = $selectedBrands ? explode(',', $selectedBrands) : [];
            }
        @endphp

        <!-- Quick Brand Filter Search (if > 6 brands) -->
        @if($brands->count() > 6)
            <div class="relative mb-2">
                <input type="text" placeholder="Search brands..." 
                    oninput="window.productsFilter?.filterBrandList(this.value)"
                    class="w-full text-xs px-2.5 py-1.5 rounded-lg bg-stone-50 border border-stone-200/70 focus:outline-none focus:border-rose-400 focus:bg-white transition-colors">
            </div>
        @endif

        <div class="space-y-1 max-h-56 overflow-y-auto pr-1 scrollbar-thin" id="brand-checkboxes-list">
            @foreach($brands as $brand)
                @php $isBrandChecked = in_array($brand->slug, $selectedBrands); @endphp
                <label class="brand-item flex items-center justify-between gap-2 px-2.5 py-1.5 rounded-xl cursor-pointer hover:bg-stone-50 text-xs font-semibold transition-colors {{ $isBrandChecked ? 'bg-rose-50/70 text-rose-700 font-bold' : 'text-stone-700' }}" data-brand-name="{{ strtolower($brand->name) }}">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <input type="checkbox" name="brand[]" value="{{ $brand->slug }}" 
                            @checked($isBrandChecked) 
                            onchange="window.productsFilter?.onBrandChange('{{ $brand->slug }}', this.checked)"
                            class="rounded text-rose-500 focus:ring-rose-400 cursor-pointer">
                        <span class="truncate">{{ $brand->name }}</span>
                    </div>
                    <span class="text-[10px] font-bold px-1.5 py-0.5 rounded-full {{ $isBrandChecked ? 'bg-rose-200/60 text-rose-800' : 'bg-stone-100 text-stone-500' }}">
                        {{ $brand->products_count }}
                    </span>
                </label>
            @endforeach
        </div>
    </div>

    <!-- Availability / Stock Status -->
    <div class="border-b border-stone-100 pb-5">
        <h3 class="font-extrabold text-stone-900 text-sm font-display uppercase tracking-wider mb-3 flex items-center gap-2">
            <svg class="w-4 h-4 text-rose-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
            Availability
        </h3>
        <label class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-xl cursor-pointer hover:bg-stone-50 text-xs font-semibold text-stone-700 transition-colors">
            <input type="checkbox" name="in_stock" value="1" 
                @checked(request()->boolean('in_stock')) 
                onchange="window.productsFilter?.setFilter('in_stock', this.checked ? '1' : '')"
                class="rounded text-rose-500 focus:ring-rose-400 cursor-pointer">
            <span>In Stock Only</span>
        </label>
    </div>

    <!-- Clear All Filters Action -->
    <div>
        <button type="button" onclick="window.productsFilter?.clearAllFilters()" class="btn-ghost btn-sm w-full font-bold text-stone-600 hover:text-rose-600 rounded-xl cursor-pointer">
            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99"/></svg>
            Reset All Filters
        </button>
    </div>
</div>
