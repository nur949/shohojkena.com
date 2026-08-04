@extends('layouts.admin')

@section('title', 'Category Management')
@section('page_title', 'Category Management')

@section('content')
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-6">
 <p class="text-xs sm:text-sm text-stone-500">Organize products into main categories and subcategories.</p>
 <a href="{{ route('admin.categories.create') }}" class="btn btn-primary btn-sm flex items-center gap-1.5 whitespace-nowrap">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path></svg>
 Add New Category
 </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
 <!-- Main Categories list -->
 <div class="lg:col-span-2 bg-white rounded-2xl border border-stone-200/60 shadow-sm overflow-hidden">
 <!-- Desktop Table View -->
 <div class="hidden md:block overflow-x-auto">
 <table class="w-full text-left border-collapse">
 <thead>
 <tr class="bg-stone-50 text-stone-500 text-xs font-semibold uppercase tracking-wider border-b border-stone-150 whitespace-nowrap">
 <th class="p-4 pl-6">Category Name</th>
 <th class="p-4">Subcategories</th>
 <th class="p-4 text-center">Products</th>
 <th class="p-4">Status</th>
 <th class="p-4 pr-6 text-right">Actions</th>
 </tr>
 </thead>
 <tbody class="divide-y divide-stone-100 text-sm text-stone-700">
 @forelse($categories as $category)
 <tr class="hover:bg-stone-50/50 transition-colors">
 <td class="p-4 pl-6">
 <div class="flex items-center gap-3">
 <img src="{{ $category->image_url }}" alt="Category" class="h-12 w-12 rounded-xl object-cover border border-stone-200/80 flex-shrink-0 bg-stone-50">
 <div>
 <p class="font-bold text-stone-900 text-base">{{ $category->name }}</p>
 <span class="text-xs text-stone-400 line-clamp-1 mt-0.5">{{ $category->description ?? 'No description available' }}</span>
 </div>
 </div>
 </td>
 <td class="p-4">
 <div class="flex flex-wrap gap-1">
 @forelse($category->subCategories as $sub)
 <span class="px-2 py-0.5 bg-stone-100 text-stone-600 rounded-full text-xs font-medium">{{ $sub->name }}</span>
 @empty
 <span class="text-stone-400 text-xs italic">No subcategories</span>
 @endforelse
 </div>
 </td>
 <td class="p-4 text-center font-semibold text-rose-500">
 {{ $category->products_count }}
 </td>
 <td class="p-4">
 <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $category->status ? 'bg-emerald-50 text-emerald-600' : 'bg-stone-100 text-stone-600' }}">
 {{ $category->status ? 'Active' : 'Inactive' }}
 </span>
 </td>
 <td class="p-4 pr-6 text-right space-x-1.5 whitespace-nowrap">
 <a href="{{ route('admin.categories.edit', $category->id) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-stone-100 hover:bg-rose-50 hover:text-rose-500 transition-all text-stone-600" title="Edit">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
 </a>
 <form method="POST" action="{{ route('admin.categories.destroy', $category->id) }}" class="inline-block confirm-submit" data-title="Delete Category?" data-text="Are you sure you want to delete this category?">
 @csrf
 @method('DELETE')
 <button type="submit" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-stone-100 hover:bg-rose-50 hover:text-rose-500 transition-all text-stone-600" title="Delete">
 <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
 </button>
 </form>
 </td>
 </tr>
 @empty
 <tr>
 <td colspan="5" class="p-8 text-center text-stone-400">
 No categories found.
 </td>
 </tr>
 @endforelse
 </tbody>
 </table>
 </div>

 <!-- Mobile Responsive Cards View -->
 <div class="md:hidden divide-y divide-stone-100">
 @forelse($categories as $category)
 <div class="p-4 space-y-3">
 <div class="flex items-start gap-3">
 <img src="{{ $category->image_url }}" alt="Category" class="h-12 w-12 rounded-xl object-cover border border-stone-200/80 flex-shrink-0 bg-stone-50">
 <div class="min-w-0 flex-1">
 <div class="flex items-center justify-between gap-2">
 <h4 class="font-bold text-stone-900 text-sm leading-snug truncate">{{ $category->name }}</h4>
 <span class="px-2 py-0.5 rounded-full text-[10px] font-bold shrink-0 {{ $category->status ? 'bg-emerald-50 text-emerald-600' : 'bg-stone-100 text-stone-600' }}">
 {{ $category->status ? 'Active' : 'Inactive' }}
 </span>
 </div>
 <p class="text-xs text-stone-400 line-clamp-1 mt-0.5">{{ $category->description ?? 'No description' }}</p>
 </div>
 </div>

 <!-- Subcategories & Product Count -->
 <div class="bg-stone-50 rounded-xl p-2.5 text-xs space-y-1.5">
 <div class="flex items-center justify-between text-stone-500">
 <span class="font-semibold text-stone-700">Subcategories:</span>
 <span class="font-bold text-rose-500">{{ $category->products_count }} Products</span>
 </div>
 <div class="flex flex-wrap gap-1">
 @forelse($category->subCategories as $sub)
 <span class="px-2 py-0.5 bg-white text-stone-700 rounded-md text-[11px] font-medium border border-stone-200/60">{{ $sub->name }}</span>
 @empty
 <span class="text-stone-400 text-[11px] italic">No subcategories</span>
 @endforelse
 </div>
 </div>

 <!-- Actions -->
 <div class="flex items-center justify-end gap-2 pt-1 border-t border-stone-100">
 <a href="{{ route('admin.categories.edit', $category->id) }}" class="flex-1 inline-flex items-center justify-center gap-1 py-1.5 rounded-xl bg-stone-100 text-stone-700 text-xs font-semibold hover:bg-stone-200 transition-colors">
 <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
 Edit
 </a>
 <form method="POST" action="{{ route('admin.categories.destroy', $category->id) }}" class="inline-block confirm-submit" data-title="Delete Category?" data-text="Are you sure you want to delete this category?">
 @csrf
 @method('DELETE')
 <button type="submit" class="px-3 py-1.5 rounded-xl bg-rose-50 text-rose-600 text-xs font-semibold hover:bg-rose-100 transition-colors flex items-center gap-1">
 <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
 Delete
 </button>
 </form>
 </div>
 </div>
 @empty
 <div class="p-6 text-center text-stone-400 text-sm">
 No categories found.
 </div>
 @endforelse
 </div>
 </div>

 <!-- Quick Add Subcategory form -->
 <div class="bg-white rounded-2xl border border-stone-200/60 p-6 shadow-sm h-fit">
 <h3 class="text-base font-bold text-stone-800 mb-4">Add Subcategory</h3>
 <form method="POST" action="" id="subcategory-form" class="space-y-4">
 @csrf
 <div>
 <label class="label">Select Parent Category</label>
 <select name="category_id" id="parent-category-select" class="input" required>
 <option value="">-- Select Category --</option>
 @foreach($categories as $category)
 <option value="{{ $category->id }}">{{ $category->name }}</option>
 @endforeach
 </select>
 </div>

 <div>
 <label class="label">Subcategory Name</label>
 <input type="text" name="name" class="input" placeholder="e.g. Cleanser" required>
 </div>

 <button type="submit" class="btn btn-dark w-full py-2.5 mt-2">Add Subcategory</button>
 </form>
 </div>
</div>

<script>
 document.addEventListener('DOMContentLoaded', function() {
 const select = document.getElementById('parent-category-select');
 const form = document.getElementById('subcategory-form');

 select.addEventListener('change', function() {
 const categoryId = this.value;
 if (categoryId) {
 form.action = `/admin/categories/${categoryId}/subcategory`;
 } else {
 form.action = '';
 }
 });

 form.addEventListener('submit', function(e) {
 if (!select.value) {
 e.preventDefault();
 alert('Please select a parent category first!');
 }
 });
 });
</script>
@endsection
