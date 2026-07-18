<?php

namespace App\Services\System;

use Illuminate\Support\Facades\Mail;

class MailService
{
    public function queueMail($recipient, $mailable)
    {
        Mail::to($recipient)->queue($mailable);
    }
}