<?php

namespace App\Services;

use App\Models\Category;
use App\Models\LandingPage;
use App\Models\Product;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SearchIndexingService
{
    protected string $indexNowKey = 'c64883f360984950ab9c9d4b4ee98692';
    protected string $host = 'shohojkena.com';

    /**
     * Get all active public canonical URLs
     */
    public function getAllCanonicalUrls(): array
    {
        $urls = [];

        // Homepage
        $urls[] = route('home');

        // Static & Core Pages
        $staticRoutes = ['products.index', 'page.sitemap', 'page.about', 'page.contact', 'page.privacy', 'page.terms'];
        foreach ($staticRoutes as $r) {
            if (\Illuminate\Support\Facades\Route::has($r)) {
                $urls[] = route($r);
            }
        }

        // Categories
        $categories = Category::where('status', true)->get();
        foreach ($categories as $cat) {
            $urls[] = route('category.show', $cat->slug);
        }

        // Products
        $products = Product::active()->get();
        foreach ($products as $prod) {
            $urls[] = route('product.show', $prod->slug);
        }

        // Landing pages
        $landingPages = LandingPage::where('status', true)->get();
        foreach ($landingPages as $lp) {
            if (\Illuminate\Support\Facades\Route::has('landing.show')) {
                $urls[] = route('landing.show', $lp->slug);
            }
        }

        return array_values(array_unique($urls));
    }

    /**
     * Submit URLs to IndexNow (Bing, Yandex, Seznam, etc.)
     */
    public function submitToIndexNow(array $urls = []): array
    {
        if (empty($urls)) {
            $urls = $this->getAllCanonicalUrls();
        }

        $payload = [
            'host' => $this->host,
            'key' => $this->indexNowKey,
            'keyLocation' => "https://{$this->host}/{$this->indexNowKey}.txt",
            'urlList' => array_values($urls),
        ];

        $results = [];

        // Ping IndexNow standard endpoint
        try {
            $response = Http::timeout(10)->withHeaders([
                'Content-Type' => 'application/json; charset=utf-8',
            ])->post('https://api.indexnow.org/indexnow', $payload);

            $results['indexnow_api'] = [
                'status' => $response->status(),
                'success' => $response->successful() || $response->status() === 200 || $response->status() === 202,
            ];
        } catch (\Throwable $e) {
            $results['indexnow_api'] = ['error' => $e->getMessage()];
            Log::warning('IndexNow API Ping failed: ' . $e->getMessage());
        }

        // Ping Bing IndexNow endpoint directly
        try {
            $bingResponse = Http::timeout(10)->withHeaders([
                'Content-Type' => 'application/json; charset=utf-8',
            ])->post('https://www.bing.com/indexnow', $payload);

            $results['bing_indexnow'] = [
                'status' => $bingResponse->status(),
                'success' => $bingResponse->successful() || $bingResponse->status() === 200 || $bingResponse->status() === 202,
            ];
        } catch (\Throwable $e) {
            $results['bing_indexnow'] = ['error' => $e->getMessage()];
        }

        return $results;
    }

    /**
     * Ping sitemap to search engines
     */
    public function pingSitemaps(): array
    {
        $sitemapUrl = urlencode("https://{$this->host}/sitemap.xml");
        $results = [];

        $endpoints = [
            'google' => "https://www.google.com/ping?sitemap={$sitemapUrl}",
            'bing' => "https://www.bing.com/ping?sitemap={$sitemapUrl}",
        ];

        foreach ($endpoints as $engine => $url) {
            try {
                $res = Http::timeout(6)->get($url);
                $results[$engine] = [
                    'status' => $res->status(),
                    'success' => $res->successful(),
                ];
            } catch (\Throwable $e) {
                $results[$engine] = ['error' => $e->getMessage()];
            }
        }

        return $results;
    }

    /**
     * Submit a single URL on creation / update
     */
    public function submitSingleUrl(string $url): void
    {
        try {
            Http::timeout(5)->get("https://api.indexnow.org/indexnow", [
                'url' => $url,
                'key' => $this->indexNowKey,
            ]);
        } catch (\Throwable $e) {
            Log::warning("Single URL IndexNow submission failed for {$url}: " . $e->getMessage());
        }
    }
}
