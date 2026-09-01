<?php

namespace App\Livewire\Teacher\Quiz;

use App\Models\Quiz;
use App\Models\QuizAttempt;
use Livewire\Component;
use Livewire\WithPagination;

class ManageAttempts extends Component
{
    use WithPagination;

    public Quiz $quiz;
    public $search = '';
    public $status = 'all';

    public $viewingAttemptId = null;

    public function mount(Quiz $quiz)
    {
        $this->quiz = $quiz;
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatus()
    {
        $this->resetPage();
    }

    public function viewAttempt($attemptId)
    {
        $this->viewingAttemptId = $attemptId;
    }

    public function closeAttempt()
    {
        $this->viewingAttemptId = null;
    }

    public function getAttemptsProperty()
    {
        return $this->quiz->attempts()
            ->with('student.user')
            ->when($this->search, function ($query) {
                $query->whereHas('student.user', function($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('email', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->status !== 'all', function ($query) {
                $query->where('status', $this->status);
            })
            ->orderBy('started_at', 'desc')
            ->paginate(15);
    }

    public function getSelectedAttemptProperty()
    {
        if (!$this->viewingAttemptId) return null;
        
        // We need the attempt with all its answers, the related questions, and options.
        return QuizAttempt::with([
            'student.user', 
            'answers' => function($q) {
                // To display them in the order of the quiz if possible, but they are stored by time maybe.
                // Assuming questions are fetched
            },
            'answers.question.options', 
            'answers.questionOption'
        ])->findOrFail($this->viewingAttemptId);
    }

    public function render()
    {
        return view('livewire.teacher.quiz.manage-attempts', [
            'attempts' => $this->attempts,
            'selectedAttempt' => $this->selectedAttempt
        ]);
    }
}
