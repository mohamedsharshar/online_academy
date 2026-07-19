<?php

namespace App\Services;

use App\Models\Video;
use Illuminate\Support\Facades\URL;

class PlayerService
{
    public function generateSignedUrl(Video $video)
    {
        if ($video->provider === 'local') {
            return URL::temporarySignedRoute(
                'stream.video', now()->addMinutes(120), ['video' => $video->id]
            );
        }
        
        // Return raw URL for external/youtube for now
        return $video->video_url;
    }
}