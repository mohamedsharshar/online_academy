<?php

namespace App\Livewire\Teacher\Courses;

use Livewire\Component;
use App\Services\CourseService;
use Livewire\WithPagination;

class CourseManager extends Component
{
    use WithPagination;

    public $search = '';

    public function render(CourseService $courseService)
    {
        $courses = $courseService->search($this->search)->paginate(10);
        return view('livewire.teacher.courses.course-manager', compact('courses'))
               ->layout('layouts.app');
    }

    public function delete($id, CourseService $courseService)
    {
        $courseService->delete($id);
        session()->flash('message', 'تم حذف الكورس بنجاح.');
    }
}