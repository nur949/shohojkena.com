<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver as GdDriver;
use Intervention\Image\Drivers\Imagick\Driver as ImagickDriver;
use Intervention\Image\ImageManager;

class ImageDeliveryService
{
    protected ?ImageManager $manager = null;

    public function __construct()
    {
        if (extension_loaded('gd')) {
            $this->manager = new ImageManager(new GdDriver());
        } elseif (extension_loaded('imagick')) {
            $this->manager = new ImageManager(new ImagickDriver());
        }
    }

    /**
     * Get optimized image URL for given path and optional dimensions.
     */
    public function getUrl(?string $path, ?int $width = null, ?int $height = null, int $quality = 82, string $format = 'webp'): string
    {
        if (!$path) {
            return $this->getPlaceholderUrl($width, $height);
        }

        // Handle external or data URLs
        if (filter_var($path, FILTER_VALIDATE_URL) || str_starts_with($path, 'data:')) {
            return $path;
        }

        // Normalize relative path
        $cleanPath = ltrim($path, '/');
        if (str_starts_with($cleanPath, 'storage/')) {
            $cleanPath = substr($cleanPath, 8);
        }

        // Check if raw source exists in storage/app/public
        $sourceAbsolutePath = storage_path('app/public/' . $cleanPath);

        if (!file_exists($sourceAbsolutePath)) {
            // Return placeholder or raw asset if file missing
            return asset('storage/' . $cleanPath);
        }

        // If no width/height requested, return WebP version if available
        if (!$width && !$height) {
            return asset('storage/' . $cleanPath);
        }

        // Bucket dimensions to optimize caching
        $w = $width ? $this->bucketDimension($width) : null;
        $h = $height ? $this->bucketDimension($height) : null;

        $cachedRelPath = $this->getCachedRelativePath($cleanPath, $w, $h, $format);
        $cachedAbsolutePath = storage_path('app/public/' . $cachedRelPath);

        // If cached file already exists, return direct public asset URL
        if (file_exists($cachedAbsolutePath) && filesize($cachedAbsolutePath) > 0) {
            return asset('storage/' . $cachedRelPath);
        }

        // Generate on-demand or fall back gracefully
        try {
            $this->generateResizedImage($sourceAbsolutePath, $cachedAbsolutePath, $w, $h, $quality, $format);
            if (file_exists($cachedAbsolutePath)) {
                return asset('storage/' . $cachedRelPath);
            }
        } catch (\Throwable $e) {
            Log::error('ImageDeliveryService: Failed to generate resized image: ' . $e->getMessage(), [
                'path' => $cleanPath,
                'width' => $w,
                'height' => $h,
            ]);
        }

        return asset('storage/' . $cleanPath);
    }

    /**
     * Generate responsive srcset string for Blade templates.
     */
    public function getSrcset(?string $path, array $widths = [150, 300, 400, 600, 800]): string
    {
        if (!$path || filter_var($path, FILTER_VALIDATE_URL) || str_starts_with($path, 'data:')) {
            return '';
        }

        $srcsets = [];
        foreach ($widths as $w) {
            $url = $this->getUrl($path, $w, $w);
            $srcsets[] = "{$url} {$w}w";
        }

        return implode(', ', $srcsets);
    }

    /**
     * Pre-generate preset sizes for given relative path.
     */
    public function generatePresets(string $path): array
    {
        $cleanPath = ltrim($path, '/');
        if (str_starts_with($cleanPath, 'storage/')) {
            $cleanPath = substr($cleanPath, 8);
        }

        $presets = [
            'thumb' => [150, 150],
            'medium' => [400, 400],
            'large' => [800, 800],
        ];

        $results = [];
        foreach ($presets as $key => [$w, $h]) {
            $results[$key] = $this->getUrl($cleanPath, $w, $h);
        }

        return $results;
    }

    /**
     * Resizes and saves image using Intervention Image.
     */
    public function generateResizedImage(string $sourcePath, string $targetPath, ?int $width, ?int $height, int $quality = 82, string $format = 'webp'): bool
    {
        if (!$this->manager) {
            return false;
        }

        $targetDir = dirname($targetPath);
        if (!file_exists($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $image = $this->manager->read($sourcePath);

        if ($width && $height) {
            $image->cover($width, $height);
        } elseif ($width) {
            $image->scale(width: $width);
        } elseif ($height) {
            $image->scale(height: $height);
        }

        if ($format === 'webp') {
            $image->toWebp($quality)->save($targetPath);
        } elseif ($format === 'avif' && method_exists($image, 'toAvif')) {
            try {
                $image->toAvif($quality)->save($targetPath);
            } catch (\Throwable $e) {
                $image->toWebp($quality)->save($targetPath);
            }
        } else {
            $image->toJpeg($quality)->save($targetPath);
        }

        return file_exists($targetPath) && filesize($targetPath) > 0;
    }

    /**
     * Map arbitrary dimensions to discrete standard size buckets.
     */
    protected function bucketDimension(int $dim): int
    {
        $buckets = [100, 150, 300, 400, 600, 800, 1200, 1600];
        foreach ($buckets as $b) {
            if ($dim <= $b) {
                return $b;
            }
        }
        return 1600;
    }

    /**
     * Construct relative cache file path.
     */
    protected function getCachedRelativePath(string $sourceRelPath, ?int $w, ?int $h, string $format): string
    {
        $dir = dirname($sourceRelPath);
        $filename = pathinfo($sourceRelPath, PATHINFO_FILENAME);
        $dimString = ($w ?: 'auto') . 'x' . ($h ?: 'auto');

        $subDir = ($dir !== '.' && $dir !== '') ? $dir . '/' : '';
        return "cache/{$dimString}/{$subDir}{$filename}.{$format}";
    }

    /**
     * Fallback SVG/placeholder URL generator.
     */
    public function getPlaceholderUrl(?int $width = 400, ?int $height = 400): string
    {
        $w = $width ?: 400;
        $h = $height ?: 400;
        return "https://placehold.co/{$w}x{$h}/f5f5f4/a8a29e?text=No+Image";
    }
}
