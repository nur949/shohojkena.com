<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\SubCategory;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function show(Request $request, $slug)
    {
        $category = Category::where('slug', $slug)->where('status', true)->first();

        if (!$category) {
            $catRedirects = [
                'cosmetics' => 'makeup',
                'fitness-outdoor' => 'wellness',
                'hair' => 'hair-care',
                'skin' => 'skincare',
                'beauty' => 'skincare',
                'lips' => 'lip-care',
            ];

            if (isset($catRedirects[$slug])) {
                return redirect()->route('category.show', $catRedirects[$slug], 301);
            }

            $prefix = explode('-', $slug)[0] ?? '';
            if (strlen($prefix) >= 3) {
                $fuzzy = Category::where('slug', 'like', $prefix . '%')->where('status', true)->first();
                if ($fuzzy) {
                    return redirect()->route('category.show', $fuzzy->slug, 301);
                }
            }

            return redirect()->route('products.index', [], 301);
        }

 $query = Product::active()->where('category_id', $category->id)
 ->with(['primaryImage', 'images', 'brand', 'reviews']);

 if ($request->filled('sub_category')) {
 $sub = SubCategory::where('slug', $request->sub_category)->first();
 if ($sub) $query->where('sub_category_id', $sub->id);
 }

 if ($request->filled('brand')) {
 $brands = is_array($request->brand) ? $request->brand : explode(',', $request->brand);
 $query->whereHas('brand', fn($b) => $b->whereIn('slug', $brands));
 }

 if ($request->filled('min_price')) {
 $minPrice = max(0, (float) $request->min_price);
 $query->where(function($q) use ($minPrice) {
 $q->where(function($sub) use ($minPrice) {
 $sub->where('discount_price', '>', 0)
 ->where('discount_price', '>=', $minPrice);
 })->orWhere(function($sub) use ($minPrice) {
 $sub->where(function($nullCheck) {
 $nullCheck->whereNull('discount_price')
 ->orWhere('discount_price', '=', 0);
 })->where('price', '>=', $minPrice);
 });
 });
 }
 if ($request->filled('max_price')) {
 $maxPrice = max(0, (float) $request->max_price);
 $query->where(function($q) use ($maxPrice) {
 $q->where(function($sub) use ($maxPrice) {
 $sub->where('discount_price', '>', 0)
 ->where('discount_price', '<=', $maxPrice);
 })->orWhere(function($sub) use ($maxPrice) {
 $sub->where(function($nullCheck) {
 $nullCheck->whereNull('discount_price')
 ->orWhere('discount_price', '=', 0);
 })->where('price', '<=', $maxPrice);
 });
 });
 }

 switch ($request->sort) {
 case 'price_low': $query->orderByRaw('CASE WHEN (discount_price IS NOT NULL AND discount_price > 0) THEN discount_price ELSE price END ASC'); break;
 case 'price_high': $query->orderByRaw('CASE WHEN (discount_price IS NOT NULL AND discount_price > 0) THEN discount_price ELSE price END DESC'); break;
 case 'popularity': $query->withCount('reviews')->orderByDesc('reviews_count'); break;
 default: $query->latest();
 }

 $products = $query->paginate(12)->appends($request->query());
 $brands = Brand::where('status', true)
 ->whereHas('products', fn($p) => $p->active()->where('category_id', $category->id))
 ->get();

 return view('customer.products.category', compact('category', 'products', 'brands'));
 }

    public function listAjax()
    {
        $categories = \Illuminate\Support\Facades\Cache::remember('categories_ajax_list_v2', 3600, function() {
            return Category::where('status', true)->select('id', 'name', 'slug', 'image')->get()->map(function($c) {
                return [
                    'id' => $c->id,
                    'name' => $c->name,
                    'slug' => $c->slug,
                    'image' => $c->image ? asset($c->image) : null,
                    'url' => route('category.show', $c->slug),
                ];
            });
        });
        return response()->json($categories);
    }
}
