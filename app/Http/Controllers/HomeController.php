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
        $customerReviews = Cache::remember('home_customer_reviews_v2', 1800, function() {
            $dbReviews = \App\Models\Review::with(['user', 'product.images'])
                ->latest()
                ->take(15)
                ->get()
                ->map(function ($rev) {
                    return [
                        'id' => $rev->id,
                        'name' => $rev->user?->name ?? 'Verified Customer',
                        'rating' => $rev->rating ?? 5,
                        'text' => $rev->review,
                        'product_name' => $rev->product?->name ?? 'ShohojKena Product',
                        'product_url' => $rev->product ? route('product.show', $rev->product->slug) : route('products.index'),
                        'product_image' => $rev->product?->primary_image_url ?? 'https://images.unsplash.com/photo-1608248597279-f99d160bfcbc?fm=webp&q=70&w=150&fit=crop',
                        'date' => $rev->created_at ? $rev->created_at->diffForHumans() : 'Recently',
                        'is_real' => true,
                    ];
                });

            $defaultReviews = collect([
                [
                    'id' => 'd1',
                    'name' => 'Tasnim N.',
                    'rating' => 5,
                    'text' => "I've been using this product, and this is my second time finishing it. I'm thrilled with how well it worked on my hair! I highly recommend this product!",
                    'product_name' => 'Legend Hair Tonic Extra',
                    'product_url' => route('products.index'),
                    'product_image' => 'https://images.unsplash.com/photo-1535585209827-a15fcdbc4c2d?fm=webp&q=70&w=150&fit=crop',
                    'date' => '2 days ago',
                    'is_real' => false,
                ],
                [
                    'id' => 'd2',
                    'name' => 'Tanzina R.',
                    'rating' => 4,
                    'text' => "I used this hair oil for like a month only. It literally worked so amazingly to be honest. My hair was pretty damaged but after using it, hair damaging, hair fall and dandruff etc too gone off pretty fast.",
                    'product_name' => 'Hair Growth Serum & Oil',
                    'product_url' => route('products.index'),
                    'product_image' => 'https://images.unsplash.com/photo-1608248597279-f99d160bfcbc?fm=webp&q=70&w=150&fit=crop',
                    'date' => '3 days ago',
                    'is_real' => false,
                ],
                [
                    'id' => 'd3',
                    'name' => 'Bithi B.',
                    'rating' => 5,
                    'text' => "Trust me my hair was freezy rough and I had dandruff. I was facing serious hairfall problem. By the grace of Allah it helped me a lot to minimize all those hair problems. I just love the serum.",
                    'product_name' => 'Organic Hair Repair Serum',
                    'product_url' => route('products.index'),
                    'product_image' => 'https://images.unsplash.com/photo-1556228720-195a672e8a03?fm=webp&q=70&w=150&fit=crop',
                    'date' => '5 days ago',
                    'is_real' => false,
                ],
                [
                    'id' => 'd4',
                    'name' => 'Stella G.',
                    'rating' => 5,
                    'text' => "This hair serum and oil is so good. Request you keep the same quality also in future. I recommend this combo for better hair treatment.",
                    'product_name' => 'Combo Hair Care Pack',
                    'product_url' => route('products.index'),
                    'product_image' => 'https://images.unsplash.com/photo-1611080626919-7cf5a9dbab5b?fm=webp&q=70&w=150&fit=crop',
                    'date' => '1 week ago',
                    'is_real' => false,
                ]
            ]);

            return $dbReviews->concat($defaultReviews);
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
