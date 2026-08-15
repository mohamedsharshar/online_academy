<?php

namespace App\Livewire\Teacher\Quiz;

use App\Models\Course;
use App\Models\Quiz;
use Livewire\Component;
use Livewire\WithPagination;

class QuizBuilder extends Component
{
    use WithPagination;

    public $search = '';
    public $status = 'all';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $teacherId = \App\Models\Teacher::where('user_id', auth()->id())->value('id');
        $courseIds = Course::where('teacher_id', $teacherId)->pluck('id');
        
        $quizzes = Quiz::whereIn('course_id', $courseIds)
            ->with(['course'])
            ->when($this->search, function ($query) {
                $query->where('title', 'like', '%' . $this->search . '%');
            })
            ->when($this->status !== 'all', function ($query) {
                $query->where('quiz_status', $this->status);
            })
            ->latest()
            ->paginate(10);

        return view('livewire.teacher.quiz.quiz-builder', [
            'quizzes' => $quizzes
        ])->layout('layouts.teacher');
    }
}