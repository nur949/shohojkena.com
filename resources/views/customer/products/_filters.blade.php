<form method="GET" action="{{ route('products.index') }}" id="filter-form" class="space-y-6">
 @if(request('q')) <input type="hidden" name="q" value="{{ request('q') }}"> @endif
 @if(request('sort')) <input type="hidden" name="sort" value="{{ request('sort') }}"> @endif

 <!-- Categories -->
 <div>
 <h3 class="font-semibold text-stone-800 mb-3">Categories</h3>
 <div class="space-y-1.5">
 @php
 $activeCategorySlug = request('category');
 if (!$activeCategorySlug && request('sub_category')) {
 $subCat = \App\Models\SubCategory::where('slug', request('sub_category'))->first();
 if ($subCat) {
 $activeCategorySlug = $subCat->category->slug;
 }
 }
 @endphp

 <!-- All Categories Option -->
 <div>
 <label class="flex items-center gap-2 cursor-pointer hover:text-rose-500 text-sm py-1">
 <input type="radio" name="category" value="" class="text-rose-500 focus:ring-rose-400" @checked(!$activeCategorySlug) onchange="const subRadio = this.form.querySelector('input[name=sub_category]:checked'); if(subRadio) subRadio.checked = false; this.form.requestSubmit()">
 All Categories
 </label>
 </div>

 @foreach($categories as $category)
 <div>
 <label class="flex items-center gap-2 cursor-pointer hover:text-rose-500 text-sm py-1">
 <input type="radio" name="category" value="{{ $category->slug }}" class="text-rose-500 focus:ring-rose-400" @checked($activeCategorySlug === $category->slug) onchange="const subRadio = this.form.querySelector('input[name=sub_category]:checked'); if(subRadio) subRadio.checked = false; this.form.requestSubmit()">
 {{ $category->name }}
 </label>
 @if($activeCategorySlug === $category->slug && $category->activeSubCategories->count() > 0)
 <div class="ml-5 mt-1 space-y-1">
 @foreach($category->activeSubCategories as $sub)
 <label class="flex items-center gap-2 cursor-pointer text-xs text-stone-500 hover:text-rose-500 py-0.5">
 <input type="radio" name="sub_category" value="{{ $sub->slug }}" class="text-rose-500 focus:ring-rose-400" @checked(request('sub_category') === $sub->slug) onchange="this.form.requestSubmit()">
 {{ $sub->name }}
 </label>
 @endforeach
 </div>
 @endif
 </div>
 @endforeach
 </div>
 </div>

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
 <div class="space-y-1.5 max-h-60 overflow-y-auto">
 @php 
 $selectedBrands = request('brand');
 if (!is_array($selectedBrands)) {
 $selectedBrands = $selectedBrands ? explode(',', $selectedBrands) : [];
 }
 @endphp
 @foreach($brands as $brand)
 <label class="flex items-center gap-2 cursor-pointer hover:text-rose-500 text-sm py-1">
 <input type="checkbox" name="brand[]" value="{{ $brand->slug }}" class="rounded text-rose-500 focus:ring-rose-400" @checked(in_array($brand->slug, $selectedBrands)) onchange="if (this.form.querySelectorAll('input[name=\'brand[]\']:checked').length === 0) { const allCat = this.form.querySelector('input[name=category][value=\'\']'); if (allCat) allCat.checked = true; const sub = this.form.querySelector('input[name=sub_category]:checked'); if (sub) sub.checked = false; } this.form.requestSubmit()">
 {{ $brand->name }}
 </label>
 @endforeach
 </div>
 </div>

 <a href="{{ route('products.index') }}" class="btn-ghost btn-sm w-full">Reset Filters</a>
</form>
