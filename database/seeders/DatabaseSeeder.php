<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            PermissionsSeeder::class,
            RolePermissionSeeder::class,
            UserSeeder::class,
            GradeSeeder::class,
            SubjectSeeder::class,
            CategorySeeder::class,
            CourseSeeder::class,
            CourseSectionSeeder::class,
            LessonSeeder::class,
            VideoSeeder::class,
            PdfSeeder::class,
            FileSeeder::class,
            EnrollmentSeeder::class,
            LessonProgressSeeder::class,
            QuizSeeder::class,
            QuestionSeeder::class,
            QuestionOptionSeeder::class,
            QuizAttemptSeeder::class,
            AssignmentSeeder::class,
            AssignmentSubmissionSeeder::class,
            OrderSeeder::class,
            OrderItemSeeder::class,
            PaymentSeeder::class,
            CouponSeeder::class,
            CertificateSeeder::class,
            ReviewSeeder::class,
            WishlistSeeder::class,
            FavoriteSeeder::class,
            MessageSeeder::class,
            NotificationSeeder::class,
            AnnouncementSeeder::class,
            BlogSeeder::class,
            FaqSeeder::class,
            SettingSeeder::class,
            BannerSeeder::class,
            ActivityLogSeeder::class,
            DummyCoursesSeeder::class,
            MockDataSeeder::class,
            StudentFeaturesSeeder::class,
        ]);
    }
}
