<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ProductController extends Controller
{
 public function index(Request $request)
 {
 $query = Product::active()->with(['primaryImage', 'images', 'brand', 'reviews']);

 // Search
 if ($request->filled('q')) {
 $query->where(function ($q) use ($request) {
 $q->where('name', 'like', '%' . $request->q . '%')
 ->orWhere('short_description', 'like', '%' . $request->q . '%');
 });
 }

 // Auto-detect and switch category if brand is selected
 if ($request->filled('brand')) {
 $brandSlugs = is_array($request->brand) ? $request->brand : explode(',', $request->brand);
 $categoryIds = Product::active()
 ->whereHas('brand', fn($b) => $b->whereIn('slug', $brandSlugs))
 ->pluck('category_id')
 ->unique()
 ->filter()
 ->values();

 if ($categoryIds->count() === 1) {
 $detectedCategory = Category::find($categoryIds[0]);
 if ($detectedCategory) {
 $request->merge(['category' => $detectedCategory->slug]);
 }
 } elseif ($categoryIds->count() > 1 && $request->filled('category')) {
 // If brand has products in multiple categories, check if the currently selected category is valid for this brand.
 // If the selected category doesn't have products for this brand, switch/clear to All Categories.
 $hasProductsInSelectedCategory = Product::active()
 ->whereHas('brand', fn($b) => $b->whereIn('slug', $brandSlugs))
 ->whereHas('category', fn($c) => $c->where('slug', $request->category))
 ->exists();

 if (!$hasProductsInSelectedCategory) {
 $request->merge(['category' => null]);
 $request->merge(['sub_category' => null]);
 }
 }
 }

 // Auto-detect and switch brand if category is selected
 if ($request->filled('category')) {
 $brandIds = Product::active()
 ->whereHas('category', fn($c) => $c->where('slug', $request->category))
 ->pluck('brand_id')
 ->unique()
 ->filter()
 ->values();

 if ($brandIds->count() === 1) {
 $detectedBrand = Brand::find($brandIds[0]);
 if ($detectedBrand) {
 $request->merge(['brand' => $detectedBrand->slug]);
 }
 } elseif ($brandIds->count() > 1 && $request->filled('brand')) {
 // If category has products of multiple brands, check if the currently selected brand(s) are valid for this category.
 // If the selected brand(s) don't have products for this category, switch/clear brand filter.
 $brandSlugs = is_array($request->brand) ? $request->brand : explode(',', $request->brand);
 $hasProductsInSelectedBrand = Product::active()
 ->whereHas('category', fn($c) => $c->where('slug', $request->category))
 ->whereHas('brand', fn($b) => $b->whereIn('slug', $brandSlugs))
 ->exists();

 if (!$hasProductsInSelectedBrand) {
 $request->merge(['brand' => null]);
 }
 }
 }

 // Auto-detect and switch brand if subcategory is selected
 if ($request->filled('sub_category')) {
 $brandIds = Product::active()
 ->whereHas('subCategory', fn($sc) => $sc->where('slug', $request->sub_category))
 ->pluck('brand_id')
 ->unique()
 ->filter()
 ->values();

 if ($brandIds->count() === 1) {
 $detectedBrand = Brand::find($brandIds[0]);
 if ($detectedBrand) {
 $request->merge(['brand' => $detectedBrand->slug]);
 }
 } elseif ($brandIds->count() > 1 && $request->filled('brand')) {
 // If subcategory has products of multiple brands, check if the currently selected brand(s) are valid for this subcategory.
 // If the selected brand(s) don't have products for this subcategory, switch/clear brand filter.
 $brandSlugs = is_array($request->brand) ? $request->brand : explode(',', $request->brand);
 $hasProductsInSelectedBrand = Product::active()
 ->whereHas('subCategory', fn($sc) => $sc->where('slug', $request->sub_category))
 ->whereHas('brand', fn($b) => $b->whereIn('slug', $brandSlugs))
 ->exists();

 if (!$hasProductsInSelectedBrand) {
 $request->merge(['brand' => null]);
 }
 }
 }

 // Category filter
 if ($request->filled('category')) {
 $query->whereHas('category', fn($c) => $c->where('slug', $request->category));
 }
 if ($request->filled('sub_category')) {
 $query->whereHas('subCategory', fn($c) => $c->where('slug', $request->sub_category));
 }

 // Brand filter
 if ($request->filled('brand')) {
 $brands = is_array($request->brand) ? $request->brand : explode(',', $request->brand);
 $query->whereHas('brand', fn($b) => $b->whereIn('slug', $brands));
 }

 // Price filter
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

 // Sorting
 switch ($request->sort) {
 case 'price_low':
 $query->orderByRaw('CASE WHEN (discount_price IS NOT NULL AND discount_price > 0) THEN discount_price ELSE price END ASC');
 break;
 case 'price_high':
 $query->orderByRaw('CASE WHEN (discount_price IS NOT NULL AND discount_price > 0) THEN discount_price ELSE price END DESC');
 break;
 case 'popularity':
 $query->withCount('reviews')->orderByDesc('reviews_count');
 break;
 default:
 $query->latest();
 }

 $products = $query->paginate(12)->appends($request->query());
 
 // Cache static categories and brands for 1 hour (3600 seconds)
 $categories = Cache::remember('active_categories_with_subs_v1', 3600, function () {
 return Category::where('status', true)->with('activeSubCategories')->get();
 });
 
 $brands = Cache::remember('active_brands_all_v1', 3600, function () {
 return Brand::where('status', true)->get();
 });

 return view('customer.products.index', compact('products', 'categories', 'brands'));
 }

 public function show($slug)
 {
 $product = Product::active()->where('slug', $slug)
 ->with(['images', 'brand', 'category', 'subCategory', 'reviews.user'])
 ->firstOrFail();

 $relatedProducts = Product::active()
 ->where('category_id', $product->category_id)
 ->where('id', '!=', $product->id)
 ->with(['primaryImage', 'images', 'brand', 'reviews'])
 ->take(4)->get();

  return view('customer.products.show', compact('product', 'relatedProducts'));
  }

  public function ajaxFilter(Request $request)
  {
      $categorySlug = $request->query('category', 'all');
      
      $query = Product::active()->with(['primaryImage', 'images', 'brand', 'category', 'subCategory', 'reviews']);

      if ($categorySlug !== 'all' && !empty($categorySlug)) {
          if ($categorySlug === 'lips' || $categorySlug === 'lips-care' || $categorySlug === 'lip-care') {
              $query->where(function($q) {
                  $q->whereHas('subCategory', fn($sc) => $sc->where('slug', 'lips'))
                    ->orWhereHas('category', fn($c) => $c->where('slug', 'lips'))
                    ->orWhere('name', 'LIKE', '%lip%')
                    ->orWhere('name', 'LIKE', '%pink%')
                    ->orWhere('short_description', 'LIKE', '%lip%');
              });
          } elseif ($categorySlug === 'hair-care' || $categorySlug === 'hair') {
              $query->where(function($q) {
                  $q->whereHas('category', fn($c) => $c->where('slug', 'hair-care'))
                    ->orWhere('name', 'LIKE', '%hair%')
                    ->orWhere('name', 'LIKE', '%tonic%')
                    ->orWhere('short_description', 'LIKE', '%hair%');
              });
          } elseif ($categorySlug === 'skincare' || $categorySlug === 'skin-care' || $categorySlug === 'skin') {
              $query->where(function($q) {
                  $q->whereHas('category', fn($c) => $c->where('slug', 'skincare'))
                    ->orWhere('name', 'LIKE', '%skin%')
                    ->orWhere('name', 'LIKE', '%cream%')
                    ->orWhere('name', 'LIKE', '%toner%')
                    ->orWhere('name', 'LIKE', '%cleansing%')
                    ->orWhere('name', 'LIKE', '%serum%');
              });
          } elseif ($categorySlug === 'body-care' || $categorySlug === 'body') {
              $query->where(function($q) {
                  $q->whereHas('category', fn($c) => $c->where('slug', 'body-care'))
                    ->orWhere('name', 'LIKE', '%body%')
                    ->orWhere('name', 'LIKE', '%soap%')
                    ->orWhere('name', 'LIKE', '%lotion%');
              });
          } elseif ($categorySlug === 'wellness') {
              $query->where(function($q) {
                  $q->whereHas('category', fn($c) => $c->where('slug', 'wellness'))
                    ->orWhere('name', 'LIKE', '%health%')
                    ->orWhere('name', 'LIKE', '%capsule%');
              });
          } else {
              $query->whereHas('category', fn($c) => $c->where('slug', $categorySlug));
          }
      }

      $products = $query->latest()->take(12)->get()->map(function($product) {
          return [
              'id' => $product->id,
              'name' => $product->name,
              'slug' => $product->slug,
              'price' => (float)$product->price,
              'discount_price' => $product->discount_price ? (float)$product->discount_price : null,
              'display_price' => formatPrice($product->display_price),
              'raw_price' => formatPrice($product->price),
              'discount_percentage' => $product->discount_percentage,
              'primary_image_url' => $product->primary_image_url,
              'brand_name' => $product->brand?->name ?? 'SHO HOJ KENA',
              'category_name' => $product->category?->name ?? 'Beauty Care',
              'short_description' => $product->short_description ?? 'Premium beauty care product.',
              'stock_quantity' => $product->stock_quantity,
              'is_new_arrival' => $product->is_new_arrival,
              'is_best_selling' => $product->is_best_selling,
              'average_rating' => round($product->average_rating, 1),
              'reviews_count' => $product->reviews->count(),
              'show_url' => route('product.show', $product->slug),
          ];
      });

      return response()->json([
          'success' => true,
          'category' => $categorySlug,
          'products' => $products,
      ]);
  }
}
