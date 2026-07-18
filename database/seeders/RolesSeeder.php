<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Enums\Roles;

class RolesSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Roles::cases() as $role) {
            Role::firstOrCreate(['name' => $role->value]);
        }
    }
}
