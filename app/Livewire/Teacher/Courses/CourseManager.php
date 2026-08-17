<?php

namespace App\Livewire\Teacher\Courses;

use Livewire\Component;
use App\Models\Course;
use Livewire\WithPagination;

class CourseManager extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = '';

    public function render()
    {
        $teacherId = auth()->id();

        $courses = Course::where('teacher_id', $teacherId)
            // Fix N+1: eager load enrollments count & related models in one query
            ->withCount('enrollments')
            ->when($this->search, function ($query) {
                $query->where('title', 'like', '%' . $this->search . '%');
            })
            ->when($this->statusFilter, function ($query) {
                $status = $this->statusFilter === 'published' ? \App\Enums\CourseStatus::PUBLISHED : \App\Enums\CourseStatus::DRAFT;
                $query->where('status', $status);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('livewire.teacher.courses.course-manager', compact('courses'))
               ->layout('layouts.teacher');
    }

    public function delete($id): void
    {
        $course = Course::findOrFail($id);

        if ($course->teacher_id !== auth()->id()) {
            abort(403);
        }

        $course->delete();
        session()->flash('message', 'تم حذف الكورس بنجاح.');
    }
}