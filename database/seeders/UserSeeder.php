<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Student;
use App\Models\Teacher;
use App\Enums\Roles;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Create an account for every role defined in the Roles Enum.
     */
    public function run(): void
    {
        foreach (Roles::cases() as $role) {
            $roleValue = $role->value;
            $email = "{$roleValue}@{$roleValue}.com";
            
            // For super admin, we keep superadmin@admin.com
            if ($roleValue === Roles::SUPER_ADMIN->value) {
                $email = 'superadmin@admin.com';
            }

            $user = User::firstOrCreate(
                ['email' => $email],
                [
                    'name' => $role->label(),
                    'password' => bcrypt('password'),
                    'uuid' => (string) Str::uuid(),
                    'status' => 'active',
                    'email_verified_at' => now(),
                ]
            );

            // Assign the role
            if (!$user->hasRole($roleValue)) {
                $user->assignRole($roleValue);
            }

            // Create related profile if needed
            if ($roleValue === Roles::STUDENT->value) {
                // Ensure student record exists
                if (!$user->student) {
                    $user->student()->create([
                        'points' => 0,
                        'level' => 1,
                        'stream' => 'general'
                    ]);
                }
            } elseif ($roleValue === Roles::TEACHER->value) {
                // Ensure teacher record exists
                if (!$user->teacher) {
                    $user->teacher()->create([
                        'status' => 1,
                        'bio' => 'مدرس تجريبي تم إنشاؤه بواسطة النظام'
                    ]);
                }
            }
        }

        // Add Mustafa Ayman as a teacher
        $mustafa = User::firstOrCreate(
            ['email' => 'mustafa.ayman776@gmail.com'],
            [
                'name' => 'مصطفي ايمن',
                'password' => bcrypt('@mustafa_ayman.teacher'),
                'uuid' => (string) Str::uuid(),
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );

        if (!$mustafa->hasRole(Roles::TEACHER->value)) {
            $mustafa->assignRole(Roles::TEACHER->value);
        }

        if (!$mustafa->teacher) {
            $mustafa->teacher()->create([
                'status' => 1,
                'bio' => 'مدرس البرمجة والإحصاء',
            ]);
        }
    }
}
