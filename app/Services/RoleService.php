<?php

namespace App\Services;

use App\Repositories\RoleRepository;
use Spatie\Permission\Models\Role;
use App\Models\ActivityLog;

class RoleService
{
    public function __construct(protected RoleRepository $repository)
    {}

    public function assignPermission(Role $role, string $permission): void
    {
        $role->givePermissionTo($permission);
        $this->logActivity('Permission Assigned to Role', $role->id, "Assigned $permission");
    }

    public function revokePermission(Role $role, string $permission): void
    {
        $role->revokePermissionTo($permission);
        $this->logActivity('Permission Removed from Role', $role->id, "Revoked $permission");
    }

    protected function logActivity(string $action, int $modelId, string $details): void
    {
        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'model' => Role::class,
            'model_id' => $modelId,
            'browser' => $details
        ]);
    }
}
