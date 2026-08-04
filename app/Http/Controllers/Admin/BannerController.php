<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class BannerController extends Controller
{
 public function index()
 {
 $banners = Banner::latest()->get();
 return view('admin.banners.index', compact('banners'));
 }

 public function create()
 {
 return view('admin.banners.create');
 }

 public function store(Request $request)
 {
 $request->validate([
 'title' => 'nullable|string|max:255',
 'image' => 'required_without:image_url|nullable|image|mimes:jpeg,png,jpg,gif,svg,webp,bmp,tiff,avif,heic,heif,heics|max:10240',
 'image_url' => 'required_without:image|nullable|url',
 'link' => 'nullable|string',
 'position' => 'required|in:hero,promo,sidebar',
 'sort_order' => 'nullable|integer|min:0',
 'status' => 'boolean',
 ]);

 $data = $request->only(['title', 'link', 'position', 'sort_order']);
 $data['status'] = $request->has('status');
 $data['sort_order'] = $data['sort_order'] ?? 0;

 if ($request->hasFile('image')) {
 $path = optimizeAndUploadImage($request->file('image'), 'banners');
 $data['image'] = '/storage/' . $path;
 } else {
 $data['image'] = $request->input('image_url');
 }

 Banner::create($data);
 Cache::forget('home_listings_cache_v1');

 return redirect()->route('admin.banners.index')->with('success', 'Banner created successfully.');
 }

 public function edit(Banner $banner)
 {
 return view('admin.banners.edit', compact('banner'));
 }

 public function update(Request $request, Banner $banner)
 {
 $request->validate([
 'title' => 'nullable|string|max:255',
 'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp,bmp,tiff,avif,heic,heif,heics|max:10240',
 'image_url' => 'nullable|url',
 'link' => 'nullable|string',
 'position' => 'required|in:hero,promo,sidebar',
 'sort_order' => 'nullable|integer|min:0',
 'status' => 'boolean',
 ]);

 $data = $request->only(['title', 'link', 'position', 'sort_order']);
 $data['status'] = $request->has('status');

 if ($request->hasFile('image')) {
 $path = optimizeAndUploadImage($request->file('image'), 'banners');
 $data['image'] = '/storage/' . $path;
 } elseif ($request->filled('image_url')) {
 $data['image'] = $request->input('image_url');
 }

 $banner->update($data);
 Cache::forget('home_listings_cache_v1');

 return redirect()->route('admin.banners.index')->with('success', 'Banner updated successfully.');
 }

 public function destroy(Banner $banner)
 {
 $banner->delete();
 Cache::forget('home_listings_cache_v1');
 return redirect()->route('admin.banners.index')->with('success', 'Banner deleted successfully.');
 }
}
