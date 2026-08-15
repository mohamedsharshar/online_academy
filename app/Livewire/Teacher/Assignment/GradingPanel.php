<?php

namespace App\Livewire\Teacher\Assignment;

use App\Models\Assignment;
use App\Models\Course;
use Livewire\Component;
use Livewire\WithPagination;

class GradingPanel extends Component
{
    use WithPagination;

    public $search = '';
    public $status = 'all';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatus()
    {
        $this->resetPage();
    }

    public function render()
    {
        $teacherId = \App\Models\Teacher::where('user_id', auth()->id())->value('id');
        $courseIds = Course::where('teacher_id', $teacherId)->pluck('id');
        
        $assignments = Assignment::whereIn('course_id', $courseIds)
            ->with(['course', 'submissions'])
            ->when($this->search, function ($query) {
                $query->where('title', 'like', '%' . $this->search . '%');
            })
            ->when($this->status !== 'all', function ($query) {
                $query->where('status', $this->status);
            })
            ->latest()
            ->paginate(10);

        return view('livewire.teacher.assignment.grading-panel', [
            'assignments' => $assignments
        ])->layout('layouts.teacher');
    }
}