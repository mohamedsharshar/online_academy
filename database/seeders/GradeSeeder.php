<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Grade;

class GradeSeeder extends Seeder
{
    public function run(): void
    {
        $grades = [
            'الصف الأول الإعدادي', 'الصف الثاني الإعدادي', 'الصف الثالث الإعدادي',
            'الصف الأول الثانوي', 'الصف الثاني الثانوي', 'الصف الثالث الثانوي',
            'طالب جامعي', 'خريج'
        ];
        
        foreach($grades as $index => $grade) {
            Grade::firstOrCreate(
                ['name' => $grade],
                [
                    'description' => $grade,
                    'slug' => 'grade-'.($index+1),
                    'status' => 'active'
                ]
            );
        }
    }
}
