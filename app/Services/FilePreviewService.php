<?php

namespace App\Services;

class FilePreviewService
{
    public function getIconForType($type)
    {
        return match($type) {
            'pdf' => 'file-text',
            'image' => 'image',
            'archive' => 'archive',
            default => 'file',
        };
    }
}