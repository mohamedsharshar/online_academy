<?php

namespace App\Livewire\Student;

use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('layouts.student')]
class MyCoursesList extends Component
{
    public $filter = 'all'; // all, active, completed

    public function render()
    {
        $student = auth()->user()->student;
        
        $query = $student->enrollments()->with(['course.subject']);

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
