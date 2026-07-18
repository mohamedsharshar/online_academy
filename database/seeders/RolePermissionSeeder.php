<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Enums\Roles;
use App\Enums\Permissions;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $superAdmin = Role::findByName(Roles::SUPER_ADMIN->value);
        $admin = Role::findByName(Roles::ADMIN->value);
        $teacher = Role::findByName(Roles::TEACHER->value);
        $student = Role::findByName(Roles::STUDENT->value);
        $support = Role::findByName(Roles::SUPPORT->value);
        $contentManager = Role::findByName(Roles::CONTENT_MANAGER->value);
        $moderator = Role::findByName(Roles::MODERATOR->value);

        // Super Admin gets everything
        $superAdmin->givePermissionTo(Permission::all());

        // Admin gets almost everything, let's just give all except sensitive Role/Permission deletion
        $adminPermissions = Permission::whereNotIn('name', [
            Permissions::ROLES_DELETE->value,
            Permissions::PERMISSIONS_DELETE->value,
            Permissions::ROLES_FORCEDELETE->value,
            Permissions::PERMISSIONS_FORCEDELETE->value,
        ])->get();
        $admin->givePermissionTo($adminPermissions);

        // Teacher Permissions
        $teacher->givePermissionTo([
            Permissions::DASHBOARD_VIEW->value,
            Permissions::COURSES_VIEW->value,
            Permissions::COURSES_CREATE->value,
            Permissions::COURSES_UPDATE->value,
            Permissions::LESSONS_VIEW->value,
            Permissions::LESSONS_CREATE->value,
            Permissions::LESSONS_UPDATE->value,
            Permissions::LESSONS_DELETE->value,
            Permissions::VIDEOS_VIEW->value,
            Permissions::VIDEOS_CREATE->value,
            Permissions::VIDEOS_UPDATE->value,
            Permissions::PDFS_VIEW->value,
            Permissions::PDFS_CREATE->value,
            Permissions::PDFS_UPDATE->value,
            Permissions::STUDENTS_VIEW->value,
            Permissions::ASSIGNMENTS_VIEW->value,
            Permissions::ASSIGNMENTS_CREATE->value,
            Permissions::ASSIGNMENTS_UPDATE->value,
            Permissions::QUIZZES_VIEW->value,
            Permissions::QUIZZES_CREATE->value,
            Permissions::QUIZZES_UPDATE->value,
            Permissions::ANALYTICS_VIEW->value,
            Permissions::MESSAGES_VIEW->value,
            Permissions::MESSAGES_CREATE->value,
            Permissions::NOTIFICATIONS_VIEW->value,
        ]);

        // Student Permissions
        $student->givePermissionTo([
            Permissions::DASHBOARD_VIEW->value,
            Permissions::COURSES_VIEW->value,
            Permissions::LESSONS_VIEW->value,
            Permissions::VIDEOS_VIEW->value,
            Permissions::PDFS_VIEW->value,
            Permissions::ASSIGNMENTS_VIEW->value,
            Permissions::ASSIGNMENTS_CREATE->value, // submit
            Permissions::QUIZZES_VIEW->value,
            Permissions::QUIZZES_CREATE->value, // attempt
            Permissions::CERTIFICATES_VIEW->value,
            Permissions::REVIEWS_CREATE->value,
            Permissions::REVIEWS_UPDATE->value,
            Permissions::MESSAGES_VIEW->value,
            Permissions::MESSAGES_CREATE->value,
            Permissions::NOTIFICATIONS_VIEW->value,
            Permissions::PROFILE_VIEW->value,
            Permissions::PROFILE_UPDATE->value,
            Permissions::WALLET_VIEW->value,
        ]);

        // Support Permissions
        $support->givePermissionTo([
            Permissions::DASHBOARD_VIEW->value,
            Permissions::STUDENTS_VIEW->value,
            Permissions::MESSAGES_VIEW->value,
            Permissions::MESSAGES_CREATE->value,
            Permissions::MESSAGES_UPDATE->value,
            Permissions::FAQS_VIEW->value,
        ]);

        // Content Manager
        $contentManager->givePermissionTo([
            Permissions::DASHBOARD_VIEW->value,
            Permissions::CMS_VIEW->value,
            Permissions::CMS_CREATE->value,
            Permissions::CMS_UPDATE->value,
            Permissions::CMS_DELETE->value,
            Permissions::BLOGS_VIEW->value,
            Permissions::BLOGS_CREATE->value,
            Permissions::BLOGS_UPDATE->value,
            Permissions::BLOGS_DELETE->value,
            Permissions::FAQS_VIEW->value,
            Permissions::FAQS_CREATE->value,
            Permissions::FAQS_UPDATE->value,
            Permissions::BANNERS_VIEW->value,
            Permissions::BANNERS_CREATE->value,
            Permissions::BANNERS_UPDATE->value,
            Permissions::BANNERS_DELETE->value,
        ]);

        // Moderator
        $moderator->givePermissionTo([
            Permissions::DASHBOARD_VIEW->value,
            Permissions::REVIEWS_VIEW->value,
            Permissions::REVIEWS_UPDATE->value,
            Permissions::REVIEWS_DELETE->value,
            Permissions::REVIEWS_APPROVE->value,
            Permissions::REVIEWS_REJECT->value,
            Permissions::REPORTS_VIEW->value,
            Permissions::REPORTS_UPDATE->value,
        ]);
    }
}
