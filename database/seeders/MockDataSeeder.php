<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Grade;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use App\Models\Course;
use Illuminate\Support\Str;

class MockDataSeeder extends Seeder
{
    public function run()
    {
        $grades = [
            'الصف الأول الإعدادي', 'الصف الثاني الإعدادي', 'الصف الثالث الإعدادي',
            'الصف الأول الثانوي', 'الصف الثاني الثانوي', 'الصف الثالث الثانوي'
        ];
        foreach($grades as $index => $grade) {
            Grade::firstOrCreate(['name' => $grade], ['description' => $grade, 'slug' => 'grade-'.($index+1)]);
        }

        $grade = Grade::first();

        $subjects = ['الفيزياء', 'الجغرافيا', 'الكيمياء', 'اللغة الألمانية'];
        foreach($subjects as $index => $subject) {
            Subject::firstOrCreate(['name' => $subject], ['description' => $subject, 'slug' => 'subject-'.($index+1), 'grade_id' => $grade->id]);
        }

        $teacherNames = ['أحمد الدميري', 'نجلاء عصمت', 'خالد الشرقاوي', 'زياد محمود'];
        foreach($teacherNames as $name) {
            $user = User::firstOrCreate(
                ['email' => Str::slug($name).'@teacher.com'],
                ['name' => $name, 'password' => bcrypt('password')]
            );

            // Assign teacher role if not already assigned
            if (! $user->hasRole('teacher')) {
                $user->assignRole('teacher');
            }

            Teacher::firstOrCreate(
                ['user_id' => $user->id],
                ['status' => 1, 'bio' => 'مدرس متميز']
            );
        }

        $g = Grade::all();
        $s = Subject::all();
        $t = Teacher::all();

        if (Course::count() < 6) {
            for($i=1; $i<=6; $i++) {
                Course::create([
                    'uuid' => Str::uuid(),
                    'teacher_id' => $t->random()->user_id,
                    'grade_id' => $g->random()->id,
                    'subject_id' => $s->random()->id,
                    'title' => 'كورس تجريبي ' . $i,
                    'slug' => 'course-'.Str::uuid(),
                    'short_description' => 'شرح تفصيلي شامل للمادة العلمية بصورة مبسطة.',
                    'price' => rand(100, 300),
                    'status' => 'published',
                ]);
            }
        }
    }
}
