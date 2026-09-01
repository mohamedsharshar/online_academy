<?php

namespace App\Livewire\Teacher\Quiz;

use App\Models\Quiz;
use Livewire\Component;
use Livewire\Attributes\Url;

class QuizManager extends Component
{
    public Quiz $quiz;
    
    #[Url]
    public $activeTab = 'questions';

    public function mount(Quiz $quiz)
    {
        $this->quiz = $quiz;
        
        $teacherId = auth()->id();
        if ($this->quiz->course->teacher_id !== $teacherId) {
            abort(403, 'Unauthorized access.');
        }
    }

    public function setTab($tab)
    {
        $this->activeTab = $tab;
    }

    public function togglePublish()
    {
        // Simple check before publishing
        if ($this->quiz->quiz_status !== 'published') {
            if ($this->quiz->questions()->count() === 0) {
                session()->flash('error', 'لا يمكن نشر اختبار بدون أسئلة.');
                return;
            }
            $this->quiz->update(['quiz_status' => 'published']);
            session()->flash('message', "تم نشر الاختبار بنجاح.");
        } else {
            $this->quiz->update(['quiz_status' => 'draft']);
            session()->flash('message', "تم تحويل الاختبار إلى مسودة.");
        }
    }

    public function render()
    {
        return view('livewire.teacher.quiz.quiz-manager')->layout('layouts.teacher');
    }
}
