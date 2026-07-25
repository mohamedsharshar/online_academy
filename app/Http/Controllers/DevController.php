<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

class DevController extends Controller
{
    /**
     * Return the latest modification timestamp of view files.
     * Used for local development hot-reload detection.
     */
    public function ping(): JsonResponse
    {
        $latest = 0;
        $viewsPath = resource_path('views');

        if (is_dir($viewsPath)) {
            $iterator = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($viewsPath)
            );

            foreach ($iterator as $fileinfo) {
                if ($fileinfo->isFile()
                    && $fileinfo->getExtension() === 'php'
                    && $fileinfo->getMTime() > $latest
                ) {
                    $latest = $fileinfo->getMTime();
                }
            }
        }

        return response()->json(['timestamp' => $latest]);
    }
}
