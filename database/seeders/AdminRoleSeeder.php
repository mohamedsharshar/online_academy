<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Enums\Roles;
use Illuminate\Support\Str;

class AdminRoleSeeder extends Seeder
{
    public function run(): void
    {
        $superAdmin = User::firstOrCreate(
            ['email' => 'superadmin@example.com'],
            [
                'name' => 'Super Admin',
                'password' => bcrypt('password'),
                'uuid' => Str::uuid(),
                'status' => 'active',
            ]
        );

        $superAdmin->assignRole(Roles::SUPER_ADMIN->value);
    }
}
