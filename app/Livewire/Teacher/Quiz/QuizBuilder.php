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
    
    // Delete Modal State
    public $showDeleteModal = false;
    public $deletingQuizId = null;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function confirmDelete($id)
    {
        $this->deletingQuizId = $id;
        $this->showDeleteModal = true;
    }

    public function cancelDelete()
    {
        $this->showDeleteModal = false;
        $this->deletingQuizId = null;
    }

    public function deleteQuiz()
    {
        if ($this->deletingQuizId) {
            $quiz = Quiz::whereHas('course', function($q) {
                $q->where('teacher_id', auth()->id());
            })->findOrFail($this->deletingQuizId);
            
            // Delete associated attempts first? Or handled by foreign key cascade.
            $quiz->delete();
            
            $this->showDeleteModal = false;
            $this->deletingQuizId = null;
            
            session()->flash('message', 'تم حذف الاختبار بنجاح.');
        }
    }

    public function render()
    {
        $teacherId = auth()->id();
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