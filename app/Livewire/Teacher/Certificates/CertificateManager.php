<?php

namespace App\Livewire\Teacher\Certificates;

use App\Models\Certificate;
use App\Models\Course;
use Livewire\Component;
use Livewire\WithPagination;

class CertificateManager extends Component
{
    use WithPagination;

    public $search = '';
    public $course_id = 'all';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingCourseId()
    {
        $this->resetPage();
    }

    public function render()
    {
        $teacher = \App\Models\Teacher::where('user_id', auth()->id())->first();
        $teacherId = $teacher ? $teacher->id : auth()->id();

        $courses = Course::where('teacher_id', $teacherId)->get();
        $courseIds = $courses->pluck('id');

        $certificates = Certificate::whereIn('course_id', $courseIds)
            ->with(['student.user', 'course'])
            ->when($this->search, function ($query) {
                $query->whereHas('student.user', function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('email', 'like', '%' . $this->search . '%');
                })->orWhere('certificate_number', 'like', '%' . $this->search . '%');
            })
            ->when($this->course_id !== 'all', function ($query) {
                $query->where('course_id', $this->course_id);
            })
            ->latest('issue_date')
            ->paginate(15);

        return view('livewire.teacher.certificates.certificate-manager', [
            'certificates' => $certificates,
            'courses' => $courses,
        ])->layout('layouts.teacher');
    }
}
