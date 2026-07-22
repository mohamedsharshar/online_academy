<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\User;
use App\Enums\Roles;
use Illuminate\Support\Str;

class RoleSeeder extends Seeder
{
    /**
     * Seed all application roles from the Roles Enum,
     * then create the default super-admin user.
     */
    public function run(): void
    {
        // Create all roles from the centralized Roles Enum
        foreach (Roles::cases() as $role) {
            Role::firstOrCreate([
                'name' => $role->value,
                'guard_name' => 'web',
            ]);
        }
    }
}
