<?php

namespace Database\Seeders;

use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Course;
use App\Models\LiveSession;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class StudentFeaturesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $student = Student::first();
        $teacher = Teacher::first();
        
        if (!$student || !$teacher) {
            echo "No student or teacher found. Please seed users first.\n";
            return;
        }

        // Get a course that the student is enrolled in, or just first course and enroll them
        $enrollment = clone $student->enrollments()->first();
        $course = $enrollment ? $enrollment->course : Course::first();
        
        if (!$course) {
            echo "No course found.\n";
            return;
        }

        if (!$enrollment) {
            $student->enrollments()->create([
                'course_id' => $course->id,
                'status' => 'active'
            ]);
        }

        // =====================================
        // 1. Live Sessions
        // =====================================
        
        // Live now
        LiveSession::create([
            'uuid' => (string) Str::uuid(),
            'teacher_id' => $teacher->id,
            'course_id' => $course->id,
            'title' => 'مراجعة الباب الأول - مباشر',
            'description' => 'مراجعة شاملة لأسئلة الباب الأول',
            'status' => 'live',
            'starts_at' => now()->subMinutes(10),
            'viewers_count' => 42,
            'meeting_provider' => 'jitsi',
            'thumbnail' => null,
        ]);

        // Upcoming
        LiveSession::create([
            'uuid' => (string) Str::uuid(),
            'teacher_id' => $teacher->id,
            'course_id' => $course->id,
            'title' => 'مناقشة الامتحان القادم',
            'description' => 'جلسة نقاشية حول أهم التوقعات',
            'status' => 'upcoming',
            'starts_at' => now()->addDays(2),
            'viewers_count' => 0,
            'meeting_provider' => 'jitsi',
            'thumbnail' => null,
        ]);

        // Recorded
        LiveSession::create([
            'uuid' => (string) Str::uuid(),
            'teacher_id' => $teacher->id,
            'course_id' => $course->id,
            'title' => 'تأسيس أساسيات المادة',
            'description' => 'حصة مسجلة عن الأساسيات',
            'status' => 'recorded',
            'starts_at' => now()->subDays(5),
            'ended_at' => now()->subDays(5)->addHour(),
            'viewers_count' => 150,
            'meeting_provider' => 'jitsi',
            'recorded_url' => '#',
            'thumbnail' => null,
        ]);


        // =====================================
        // 2. Assignments
        // =====================================

        // Pending
        Assignment::create([
            'course_id' => $course->id,
            'title' => 'واجب الوحدة الأولى',
            'description' => 'قم بحل الأسئلة المرفقة',
            'due_date' => now()->addDays(3),
            'max_grade' => 10,
        ]);

        // Late (Not submitted)
        Assignment::create([
            'course_id' => $course->id,
            'title' => 'واجب الوحدة الثانية (متأخر)',
            'description' => 'مطلوب حله بسرعة',
            'due_date' => now()->subDays(1),
            'max_grade' => 10,
        ]);

        // Submitted & Graded
        $submittedAssignment = Assignment::create([
            'course_id' => $course->id,
            'title' => 'بحث في الفصل الأول',
            'description' => 'قم بعمل بحث ملخص',
            'due_date' => now()->addDays(5),
            'max_grade' => 20,
        ]);

        AssignmentSubmission::create([
            'assignment_id' => $submittedAssignment->id,
            'student_id' => $student->id,
            'grade' => 18,
            'submitted_at' => now(),
            'file' => 'test.pdf'
        ]);

        // =====================================
        // 3. Exams (Quizzes)
        // =====================================

        // Available (Not attempted)
        $availableQuiz = Quiz::create([
            'course_id' => $course->id,
            'title' => 'اختبار منتصف الدورة',
            'description' => 'اختبار شامل يحتوي على أسئلة متنوعة',
            'duration' => 60,
            'passing_score' => 50,
            'quiz_status' => 'published',
        ]);

        // Add 3 dummy questions to this quiz
        $q1 = \App\Models\Question::create([
            'type' => 'multiple_choice',
            'question' => 'أي من لغات البرمجة التالية تعتبر الأفضل لتطوير تطبيقات الويب من جهة الخادم (Backend) في بيئة العمل Laravel؟',
            'points' => 5,
        ]);
        $availableQuiz->questions()->attach($q1->id, ['sort_order' => 1]);
        $q1->options()->createMany([
            ['option' => 'Python', 'is_correct' => false],
            ['option' => 'PHP', 'is_correct' => true],
            ['option' => 'JavaScript', 'is_correct' => false],
            ['option' => 'Ruby', 'is_correct' => false],
        ]);

        $q2 = \App\Models\Question::create([
            'type' => 'multiple_choice',
            'question' => 'ما هو الأمر المستخدم لإنشاء ملف Migration جديد في Laravel؟',
            'points' => 5,
        ]);
        $availableQuiz->questions()->attach($q2->id, ['sort_order' => 2]);
        $q2->options()->createMany([
            ['option' => 'php artisan create:migration', 'is_correct' => false],
            ['option' => 'php artisan migrate:make', 'is_correct' => false],
            ['option' => 'php artisan make:migration', 'is_correct' => true],
            ['option' => 'php artisan new:migration', 'is_correct' => false],
        ]);

        $q3 = \App\Models\Question::create([
            'type' => 'multiple_choice',
            'question' => 'ما هي وظيفة الـ Middleware في إطار عمل Laravel؟',
            'points' => 5,
        ]);
        $availableQuiz->questions()->attach($q3->id, ['sort_order' => 3]);
        $q3->options()->createMany([
            ['option' => 'تصفية وتنقيح الطلبات (Requests) قبل وصولها للتحكم (Controller)', 'is_correct' => true],
            ['option' => 'إنشاء واجهات المستخدم (Views)', 'is_correct' => false],
            ['option' => 'حفظ البيانات في قاعدة البيانات مباشرة', 'is_correct' => false],
            ['option' => 'إرسال رسائل البريد الإلكتروني', 'is_correct' => false],
        ]);

        // Passed
        $passedQuiz = Quiz::create([
            'course_id' => $course->id,
            'title' => 'اختبار الباب الأول',
            'description' => 'اختبار الباب الأول',
            'duration' => 30,
            'passing_score' => 50,
            'quiz_status' => 'published',
        ]);

        QuizAttempt::create([
            'quiz_id' => $passedQuiz->id,
            'student_id' => $student->id,
            'score' => 85,
            'status' => 'passed',
            'started_at' => now()->subDays(2),
            'finished_at' => now()->subDays(2)->addMinutes(25),
        ]);

        // Failed
        $failedQuiz = Quiz::create([
            'course_id' => $course->id,
            'title' => 'اختبار صعب جداً',
            'description' => 'اختبار تجريبي',
            'duration' => 45,
            'passing_score' => 70,
            'quiz_status' => 'published',
        ]);

        QuizAttempt::create([
            'quiz_id' => $failedQuiz->id,
            'student_id' => $student->id,
            'score' => 40,
            'status' => 'failed',
            'started_at' => now()->subDays(1),
            'finished_at' => now()->subDays(1)->addMinutes(45),
        ]);

        echo "Seed completed successfully!\n";
    }
}
