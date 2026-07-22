<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Livewire\Auth\ForgotPassword;
use App\Livewire\Auth\ResetPassword;
use App\Livewire\Profile\Settings;
use App\Http\Controllers\MarketingController;
use App\Enums\Roles;

// Marketing Routes
Route::get('/', [MarketingController::class, 'home'])->name('home');
Route::get('/about', [MarketingController::class, 'about'])->name('about');
Route::get('/teachers', [MarketingController::class, 'teachers'])->name('teachers');
Route::get('/courses', [MarketingController::class, 'courses'])->name('courses');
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
    Route::get('/email/verify', function () {
        return view('auth.verify-email');
    })->name('verification.notice');

    Route::get('/email/verify/{id}/{hash}', function (\Illuminate\Foundation\Auth\EmailVerificationRequest $request) {
        $request->fulfill();
        return redirect('/dashboard');
    })->middleware(['signed'])->name('verification.verify');

    Route::post('/email/verification-notification', function (\Illuminate\Http\Request $request) {
        $request->user()->sendEmailVerificationNotification();
        return back()->with('message', 'Verification link sent!');
    })->middleware(['throttle:6,1'])->name('verification.send');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', function (\App\Services\Auth\AuthService $authService) {
        $authService->logout();
        return redirect()->route('home');
    })->name('logout');
    
    Route::get('/dashboard', function () {
        $user = auth()->user();
        
        if ($user->hasRole(Roles::STUDENT->value)) {
            return redirect()->route('student.dashboard');
        } elseif ($user->hasRole(Roles::TEACHER->value)) {
            return redirect()->route('teacher.dashboard');
        } elseif ($user->hasAnyRole([Roles::SUPER_ADMIN->value, Roles::ADMIN->value])) {
            return redirect()->route('admin.dashboard');
        }
        
        return view('dashboard');
    })->name('dashboard');

    Route::prefix('student')->name('student.')->middleware('student')->group(function () {
        Route::get('/dashboard', function () {
            $user = auth()->user();
            $student = $user->student;
            
            $completedCoursesCount = $student ? $student->enrollments()->where('status', 'completed')->count() : 0;
            $walletBalance = \App\Models\Wallet::where('user_id', $user->id)->first()?->balance ?? 0;
            $points = $student ? $student->points : 0;
            $activeEnrollment = $student ? $student->enrollments()->with('course')->where('status', 'active')->latest('updated_at')->first() : null;
            
            return view('student.dashboard', compact('completedCoursesCount', 'walletBalance', 'points', 'activeEnrollment'));
        })->name('dashboard');

        Route::get('/my-courses', \App\Livewire\Student\MyCoursesList::class)->name('my-courses');
        Route::get('/course/{course:slug}/learn/{lesson:slug?}', \App\Livewire\Student\LearnCourse::class)->name('course.learn');
    });

    Route::prefix('teacher')->name('teacher.')->middleware('teacher')->group(function () {
        Route::get('/dashboard', function () {
            return view('teacher.dashboard');
        })->name('dashboard');
    });

    Route::get('/profile', Settings::class)->name('profile.settings');

    // Admin Reports & Analytics
    Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
        Route::get('/analytics', \App\Livewire\Admin\Analytics\Dashboard::class)->name('analytics');
        Route::get('/reports/students', \App\Livewire\Admin\Reports\StudentReports::class)->name('reports.students');
        Route::get('/reports/teachers', \App\Livewire\Admin\Reports\TeacherReports::class)->name('reports.teachers');
        Route::get('/reports/courses', \App\Livewire\Admin\Reports\CourseReports::class)->name('reports.courses');
        Route::get('/reports/payments', \App\Livewire\Admin\Reports\PaymentReports::class)->name('reports.payments');
        Route::get('/system/health', \App\Livewire\Admin\SystemHealthDashboard::class)->name('system.health');
    });
});

if (app()->environment('local')) {
    Route::get('/_dev/ping', function () {
        $latest = 0;
        $viewsPath = resource_path('views');
        if (is_dir($viewsPath)) {
            $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($viewsPath));
            foreach ($iterator as $fileinfo) {
                if ($fileinfo->isFile() && $fileinfo->getExtension() === 'php' && $fileinfo->getMTime() > $latest) {
                    $latest = $fileinfo->getMTime();
                }
            }
        }
        return response()->json(['timestamp' => $latest]);
    });
}
