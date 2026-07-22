<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $student = \App\Models\User::firstOrCreate(
            ['email' => 'student@student.com'],
            [
                'name' => 'طالب تجريبي',
                'phone' => '01122334455',
                'password' => bcrypt('password'),
                'uuid' => (string) \Illuminate\Support\Str::uuid(),
                'status' => 'active',
            ]
        );

        if (!$student->hasRole('student')) {
            $student->assignRole('student');
        }
    }
}
