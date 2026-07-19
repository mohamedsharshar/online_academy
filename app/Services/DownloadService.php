<?php

namespace App\Services;

use App\Models\Attachment;
use Illuminate\Support\Facades\Storage;

class DownloadService
{
    public function download(Attachment $attachment)
    {
        if (!$attachment->is_downloadable) {
            abort(403, 'Downloading is disabled for this file.');
        }

        return Storage::disk($attachment->disk)->download(
            $attachment->file_path, 
            $attachment->original_name
        );
    }
}