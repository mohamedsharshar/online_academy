<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Livewire\Auth\ForgotPassword;
use App\Livewire\Auth\ResetPassword;
use App\Livewire\Profile\Settings;
use App\Http\Controllers\MarketingController;
use App\Http\Controllers\Auth\VerificationController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\DashboardRedirectController;
use App\Http\Controllers\Student\DashboardController as StudentDashboardController;
use App\Http\Controllers\Teacher\DashboardController as TeacherDashboardController;
use App\Http\Controllers\DevController;
use App\Http\Controllers\Student\VideoProgressController;
use App\Http\Controllers\Student\AttachmentDownloadController;

// Marketing Routes
Route::get('/', [MarketingController::class, 'home'])->name('home');
Route::get('/about', [MarketingController::class, 'about'])->name('about');
Route::get('/teachers', \App\Livewire\Landing\TeacherDirectory::class)->name('teachers');
Route::get('/teachers/{user}', [MarketingController::class, 'teacherProfile'])->name('teacher.profile');
Route::get('/courses', \App\Livewire\Landing\CourseCatalog::class)->name('courses');
Route::get('/courses/{course:slug}', [MarketingController::class, 'courseShow'])->name('course.show');
Route::get('/pricing', [MarketingController::class, 'pricing'])->name('pricing');
Route::get('/faq', [MarketingController::class, 'faq'])->name('faq');
Route::get('/blog', [MarketingController::class, 'blog'])->name('blog');
Route::get('/contact', [MarketingController::class, 'contact'])->name('contact');
Route::get('/terms', [MarketingController::class, 'terms'])->name('terms');
Route::get('/privacy', [MarketingController::class, 'privacy'])->name('privacy');

Route::view('/ui-kit-demo', 'landing.index')->name('ui-kit-demo');

Route::middleware('guest')->group(function () {
    Route::get('/login', Login::class)->name('login');
    Route::get('/register', Register::class)->name('register');
    Route::get('/forgot-password', ForgotPassword::class)->name('password.request');
    Route::get('/reset-password/{token}', ResetPassword::class)->name('password.reset');
});

Route::middleware('auth')->group(function () {
    // Email Verification
    Route::get('/email/verify', [VerificationController::class, 'notice'])->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [VerificationController::class, 'verify'])
        ->middleware(['signed'])->name('verification.verify');
    Route::post('/email/verification-notification', [VerificationController::class, 'resend'])
        ->middleware(['throttle:6,1'])->name('verification.send');
});

Route::middleware('auth')->group(function () {
    // Logout
    Route::post('/logout', LogoutController::class)->name('logout');

    // Checkout
    Route::get('/checkout', \App\Livewire\Checkout\CheckoutPage::class)->name('checkout');

    // Dashboard Redirect (role-based)
    Route::get('/dashboard', DashboardRedirectController::class)->name('dashboard');

    // Student Routes
    Route::prefix('student')->name('student.')->middleware('student')->group(function () {
        Route::get('/dashboard', StudentDashboardController::class)->name('dashboard');
        Route::get('/wallet', \App\Livewire\Student\WalletComponent::class)->name('wallet');
        Route::get('/charge-code', \App\Livewire\Student\ChargeCenterCodeComponent::class)->name('charge-code');
        Route::get('/assignments/{assignment}/submit', \App\Livewire\Student\SubmitAssignment::class)->name('assignments.submit');

        // Certificates & History
        Route::get('/certificates', \App\Livewire\Student\CertificatesList::class)->name('certificates');
        Route::get('/purchases', \App\Livewire\Student\Ecommerce\MyPurchases::class)->name('purchases');
        Route::get('/favorites', \App\Livewire\Student\MyFavorites::class)->name('favorites');
        Route::get('/my-courses', \App\Livewire\Student\MyCoursesList::class)->name('my-courses');
        Route::get('/exams-assignments', \App\Livewire\Student\ExamsAssignmentsList::class)->name('exams-assignments');
        Route::get('/exams/{quiz}/take', \App\Livewire\Student\TakeExam::class)->name('exams.take');
        Route::get('/live-sessions', \App\Livewire\Student\LiveSessionsList::class)->name('live-sessions');
        Route::get('/live-sessions/{session:uuid}', \App\Livewire\Student\LiveRoom::class)->name('live-sessions.room');
        Route::get('/live-sessions/{session:uuid}/recording', \App\Livewire\Student\LiveRecording::class)->name('live-sessions.recording');
        Route::get('/course/{course:slug}/learn/{lesson:slug?}', \App\Livewire\Student\LearnCourse::class)->name('course.learn');

        // Video Progress Tracking
        Route::post('/video-progress', [VideoProgressController::class, 'store'])->name('video-progress.store');
        Route::get('/video-progress/{lesson}', [VideoProgressController::class, 'show'])->name('video-progress.show');

        // Secure Attachment Downloads
        Route::get('/course/{course:slug}/lessons/{lesson}/attachments/{attachment}/download', [AttachmentDownloadController::class, 'download'])->name('course.lesson.attachment.download');
    });

    // Teacher Routes
    Route::prefix('teacher')->name('teacher.')->middleware('teacher')->group(function () {
        Route::get('/dashboard', TeacherDashboardController::class)->name('dashboard');

        // Course Management
        Route::get('/courses', \App\Livewire\Teacher\Courses\CourseManager::class)->name('courses');
        Route::get('/courses/create', \App\Livewire\Teacher\Courses\CourseForm::class)->name('courses.create');
        Route::get('/courses/{courseId}/edit', \App\Livewire\Teacher\Courses\CourseForm::class)->name('courses.edit');
        
        // Live Sessions
        Route::get('/live-sessions', \App\Livewire\Teacher\LiveSessions\SessionManager::class)->name('live-sessions');
        Route::get('/live-sessions/create', \App\Livewire\Teacher\LiveSessions\SessionForm::class)->name('live-sessions.create');
        Route::get('/live-sessions/{session}/edit', \App\Livewire\Teacher\LiveSessions\SessionForm::class)->name('live-sessions.edit');
        Route::get('/live-sessions/{id}/control', \App\Livewire\Teacher\LiveSessions\LiveControl::class)->name('live-sessions.control');

        // Lessons & Sections (per course)
        Route::get('/courses/{courseId}/curriculum', \App\Livewire\Teacher\Lessons\LessonManager::class)->name('courses.curriculum');

        // Attachments (per course)
        Route::get('/courses/{courseId}/attachments', \App\Livewire\Teacher\Attachments\DocumentManager::class)->name('courses.attachments');

        // Media / Videos (per course)
        Route::get('/courses/{courseId}/media', \App\Livewire\Teacher\Media\VideoManager::class)->name('courses.media');

        // Quizzes
        Route::get('/quizzes', \App\Livewire\Teacher\Quiz\QuizBuilder::class)->name('quizzes');
        Route::get('/quizzes/create', \App\Livewire\Teacher\Quiz\QuizForm::class)->name('quizzes.create');
        Route::get('/quizzes/{quiz}/edit', \App\Livewire\Teacher\Quiz\QuizForm::class)->name('quizzes.edit');
        Route::get('/quizzes/{quiz}/manage', \App\Livewire\Teacher\Quiz\QuizManager::class)->name('quizzes.manage');

        // Assignments & Grading
        Route::get('/assignments', \App\Livewire\Teacher\Assignment\GradingPanel::class)->name('assignments');
        Route::get('/assignments/create', \App\Livewire\Teacher\Assignment\AssignmentForm::class)->name('assignments.create');
        Route::get('/assignments/{assignment}/edit', \App\Livewire\Teacher\Assignment\AssignmentForm::class)->name('assignments.edit');

        // Revenue & Earnings
        Route::get('/revenue', \App\Livewire\Teacher\Revenue\RevenueOverview::class)->name('revenue');

        // My Students
        Route::get('/students', \App\Livewire\Teacher\Students\StudentsList::class)->name('students');
        
        // Certificates
        Route::get('/certificates', \App\Livewire\Teacher\Certificates\CertificateManager::class)->name('certificates');
    });

    // Profile
    Route::get('/profile', Settings::class)->name('profile.settings');

    // Chat
    Route::get('/chat', \App\Livewire\Chat\ChatIndex::class)->name('chat.index');

    // Admin Reports & Analytics
    Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
        Route::get('/analytics', \App\Livewire\Admin\Analytics\Dashboard::class)->name('analytics');
        Route::get('/reports/students', \App\Livewire\Admin\Reports\StudentReports::class)->name('reports.students');
        Route::get('/reports/teachers', \App\Livewire\Admin\Reports\TeacherReports::class)->name('reports.teachers');
        Route::get('/reports/courses', \App\Livewire\Admin\Reports\CourseReports::class)->name('reports.courses');
        Route::get('/reports/payments', \App\Livewire\Admin\Reports\PaymentReports::class)->name('reports.payments');
        
        // Live Sessions Management
        Route::get('/live-sessions', \App\Livewire\Admin\LiveSessions\SessionManager::class)->name('live-sessions');
        
        Route::get('/system/health', \App\Livewire\Admin\SystemHealthDashboard::class)->name('system.health');
    });
});

// Dev Tools (local environment only)
if (app()->environment('local')) {
    Route::get('/_dev/ping', [DevController::class, 'ping']);
}
