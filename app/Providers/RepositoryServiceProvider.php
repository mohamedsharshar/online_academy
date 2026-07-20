<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(\App\Repositories\Interfaces\GradeRepositoryInterface::class, \App\Repositories\GradeRepository::class);
        $this->app->bind(\App\Repositories\Interfaces\SubjectRepositoryInterface::class, \App\Repositories\SubjectRepository::class);
        $this->app->bind(\App\Repositories\Interfaces\CategoryRepositoryInterface::class, \App\Repositories\CategoryRepository::class);
        $this->app->bind(\App\Repositories\Interfaces\CourseRepositoryInterface::class, \App\Repositories\CourseRepository::class);
        $this->app->bind(\App\Repositories\Interfaces\CourseSectionRepositoryInterface::class, \App\Repositories\CourseSectionRepository::class);
        $this->app->bind(\App\Repositories\Interfaces\ReportRepositoryInterface::class, \App\Repositories\ReportRepository::class);
    }

    public function boot(): void
    {
        //
    }
}