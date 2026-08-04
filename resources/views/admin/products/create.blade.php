@extends('layouts.admin')

@section('title', 'Add New Product')
@section('page_title', 'Add New Product')

@section('content')
<form method="POST"
 action="{{ route('admin.products.store') }}"
 enctype="multipart/form-data"
 x-data="productForm()"
 class="space-y-6 max-w-5xl">
 @csrf

 <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
 <!-- Left Column: Core Fields & Descriptions -->
 <div class="lg:col-span-2 space-y-6">
 <!-- Basic Details -->
 <div class="bg-white rounded-2xl border border-stone-200/60 p-6 shadow-sm space-y-4">
 <h3 class="text-base font-bold text-stone-900 border-b border-stone-100 pb-2">Product Information</h3>

 <div>
 <label class="label">Product Name</label>
 <input type="text" name="name" class="input" placeholder="e.g. Matte Liquid Lipstick" required>
 </div>

 <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
 <div>
 <label class="label">SKU (Unique Identifier)</label>
 <input type="text" name="sku" class="input font-mono" placeholder="e.g. GLM-LIP-001" required>
 </div>
 <div>
 <label class="label">Product Code (Optional)</label>
 <input type="text" name="product_code" class="input font-mono" placeholder="e.g. P1039">
 </div>
 </div>

 <!-- Price, Discount & Stock with Alpine Live Calculator -->
 <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
 <div>
 <label class="label">Price ({{ getSetting('currency_symbol', '$') }})</label>
 <input type="number" x-model.number="price" name="price" step="0.01" class="input font-bold" placeholder="e.g. 1200" required>
 </div>
 <div>
 <label class="label">Discount Price ({{ getSetting('currency_symbol', '$') }})</label>
 <input type="number" x-model.number="discountPrice" name="discount_price" step="0.01" class="input font-bold text-emerald-600" placeholder="e.g. 990">
 <template x-if="discountPercentage() > 0">
 <span class="text-[11px] font-bold text-emerald-600 mt-1 inline-block">
 <span x-text="discountPercentage()"></span>% OFF (Save {{ getSetting('currency_symbol', '$') }}<span x-text="savingsAmount()"></span>)
 </span>
 </template>
 </div>
 <div>
 <label class="label">Stock Quantity</label>
 <input type="number" name="stock_quantity" class="input font-bold" placeholder="e.g. 50" required>
 </div>
 </div>

 <!-- Category, Subcategory & Brand with Alpine Cascading Select -->
 <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
 <div>
 <label class="label">Brand</label>
 <select name="brand_id" class="input">
 <option value="">-- No Brand --</option>
 @foreach($brands as $brand)
 <option value="{{ $brand->id }}">{{ $brand->name }}</option>
 @endforeach
 </select>
 </div>
 <div>
 <label class="label">Category</label>
 <select name="category_id" x-model="categoryId" @change="onCategoryChange()" class="input" required>
 <option value="">-- Choose Category --</option>
 @foreach($categories as $category)
 <option value="{{ $category->id }}">{{ $category->name }}</option>
 @endforeach
 </select>
 </div>
 <div>
 <label class="label">Subcategory</label>
 <select name="sub_category_id" class="input" :disabled="!availableSubcategories.length">
 <option value="">-- Choose Subcategory --</option>
 <template x-for="sub in availableSubcategories" :key="sub.id">
 <option :value="sub.id" x-text="sub.name"></option>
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
 <textarea name="short_description" rows="2" class="input" placeholder="Brief summary for catalog card..."></textarea>
 </div>

 <div>
 <label class="label">Full Description</label>
 <textarea name="full_description" rows="5" class="input" placeholder="Full product details..."></textarea>
 </div>

 <div>
 <label class="label">Ingredients</label>
 <textarea name="ingredients" rows="3" class="input" placeholder="List active ingredients..."></textarea>
 </div>

 <div>
 <label class="label">Usage Instructions</label>
 <textarea name="usage_instructions" rows="3" class="input" placeholder="Step-by-step instructions on how to use..."></textarea>
 </div>
 </div>
 </div>

 <!-- Right Column: Media, SEO & Promotion flags -->
 <div class="space-y-6">
 <!-- Media Upload with Alpine Live Preview -->
 <div class="bg-white rounded-2xl border border-stone-200/60 p-6 shadow-sm space-y-4">
 <h3 class="text-base font-bold text-stone-900 border-b border-stone-100 pb-2">Media Files</h3>

 <div>
 <label class="label">Upload Images</label>
 <input type="file"
 name="images[]"
 @change="previewImages($event)"
 class="w-full text-xs text-stone-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-rose-50 file:text-rose-700 hover:file:bg-rose-100"
 multiple
 accept="image/*">
 <span class="text-xs text-stone-400 block mt-1">First selected image will be primary thumbnail.</span>
 </div>

 <!-- Alpine Image Previews -->
 <div x-show="imagePreviews.length > 0" class="grid grid-cols-3 gap-2 pt-2">
 <template x-for="(src, index) in imagePreviews" :key="index">
 <div class="relative group rounded-xl overflow-hidden border border-stone-200 aspect-square">
 <img :src="src" class="w-full h-full object-cover">
 <span x-show="index === 0" class="absolute top-1 left-1 bg-rose-500 text-white text-[9px] font-bold px-1.5 py-0.5 rounded">Primary</span>
 </div>
 </template>
 </div>

 <div>
 <label class="label">Video Embed URL (Optional)</label>
 <input type="text" name="video_url" class="input" placeholder="e.g. https://www.youtube.com/watch?v=...">
 </div>
 </div>

 <!-- Display Settings -->
 <div class="bg-white rounded-2xl border border-stone-200/60 p-6 shadow-sm space-y-4">
 <h3 class="text-base font-bold text-stone-900 border-b border-stone-100 pb-2">Store Display Settings</h3>

 <div class="space-y-3">
 <label class="flex items-center gap-3 cursor-pointer">
 <input type="checkbox" name="is_featured" class="rounded text-rose-500 focus:ring-rose-500 border-stone-300 w-4 h-4" value="1">
 <span class="text-sm font-semibold text-stone-700">Mark as Featured Product</span>
 </label>

 <label class="flex items-center gap-3 cursor-pointer">
 <input type="checkbox" name="is_new_arrival" class="rounded text-rose-500 focus:ring-rose-500 border-stone-300 w-4 h-4" value="1" checked>
 <span class="text-sm font-semibold text-stone-700">New Arrival Badge</span>
 </label>

 <label class="flex items-center gap-3 cursor-pointer">
 <input type="checkbox" name="is_best_selling" class="rounded text-rose-500 focus:ring-rose-500 border-stone-300 w-4 h-4" value="1">
 <span class="text-sm font-semibold text-stone-700">Best Selling Badge</span>
 </label>

 <label class="flex items-center gap-3 cursor-pointer pt-2 border-t border-stone-100">
 <input type="checkbox" name="status" class="rounded text-rose-500 focus:ring-rose-500 border-stone-300 w-4 h-4" value="1" checked>
 <span class="text-sm font-bold text-emerald-600">Active (Visible on store)</span>
 </label>
 </div>
 </div>

 <!-- SEO Settings -->
 <div class="bg-white rounded-2xl border border-stone-200/60 p-6 shadow-sm space-y-4">
 <h3 class="text-base font-bold text-stone-900 border-b border-stone-100 pb-2">SEO Meta Details</h3>

 <div>
 <label class="label">SEO Title</label>
 <input type="text" name="seo_title" class="input" placeholder="Custom page title for search engines...">
 </div>

 <div>
 <label class="label">Meta Description</label>
 <textarea name="meta_description" rows="3" class="input" placeholder="Page summary snippet for search results..."></textarea>
 </div>
 </div>

 <!-- Action Buttons -->
 <div class="flex gap-2">
 <a href="{{ route('admin.products.index') }}" class="btn btn-ghost flex-1">Cancel</a>
 <button type="submit" class="btn btn-primary flex-1 shadow-md">Publish Product</button>
 </div>
 </div>
 </div>
</form>

<script>
 window.productForm = function() {
 const categories = @json($categories->load('subCategories'));
 return {
 price: null,
 discountPrice: null,
 categoryId: '',
 availableSubcategories: [],
 imagePreviews: [],

 discountPercentage() {
 if (this.price > 0 && this.discountPrice > 0 && this.discountPrice < this.price) {
 return Math.round(((this.price - this.discountPrice) / this.price) * 100);
 }
 return 0;
 },

 savingsAmount() {
 if (this.price > 0 && this.discountPrice > 0 && this.discountPrice < this.price) {
 return Math.round(this.price - this.discountPrice);
 }
 return 0;
 },

 onCategoryChange() {
 const category = categories.find(c => String(c.id) === String(this.categoryId));
 this.availableSubcategories = category && (category.sub_categories || category.subCategories) ? (category.sub_categories || category.subCategories) : [];
 },

 previewImages(event) {
 this.imagePreviews = [];
 const files = event.target.files;
 if (files) {
 Array.from(files).forEach(file => {
 const reader = new FileReader();
 reader.onload = (e) => {
 this.imagePreviews.push(e.target.result);
 };
 reader.readAsDataURL(file);
 });
 }
 }
 };
 };
</script>
@endsection
