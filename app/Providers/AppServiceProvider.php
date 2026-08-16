<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

class AppServiceProvider extends ServiceProvider
{
 /**
 * Register any application services.
 */
 public function register(): void
 {
 //
 }

 /**
 * Bootstrap any application services.
 */
 public function boot(): void
 {
        if (config('app.env') === 'production' && !in_array(request()->getHost(), ['127.0.0.1', 'localhost'])) {
            \Illuminate\Support\Facades\URL::forceScheme('https');
        }

        // High-Performance SQLite Tuning
        if (config('database.default') === 'sqlite') {
            try {
                \Illuminate\Support\Facades\DB::statement('PRAGMA cache_size = -64000;');
                \Illuminate\Support\Facades\DB::statement('PRAGMA temp_store = MEMORY;');
                \Illuminate\Support\Facades\DB::statement('PRAGMA mmap_size = 268435456;');
            } catch (\Throwable $e) {}
        }

 // 1. Global Web Rate Limiter (prevents scrapers and page flooding)
 RateLimiter::for('global', function (Request $request) {
 return Limit::perMinute(180)->by($request->user()?->id ?: $request->ip());
 });

 // 2. Search Rate Limiter (prevents heavy database query exhaustion attacks)
 RateLimiter::for('search', function (Request $request) {
 return Limit::perMinute(30)->by($request->ip());
 });

 // 3. Authentication Rate Limiter (prevents automated password cracking)
 RateLimiter::for('auth', function (Request $request) {
 return Limit::perMinute(10)->by($request->ip());
 });

 // 4. Forms Rate Limiter (prevents spam on newsletter / contact forms)
 RateLimiter::for('forms', function (Request $request) {
 return Limit::perMinute(5)->by($request->ip());
 });

 // 5. Checkout/Order Rate Limiter (prevents carding attacks and fake order flooding)
 RateLimiter::for('checkout', function (Request $request) {
 return Limit::perMinute(10)->by($request->ip());
 });

 \Illuminate\Support\Facades\Blade::if('permission', function ($value) {
 return auth()->check() && auth()->user()->hasPermission($value);
 });

 // Log login events
 \Illuminate\Support\Facades\Event::listen(
 \Illuminate\Auth\Events\Login::class,
 function ($event) {
 if ($event->user->isStaff()) {
 \App\Models\ActivityLog::create([
 'user_id' => $event->user->id,
 'action' => 'login',
 'description' => 'User logged in',
 'ip_address' => request()->ip(),
 'user_agent' => request()->userAgent(),
 ]);
 }
 }
 );

 // Log logout events
 \Illuminate\Support\Facades\Event::listen(
 \Illuminate\Auth\Events\Logout::class,
 function ($event) {
 if ($event->user && $event->user->isStaff()) {
 \App\Models\ActivityLog::create([
 'user_id' => $event->user->id,
 'action' => 'logout',
 'description' => 'User logged out',
 'ip_address' => request()->ip(),
 'user_agent' => request()->userAgent(),
 ]);
 }
 }
 );

        // Clear sitemap cache when product is created, updated or deleted
        $clearSitemap = function () {
            \Illuminate\Support\Facades\Cache::forget('sitemap_xml');
            \Illuminate\Support\Facades\Cache::forget('sitemap_xml_v2');
            \Illuminate\Support\Facades\Cache::forget('sitemap_xml_v3');
        };
        \App\Models\Product::saved($clearSitemap);
        \App\Models\Product::deleted($clearSitemap);
        \App\Models\Category::saved($clearSitemap);
        \App\Models\Category::deleted($clearSitemap);
        \App\Models\LandingPage::saved($clearSitemap);
        \App\Models\LandingPage::deleted($clearSitemap);
    }
}
