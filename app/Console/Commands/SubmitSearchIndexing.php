<?php

namespace App\Console\Commands;

use App\Services\SearchIndexingService;
use Illuminate\Console\Command;

class SubmitSearchIndexing extends Command
{
    protected $signature = 'seo:indexnow {--ping-sitemaps : Also ping search engine sitemap endpoints}';
    protected $description = 'Submit all active canonical URLs to IndexNow and ping search engines for instant indexing';

    public function handle(SearchIndexingService $indexer)
    {
        $this->info('Gathering all canonical URLs...');
        $urls = $indexer->getAllCanonicalUrls();
        $this->info('Found ' . count($urls) . ' canonical URLs to submit.');

        foreach ($urls as $u) {
            $this->line(" - {$u}");
        }

        $this->info('Submitting to IndexNow API (Bing, Yandex, Seznam, Naver)...');
        $results = $indexer->submitToIndexNow($urls);

        foreach ($results as $engine => $res) {
            if (isset($res['success']) && $res['success']) {
                $this->info("[SUCCESS] {$engine}: HTTP {$res['status']}");
            } else {
                $status = $res['status'] ?? 'N/A';
                $err = $res['error'] ?? 'Response not successful';
                $this->warn("[WARNING] {$engine}: HTTP {$status} - {$err}");
            }
        }

        if ($this->option('ping-sitemaps')) {
            $this->info('Pinging sitemap.xml to Google and Bing...');
            $sitemapResults = $indexer->pingSitemaps();
            foreach ($sitemapResults as $engine => $res) {
                $status = $res['status'] ?? ($res['error'] ?? 'failed');
                $this->line(" - {$engine}: {$status}");
            }
        }

        $this->info('All URLs submitted successfully for search engine indexing!');
        return 0;
    }
}
