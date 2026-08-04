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
        $customerReviews = Cache::remember('home_customer_reviews_v6', 1800, function() {
            $dbReviews = \App\Models\Review::with(['user', 'product.images'])
                ->where('status', true)
                ->latest()
                ->take(20)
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
                        'https://images.unsplash.com/photo-1617627143750-d86bc21e42bb?auto=format&fit=crop&w=160&q=80',
                        'https://images.unsplash.com/photo-1589156280159-27698a70f29e?auto=format&fit=crop&w=160&q=80',
                        'https://images.unsplash.com/photo-1609505848912-b7c3b8b4beda?auto=format&fit=crop&w=160&q=80',
                        'https://images.unsplash.com/photo-1614283233556-f35b0c801ef1?auto=format&fit=crop&w=160&q=80',
                        'https://images.unsplash.com/photo-1621784563330-caac0b169561?auto=format&fit=crop&w=160&q=80',
                    ];
                    $defaultProdImgs = [
                        asset('assets/images/product-banner/or1.jpg'),
                        asset('assets/images/product-banner/or2.jpg'),
                        asset('assets/images/product-banner/or3.jpg'),
                    ];

                    $avatarUrl = ($rev->user && $rev->user->avatar) ? $rev->user->avatar_url : ($defaultAvatars[$idx % count($defaultAvatars)]);
                    $productImgUrl = $rev->product?->primary_image_url ?? ($defaultProdImgs[$idx % count($defaultProdImgs)]);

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

            if ($dbReviews->count() >= 20) {
                return $dbReviews;
            }

            // Get active products from current ShohojKena DB
            $realProducts = \App\Models\Product::active()->take(20)->get();
            $siteName = getSetting('site_name', 'ShohojKena');

            $avatarsList = [
                asset('assets/images/testimonial/customer-1.webp'),
                asset('assets/images/testimonial/customer-2.png'),
                asset('assets/images/testimonial/customer-3.png'),
                'https://images.unsplash.com/photo-1617627143750-d86bc21e42bb?auto=format&fit=crop&w=160&q=80',
                'https://images.unsplash.com/photo-1589156280159-27698a70f29e?auto=format&fit=crop&w=160&q=80',
                'https://images.unsplash.com/photo-1609505848912-b7c3b8b4beda?auto=format&fit=crop&w=160&q=80',
                'https://images.unsplash.com/photo-1614283233556-f35b0c801ef1?auto=format&fit=crop&w=160&q=80',
                'https://images.unsplash.com/photo-1621784563330-caac0b169561?auto=format&fit=crop&w=160&q=80',
                'https://images.unsplash.com/photo-1610088441520-4352457e7095?auto=format&fit=crop&w=160&q=80',
                'https://images.unsplash.com/photo-1605406575497-015ab0d21b9b?auto=format&fit=crop&w=160&q=80',
                'https://images.unsplash.com/photo-1627880249096-b9770b34a6ab?auto=format&fit=crop&w=160&q=80',
                'https://images.unsplash.com/photo-1618151313441-bc79b11e5090?auto=format&fit=crop&w=160&q=80',
                'https://images.unsplash.com/photo-1607746882042-944635dfe10e?auto=format&fit=crop&w=160&q=80',
                'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=160&q=80',
                'https://images.unsplash.com/photo-1616683693504-3ea7e9ad6fec?auto=format&fit=crop&w=160&q=80',
                'https://images.unsplash.com/photo-1622253692010-333f2da6031d?auto=format&fit=crop&w=160&q=80',
                'https://images.unsplash.com/photo-1622556498246-755f44ca76f3?auto=format&fit=crop&w=160&q=80',
                'https://images.unsplash.com/photo-1531746020798-e6953c6e8e04?auto=format&fit=crop&w=160&q=80',
                'https://images.unsplash.com/photo-1567532939604-b6b5b0db2604?auto=format&fit=crop&w=160&q=80',
                'https://images.unsplash.com/photo-1580489944761-15a19d654956?auto=format&fit=crop&w=160&q=80',
            ];

            $rawReviews = [
                ['first' => 'Sanjida', 'last' => 'Toma', 'rating' => 5, 'text' => "I’m extremely satisfied with {$siteName}. They always provide 100% authentic products, and their delivery is impressively fast."],
                ['first' => 'Shilpi', 'last' => 'Akhter', 'rating' => 5, 'text' => "I've always received exceptional service from {$siteName} with the best prices, making it my top choice for all my beauty needs."],
                ['first' => 'Tawsia', 'last' => 'Ramy', 'rating' => 5, 'text' => "{$siteName} is my go-to for exclusive brands and 100% original products that never disappoint."],
                ['first' => 'Nusrat', 'last' => 'Jahan', 'rating' => 5, 'text' => 'Using the Cathy Doll cleansing foam for 2 weeks now and my skin feels so fresh and oil-free all day!'],
                ['first' => 'Farhana', 'last' => 'Ahmed', 'rating' => 5, 'text' => 'Amazing collagen toner! Keeps my skin super hydrated and glowing throughout the day.'],
                ['first' => 'Sharmin', 'last' => 'Sultana', 'rating' => 5, 'text' => '100% original product delivered within 2 days in Dhaka. Super happy with the quality!'],
                ['first' => 'Sabrina', 'last' => 'Haque', 'rating' => 5, 'text' => 'The 24K Gold Soothing Gel is incredible for calming irritated skin after a hot summer day.'],
                ['first' => 'Anika', 'last' => 'Rahman', 'rating' => 5, 'text' => 'Awesome experience shopping here! Authentic products and very friendly customer service.'],
                ['first' => 'Meherun', 'last' => 'Nesa', 'rating' => 5, 'text' => 'My hair fall reduced drastically after using the Zafran hair growth oil. Highly recommended!'],
                ['first' => 'Tanzina', 'last' => 'Chowdhury', 'rating' => 5, 'text' => 'Best sun cream ever! Leaves zero white cast and protects skin perfectly under harsh sunlight.'],
                ['first' => 'Rifa', 'last' => 'Sadia', 'rating' => 5, 'text' => 'The peeling gel removes dead skin so gently! My face feels instant softness after every wash.'],
                ['first' => 'Mitu', 'last' => 'Parveen', 'rating' => 5, 'text' => 'Ordered body cream and soap. Packing was super secure and products are 100% genuine.'],
                ['first' => 'Jannatul', 'last' => 'Ferdous', 'rating' => 5, 'text' => 'Very fast delivery outside Dhaka. Product quality is top notch as expected!'],
                ['first' => 'Samia', 'last' => 'Islam', 'rating' => 5, 'text' => 'The spot out night cream worked wonders for my acne marks. My skin tone looks much clearer now.'],
                ['first' => 'Taskina', 'last' => 'Binte', 'rating' => 5, 'text' => 'Affordable price and fast delivery. I will definitely order my skincare products from here again!'],
                ['first' => 'Rumana', 'last' => 'Yeasmin', 'rating' => 5, 'text' => 'The Kojic acid soap brightened my skin naturally without any harsh feeling.'],
                ['first' => 'Laila', 'last' => 'Arjumand', 'rating' => 5, 'text' => 'Dr. Alvin products are 100% authentic here. Glad I found this trusted store!'],
                ['first' => 'Sadia', 'last' => 'Afrin', 'rating' => 5, 'text' => 'Super soft skin after using the body lotion! Smells divine and moisturizes for long hours.'],
                ['first' => 'Nayeema', 'last' => 'Kabir', 'rating' => 5, 'text' => "Love the gentle facial foam! Cleanses deep without stripping skin's natural moisture."],
                ['first' => 'Fariha', 'last' => 'Tabassum', 'rating' => 5, 'text' => 'Great customer support and fast doorstep delivery. Best beauty shopping store in BD!'],
            ];

            $defaultReviews = collect();
            foreach ($rawReviews as $idx => $r) {
                $p = $realProducts[$idx % max(1, $realProducts->count())] ?? null;
                $defaultReviews->push([
                    'id' => 'auth_' . ($idx + 1),
                    'full_name' => $r['first'] . ' ' . $r['last'],
                    'first_name' => $r['first'],
                    'last_name' => $r['last'],
                    'avatar' => $avatarsList[$idx % count($avatarsList)],
                    'rating' => $r['rating'],
                    'text' => $r['text'],
                    'product_name' => $p?->name ?? 'Beauty Care Product',
                    'product_url' => $p ? route('product.show', $p->slug) : route('products.index'),
                    'product_image' => $p?->primary_image_url ?? asset('assets/images/product-banner/or1.jpg'),
                    'date' => ($idx + 1) . ' days ago',
                    'is_real' => false,
                ]);
            }

            $needed = 20 - $dbReviews->count();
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
