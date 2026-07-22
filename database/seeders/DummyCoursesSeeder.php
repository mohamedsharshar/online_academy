<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Student;
use App\Models\Course;
use App\Models\Subject;
use App\Models\Grade;
use App\Models\Enrollment;

class DummyCoursesSeeder extends Seeder
{
    public function run(): void
    {
        // Ensure there is a teacher
        $teacher = User::firstOrCreate(
            ['email' => 'teacher@example.com'],
            [
                'name' => 'أ. أحمد الدميري',
                'password' => bcrypt('password'),
                'phone' => '01000000001'
            ]
        );

        $teacher2 = User::firstOrCreate(
            ['email' => 'teacher2@example.com'],
            [
                'name' => 'أ. محمد جابر',
                'password' => bcrypt('password'),
                'phone' => '01000000002'
            ]
        );

        // Ensure there is a Grade
        $grade = Grade::firstOrCreate(['name' => 'الصف الثالث الثانوي'], [
            'status' => 'active',
            'description' => 'الصف الثالث الثانوي'
        ]);

        // Ensure Subjects
        $physics = Subject::firstOrCreate(['name' => 'الفيزياء'], ['description' => 'علم الفيزياء', 'grade_id' => $grade->id, 'slug' => 'physics-3rd']);
        $math = Subject::firstOrCreate(['name' => 'الرياضيات'], ['description' => 'الرياضيات والتفاضل', 'grade_id' => $grade->id, 'slug' => 'math-3rd']);

        // Create dummy courses
        $coursesData = [
            [
                'title' => 'الفيزياء الحديثة - الباب الأول',
                'slug' => 'physics-ch1',
                'teacher_id' => $teacher->id,
                'grade_id' => $grade->id,
                'subject_id' => $physics->id,
                'price' => 150,
                'is_free' => false,
                'status' => 'published',
                'uuid' => Str::uuid(),
                'is_featured' => true,
            ],
            [
                'title' => 'التفاضل والتكامل - أساسيات',
                'slug' => 'math-basics',
                'teacher_id' => $teacher2->id,
                'grade_id' => $grade->id,
                'subject_id' => $math->id,
                'price' => 200,
                'is_free' => false,
                'status' => 'published',
                'uuid' => Str::uuid(),
                'is_featured' => false,
            ],
            [
                'title' => 'الفيزياء الكهربية',
                'slug' => 'physics-ch2',
                'teacher_id' => $teacher->id,
                'grade_id' => $grade->id,
                'subject_id' => $physics->id,
                'price' => 0,
                'is_free' => true,
                'status' => 'published',
                'uuid' => Str::uuid(),
                'is_featured' => true,
            ],
            [
                'title' => 'مراجعة الرياضيات',
                'slug' => 'math-rev',
                'teacher_id' => $teacher2->id,
                'grade_id' => $grade->id,
                'subject_id' => $math->id,
                'price' => 100,
                'is_free' => false,
                'status' => 'published',
                'uuid' => Str::uuid(),
                'is_featured' => true,
            ],
        ];

        foreach ($coursesData as $cData) {
            $uuid = $cData['uuid'];
            unset($cData['uuid']);
            
            $course = Course::firstOrNew(['slug' => $cData['slug']]);
            foreach ($cData as $key => $val) {
                $course->$key = $val;
            }
            if (!$course->exists) {
                $course->uuid = $uuid;
            }
            $course->save();
        }

        $course1 = Course::where('slug', 'physics-ch1')->first();
        $course2 = Course::where('slug', 'math-basics')->first();
        $course3 = Course::where('slug', 'physics-ch2')->first();
        $course4 = Course::where('slug', 'math-rev')->first();

        // Create Sections and Lessons for Courses
        $allDummyCourses = [$course1, $course2, $course3, $course4];
        
        foreach ($allDummyCourses as $dummyCourse) {
            if (!$dummyCourse) continue;
            
            // Generate 2 Sections per course
            for ($s = 1; $s <= 2; $s++) {
                $section = \App\Models\CourseSection::firstOrCreate(
                    ['course_id' => $dummyCourse->id, 'sort_order' => $s],
                    ['title' => "الباب " . ($s == 1 ? 'الأول' : 'الثاني') . ": أساسيات هامة"]
                );

                // Generate 3 Lessons per section
                for ($l = 1; $l <= 3; $l++) {
                    $lessonSlug = $dummyCourse->slug . '-sec-' . $s . '-les-' . $l;
                    $lesson = \App\Models\Lesson::firstOrCreate(
                        ['slug' => $lessonSlug],
                        [
                            'course_id' => $dummyCourse->id,
                            'section_id' => $section->id,
                            'title' => "الدرس " . $l . " - شرح تفصيلي",
                            'lesson_type' => 'video',
                            'description' => 'في هذا الدرس سنشرح الأساسيات بالتفصيل...',
                            'duration' => rand(15, 45),
                            'sort_order' => $l,
                            'status' => 'published',
                            'preview' => ($s == 1 && $l == 1) // First lesson is preview
                        ]
                    );

                    // Add a Video record for the lesson
                    \App\Models\Video::updateOrCreate(
                        ['lesson_id' => $lesson->id],
                        [
                            'video_url' => '/videos/Persent.mp4',
                            'provider' => 'local',
                            'duration' => $lesson->duration,
                        ]
                    );
                }
            }
        }

        // Find all students and enroll them
        $students = Student::all();
        foreach ($students as $student) {
            // Active Enrollment
            Enrollment::updateOrCreate(
                ['student_id' => $student->id, 'course_id' => $course1->id],
                [
                    'status' => 'active',
                    'progress' => 65.00
                ]
            );

            // Active Enrollment 2
            Enrollment::updateOrCreate(
                ['student_id' => $student->id, 'course_id' => $course2->id],
                [
                    'status' => 'active',
                    'progress' => 15.00
                ]
            );

            // Completed Enrollment
            Enrollment::updateOrCreate(
                ['student_id' => $student->id, 'course_id' => $course3->id],
                [
                    'status' => 'completed',
                    'progress' => 100.00
                ]
            );
        }
    }
}
