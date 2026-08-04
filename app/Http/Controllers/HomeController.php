<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
 public function index()
 {
 // Cache home page core listings for 30 minutes (1800 seconds)
 $homeData = Cache::remember('home_listings_cache_v2', 1800, function () {
 return [
 'heroBanners' => Banner::hero()->get(),
 'promoBanners' => Banner::promo()->get(),
 'featuredProducts' => Product::active()->featured()->with(['images', 'brand', 'reviews'])->take(8)->get(),
 'newArrivals' => Product::active()->newArrivals()->with(['images', 'brand', 'reviews'])->latest()->take(8)->get(),
 'bestSelling' => Product::active()->bestSelling()->with(['images', 'brand', 'reviews'])->take(8)->get(),
 'categories' => Category::where('status', true)->withCount('products')->get(),
 'brands' => Brand::where('status', true)->take(10)->get(),
 ];
 });

 $heroBanners = $homeData['heroBanners'];
 $promoBanners = $homeData['promoBanners'];
 $featuredProducts = $homeData['featuredProducts'];
 $newArrivals = $homeData['newArrivals'];
 $bestSelling = $homeData['bestSelling'];
 $categories = $homeData['categories'];
 $brands = $homeData['brands'];

 // Cache combo selections for 30 minutes
 $combosData = Cache::remember('home_combos_cache_v1', 1800, function () {
 $glowComboProducts = Product::active()->whereIn('slug', [
 'osufi-collagen-moisturizing-brightening-firming-essence-toner',
 'cathy-doll-acne-oil-control-cleansing-foam-150ml',
 'yannameiji-pomegranate-peeling-gel-250g'
 ])->with(['images', 'brand'])->get();

 if ($glowComboProducts->count() < 2) {
 $glowComboProducts = Product::active()->take(3)->with(['images', 'brand'])->get();
 }

        $bodyHairComboProducts = Product::active()->whereIn('slug', [
            'legend-hair-tonic-extra',
            'oriko-gluta-collagen-whitening-moisturizing-body-cream-bright-up-x10-250g',
            'drmeinaier-24k-gold-99-soothing-gel-300ml'
        ])->with(['images', 'brand'])->get();

 if ($bodyHairComboProducts->count() < 2) {
 $bodyHairComboProducts = Product::active()->skip(min(3, max(0, Product::count() - 3)))->take(3)->with(['images', 'brand'])->get();
 }

 return [
 'glowComboProducts' => $glowComboProducts,
 'bodyHairComboProducts' => $bodyHairComboProducts
 ];
 });

 $glowComboProducts = $combosData['glowComboProducts'];
 $bodyHairComboProducts = $combosData['bodyHairComboProducts'];

 // Calculate pricing
 $glowOriginalPrice = $glowComboProducts->sum('price');
 $glowDisplayPrice = $glowComboProducts->sum(function($p) {
 return $p->discount_price ?? $p->price;
 });
 $glowComboPrice = round($glowDisplayPrice * 0.85); // 15% combo savings

 $bodyHairOriginalPrice = $bodyHairComboProducts->sum('price');
 $bodyHairDisplayPrice = $bodyHairComboProducts->sum(function($p) {
 return $p->discount_price ?? $p->price;
 });
 $bodyHairComboPrice = round($bodyHairDisplayPrice * 0.80); // 20% combo savings

        // Fetch all customer reviews across the site with real DB reviews first (cached for 30 min)
        $customerReviews = Cache::remember('home_customer_reviews_v4', 1800, function() {
            $dbReviews = \App\Models\Review::with(['user', 'product.images'])
                ->where('status', true)
                ->latest()
                ->take(15)
                ->get()
                ->map(function ($rev, $idx) {
                    $fullName = trim($rev->user?->name ?? 'Verified Customer');
                    $nameParts = explode(' ', $fullName, 2);
                    $firstName = $nameParts[0] ?? 'Verified';
                    $lastName = $nameParts[1] ?? 'Customer';

                    $defaultAvatars = [
                        asset('assets/images/testimonial/customer-1.webp'),
                        asset('assets/images/testimonial/customer-2.png'),
                        asset('assets/images/testimonial/customer-3.png'),
                    ];
                    $defaultProdImgs = [
                        asset('assets/images/product-banner/or1.jpg'),
                        asset('assets/images/product-banner/or2.jpg'),
                        asset('assets/images/product-banner/or3.jpg'),
                    ];

                    $avatarUrl = ($rev->user && $rev->user->avatar) ? $rev->user->avatar_url : ($defaultAvatars[$idx % 3]);
                    $productImgUrl = $rev->product?->primary_image_url ?? ($defaultProdImgs[$idx % 3]);

                    return [
                        'id' => $rev->id,
                        'full_name' => $fullName,
                        'first_name' => $firstName,
                        'last_name' => $lastName,
                        'avatar' => $avatarUrl,
                        'rating' => $rev->rating ?? 5,
                        'text' => $rev->review,
                        'product_name' => $rev->product?->name ?? 'Beauty Product',
                        'product_url' => $rev->product ? route('product.show', $rev->product->slug) : route('products.index'),
                        'product_image' => $productImgUrl,
                        'date' => $rev->created_at ? $rev->created_at->diffForHumans() : 'Recently',
                        'is_real' => true,
                    ];
                });

            if ($dbReviews->count() >= 3) {
                return $dbReviews;
            }

            // Get top active products from current ShohojKena DB to link real products
            $realProducts = \App\Models\Product::active()->take(3)->get();
            $p1 = $realProducts[0] ?? null;
            $p2 = $realProducts[1] ?? null;
            $p3 = $realProducts[2] ?? null;
            $siteName = getSetting('site_name', 'ShohojKena');

            $defaultReviews = collect([
                [
                    'id' => 'd1',
                    'full_name' => 'Sanjida Toma',
                    'first_name' => 'Sanjida',
                    'last_name' => 'Toma',
                    'avatar' => asset('assets/images/testimonial/customer-1.webp'),
                    'rating' => 5,
                    'text' => 'I’m extremely satisfied with ' . $siteName . '. They always provide 100% authentic products, and their delivery is impressively fast.',
                    'product_name' => $p1?->name ?? 'Pomegranate Peeling Gel',
                    'product_url' => $p1 ? route('product.show', $p1->slug) : route('products.index'),
                    'product_image' => $p1?->primary_image_url ?? asset('assets/images/product-banner/or1.jpg'),
                    'date' => 'Recently',
                    'is_real' => false,
                ],
                [
                    'id' => 'd2',
                    'full_name' => 'Shilpi Akhter',
                    'first_name' => 'Shilpi',
                    'last_name' => 'Akhter',
                    'avatar' => asset('assets/images/testimonial/customer-2.png'),
                    'rating' => 5,
                    'text' => 'I\'ve always received exceptional service from ' . $siteName . ' with the best prices, making it my top choice for all my beauty needs.',
                    'product_name' => $p2?->name ?? 'Acne Oil Control Cleansing Foam',
                    'product_url' => $p2 ? route('product.show', $p2->slug) : route('products.index'),
                    'product_image' => $p2?->primary_image_url ?? asset('assets/images/product-banner/or2.jpg'),
                    'date' => 'Recently',
                    'is_real' => false,
                ],
                [
                    'id' => 'd3',
                    'full_name' => 'Tawsia Ramy',
                    'first_name' => 'Tawsia',
                    'last_name' => 'Ramy',
                    'avatar' => asset('assets/images/testimonial/customer-3.png'),
                    'rating' => 5,
                    'text' => $siteName . ' is my go-to for exclusive brands and 100% original products that never disappoint.',
                    'product_name' => $p3?->name ?? 'Collagen Essence Toner',
                    'product_url' => $p3 ? route('product.show', $p3->slug) : route('products.index'),
                    'product_image' => $p3?->primary_image_url ?? asset('assets/images/product-banner/or3.jpg'),
                    'date' => 'Recently',
                    'is_real' => false,
                ]
            ]);

            $needed = 3 - $dbReviews->count();
            return $dbReviews->concat($defaultReviews->slice(0, $needed));
        });


        // Fetch Targeted Beauty Care Products for Interactive Scanner (cached for 30 min)
        $scannerData = Cache::remember('home_scanner_products_v2', 1800, function() {
            $hair = Product::active()->where(function($q) {
                $q->where('category_id', 3)
                  ->orWhere('name', 'LIKE', '%hair%')
                  ->orWhere('name', 'LIKE', '%tonic%');
            })->with(['images', 'brand', 'reviews', 'category'])->take(4)->get();
            if ($hair->isEmpty()) {
                $hair = Product::active()->with(['images', 'brand', 'reviews', 'category'])->take(4)->get();
            }

            $skin = Product::active()->where(function($q) {
                $q->where('category_id', 1)
                  ->orWhere('name', 'LIKE', '%skin%')
                  ->orWhere('name', 'LIKE', '%cleansing%')
                  ->orWhere('name', 'LIKE', '%toner%');
            })->where('category_id', '!=', 6)
              ->where('name', 'NOT LIKE', '%lip%')
              ->with(['images', 'brand', 'reviews', 'category'])->take(4)->get();
            if ($skin->isEmpty()) {
                $skin = Product::active()->with(['images', 'brand', 'reviews', 'category'])->skip(1)->take(4)->get();
            }

            $lips = Product::active()->where(function($q) {
                $q->where('category_id', 6)
                  ->orWhere('name', 'LIKE', '%lip%')
                  ->orWhere('name', 'LIKE', '%balm%')
                  ->orWhere('name', 'LIKE', '%gloss%');
            })->with(['images', 'brand', 'reviews', 'category'])->take(4)->get();
            if ($lips->isEmpty()) {
                $lips = Product::active()->with(['images', 'brand', 'reviews', 'category'])->skip(2)->take(4)->get();
            }

            return [
                'hairProducts' => $hair,
                'skinProducts' => $skin,
                'lipsProducts' => $lips
            ];
        });

        $hairProducts = $scannerData['hairProducts'];
        $skinProducts = $scannerData['skinProducts'];
        $lipsProducts = $scannerData['lipsProducts'];

        return view('customer.home', compact(
            'heroBanners', 'promoBanners',
            'featuredProducts', 'newArrivals', 'bestSelling',
            'categories', 'brands',
            'glowComboProducts', 'glowOriginalPrice', 'glowDisplayPrice', 'glowComboPrice',
            'bodyHairComboProducts', 'bodyHairOriginalPrice', 'bodyHairDisplayPrice', 'bodyHairComboPrice',
            'customerReviews', 'hairProducts', 'skinProducts', 'lipsProducts'
        ));
    }
}
