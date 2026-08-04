<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
 public function index(Request $request)
 {
 $query = Product::with(['category', 'brand', 'primaryImage', 'images']);

 if ($request->filled('search')) {
 $search = $request->search;
 $query->where(function($q) use ($search) {
 $q->where('name', 'like', '%' . $search . '%')
 ->orWhere('sku', 'like', '%' . $search . '%')
 ->orWhere('product_code', 'like', '%' . $search . '%');
 });
 }

 if ($request->filled('category_id')) {
 $query->where('category_id', $request->category_id);
 }

 if ($request->filled('brand_id')) {
 $query->where('brand_id', $request->brand_id);
 }

 if ($request->filled('stock_filter')) {
 if ($request->stock_filter === 'out_of_stock') {
 $query->where('stock_quantity', '<=', 0);
 } elseif ($request->stock_filter === 'low_stock') {
 $query->whereBetween('stock_quantity', [1, 5]);
 } elseif ($request->stock_filter === 'in_stock') {
 $query->where('stock_quantity', '>', 5);
 }
 }

 if ($request->filled('status_filter')) {
 if ($request->status_filter === 'active') {
 $query->where('status', true);
 } elseif ($request->status_filter === 'inactive') {
 $query->where('status', false);
 }
 }

 if ($request->filled('sort')) {
 switch ($request->sort) {
 case 'price_low':
 $query->orderByRaw('CASE WHEN (discount_price IS NOT NULL AND discount_price > 0) THEN discount_price ELSE price END ASC');
 break;
 case 'price_high':
 $query->orderByRaw('CASE WHEN (discount_price IS NOT NULL AND discount_price > 0) THEN discount_price ELSE price END DESC');
 break;
 case 'name_asc':
 $query->orderBy('name', 'asc');
 break;
 case 'stock_low':
 $query->orderBy('stock_quantity', 'asc');
 break;
 default:
 $query->latest();
 }
 } else {
 $query->latest();
 }

 $products = $query->paginate(15)->withQueryString();

 if ($request->ajax() || $request->expectsJson() || $request->header('X-Alpine-Ajax')) {
 return response()->json([
 'success' => true,
 'html' => view('admin.products._table', compact('products'))->render(),
 'total' => $products->total(),
 'active_count' => Product::where('status', true)->count(),
 'low_stock_count' => Product::whereBetween('stock_quantity', [1, 5])->count(),
 'out_of_stock_count' => Product::where('stock_quantity', '<=', 0)->count(),
 ]);
 }

 $categories = Category::where('status', true)->get();
 $brands = Brand::where('status', true)->get();

 return view('admin.products.index', compact('products', 'categories', 'brands'));
 }

 public function create()
 {
 $categories = Category::where('status', true)->get();
 $brands = Brand::where('status', true)->get();
 return view('admin.products.create', compact('categories', 'brands'));
 }

 public function store(Request $request)
 {
 $data = $request->validate([
 'name' => 'required|string|max:255',
 'sku' => 'required|string|unique:products,sku',
 'product_code' => 'nullable|string',
 'brand_id' => 'nullable|exists:brands,id',
 'category_id' => 'required|exists:categories,id',
 'sub_category_id' => 'nullable|exists:sub_categories,id',
 'price' => 'required|numeric|min:0',
 'discount_price' => 'nullable|numeric|min:0',
 'stock_quantity' => 'required|integer|min:0',
 'short_description' => 'nullable|string',
 'full_description' => 'nullable|string',
 'ingredients' => 'nullable|string',
 'usage_instructions' => 'nullable|string',
 'video_url' => 'nullable|string',
 'is_featured' => 'boolean',
 'is_new_arrival' => 'boolean',
 'is_best_selling' => 'boolean',
 'status' => 'boolean',
 'seo_title' => 'nullable|string',
 'meta_description' => 'nullable|string',
 'images' => 'nullable|array',
 'images.*' => 'image|mimes:jpeg,png,jpg,gif,svg,webp,bmp,tiff,avif,heic,heif,heics|max:10240',
 ]);

 $data['slug'] = Str::slug($data['name']) . '-' . Str::random(5);
 $data['is_featured'] = $request->has('is_featured');
 $data['is_new_arrival'] = $request->has('is_new_arrival');
 $data['is_best_selling'] = $request->has('is_best_selling');
 $data['status'] = $request->has('status');

 $images = array_filter($request->file('images', []), fn($file) => $file instanceof \Illuminate\Http\UploadedFile && $file->isValid());
 unset($data['images']);

 $product = Product::create($data);

 if ($images) {
 foreach ($images as $i => $image) {
 $path = optimizeAndUploadImage($image, 'products');
 ProductImage::create([
 'product_id' => $product->id,
 'image_path' => '/storage/' . $path,
 'is_primary' => $i === 0,
 ]);
 }
 }

 // Notify subscribers about the new active product
 if ($product->status) {
 try {
 $subscribers = \App\Models\Newsletter::all();
 foreach ($subscribers as $subscriber) {
 \Illuminate\Support\Facades\Mail::to($subscriber->email)
 ->queue(new \App\Mail\NewProductNotificationMail($product->fresh()));
 }
 } catch (\Exception $e) {
 \Illuminate\Support\Facades\Log::error("Failed to queue product creation notification: " . $e->getMessage());
 }
 }

 return redirect()->route('admin.products.index')->with('success', 'Product created successfully.');
 }

 public function show(Product $product) { return redirect()->route('admin.products.edit', $product); }

 public function edit(Product $product)
 {
 $product->load('images');
 $categories = Category::where('status', true)->get();
 $brands = Brand::where('status', true)->get();
 return view('admin.products.edit', compact('product', 'categories', 'brands'));
 }

 public function update(Request $request, Product $product)
 {
 $data = $request->validate([
 'name' => 'required|string|max:255',
 'sku' => 'required|string|unique:products,sku,' . $product->id,
 'product_code' => 'nullable|string',
 'brand_id' => 'nullable|exists:brands,id',
 'category_id' => 'required|exists:categories,id',
 'sub_category_id' => 'nullable|exists:sub_categories,id',
 'price' => 'required|numeric|min:0',
 'discount_price' => 'nullable|numeric|min:0',
 'stock_quantity' => 'required|integer|min:0',
 'short_description' => 'nullable|string',
 'full_description' => 'nullable|string',
 'ingredients' => 'nullable|string',
 'usage_instructions' => 'nullable|string',
 'video_url' => 'nullable|string',
 'is_featured' => 'boolean',
 'is_new_arrival' => 'boolean',
 'is_best_selling' => 'boolean',
 'status' => 'boolean',
 'seo_title' => 'nullable|string',
 'meta_description' => 'nullable|string',
 'images' => 'nullable|array',
 'images.*' => 'image|mimes:jpeg,png,jpg,gif,svg,webp,bmp,tiff,avif,heic,heif,heics|max:10240',
 ]);

 $data['is_featured'] = $request->has('is_featured');
 $data['is_new_arrival'] = $request->has('is_new_arrival');
 $data['is_best_selling'] = $request->has('is_best_selling');
 $data['status'] = $request->has('status');

 $images = array_filter($request->file('images', []), fn($file) => $file instanceof \Illuminate\Http\UploadedFile && $file->isValid());
 unset($data['images']);

 $hadDiscount = $product->discount_price > 0;
 $wasActive = $product->status;

 $product->update($data);

 if ($images) {
 $hasPrimary = $product->images()->where('is_primary', true)->exists();
 foreach ($images as $index => $image) {
 $path = optimizeAndUploadImage($image, 'products');
 ProductImage::create([
 'product_id' => $product->id,
 'image_path' => '/storage/' . $path,
 'is_primary' => !$hasPrimary && $index === 0,
 ]);
 }
 }

 if (!$product->images()->where('is_primary', true)->exists() && $product->images()->exists()) {
 $product->images()->first()->update(['is_primary' => true]);
 }

 // Send notification if product was activated, or a new discount offer was introduced
 $becameActive = !$wasActive && $product->status;
 $offerAdded = !$hadDiscount && $product->discount_price > 0 && $product->status;

 if ($becameActive || $offerAdded) {
 try {
 $subscribers = \App\Models\Newsletter::all();
 foreach ($subscribers as $subscriber) {
 \Illuminate\Support\Facades\Mail::to($subscriber->email)
 ->queue(new \App\Mail\NewProductNotificationMail($product->fresh()));
 }
 } catch (\Exception $e) {
 \Illuminate\Support\Facades\Log::error("Failed to queue product update notification: " . $e->getMessage());
 }
 }

 return redirect()->route('admin.products.index')->with('success', 'Product updated successfully.');
 }

 public function destroy(Product $product)
 {
 $product->delete();
 if (request()->wantsJson() || request()->ajax()) {
 return response()->json(['success' => true, 'message' => 'Product deleted successfully.']);
 }
 return redirect()->route('admin.products.index')->with('success', 'Product deleted successfully.');
 }

 public function deleteImage(ProductImage $image)
 {
 $image->delete();
 if (request()->wantsJson() || request()->ajax()) {
 return response()->json(['success' => true, 'message' => 'Image deleted successfully.']);
 }
 return back()->with('success', 'Image deleted successfully.');
 }

 public function toggleStatus(Request $request, Product $product)
 {
 $product->status = !$product->status;
 $product->save();

 return response()->json([
 'success' => true,
 'status' => (bool)$product->status,
 'message' => $product->status ? 'Product activated successfully.' : 'Product deactivated.'
 ]);
 }

 public function updateStock(Request $request, Product $product)
 {
 $request->validate([
 'stock_quantity' => 'nullable|integer|min:0',
 'delta' => 'nullable|integer'
 ]);

 if ($request->has('stock_quantity')) {
 $product->stock_quantity = (int)$request->stock_quantity;
 } elseif ($request->has('delta')) {
 $product->stock_quantity = max(0, $product->stock_quantity + (int)$request->delta);
 }

 $product->save();

 return response()->json([
 'success' => true,
 'stock_quantity' => $product->stock_quantity,
 'message' => "Stock updated to {$product->stock_quantity}."
 ]);
 }

 public function toggleHighlight(Request $request, Product $product)
 {
 $field = $request->input('field');
 if (!in_array($field, ['is_featured', 'is_new_arrival', 'is_best_selling'])) {
 return response()->json(['success' => false, 'message' => 'Invalid field.'], 422);
 }

 $product->$field = !$product->$field;
 $product->save();

 $labels = [
 'is_featured' => 'Featured status',
 'is_new_arrival' => 'New Arrival status',
 'is_best_selling' => 'Best Seller status'
 ];

 return response()->json([
 'success' => true,
 'field' => $field,
 'value' => (bool)$product->$field,
 'message' => $labels[$field] . ' updated.'
 ]);
 }
}
