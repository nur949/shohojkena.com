@extends('layouts.admin')

@section('title', 'Edit Product')
@section('page_title', 'Edit Product: ' . $product->name)

@section('content')
<script>
 window.productEditForm = function(initialPrice, initialDiscountPrice, initialCategoryId, initialSubCategoryId) {
 const categories = @json($categories->load('subCategories'));
 return {
 price: initialPrice !== undefined && initialPrice !== null && initialPrice !== '' ? String(initialPrice) : '',
 discountPrice: initialDiscountPrice !== undefined && initialDiscountPrice !== null && initialDiscountPrice !== '' ? String(initialDiscountPrice) : '',
 categoryId: initialCategoryId !== undefined && initialCategoryId !== null && initialCategoryId !== '' ? String(initialCategoryId) : '',
 selectedSubCatId: initialSubCategoryId !== undefined && initialSubCategoryId !== null && initialSubCategoryId !== '' ? String(initialSubCategoryId) : '',
 availableSubcategories: [],
 newImagePreviews: [],
 deletedImages: [],

 init() {
 if (this.categoryId) {
 this.onCategoryChange(this.categoryId);
 }
 },

 onCategoryChange(catId) {
 this.categoryId = String(catId || '');
 const cat = categories.find(c => String(c.id) === String(catId));
 this.availableSubcategories = cat && (cat.sub_categories || cat.subCategories) ? (cat.sub_categories || cat.subCategories) : [];
 },

 discountPercentage() {
 const p = parseFloat(this.price) || 0;
 const d = parseFloat(this.discountPrice) || 0;
 if (p > 0 && d > 0 && d < p) {
 return Math.round(((p - d) / p) * 100);
 }
 return 0;
 },

 savingsAmount() {
 const p = parseFloat(this.price) || 0;
 const d = parseFloat(this.discountPrice) || 0;
 if (p > 0 && d > 0 && d < p) {
 return Math.round(p - d);
 }
 return 0;
 },

 previewImages(event) {
 this.newImagePreviews = [];
 const files = event.target.files;
 if (files) {
 Array.from(files).forEach(file => {
 const reader = new FileReader();
 reader.onload = (e) => {
 this.newImagePreviews.push(e.target.result);
 };
 reader.readAsDataURL(file);
 });
 }
 },

 deleteImage(imageId) {
 if (confirm('Are you sure you want to remove this image?')) {
 this.deletedImages.push(imageId);
 fetch('/admin/products/image/' + imageId, {
 method: 'DELETE',
 headers: {
 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').getAttribute('content'),
 'Accept': 'application/json'
 }
 });
 }
 }
 };
 };
</script>

<form method="POST"
 action="{{ route('admin.products.update', $product->id) }}"
 enctype="multipart/form-data"
 data-no-pjax
 x-data="productEditForm(
 '{{ old('price', $product->price) }}',
 '{{ old('discount_price', $product->discount_price) }}',
 '{{ old('category_id', $product->category_id) }}',
 '{{ old('sub_category_id', $product->sub_category_id) }}'
 )"
 class="space-y-6 max-w-5xl">
 @csrf
 @method('PUT')

 <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
 <!-- Left Column: Core Fields & Descriptions -->
 <div class="lg:col-span-2 space-y-6">
 <!-- Basic Details -->
 <div class="bg-white rounded-2xl border border-stone-200/60 p-6 shadow-sm space-y-4">
 <h3 class="text-base font-bold text-stone-900 border-b border-stone-100 pb-2">Product Information</h3>

 <div>
 <label class="label">Product Name</label>
 <input type="text" name="name" value="{{ old('name', $product->name) }}" class="input" required>
 </div>

 <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
 <div>
 <label class="label">SKU (Unique Identifier)</label>
 <input type="text" name="sku" value="{{ old('sku', $product->sku) }}" class="input font-mono" required>
 </div>
 <div>
 <label class="label">Product Code (Optional)</label>
 <input type="text" name="product_code" value="{{ old('product_code', $product->product_code) }}" class="input font-mono">
 </div>
 </div>

 <!-- Price, Discount & Stock with Alpine Live Calculator -->
 <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
 <div>
 <label class="label">Price ({{ getSetting('currency_symbol', '$') }})</label>
 <input type="number"
 x-model="price"
 name="price"
 value="{{ old('price', $product->price) }}"
 step="0.01"
 class="input font-bold"
 required>
 </div>
 <div>
 <label class="label">Discount Price ({{ getSetting('currency_symbol', '$') }})</label>
 <input type="number"
 x-model="discountPrice"
 name="discount_price"
 value="{{ old('discount_price', $product->discount_price) }}"
 step="0.01"
 class="input font-bold text-emerald-600">
 <template x-if="discountPercentage() > 0">
 <span class="text-[11px] font-bold text-emerald-600 mt-1 inline-block">
 <span x-text="discountPercentage()"></span>% OFF (Save {{ getSetting('currency_symbol', '$') }}<span x-text="savingsAmount()"></span>)
 </span>
 </template>
 </div>
 <div>
 <label class="label">Stock Quantity</label>
 <input type="number" name="stock_quantity" value="{{ old('stock_quantity', $product->stock_quantity) }}" class="input font-bold" required>
 </div>
 </div>

 <!-- Category & Brand -->
 <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
 <div>
 <label class="label">Brand</label>
 <select name="brand_id" class="input">
 <option value="">-- No Brand --</option>
 @foreach($brands as $brand)
 <option value="{{ $brand->id }}" {{ old('brand_id', $product->brand_id) == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
 @endforeach
 </select>
 </div>
 <div>
 <label class="label">Category</label>
 <select name="category_id"
 x-model="categoryId"
 @change="onCategoryChange($event.target.value)"
 class="input"
 required>
 <option value="">-- Choose Category --</option>
 @foreach($categories as $category)
 <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
 @endforeach
 </select>
 </div>
 <div>
 <label class="label">Subcategory</label>
 <select name="sub_category_id" x-model="selectedSubCatId" class="input" :disabled="!availableSubcategories.length">
 <option value="">-- Choose Subcategory --</option>
 <template x-for="sub in availableSubcategories" :key="sub.id">
 <option :value="String(sub.id)" x-text="sub.name"></option>
 </template>
 </select>
 </div>
 </div>
 </div>

 <!-- Descriptions and Instructions -->
 <div class="bg-white rounded-2xl border border-stone-200/60 p-6 shadow-sm space-y-4">
 <h3 class="text-base font-bold text-stone-900 border-b border-stone-100 pb-2">Descriptions & Application Details</h3>

 <div>
 <label class="label">Short Description</label>
 <textarea name="short_description" rows="2" class="input">{{ old('short_description', $product->short_description) }}</textarea>
 </div>

 <div>
 <label class="label">Full Description</label>
 <textarea name="full_description" rows="5" class="input">{{ old('full_description', $product->full_description) }}</textarea>
 </div>

 <div>
 <label class="label">Ingredients</label>
 <textarea name="ingredients" rows="3" class="input">{{ old('ingredients', $product->ingredients) }}</textarea>
 </div>

 <div>
 <label class="label">Usage Instructions</label>
 <textarea name="usage_instructions" rows="3" class="input">{{ old('usage_instructions', $product->usage_instructions) }}</textarea>
 </div>
 </div>

 <!-- Image Management (Alpine & AJAX Powered) -->
 <div class="bg-white rounded-2xl border border-stone-200/60 p-6 shadow-sm space-y-4">
 <h3 class="text-base font-bold text-stone-900 border-b border-stone-100 pb-2">Product Gallery</h3>

 <div>
 <label class="label">Add More Images</label>
 <input type="file"
 name="images[]"
 @change="previewImages($event)"
 class="w-full text-xs text-stone-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-rose-50 file:text-rose-700 hover:file:bg-rose-100"
 multiple
 accept="image/*">
 </div>

 <!-- Alpine Previews for New Selected Images -->
 <div x-show="newImagePreviews.length > 0" class="space-y-2">
 <span class="text-xs font-bold text-stone-500 uppercase tracking-wider">New Selected Images:</span>
 <div class="grid grid-cols-3 sm:grid-cols-4 gap-2">
 <template x-for="(src, index) in newImagePreviews" :key="index">
 <div class="relative rounded-xl overflow-hidden border border-stone-200 aspect-square">
 <img :src="src" class="w-full h-full object-cover">
 </div>
 </template>
 </div>
 </div>

 <!-- Existing Images Grid -->
 <div class="space-y-2">
 <span class="text-xs font-bold text-stone-500 uppercase tracking-wider">Existing Images:</span>
 <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
 @foreach($product->images as $img)
 <div x-show="!deletedImages.includes({{ $img->id }})" class="relative group rounded-xl overflow-hidden border border-stone-200 aspect-square bg-stone-50 flex items-center justify-center">
 <img src="{{ $img->url }}" alt="Product Image" class="w-full h-full object-cover">
 @if($img->is_primary)
 <span class="absolute top-2 left-2 bg-emerald-500 text-white text-[10px] font-bold px-2 py-0.5 rounded shadow">Primary</span>
 @endif
 <!-- Delete via AJAX Button -->
 <button type="button"
 @click="deleteImage({{ $img->id }})"
 class="absolute top-2 right-2 bg-rose-500 hover:bg-rose-600 text-white w-7 h-7 rounded-full flex items-center justify-center text-xs shadow-md opacity-90 group-hover:opacity-100 transition-all"
 title="Delete image">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
 </button>
 </div>
 @endforeach
 </div>
 </div>
 </div>
 </div>

 <!-- Right Column: Media, SEO & Promotion flags -->
 <div class="space-y-6">
 <!-- Media Links -->
 <div class="bg-white rounded-2xl border border-stone-200/60 p-6 shadow-sm space-y-4">
 <h3 class="text-base font-bold text-stone-900 border-b border-stone-100 pb-2">Video Embed</h3>
 <div>
 <label class="label">Video Embed URL (Optional)</label>
 <input type="text" name="video_url" value="{{ old('video_url', $product->video_url) }}" class="input">
 </div>
 </div>

 <!-- Display Settings -->
 <div class="bg-white rounded-2xl border border-stone-200/60 p-6 shadow-sm space-y-4">
 <h3 class="text-base font-bold text-stone-900 border-b border-stone-100 pb-2">Store Display Settings</h3>

 <div class="space-y-3">
 <label class="flex items-center gap-3 cursor-pointer">
 <input type="checkbox" name="is_featured" class="rounded text-rose-500 focus:ring-rose-500 border-stone-300 w-4 h-4" value="1" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }}>
 <span class="text-sm font-semibold text-stone-700">Mark as Featured Product</span>
 </label>

 <label class="flex items-center gap-3 cursor-pointer">
 <input type="checkbox" name="is_new_arrival" class="rounded text-rose-500 focus:ring-rose-500 border-stone-300 w-4 h-4" value="1" {{ old('is_new_arrival', $product->is_new_arrival) ? 'checked' : '' }}>
 <span class="text-sm font-semibold text-stone-700">New Arrival Badge</span>
 </label>

 <label class="flex items-center gap-3 cursor-pointer">
 <input type="checkbox" name="is_best_selling" class="rounded text-rose-500 focus:ring-rose-500 border-stone-300 w-4 h-4" value="1" {{ old('is_best_selling', $product->is_best_selling) ? 'checked' : '' }}>
 <span class="text-sm font-semibold text-stone-700">Best Selling Badge</span>
 </label>

 <label class="flex items-center gap-3 cursor-pointer pt-2 border-t border-stone-100">
 <input type="checkbox" name="status" class="rounded text-rose-500 focus:ring-rose-500 border-stone-300 w-4 h-4" value="1" {{ old('status', $product->status) ? 'checked' : '' }}>
 <span class="text-sm font-bold text-emerald-600">Active (Visible on store)</span>
 </label>
 </div>
 </div>

 <!-- SEO Parameters -->
 <div class="bg-white rounded-2xl border border-stone-200/60 p-6 shadow-sm space-y-4">
 <h3 class="text-base font-bold text-stone-900 border-b border-stone-100 pb-2">SEO Meta Details</h3>

 <div>
 <label class="label">SEO Title</label>
 <input type="text" name="seo_title" value="{{ old('seo_title', $product->seo_title) }}" class="input">
 </div>

 <div>
 <label class="label">Meta Description</label>
 <textarea name="meta_description" rows="3" class="input">{{ old('meta_description', $product->meta_description) }}</textarea>
 </div>
 </div>

 <!-- Submit Panel -->
 <div class="flex gap-2">
 <a href="{{ route('admin.products.index') }}" class="btn btn-ghost flex-1">Cancel</a>
 <button type="submit" class="btn btn-primary flex-1 shadow-md">Save Changes</button>
 </div>
 </div>
 </div>
</form>
@endsection
