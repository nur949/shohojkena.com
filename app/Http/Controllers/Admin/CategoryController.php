<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\SubCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
 public function index()
 {
 $categories = Category::withCount('products')->with('subCategories')->latest()->get();
 return view('admin.categories.index', compact('categories'));
 }

 public function create()
 {
 return view('admin.categories.create');
 }

 public function store(Request $request)
 {
 $data = $request->validate([
 'name' => 'required|string|max:255',
 'description' => 'nullable|string',
 'status' => 'boolean',
 'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp,bmp,tiff,avif,heic,heif,heics|max:10240',
 ]);
 $data['slug'] = Str::slug($data['name']);
 $data['status'] = $request->has('status');

 if ($request->hasFile('image')) {
 $path = optimizeAndUploadImage($request->file('image'), 'categories');
 $data['image'] = '/storage/' . $path;
 }

 Category::create($data);

 return redirect()->route('admin.categories.index')->with('success', 'Category created successfully.');
 }

 public function edit(Category $category)
 {
 return view('admin.categories.edit', compact('category'));
 }

 public function update(Request $request, Category $category)
 {
 $data = $request->validate([
 'name' => 'required|string|max:255',
 'description' => 'nullable|string',
 'status' => 'boolean',
 'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp,bmp,tiff,avif,heic,heif,heics|max:10240',
 'remove_image' => 'boolean',
 ]);
 $data['slug'] = Str::slug($data['name']);
 $data['status'] = $request->has('status');

 if ($request->boolean('remove_image')) {
 if ($category->image) {
 Storage::disk('public')->delete(str_replace('/storage/', '', $category->image));
 }
 $data['image'] = null;
 } elseif ($request->hasFile('image')) {
 if ($category->image) {
 Storage::disk('public')->delete(str_replace('/storage/', '', $category->image));
 }
 $path = optimizeAndUploadImage($request->file('image'), 'categories');
 $data['image'] = '/storage/' . $path;
 }

 $category->update($data);

 return redirect()->route('admin.categories.index')->with('success', 'Category updated successfully.');
 }

 public function destroy(Category $category)
 {
 if ($category->image) {
 Storage::disk('public')->delete(str_replace('/storage/', '', $category->image));
 }
 $category->delete();
 return redirect()->route('admin.categories.index')->with('success', 'Category deleted successfully.');
 }

 public function storeSub(Request $request, Category $category)
 {
 $data = $request->validate(['name' => 'required|string|max:255']);
 SubCategory::create([
 'name' => $data['name'],
 'slug' => Str::slug($data['name']),
 'category_id' => $category->id,
 'status' => true,
 ]);
 return back()->with('success', 'Subcategory added successfully.');
 }
}
