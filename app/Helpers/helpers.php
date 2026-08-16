<?php

use App\Models\Brand;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Setting;
use App\Models\Wishlist;

use App\Models\Product;

if (!function_exists('formatPrice')) {
 function formatPrice($price): string
 {
 $symbol = getSetting('currency_symbol', 'Tk');
 if ($symbol === 'Tk ') {
 $symbol = 'Tk';
 }
 return $symbol . ' ' . number_format((float) $price, 0);
 }
}

if (!function_exists('mergeSessionCartIntoDatabase')) {
    function mergeSessionCartIntoDatabase(): void
    {
        $sessionCart = session('cart', []);
        if (!empty($sessionCart)) {
            foreach ($sessionCart as $productId => $quantity) {
                $product = Product::find($productId);
                if ($product && $product->stock_quantity > 0) {
                    $cart = Cart::where('user_id', auth()->id())
                        ->where('product_id', $productId)
                        ->first();

                    if ($cart) {
                        $newQty = min($cart->quantity + $quantity, $product->stock_quantity);
                        $cart->update(['quantity' => $newQty]);
                    } else {
                        $newQty = min($quantity, $product->stock_quantity);
                        Cart::create([
                            'user_id' => auth()->id(),
                            'product_id' => $productId,
                            'quantity' => $newQty,
                        ]);
                    }
                }
            }
            session()->forget('cart');
        }
    }
}

if (!function_exists('cartCount')) {
 function cartCount(): int
 {
 if (auth()->check()) {
 return Cart::where('user_id', auth()->id())->sum('quantity');
 }
 $cart = session('cart', []);
 return array_sum($cart);
 }
}

if (!function_exists('wishlistCount')) {
    function wishlistCount(): int
    {
        if (auth()->check()) {
            return count(getUserWishlistProductIds());
        }
        return 0;
    }
}

if (!function_exists('getUserWishlistProductIds')) {
    function getUserWishlistProductIds(): array
    {
        static $wishlistIds = null;
        if ($wishlistIds !== null) {
            return $wishlistIds;
        }
        if (!auth()->check()) {
            return $wishlistIds = [];
        }
        return $wishlistIds = Wishlist::where('user_id', auth()->id())->pluck('product_id')->toArray();
    }
}

if (!function_exists('isProductInWishlist')) {
    function isProductInWishlist($productId): bool
    {
        return in_array($productId, getUserWishlistProductIds());
    }
}

if (!function_exists('getSetting')) {
    function getSetting(string $key, $default = null)
    {
        return Setting::get($key, $default);
    }
}

if (!function_exists('getCategories')) {
 function getCategories()
 {
 return \Illuminate\Support\Facades\Cache::remember('global_active_categories_v2', 3600, function() {
 return Category::where('status', true)->with('activeSubCategories')->get();
 });
 }
}

if (!function_exists('getBrands')) {
 function getBrands()
 {
 return \Illuminate\Support\Facades\Cache::remember('global_active_brands_v2', 3600, function() {
 return Brand::where('status', true)->get();
 });
 }
}

if (!function_exists('imageUrl')) {
    function imageUrl(?string $path, ?int $width = null, ?int $height = null, int $quality = 82): string
    {
        return app(\App\Services\ImageDeliveryService::class)->getUrl($path, $width, $height, $quality);
    }
}

if (!function_exists('imageSrcset')) {
    function imageSrcset(?string $path, array $widths = [150, 300, 400, 600, 800]): string
    {
        return app(\App\Services\ImageDeliveryService::class)->getSrcset($path, $widths);
    }
}

if (!function_exists('optimizeAndUploadImage')) {
    function optimizeAndUploadImage($imageFile, $directory = 'products'): string
    {
        if (!$imageFile || !($imageFile instanceof \Illuminate\Http\UploadedFile)) {
            return '';
        }
        try {
            if (!app()->environment('testing') && extension_loaded('gd') && class_exists('Intervention\Image\ImageManager')) {
                $manager = new \Intervention\Image\ImageManager(new \Intervention\Image\Drivers\Gd\Driver());
                $image = $manager->read($imageFile);
                
                $filename = \Illuminate\Support\Str::random(40) . '.webp';
                $relativeDir = 'public/' . $directory;
                $absoluteDir = storage_path('app/' . $relativeDir);
                
                if (!file_exists($absoluteDir)) {
                    mkdir($absoluteDir, 0755, true);
                }
                
                $savedPath = $absoluteDir . '/' . $filename;
                $image->toWebp(82)->save($savedPath);
                
                $relPath = $directory . '/' . $filename;
                
                // Pre-generate standard presets (thumb, medium, large)
                app(\App\Services\ImageDeliveryService::class)->generatePresets($relPath);

                return $relPath;
            }
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Image optimization failed: ' . $e->getMessage(), [
                'exception' => $e
            ]);
            // Fallback to standard upload on failure
        }
        
        return $imageFile->store($directory, 'public');
    }
}

