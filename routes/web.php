<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\RolePermissionController;
use App\Http\Controllers\Admin\NewsletterSubscriberController;
use Illuminate\Support\Facades\Route;

// ============ CUSTOMER ROUTES ============
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/api/home-reviews', [HomeController::class, 'fetchReviewsApi'])->name('home.reviews.api');

Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/ajax-filter', [ProductController::class, 'ajaxFilter'])->name('products.ajaxFilter');
Route::get('/product/{slug}', [ProductController::class, 'show'])->name('product.show');

Route::get('/category/{slug}', [CategoryController::class, 'show'])->name('category.show');
Route::get('/categories/ajax', [CategoryController::class, 'listAjax'])->name('categories.ajax');

Route::get('/search', [SearchController::class, 'index'])->name('search')->middleware('throttle:search');
Route::get('/search/ajax', [SearchController::class, 'ajax'])->name('search.ajax')->middleware('throttle:search');

Route::get('/about', [PageController::class, 'about'])->name('page.about');
Route::get('/contact', [PageController::class, 'contact'])->name('page.contact');
Route::post('/contact', [PageController::class, 'contactStore'])->name('page.contact.store')->middleware('throttle:forms');
Route::get('/privacy', [PageController::class, 'privacy'])->name('page.privacy');
Route::get('/terms', [PageController::class, 'terms'])->name('page.terms');
Route::get('/return-refund-policy', [PageController::class, 'returnRefundPolicy'])->name('page.return-refund-policy');
Route::get('/refund-policy', [PageController::class, 'returnRefundPolicy'])->name('page.refund-policy');
Route::get('/return-policy', [PageController::class, 'returnRefundPolicy'])->name('page.return-policy');
Route::get('/returns', [PageController::class, 'returnRefundPolicy'])->name('page.returns');
Route::get('/sitemap', [PageController::class, 'htmlSitemap'])->name('page.sitemap');
Route::get('/html-sitemap', [PageController::class, 'htmlSitemap'])->name('page.htmlSitemap');

Route::post('/newsletter/subscribe', [NewsletterController::class, 'subscribe'])->name('newsletter.subscribe')->middleware('throttle:forms');

// Cart routes (public)
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/add-combo', [CartController::class, 'addCombo'])->name('cart.addCombo');
Route::match(['post', 'put'], '/cart/{id}', [CartController::class, 'update'])->name('cart.update');
Route::get('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::get('/cart/drawer', [CartController::class, 'drawer'])->name('cart.drawer');
Route::post('/cart/coupon', [CartController::class, 'applyCoupon'])->name('cart.applyCoupon');
Route::post('/cart/coupon/remove', [CartController::class, 'removeCoupon'])->name('cart.removeCoupon');

// Checkout routes (public)
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store')->middleware('throttle:checkout');
Route::post('/checkout/abandoned-lead', [CheckoutController::class, 'saveAbandonedLead'])->name('checkout.abandonedLead')->middleware('throttle:checkout');
Route::get('/checkout/success/{orderNo}', [CheckoutController::class, 'success'])->name('checkout.success');
Route::get('/buy-now/{id}', [CheckoutController::class, 'buyNow'])->name('checkout.buyNow')->middleware('throttle:checkout');
Route::match(['get', 'post'], '/buy-combo', [CheckoutController::class, 'buyComboNow'])->name('checkout.buyComboNow');
Route::post('/checkout/send-otp', [CheckoutController::class, 'sendOtp'])->name('checkout.sendOtp')->middleware('throttle:checkout');
Route::post('/checkout/verify-otp', [CheckoutController::class, 'verifyOtp'])->name('checkout.verifyOtp')->middleware('throttle:checkout');

// Landing page public routes
Route::get('/lp/{slug}', [App\Http\Controllers\LandingPageController::class, 'show'])->name('landing.show');
Route::get('/lp/{slug}/live-orders', [App\Http\Controllers\LandingPageController::class, 'liveOrders'])->name('landing.live_orders');
Route::post('/lp/{slug}/order', [App\Http\Controllers\LandingPageController::class, 'placeOrder'])->name('landing.order')->middleware('throttle:checkout');


Route::middleware('auth')->group(function () {
 Route::get('/dashboard', function () {
 if (auth()->user()->is_admin) {
 return redirect()->route('admin.dashboard');
 }
 return redirect()->route('account.dashboard');
 })->name('dashboard');

 // Wishlist
 Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
 Route::post('/wishlist/toggle', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
 Route::get('/wishlist/remove/{id}', [WishlistController::class, 'remove'])->name('wishlist.remove');
 Route::get('/wishlist/add/{productId}', [WishlistController::class, 'add'])->name('wishlist.add');

 // Reviews
 Route::post('/reviews', [ReviewController::class, 'store'])->name('review.store')->middleware('throttle:forms');

 // Account
 Route::prefix('account')->name('account.')->group(function () {
 Route::get('/', [AccountController::class, 'dashboard'])->name('dashboard');
 Route::get('/orders', [AccountController::class, 'orders'])->name('orders');
 Route::get('/orders/{orderNo}', [AccountController::class, 'orderShow'])->name('orderShow');
 Route::get('/profile', [AccountController::class, 'profile'])->name('profile');
 Route::put('/profile', [AccountController::class, 'profileUpdate'])->name('profile.update');
 Route::get('/password', [AccountController::class, 'changePassword'])->name('password');
 Route::put('/password', [AccountController::class, 'updatePassword'])->name('password.update');
 Route::get('/settings', [AccountController::class, 'settings'])->name('settings');
 Route::put('/settings', [AccountController::class, 'updateSettings'])->name('settings.update');
 Route::get('/export-data', [AccountController::class, 'exportData'])->name('exportData');
 });
});

// ============ ADMIN ROUTES ============
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
 Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
 Route::get('/mobile-showcase', function () {
 return view('admin.mobile_showcase');
 })->name('mobile-showcase');

 Route::middleware('permission:manage_products')->group(function () {
 Route::post('products/{product}/toggle-status', [AdminProductController::class, 'toggleStatus'])->name('products.toggleStatus');
 Route::post('products/{product}/update-stock', [AdminProductController::class, 'updateStock'])->name('products.updateStock');
 Route::post('products/{product}/toggle-highlight', [AdminProductController::class, 'toggleHighlight'])->name('products.toggleHighlight');
 Route::resource('products', AdminProductController::class);
 Route::delete('products/image/{image}', [AdminProductController::class, 'deleteImage'])->name('products.deleteImage');
 });

 Route::middleware('permission:manage_categories')->group(function () {
 Route::resource('categories', AdminCategoryController::class);
 Route::post('categories/{category}/subcategory', [AdminCategoryController::class, 'storeSub'])->name('categories.storeSub');
 });

 Route::resource('brands', BrandController::class)->middleware('permission:manage_brands');
 Route::resource('coupons', CouponController::class)->middleware('permission:manage_coupons');
  Route::resource('banners', BannerController::class)->middleware('permission:manage_banners');
  Route::post('reviews/{review}/toggle-status', [App\Http\Controllers\Admin\AdminReviewController::class, 'toggleStatus'])->name('reviews.toggleStatus');
  Route::resource('reviews', App\Http\Controllers\Admin\AdminReviewController::class);
  Route::get('subscribers/compose', [NewsletterSubscriberController::class, 'compose'])->name('subscribers.compose')->middleware('permission:manage_banners');
  Route::post('subscribers/compose', [NewsletterSubscriberController::class, 'composePost'])->name('subscribers.composePost')->middleware('permission:manage_banners');
  Route::post('subscribers/send', [NewsletterSubscriberController::class, 'sendCampaign'])->name('subscribers.sendCampaign')->middleware('permission:manage_banners');
  Route::resource('subscribers', NewsletterSubscriberController::class)->only(['index', 'store', 'destroy'])->middleware('permission:manage_banners');
  Route::resource('contact-messages', App\Http\Controllers\Admin\ContactMessageController::class)->only(['index', 'show', 'destroy'])->middleware('permission:manage_settings');
  Route::post('contact-messages/{contactMessage}/read', [App\Http\Controllers\Admin\ContactMessageController::class, 'markAsRead'])->name('contact-messages.markAsRead')->middleware('permission:manage_settings');

 Route::middleware('permission:manage_orders')->group(function () {
 Route::post('orders/bulk-action', [OrderController::class, 'bulkAction'])->name('orders.bulkAction');
 Route::post('orders/{order}/toggle-fake', [OrderController::class, 'toggleFake'])->name('orders.toggleFake');
 Route::get('orders/fake-generator', [OrderController::class, 'fakeGeneratorForm'])->name('orders.fakeGeneratorForm');
 Route::post('orders/generate-fake', [OrderController::class, 'generateFake'])->name('orders.generateFake');
 Route::post('orders/clear-fake', [OrderController::class, 'clearFake'])->name('orders.clearFake');
 Route::resource('orders', OrderController::class)->only(['index', 'show', 'update', 'create', 'store', 'destroy']);
 });

 Route::resource('customers', CustomerController::class)->middleware('permission:manage_users');

 Route::middleware('permission:manage_users')->group(function () {
 Route::post('users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggleStatus');
 Route::resource('users', UserController::class);
 
 Route::get('roles-permissions', [RolePermissionController::class, 'index'])->name('roles.permissions');
 Route::post('roles-permissions/toggle', [RolePermissionController::class, 'toggle'])->name('roles.permissions.toggle');
 });

 Route::middleware('permission:manage_settings')->group(function () {
 Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
 Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');
 
 Route::get('/activities', [App\Http\Controllers\Admin\ActivityLogController::class, 'index'])->name('activities.index');
 Route::post('/activities/clear', [App\Http\Controllers\Admin\ActivityLogController::class, 'clear'])->name('activities.clear');

 // Server Optimization
 Route::get('/optimization', [App\Http\Controllers\Admin\ServerOptimizationController::class, 'index'])->name('optimization.index');
 Route::get('/optimization/api-stats', [App\Http\Controllers\Admin\ServerOptimizationController::class, 'apiStats'])->name('optimization.apiStats');
 Route::post('/optimization/clear-cache', [App\Http\Controllers\Admin\ServerOptimizationController::class, 'clearCache'])->name('optimization.clearCache');
 Route::post('/optimization/clear-logs', [App\Http\Controllers\Admin\ServerOptimizationController::class, 'clearLogs'])->name('optimization.clearLogs');
 Route::post('/optimization/free-ram', [App\Http\Controllers\Admin\ServerOptimizationController::class, 'freeRam'])->name('optimization.freeRam');
 Route::post('/optimization/clear-sessions', [App\Http\Controllers\Admin\ServerOptimizationController::class, 'clearSessions'])->name('optimization.clearSessions');
 Route::post('/optimization/optimize-all', [App\Http\Controllers\Admin\ServerOptimizationController::class, 'optimizeAll'])->name('optimization.optimizeAll');
 Route::post('/optimization/submit-indexing', [App\Http\Controllers\Admin\ServerOptimizationController::class, 'submitIndexNow'])->name('optimization.submitIndexNow');
 });

 Route::get('/reports', [ReportController::class, 'index'])->name('reports.index')->middleware('permission:manage_reports');

 Route::middleware('permission:manage_landing_pages')->group(function () {
 Route::resource('landing-pages', App\Http\Controllers\Admin\LandingPageController::class)->names('landing_pages');
 });
});

Route::get('/orders/{orderNo}/invoice', [App\Http\Controllers\OrderInvoiceController::class, 'show'])->name('orders.invoice');

Route::get('/sitemap.xml', function () {
    $xml = \Illuminate\Support\Facades\Cache::remember('sitemap_xml_v4', 3600, function () {
        $products = \App\Models\Product::active()->with(['primaryImage', 'images', 'brand'])->get();
        $categories = \App\Models\Category::where('status', true)->get();
        $landingPages = \App\Models\LandingPage::where('status', true)->get();
        $nowAtom = date('Y-m-d\TH:i:sP');
        
        $xml = '<?xml version="1.0" encoding="UTF-8"?>';
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">';
        
        // Add home page
        $xml .= '<url>';
        $xml .= '<loc>' . route('home') . '</loc>';
        $xml .= '<lastmod>' . $nowAtom . '</lastmod>';
        $xml .= '<changefreq>daily</changefreq>';
        $xml .= '<priority>1.0</priority>';
        $xml .= '</url>';
        
        // Add static & directory pages
        $pages = [
            'products.index' => ['freq' => 'daily', 'priority' => '0.9'],
            'page.sitemap' => ['freq' => 'daily', 'priority' => '0.85'],
            'page.about' => ['freq' => 'weekly', 'priority' => '0.7'],
            'page.contact' => ['freq' => 'weekly', 'priority' => '0.7'],
            'page.return-refund-policy' => ['freq' => 'monthly', 'priority' => '0.6'],
            'page.privacy' => ['freq' => 'monthly', 'priority' => '0.5'],
            'page.terms' => ['freq' => 'monthly', 'priority' => '0.5'],
        ];
        foreach ($pages as $p => $meta) {
            if (\Illuminate\Support\Facades\Route::has($p)) {
                $xml .= '<url>';
                $xml .= '<loc>' . route($p) . '</loc>';
                $xml .= '<lastmod>' . $nowAtom . '</lastmod>';
                $xml .= '<changefreq>' . $meta['freq'] . '</changefreq>';
                $xml .= '<priority>' . $meta['priority'] . '</priority>';
                $xml .= '</url>';
            }
        }
        
        // Add categories
        foreach ($categories as $cat) {
            $catLastMod = $cat->updated_at ? $cat->updated_at->toAtomString() : $nowAtom;
            $xml .= '<url>';
            $xml .= '<loc>' . route('category.show', $cat->slug) . '</loc>';
            $xml .= '<lastmod>' . $catLastMod . '</lastmod>';
            $xml .= '<changefreq>weekly</changefreq>';
            $xml .= '<priority>0.85</priority>';
            $catImg = $cat->image_url;
            if ($catImg) {
                $catImgUrl = str_starts_with($catImg, 'http') ? $catImg : url($catImg);
                $xml .= '<image:image>';
                $xml .= '<image:loc>' . htmlspecialchars($catImgUrl, ENT_XML1 | ENT_QUOTES, 'UTF-8') . '</image:loc>';
                $xml .= '<image:title>' . htmlspecialchars($cat->name, ENT_XML1 | ENT_QUOTES, 'UTF-8') . '</image:title>';
                $xml .= '</image:image>';
            }
            $xml .= '</url>';
        }
        
        // Add products
        foreach ($products as $prod) {
            $prodLastMod = $prod->updated_at ? $prod->updated_at->toAtomString() : $nowAtom;
            $xml .= '<url>';
            $xml .= '<loc>' . route('product.show', $prod->slug) . '</loc>';
            $xml .= '<lastmod>' . $prodLastMod . '</lastmod>';
            $xml .= '<changefreq>daily</changefreq>';
            $xml .= '<priority>0.9</priority>';
            
            // Add primary image if available
            $prodImg = $prod->primary_image_url;
            if ($prodImg) {
                $prodImgUrl = str_starts_with($prodImg, 'http') ? $prodImg : url($prodImg);
                $prodCaption = $prod->name . ($prod->brand ? ' by ' . $prod->brand->name : '') . ' - 100% Original beauty product in Bangladesh.';
                $xml .= '<image:image>';
                $xml .= '<image:loc>' . htmlspecialchars($prodImgUrl, ENT_XML1 | ENT_QUOTES, 'UTF-8') . '</image:loc>';
                $xml .= '<image:title>' . htmlspecialchars($prod->name, ENT_XML1 | ENT_QUOTES, 'UTF-8') . '</image:title>';
                $xml .= '<image:caption>' . htmlspecialchars($prodCaption, ENT_XML1 | ENT_QUOTES, 'UTF-8') . '</image:caption>';
                $xml .= '</image:image>';
            }
            $xml .= '</url>';
        }

        // Add landing pages
        foreach ($landingPages as $lp) {
            if (\Illuminate\Support\Facades\Route::has('landing.show')) {
                $lpLastMod = $lp->updated_at ? $lp->updated_at->toAtomString() : $nowAtom;
                $xml .= '<url>';
                $xml .= '<loc>' . route('landing.show', $lp->slug) . '</loc>';
                $xml .= '<lastmod>' . $lpLastMod . '</lastmod>';
                $xml .= '<changefreq>daily</changefreq>';
                $xml .= '<priority>0.85</priority>';
                
                $lpImg = $lp->banner ? asset('storage/' . $lp->banner) : ($lp->product ? $lp->product->primary_image_url : null);
                if ($lpImg) {
                    $xml .= '<image:image>';
                    $xml .= '<image:loc>' . htmlspecialchars($lpImg, ENT_XML1 | ENT_QUOTES, 'UTF-8') . '</image:loc>';
                    $xml .= '<image:title>' . htmlspecialchars($lp->title, ENT_XML1 | ENT_QUOTES, 'UTF-8') . '</image:title>';
                    $xml .= '<image:caption>' . htmlspecialchars($lp->title . ' - Special Deal in Bangladesh', ENT_XML1 | ENT_QUOTES, 'UTF-8') . '</image:caption>';
                    $xml .= '</image:image>';
                }
                $xml .= '</url>';
            }
        }
        
        $xml .= '</urlset>';
        return $xml;
    });
    
    return response($xml)->header('Content-Type', 'application/xml; charset=utf-8');
})->name('sitemap');

require __DIR__.'/auth.php';

