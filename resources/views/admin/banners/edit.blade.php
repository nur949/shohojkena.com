@extends('layouts.admin')

@section('title', 'Edit Banner')
@section('page_title', 'Edit Banner: ' . $banner->title)

@section('content')
<div class="bg-white rounded-2xl border border-stone-200/60 shadow-sm overflow-hidden max-w-xl w-full">
 <div class="p-4 sm:p-6 border-b border-stone-100 bg-stone-50/50">
 <h2 class="text-sm font-bold text-stone-700 uppercase tracking-wider">Modify Banner Details</h2>
 </div>

 <form method="POST" action="{{ route('admin.banners.update', $banner->id) }}" enctype="multipart/form-data" class="p-4 sm:p-6 space-y-4">
 @csrf
 @method('PUT')

 <div>
 <label class="label">Banner Title <span class="text-xs font-normal text-stone-400">(Optional - if empty, only the image shows on store)</span></label>
 <input type="text" name="title" value="{{ old('title', $banner->title) }}" class="input">
 </div>

 <div>
 <label class="label block">Banner Image File <span class="text-xs font-normal text-stone-400">(Leave blank to keep current image)</span></label>
 <input type="file" name="image" class="input" accept="image/*">
 <span class="text-xs font-medium text-rose-500 mt-1 block" id="banner-size-hint">
 Recommended size: 1600 x 500 px (for Hero Position)
 </span>
 </div>

 <div>
 <label class="label">Or Image URL</label>
 <input type="url" name="image_url" value="{{ old('image_url', (filter_var($banner->image, FILTER_VALIDATE_URL) ? $banner->image : '')) }}" class="input" placeholder="e.g. https://picsum.photos/seed/banner/1600/500">
 <div class="mt-3">
 <span class="text-xs text-stone-400 block mb-1">Current Image:</span>
 <img src="{{ $banner->image }}" alt="Preview" class="h-16 w-32 object-cover rounded-lg border border-stone-200 shadow-sm">
 </div>
 </div>

 <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
 <div>
 <label class="label">Redirect Link</label>
 <input type="text" name="link" value="{{ old('link', $banner->link) }}" class="input">
 </div>
 <div>
 <label class="label">Position</label>
 <select name="position" class="input" required>
 <option value="hero" {{ old('position', $banner->position) === 'hero' ? 'selected' : '' }}>Hero (Main Slider)</option>
 <option value="promo" {{ old('position', $banner->position) === 'promo' ? 'selected' : '' }}>Promo (Grid Banner)</option>
 <option value="sidebar" {{ old('position', $banner->position) === 'sidebar' ? 'selected' : '' }}>Sidebar (Ad Column)</option>
 </select>
 </div>
 </div>

 <div>
 <label class="label">Sort Order</label>
 <input type="number" name="sort_order" value="{{ old('sort_order', $banner->sort_order) }}" class="input">
 </div>

 <div class="flex items-center gap-2 pt-2">
 <input type="checkbox" name="status" id="status" class="rounded text-rose-500 focus:ring-rose-450 border-stone-300 w-4 h-4" value="1" {{ old('status', $banner->status) ? 'checked' : '' }}>
 <label for="status" class="text-sm font-semibold text-stone-700 select-none">Active (Show on store)</label>
 </div>

 <div class="border-t border-stone-100 pt-4 flex flex-col sm:flex-row sm:justify-end gap-2">
 <a href="{{ route('admin.banners.index') }}" class="btn btn-ghost w-full sm:w-auto">Cancel</a>
 <button type="submit" class="btn btn-primary w-full sm:w-auto">Save Changes</button>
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
