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
        $query = Product::active()->with(['primaryImage', 'images', 'brand', 'category', 'subCategory', 'reviews']);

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

        // In-Stock only filter
        if ($request->boolean('in_stock')) {
            $query->where('stock_quantity', '>', 0);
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

        $products = $query->paginate(12)->withQueryString();
        
        $categories = Cache::remember('active_categories_with_subs_v1', 3600, function () {
            return Category::where('status', true)->with('activeSubCategories')->withCount('products')->get();
        });
        
        $brands = Cache::remember('active_brands_all_v1', 3600, function () {
            return Brand::where('status', true)->withCount('products')->get();
        });

        // Compute active filter chips
        $activeFilters = [];
        if ($request->filled('q')) {
            $activeFilters[] = [
                'type' => 'q',
                'label' => 'Search: ' . $request->q,
                'val' => $request->q,
            ];
        }
        if ($request->filled('category')) {
            $cat = Category::where('slug', $request->category)->first();
            $activeFilters[] = [
                'type' => 'category',
                'label' => 'Category: ' . ($cat?->name ?? $request->category),
                'val' => $request->category,
            ];
        }
        if ($request->filled('sub_category')) {
            $subCat = \App\Models\SubCategory::where('slug', $request->sub_category)->first();
            $activeFilters[] = [
                'type' => 'sub_category',
                'label' => 'Subcategory: ' . ($subCat?->name ?? $request->sub_category),
                'val' => $request->sub_category,
            ];
        }
        if ($request->filled('brand')) {
            $brandSlugs = is_array($request->brand) ? $request->brand : explode(',', $request->brand);
            $brandModels = Brand::whereIn('slug', $brandSlugs)->get()->keyBy('slug');
            foreach ($brandSlugs as $bSlug) {
                $bName = isset($brandModels[$bSlug]) ? $brandModels[$bSlug]->name : $bSlug;
                $activeFilters[] = [
                    'type' => 'brand',
                    'label' => 'Brand: ' . $bName,
                    'val' => $bSlug,
                ];
            }
        }
        if ($request->filled('min_price') || $request->filled('max_price')) {
            $minP = $request->min_price ? 'Tk ' . number_format($request->min_price) : 'Tk 0';
            $maxP = $request->max_price ? 'Tk ' . number_format($request->max_price) : 'Above';
            $activeFilters[] = [
                'type' => 'price',
                'label' => "Price: {$minP} – {$maxP}",
                'val' => 'price',
            ];
        }
        if ($request->boolean('in_stock')) {
            $activeFilters[] = [
                'type' => 'in_stock',
                'label' => 'In Stock Only',
                'val' => '1',
            ];
        }

        if ($request->ajax() || $request->wantsJson() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
            return response()->json([
                'success' => true,
                'total' => $products->total(),
                'showing_text' => $products->total() > 0 
                    ? "Showing " . $products->firstItem() . "–" . $products->lastItem() . " of " . $products->total() . " products" 
                    : "Showing 0 products",
                'html_products' => view('customer.products._product_list', compact('products'))->render(),
                'html_pagination' => view('customer.products._pagination', compact('products'))->render(),
                'html_filters' => view('customer.products._filters_content', compact('categories', 'brands'))->render(),
                'html_active_chips' => view('customer.products._active_chips', compact('activeFilters'))->render(),
                'active_filters_count' => count($activeFilters),
            ]);
        }

        return view('customer.products.index', compact('products', 'categories', 'brands', 'activeFilters'));
    }

    public function show($slug)
    {
        $product = Product::active()->where('slug', $slug)
            ->with(['images', 'brand', 'category', 'subCategory', 'reviews.user'])
            ->first();

        if (!$product) {
            // Known legacy product slug mappings (301 Permanent Redirect)
            $legacyMap = [
                'christian-dean-secret-tone-up-sun-cream-70ml' => 'christian-dean-secret-tone-up-sun-cream-spf-50-pa-70ml',
                'oriko-gluta-collagen-whitening-moisturizing-body-cream' => 'oriko-gluta-collagen-whitening-moisturizing-body-cream-bright-up-x10-250g',
                'hoodia-slim-weight-loss-formula' => 'hoodia-slim-dietary-supplement-weight-loss-formula-30-capsules',
                'meover-banana-lip-balm-change-color-35g' => 'cathy-doll-hyaluron-lip-moist-balm',
                'retinol-premium-10x-injection-urgent-white-essence-night-cream-15g' => 'premium-saffron-night-cream-50g',
            ];

            if (isset($legacyMap[$slug])) {
                return redirect()->route('product.show', $legacyMap[$slug], 301);
            }

            // Fuzzy prefix / keyword fallback match
            $prefix = explode('-', $slug)[0] ?? '';
            if (strlen($prefix) >= 4) {
                $fuzzy = Product::active()->where('slug', 'like', $prefix . '%')->first();
                if ($fuzzy) {
                    return redirect()->route('product.show', $fuzzy->slug, 301);
                }
            }

            // Fallback to all products page with 301 to preserve link equity and eliminate 404 crawl errors
            return redirect()->route('products.index', [], 301);
        }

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
