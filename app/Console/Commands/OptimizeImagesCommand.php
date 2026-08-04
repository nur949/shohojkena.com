<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use App\Services\ImageDeliveryService;

class OptimizeImagesCommand extends Command
{
    protected $signature = 'images:optimize {--force : Force re-processing of all images}';
    protected $description = 'Batch optimize all application images, convert to WebP, generate responsive presets, and update database paths.';

    public function handle(ImageDeliveryService $deliveryService): int
    {
        $this->info('=====================================================');
        $this->info('  ShohojKena High-Performance Image Optimization     ');
        $this->info('=====================================================');

        $baseDir = storage_path('app/public');
        if (!file_exists($baseDir)) {
            $this->error("Storage directory not found at: {$baseDir}");
            return 1;
        }

        $imageExtensions = ['jpg', 'jpeg', 'png', 'bmp', 'tiff'];
        $allFiles = File::allFiles($baseDir);

        $initialSize = 0;
        $convertList = [];

        foreach ($allFiles as $file) {
            $path = $file->getPathname();
            // Skip cache directory itself
            if (str_contains($path, '/public/cache/')) {
                continue;
            }
            $initialSize += $file->getSize();
            $ext = strtolower($file->getExtension());
            if (in_array($ext, $imageExtensions)) {
                $convertList[] = $file;
            }
        }

        $this->info("Found " . count($allFiles) . " total files (" . number_format($initialSize / 1024 / 1024, 2) . " MB).");
        $this->info("Found " . count($convertList) . " non-WebP image files eligible for conversion.");

        $convertedCount = 0;
        $failedCount = 0;

        // Step 1: Convert non-WebP files to WebP
        if (!empty($convertList)) {
            $bar = $this->output->createProgressBar(count($convertList));
            $bar->start();

            foreach ($convertList as $file) {
                $origPath = $file->getPathname();
                $dir = dirname($origPath);
                $filename = pathinfo($origPath, PATHINFO_FILENAME);
                $webpPath = $dir . '/' . $filename . '.webp';

                if (!file_exists($webpPath) || filesize($webpPath) === 0 || $this->option('force')) {
                    try {
                        $success = $deliveryService->generateResizedImage($origPath, $webpPath, null, null, 82, 'webp');
                        if ($success) {
                            $convertedCount++;
                        } else {
                            $failedCount++;
                        }
                    } catch (\Throwable $e) {
                        $failedCount++;
                        $this->error("\nError converting {$origPath}: " . $e->getMessage());
                    }
                }
                $bar->advance();
            }
            $bar->finish();
            $this->newLine(2);
        }

        // Step 2: Update Database References to WebP
        $this->info('Updating database records to WebP image paths...');
        $dbUpdated = 0;

        // Product Images
        $productImages = DB::table('product_images')->get();
        foreach ($productImages as $img) {
            if (!$img->image_path) continue;
            $newPath = $this->convertToWebpPath($img->image_path);
            if ($newPath !== $img->image_path) {
                DB::table('product_images')->where('id', $img->id)->update(['image_path' => $newPath]);
                $dbUpdated++;
            }
        }

        // Categories
        $categories = DB::table('categories')->get();
        foreach ($categories as $cat) {
            if (!$cat->image) continue;
            $newPath = $this->convertToWebpPath($cat->image);
            if ($newPath !== $cat->image) {
                DB::table('categories')->where('id', $cat->id)->update(['image' => $newPath]);
                $dbUpdated++;
            }
        }

        // Banners
        $banners = DB::table('banners')->get();
        foreach ($banners as $b) {
            if (!$b->image) continue;
            $newPath = $this->convertToWebpPath($b->image);
            if ($newPath !== $b->image) {
                DB::table('banners')->where('id', $b->id)->update(['image' => $newPath]);
                $dbUpdated++;
            }
        }

        // Settings
        $settings = DB::table('settings')->whereIn('key', ['site_logo', 'site_favicon', 'footer_logo', 'og_image'])->get();
        foreach ($settings as $s) {
            if (!$s->value) continue;
            $newPath = $this->convertToWebpPath($s->value);
            if ($newPath !== $s->value) {
                DB::table('settings')->where('id', $s->id)->update(['value' => $newPath]);
                $dbUpdated++;
            }
        }

        $this->info("Updated {$dbUpdated} database image paths.");

        // Step 3: Remove old uncompressed non-WebP files when WebP counterpart exists
        $removedCount = 0;
        foreach ($convertList as $file) {
            $origPath = $file->getPathname();
            $dir = dirname($origPath);
            $filename = pathinfo($origPath, PATHINFO_FILENAME);
            $webpPath = $dir . '/' . $filename . '.webp';

            if (file_exists($webpPath) && filesize($webpPath) > 0 && file_exists($origPath)) {
                @unlink($origPath);
                $removedCount++;
            }
        }
        $this->info("Removed {$removedCount} legacy non-WebP files.");

        // Step 4: Pre-generate responsive presets for all WebP images
        $this->info('Pre-generating thumbnail, medium, and large responsive presets...');
        $webpFiles = File::allFiles($baseDir);
        $presetCount = 0;

        $presetBar = $this->output->createProgressBar(count($webpFiles));
        $presetBar->start();

        foreach ($webpFiles as $file) {
            $path = $file->getPathname();
            if (str_contains($path, '/public/cache/')) {
                $presetBar->advance();
                continue;
            }
            if (strtolower($file->getExtension()) === 'webp') {
                $relPath = str_replace($baseDir . '/', '', $path);
                $deliveryService->generatePresets($relPath);
                $presetCount++;
            }
            $presetBar->advance();
        }
        $presetBar->finish();
        $this->newLine(2);

        // Final Size & Savings summary
        $finalFiles = File::allFiles($baseDir);
        $finalSize = array_sum(array_map(fn($f) => $f->getSize(), $finalFiles));
        $savedBytes = max(0, $initialSize - $finalSize);
        $savedPct = $initialSize > 0 ? round(($savedBytes / $initialSize) * 100, 1) : 0;

        $this->info('=====================================================');
        $this->info('  Optimization Complete Summary:                    ');
        $this->info("  - WebP conversions: {$convertedCount}");
        $this->info("  - DB references updated: {$dbUpdated}");
        $this->info("  - Pre-generated image presets: {$presetCount}");
        $this->info("  - Initial folder size: " . number_format($initialSize / 1024 / 1024, 2) . " MB");
        $this->info("  - Final folder size: " . number_format($finalSize / 1024 / 1024, 2) . " MB");
        $this->info("  - Total storage saved: " . number_format($savedBytes / 1024 / 1024, 2) . " MB ({$savedPct}%)");
        $this->info('=====================================================');

        return 0;
    }

    protected function convertToWebpPath(string $path): string
    {
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'bmp', 'tiff'])) {
            $filename = pathinfo($path, PATHINFO_FILENAME);
            $dir = dirname($path);
            return ($dir !== '.' ? $dir . '/' : '') . $filename . '.webp';
        }
        return $path;
    }
}
