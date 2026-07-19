<?php

namespace App\Services\User;

use App\Models\User;
use Illuminate\Http\UploadedFile;

class AvatarService
{
    public function uploadAvatar(User $user, UploadedFile $file): User
    {
        // Store the file using MediaService or directly
        $path = $file->store('public/avatars');
        
        $user->update([
            'avatar' => str_replace('public/', 'storage/', $path)
        ]);

        return $user;
    }

    public function removeAvatar(User $user): User
    {
        $user->update(['avatar' => null]);
        // Also delete from storage
        
        return $user;
    }
}