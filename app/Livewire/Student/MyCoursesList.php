<?php

namespace App\Livewire\Student;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;

#[Layout('layouts.student')]
class MyCoursesList extends Component
{
    #[Url(as: 'filter')]
    public $filter = 'all'; // all, active, completed

    public function mount(): void
    {
        if (! in_array($this->filter, ['all', 'active', 'completed'], true)) {
            $this->filter = 'all';
        }
    }

    public function render()
    {
        $student = auth()->user()->student;

        if (!$student) {
            return view('livewire.student.my-courses-list', [
                'enrollments' => collect()
            ]);
        }

        $query = $student->enrollments()
            ->whereHas('course')
            ->with(['course.subject']);

        if ($this->filter === 'active') {
            $query->where('status', 'active');
        } elseif ($this->filter === 'completed') {
            $query->where('status', 'completed');
        }

        $enrollments = $query->latest('updated_at')->get();

        return view('livewire.student.my-courses-list', [
            'enrollments' => $enrollments
        ]);
    }
}
