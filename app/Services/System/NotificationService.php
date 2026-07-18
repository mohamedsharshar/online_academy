<?php

namespace App\Services\System;

class NotificationService
{
    public function sendToUser($user, $notification)
    {
        $user->notify($notification);
    }
}