<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        \Illuminate\Support\Facades\Gate::define('access-dashboard', function ($user) {
            return $user->hasPermissionTo('dashboard.view');
        });

        \Illuminate\Support\Facades\Gate::define('access-admin-area', function ($user) {
            return $user->hasRole('super_admin') || $user->hasRole('admin');
        });

        \Illuminate\Support\Facades\Gate::define('access-teacher-area', function ($user) {
            return $user->hasRole('teacher');
        });

        \Illuminate\Support\Facades\Gate::define('access-student-area', function ($user) {
            return $user->hasRole('student');
        });

        \Illuminate\Support\Facades\Gate::define('access-cms', function ($user) {
            return $user->hasPermissionTo('cms.view');
        });

        \Illuminate\Support\Facades\Gate::define('access-reports', function ($user) {
            return $user->hasPermissionTo('reports.view');
        });

        \Illuminate\Support\Facades\Gate::define('access-analytics', function ($user) {
            return $user->hasPermissionTo('analytics.view');
        });

        \Illuminate\Support\Facades\Blade::if('admin', function () {
            return auth()->check() && (auth()->user()->hasRole('super_admin') || auth()->user()->hasRole('admin'));
        });

        \Illuminate\Support\Facades\Blade::if('teacher', function () {
            return auth()->check() && auth()->user()->hasRole('teacher');
        });

        \Illuminate\Support\Facades\Blade::if('student', function () {
            return auth()->check() && auth()->user()->hasRole('student');
        });
    }
}
