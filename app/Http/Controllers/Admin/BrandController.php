<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BrandController extends Controller
{
 public function index()
 {
 $brands = Brand::withCount('products')->latest()->get();
 return view('admin.brands.index', compact('brands'));
 }

 public function create()
 {
 return view('admin.brands.create');
 }

 public function store(Request $request)
 {
 $data = $request->validate([
 'name' => 'required|string|max:255',
 'description' => 'nullable|string',
 'status' => 'boolean',
 ]);
 $data['slug'] = Str::slug($data['name']);
 $data['status'] = $request->has('status');
 Brand::create($data);

 return redirect()->route('admin.brands.index')->with('success', 'Brand created successfully.');
 }

 public function edit(Brand $brand)
 {
 return view('admin.brands.edit', compact('brand'));
 }

 public function update(Request $request, Brand $brand)
 {
 $data = $request->validate([
 'name' => 'required|string|max:255',
 'description' => 'nullable|string',
 'status' => 'boolean',
 ]);
 $data['slug'] = Str::slug($data['name']);
 $data['status'] = $request->has('status');
 $brand->update($data);

 return redirect()->route('admin.brands.index')->with('success', 'Brand updated successfully.');
 }

 public function destroy(Brand $brand)
 {
 $brand->delete();
 return redirect()->route('admin.brands.index')->with('success', 'Brand deleted successfully.');
 }
}
