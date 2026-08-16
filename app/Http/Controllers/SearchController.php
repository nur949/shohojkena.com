<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class SearchController extends Controller
{
 public function index(Request $request)
 {
 $query = Product::active()->with(['primaryImage', 'images', 'brand', 'reviews']);

 if ($request->filled('q')) {
 $search = $request->q;
 $query->where(function ($q) use ($search) {
 $q->where('name', 'like', "%{$search}%")
 ->orWhere('short_description', 'like', "%{$search}%")
 ->orWhere('sku', 'like', "%{$search}%")
 ->orWhereHas('brand', fn($b) => $b->where('name', 'like', "%{$search}%"));
 });
 }

 $products = $query->paginate(12)->appends($request->query());
 $keyword = $request->q;

 return view('customer.products.search', compact('products', 'keyword'));
 }

 public function ajax(Request $request)
 {
 $search = $request->get('q', '');
 if (strlen($search) < 2) {
 return response()->json([]);
 }

 $products = Product::active()
 ->where(function ($q) use ($search) {
 $q->where('name', 'like', "%{$search}%")
 ->orWhere('sku', 'like', "%{$search}%");
 })
 ->with(['brand', 'primaryImage', 'images'])
 ->take(8)
 ->get();

 return response()->json($products->map(fn($p) => [
 'id' => $p->id,
 'name' => $p->name,
 'price' => formatPrice($p->display_price),
 'original_price' => $p->discount_price ? formatPrice($p->price) : null,
 'discount_percent' => $p->discount_price && $p->price > 0 ? round((($p->price - $p->discount_price) / $p->price) * 100) : null,
 'save_amount' => $p->discount_price ? formatPrice($p->price - $p->discount_price) : null,
 'brand' => $p->brand?->name ?? 'Generic',
 'image' => $p->primary_image_url,
 'url' => route('product.show', $p->slug),
 ]));
 }
}
