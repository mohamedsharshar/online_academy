<?php

namespace App\Services;

use App\Models\Attachment;
use Illuminate\Support\Facades\URL;

class DocumentSecurityService
{
    public function generateSignedUrl(Attachment $attachment)
    {
        return URL::temporarySignedRoute(
            'attachments.view', now()->addMinutes(60), ['attachment' => $attachment->id]
        );
    }
}