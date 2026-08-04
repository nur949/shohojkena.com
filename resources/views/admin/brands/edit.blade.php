@extends('layouts.admin')

@section('title', 'Edit Brand')
@section('page_title', 'Edit Brand: ' . $brand->name)

@section('content')
<div class="bg-white rounded-2xl border border-stone-200/60 shadow-sm overflow-hidden max-w-xl w-full">
 <div class="p-4 sm:p-6 border-b border-stone-100 bg-stone-50/50">
 <h2 class="text-sm font-bold text-stone-700 uppercase tracking-wider">Modify Brand Details</h2>
 </div>

 <form method="POST" action="{{ route('admin.brands.update', $brand->id) }}" class="p-4 sm:p-6 space-y-4">
 @csrf
 @method('PUT')

 <div>
 <label class="label">Brand Name</label>
 <input type="text" name="name" value="{{ old('name', $brand->name) }}" class="input" required>
 </div>

 <div>
 <label class="label">Description</label>
 <textarea name="description" rows="4" class="input">{{ old('description', $brand->description) }}</textarea>
 </div>

 <div class="flex items-center gap-2 pt-1">
 <input type="checkbox" name="status" id="status" class="rounded text-rose-500 focus:ring-rose-450 border-stone-300 w-4 h-4" value="1" {{ old('status', $brand->status) ? 'checked' : '' }}>
 <label for="status" class="text-sm font-semibold text-stone-700 select-none">Active (Show on store)</label>
 </div>

 <div class="border-t border-stone-100 pt-4 flex flex-col sm:flex-row sm:justify-end gap-2">
 <a href="{{ route('admin.brands.index') }}" class="btn btn-ghost w-full sm:w-auto">Cancel</a>
 <button type="submit" class="btn btn-primary w-full sm:w-auto">Save Changes</button>
 </div>
 </form>
</div>
@endsection
