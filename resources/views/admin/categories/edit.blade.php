@extends('layouts.admin')

@section('title', 'Edit Category')
@section('page_title', 'Edit Category: ' . $category->name)

@section('content')
<div class="bg-white rounded-2xl border border-stone-200/60 shadow-sm overflow-hidden max-w-xl w-full">
 <div class="p-4 sm:p-6 border-b border-stone-100 bg-stone-50/50">
 <h2 class="text-sm font-bold text-stone-700 uppercase tracking-wider">Modify Category Details</h2>
 </div>

 <form method="POST" action="{{ route('admin.categories.update', $category->id) }}" enctype="multipart/form-data" class="p-4 sm:p-6 space-y-4">
 @csrf
 @method('PUT')

 <div>
 <label class="label">Category Name</label>
 <input type="text" name="name" value="{{ old('name', $category->name) }}" class="input" required>
 </div>

 <div>
 <label class="label">Category Image</label>
 @if($category->image)
 <div class="flex items-center gap-3 sm:gap-4 mb-3 p-3 bg-stone-50 rounded-xl border border-stone-200/65">
 <img src="{{ $category->image_url }}" alt="Current Image" class="w-14 h-14 sm:w-16 sm:h-16 object-cover rounded-lg border border-stone-200 shrink-0">
 <div>
 <p class="text-xs text-stone-500 font-semibold">Current Category Image</p>
 <label class="flex items-center gap-1.5 mt-1 text-xs text-rose-600 hover:text-rose-700 cursor-pointer select-none">
 <input type="checkbox" name="remove_image" value="1" class="rounded text-rose-500 focus:ring-rose-400">
 Remove Image
 </label>
 </div>
 </div>
 @endif
 <input type="file" name="image" class="input" accept="image/*">
 <span class="text-xs text-stone-400 block mt-1">Recommended size: 500x500 px. Max size: 2MB.</span>
 </div>

 <div>
 <label class="label">Description</label>
 <textarea name="description" rows="4" class="input">{{ old('description', $category->description) }}</textarea>
 </div>

 <div class="flex items-center gap-2 pt-1">
 <input type="checkbox" name="status" id="status" class="rounded text-rose-500 focus:ring-rose-450 border-stone-300 w-4 h-4" value="1" {{ old('status', $category->status) ? 'checked' : '' }}>
 <label for="status" class="text-sm font-semibold text-stone-700 select-none">Active (Show on store)</label>
 </div>

 <div class="border-t border-stone-100 pt-4 flex flex-col sm:flex-row sm:justify-end gap-2">
 <a href="{{ route('admin.categories.index') }}" class="btn btn-ghost w-full sm:w-auto">Cancel</a>
 <button type="submit" class="btn btn-primary w-full sm:w-auto">Save Changes</button>
 </div>
 </form>
</div>
@endsection
