<?php

namespace App\Services\Media;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;

class StorageService
{
    public function getTemporarySignedUrl(string $path, int $minutes = 5): string
    {
        // Use Storage::temporaryUrl if S3, or signed route if local
        return ''; 
    }
}