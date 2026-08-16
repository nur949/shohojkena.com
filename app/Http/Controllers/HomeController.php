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
        $homeData = Cache::remember('home_listings_cache_v3', 1800, function () {
            return [
                'heroBanners' => Banner::hero()->get(),
                'promoBanners' => Banner::promo()->get(),
                'featuredProducts' => Product::active()->featured()->with(['primaryImage', 'images', 'brand', 'reviews', 'activeLandingPage'])->take(8)->get(),
                'newArrivals' => Product::active()->newArrivals()->with(['primaryImage', 'images', 'brand', 'reviews', 'activeLandingPage'])->latest()->take(8)->get(),
                'bestSelling' => Product::active()->bestSelling()->with(['primaryImage', 'images', 'brand', 'reviews', 'activeLandingPage'])->take(8)->get(),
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
        $combosData = Cache::remember('home_combos_cache_v2', 1800, function () {
            $glowComboProducts = Product::active()->whereIn('slug', [
                'osufi-collagen-moisturizing-brightening-firming-essence-toner',
                'cathy-doll-acne-oil-control-cleansing-foam-150ml',
                'yannameiji-pomegranate-peeling-gel-250g'
            ])->with(['primaryImage', 'images', 'brand', 'activeLandingPage'])->get();

            if ($glowComboProducts->count() < 2) {
                $glowComboProducts = Product::active()->take(3)->with(['primaryImage', 'images', 'brand', 'activeLandingPage'])->get();
            }

            $bodyHairComboProducts = Product::active()->whereIn('slug', [
                'legend-hair-tonic-extra',
                'oriko-gluta-collagen-whitening-moisturizing-body-cream-bright-up-x10-250g',
                'drmeinaier-24k-gold-99-soothing-gel-300ml'
            ])->with(['primaryImage', 'images', 'brand', 'activeLandingPage'])->get();

            if ($bodyHairComboProducts->count() < 2) {
                $bodyHairComboProducts = Product::active()->skip(min(3, max(0, Product::count() - 3)))->take(3)->with(['primaryImage', 'images', 'brand', 'activeLandingPage'])->get();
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

        // Fetch active customer reviews directly from Database (cached for 15 min)
        $customerReviews = $this->getHomeCustomerReviewsData();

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

    /**
     * AJAX Endpoint for Alpine.js dynamic reviews loading
     */
    public function fetchReviewsApi()
    {
        $reviews = $this->getHomeCustomerReviewsData();
        return response()->json([
            'success' => true,
            'reviews' => $reviews,
            'count' => count($reviews),
        ]);
    }

    /**
     * Helper to get cached customer reviews data
     */
    private function getHomeCustomerReviewsData()
    {
        return Cache::remember('home_customer_reviews_db_v4', 900, function() {
            $bdGirlAvatars = [];
            for ($i = 1; $i <= 20; $i++) {
                $bdGirlAvatars[] = asset("assets/images/testimonial/bd_girls/girl_{$i}.jpg");
            }

            return \App\Models\Review::with(['user', 'product.images'])
                ->where('status', true)
                ->latest()
                ->take(30)
                ->get()
                ->unique('id')
                ->unique(function ($item) {
                    return trim(strtolower($item->review ?? ''));
                })
                ->map(function ($rev, $idx) use ($bdGirlAvatars) {
                    $fullName = trim($rev->user?->name ?? 'Verified Customer');
                    $nameParts = explode(' ', $fullName, 2);
                    $firstName = $nameParts[0] ?? 'Verified';
                    $lastName = $nameParts[1] ?? 'Customer';

                    $hasUserAvatar = $rev->user && !empty($rev->user->avatar);
                    $avatarUrl = $hasUserAvatar ? $rev->user->avatar_url : ($bdGirlAvatars[$idx % count($bdGirlAvatars)]);
                    $productImgUrl = $rev->product?->primary_image_url ?? asset('assets/images/product-banner/or1.jpg');

                    return [
                        'id' => $rev->id,
                        'full_name' => $fullName,
                        'first_name' => $firstName,
                        'last_name' => $lastName,
                        'avatar' => $avatarUrl,
                        'rating' => (int)($rev->rating ?? 5),
                        'text' => $rev->review,
                        'product_name' => $rev->product?->name ?? 'Beauty Product',
                        'product_url' => $rev->product ? route('product.show', $rev->product->slug) : route('products.index'),
                        'product_image' => $productImgUrl,
                        'date' => $rev->created_at ? $rev->created_at->diffForHumans() : 'Recently',
                        'is_real' => true,
                    ];
                })->values()->all();
        });
    }
}
