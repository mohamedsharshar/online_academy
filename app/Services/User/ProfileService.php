<?php

namespace App\Services\User;

use App\Models\User;

class ProfileService
{
    public function updateProfile(User $user, array $data): User
    {
        $user->update($data);
        
        // Optional: Dispatch ProfileUpdated event
        
        return $user;
    }
}