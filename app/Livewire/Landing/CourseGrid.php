<?php

namespace App\Livewire\Landing;

use Livewire\Component;
use App\Models\Course;
use App\Models\Grade;
use App\Models\Subject;
use App\Models\Teacher;

class CourseGrid extends Component
{
    public $selectedGrade = null;
    public $selectedSubject = null;
    public $selectedTeacher = null;

    public function selectGrade($id)
    {
        $this->selectedGrade = $this->selectedGrade === $id ? null : $id;
    }

    public function selectSubject($id)
    {
        $this->selectedSubject = $this->selectedSubject === $id ? null : $id;
    }

    public function selectTeacher($id)
    {
        $this->selectedTeacher = $this->selectedTeacher === $id ? null : $id;
    }

    public function clearFilters()
    {
        $this->selectedGrade = null;
        $this->selectedSubject = null;
        $this->selectedTeacher = null;
    }

    public function render()
    {
        $grades = Grade::all();
        $subjects = Subject::all();
        // Load teachers that have active status
        $teachers = Teacher::with('user')->where('status', 1)->get();

        $query = Course::with(['teacher', 'subject', 'grade'])
            ->where('status', 'published');

        if ($this->selectedGrade) {
            $query->where('grade_id', $this->selectedGrade);
        }

        if ($this->selectedSubject) {
            $query->where('subject_id', $this->selectedSubject);
        }

        if ($this->selectedTeacher) {
            $query->where('teacher_id', $this->selectedTeacher);
        }

        $courses = $query->latest()->get();

        return view('livewire.landing.course-grid', [
            'grades' => $grades,
            'subjects' => $subjects,
            'teachers' => $teachers,
            'courses' => $courses,
        ]);
    }
}
