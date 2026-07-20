<?php

namespace App\Services;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;

class PerformanceService
{
    /**
     * Clear all application caches.
     */
    public function clearAllCaches()
    {
        Artisan::call('cache:clear');
        Artisan::call('config:clear');
        Artisan::call('route:clear');
        Artisan::call('view:clear');
    }

    /**
     * Optimize application caches.
     */
    public function optimizeCaches()
    {
        Artisan::call('config:cache');
        Artisan::call('route:cache');
        Artisan::call('view:cache');
        Artisan::call('event:cache');
    }

    /**
     * Get a versioned asset URL to break cache.
     */
    public function versionedAsset(string $path): string
    {
        $fullPath = public_path($path);
        
        if (file_exists($fullPath)) {
            $timestamp = filemtime($fullPath);
            return asset($path) . '?v=' . $timestamp;
        }

        return asset($path);
    }

    /**
     * Generate placeholder for Lazy Loading
     */
    public function lazyLoadImagePlaceholder(): string
    {
        // A simple 1x1 transparent base64 image or a lightweight SVG placeholder
        return 'data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCAxIDEiPjwvc3ZnPg==';
    }
}
