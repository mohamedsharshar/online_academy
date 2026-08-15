<?php

namespace App\Livewire\Teacher\Students;

use App\Models\Course;
use App\Models\Enrollment;
use Livewire\Component;
use Livewire\WithPagination;

class StudentsList extends Component
{
    use WithPagination;

    public $search = '';
    public $courseFilter = 'all';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingCourseFilter()
    {
        $this->resetPage();
    }

    public function render()
    {
        $teacherId = \App\Models\Teacher::where('user_id', auth()->id())->value('id');
        $teacherCourses = Course::where('teacher_id', $teacherId)->get();
        $teacherCourseIds = $teacherCourses->pluck('id');

        $enrollments = Enrollment::whereIn('course_id', $teacherCourseIds)
            ->with(['student.user', 'course'])
            ->when($this->courseFilter !== 'all', function ($query) {
                $query->where('course_id', $this->courseFilter);
            })
            ->when($this->search, function ($query) {
                $query->whereHas('student.user', function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('email', 'like', '%' . $this->search . '%');
                });
            })
            ->latest('started_at')
            ->paginate(15);

        return view('livewire.teacher.students.students-list', [
            'enrollments' => $enrollments,
            'teacherCourses' => $teacherCourses,
        ])->layout('layouts.teacher');
    }
}
