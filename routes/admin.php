<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Admin\Dashboard;
use App\Livewire\Admin\Grades\GradeManager;

use App\Livewire\Admin\Categories\CategoryManager;
use App\Livewire\Admin\Subjects\SubjectManager;

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    
    // Admin Dashboard
    Route::get('/dashboard', Dashboard::class)->name('dashboard');
    
    // Management Routes
    Route::get('/grades', GradeManager::class)->name('grades');
    Route::get('/subjects', SubjectManager::class)->name('subjects');
    Route::get('/categories', CategoryManager::class)->name('categories');

});
