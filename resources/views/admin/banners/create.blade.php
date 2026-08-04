@extends('layouts.admin')

@section('title', 'Add New Banner')
@section('page_title', 'Add New Banner')

@section('content')
<div class="bg-white rounded-2xl border border-stone-200/60 shadow-sm overflow-hidden max-w-xl w-full">
 <div class="p-4 sm:p-6 border-b border-stone-100 bg-stone-50/50">
 <h2 class="text-sm font-bold text-stone-700 uppercase tracking-wider">Banner Details</h2>
 </div>

 <form method="POST" action="{{ route('admin.banners.store') }}" enctype="multipart/form-data" class="p-4 sm:p-6 space-y-4">
 @csrf

 <div>
 <label class="label">Banner Title <span class="text-xs font-normal text-stone-400">(Optional - if empty, only the image shows on store)</span></label>
 <input type="text" name="title" class="input" placeholder="e.g. Summer Skincare Essentials">
 </div>

 <div>
 <label class="label block">Banner Image File</label>
 <input type="file" name="image" class="input" accept="image/*">
 <span class="text-xs font-medium text-rose-500 mt-1 block" id="banner-size-hint">
 Recommended size: 1600 x 500 px (for Hero Position)
 </span>
 </div>

 <div>
 <label class="label">Or Image URL <span class="text-xs font-normal text-stone-400">(Alternative to uploading file)</span></label>
 <input type="url" name="image_url" class="input" placeholder="e.g. https://picsum.photos/seed/banner/1600/500">
 </div>

 <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
 <div>
 <label class="label">Redirect Link</label>
 <input type="text" name="link" class="input" placeholder="e.g. /category/skincare or /products">
 </div>
 <div>
 <label class="label">Position</label>
 <select name="position" class="input" required>
 <option value="hero" selected>Hero (Main Slider)</option>
 <option value="promo">Promo (Grid Banner)</option>
 <option value="sidebar">Sidebar (Ad Column)</option>
 </select>
 </div>
 </div>

 <div>
 <label class="label">Sort Order</label>
 <input type="number" name="sort_order" class="input" placeholder="e.g. 1" value="0">
 </div>

 <div class="flex items-center gap-2 pt-2">
 <input type="checkbox" name="status" id="status" class="rounded text-rose-500 focus:ring-rose-450 border-stone-300 w-4 h-4" value="1" checked>
 <label for="status" class="text-sm font-semibold text-stone-700 select-none">Active (Show on store)</label>
 </div>

 <div class="border-t border-stone-100 pt-4 flex flex-col sm:flex-row sm:justify-end gap-2">
 <a href="{{ route('admin.banners.index') }}" class="btn btn-ghost w-full sm:w-auto">Cancel</a>
 <button type="submit" class="btn btn-primary w-full sm:w-auto">Create Banner</button>
 </div>
 </form>

 <script>
 document.addEventListener('DOMContentLoaded', function() {
 const positionSelect = document.querySelector('select[name="position"]');
 const sizeHint = document.getElementById('banner-size-hint');

 function updateSizeHint() {
 const position = positionSelect.value;
 if (position === 'hero') {
 sizeHint.textContent = 'Recommended size: 1600 x 500 px (for Hero Position)';
 } else if (position === 'promo') {
 sizeHint.textContent = 'Recommended size: 1200 x 450 px (for Promo Position)';
 } else if (position === 'sidebar') {
 sizeHint.textContent = 'Recommended size: 400 x 600 px (for Sidebar Position)';
 }
 }

 if (positionSelect && sizeHint) {
 positionSelect.addEventListener('change', updateSizeHint);
 updateSizeHint();
 }
 });
 </script>
</div>
@endsection
