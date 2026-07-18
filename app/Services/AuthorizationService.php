<?php

namespace App\Services;

use App\Models\User;
use App\Models\ActivityLog;

class AuthorizationService
{
    public function assignRoleToUser(User $user, string $role): void
    {
        $user->assignRole($role);
        $this->logActivity('Role Assigned to User', $user->id, "Assigned $role");
    }

    public function removeRoleFromUser(User $user, string $role): void
    {
        $user->removeRole($role);
        $this->logActivity('Role Removed from User', $user->id, "Removed $role");
    }

    public function syncRoles(User $user, array $roles): void
    {
        $user->syncRoles($roles);
        $this->logActivity('Roles Synced for User', $user->id, implode(', ', $roles));
    }

    protected function logActivity(string $action, int $userId, string $details): void
    {
        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'model' => User::class,
            'model_id' => $userId,
            'browser' => $details
        ]);
    }
}
