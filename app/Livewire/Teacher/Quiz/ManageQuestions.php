<?php

namespace App\Livewire\Teacher\Quiz;

use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class ManageQuestions extends Component
{
    public Quiz $quiz;

    // Modal state
    public $showModal = false;
    public $isEdit = false;
    public $editingQuestionId = null;

    // Form state
    public $type = 'multiple_choice';
    public $questionText = '';
    public $points = 1;
    public $options = [];
    
    // For warnings
    public $showDeleteWarning = false;
    public $deletingQuestionId = null;

    public function mount(Quiz $quiz)
    {
        $this->quiz = $quiz;
    }

    public function getQuestionsProperty()
    {
        return $this->quiz->questions()
            ->with('options')
            ->orderBy('quiz_question.sort_order')
            ->get();
    }

    public function getHasAttemptsProperty()
    {
        return $this->quiz->attempts()->count() > 0;
    }

    public function openModal()
    {
        $this->resetForm();
        $this->isEdit = false;
        $this->showModal = true;
    }

    public function editQuestion($id)
    {
        $this->resetForm();
        $this->isEdit = true;
        $this->editingQuestionId = $id;

        $question = Question::with('options')->findOrFail($id);
        $this->type = $question->type;
        $this->questionText = $question->question;
        $this->points = $question->points;

        if ($this->type === 'true_false') {
            $this->options = [
                ['text' => 'صح', 'is_correct' => false],
                ['text' => 'خطأ', 'is_correct' => false],
            ];
            foreach ($question->options as $opt) {
                if ($opt->option === 'صح' && $opt->is_correct) $this->options[0]['is_correct'] = true;
                if ($opt->option === 'خطأ' && $opt->is_correct) $this->options[1]['is_correct'] = true;
            }
        } else {
            foreach ($question->options as $opt) {
                $this->options[] = [
                    'id' => $opt->id,
                    'text' => $opt->option,
                    'is_correct' => (bool)$opt->is_correct
                ];
            }
        }

        $this->showModal = true;
    }

    public function resetForm()
    {
        $this->type = 'multiple_choice';
        $this->questionText = '';
        $this->points = 1;
        $this->options = [
            ['text' => '', 'is_correct' => true],
            ['text' => '', 'is_correct' => false]
        ];
        $this->editingQuestionId = null;
        $this->resetValidation();
    }

    public function updatedType($value)
    {
        if ($value === 'true_false') {
            $this->options = [
                ['text' => 'صح', 'is_correct' => true],
                ['text' => 'خطأ', 'is_correct' => false]
            ];
        } elseif ($value === 'multiple_choice') {
            $this->options = [
                ['text' => '', 'is_correct' => true],
                ['text' => '', 'is_correct' => false]
            ];
        } elseif ($value === 'short_answer') {
            $this->options = [
                ['text' => '', 'is_correct' => true]
            ];
        }
    }

    public function addOption()
    {
        $this->options[] = ['text' => '', 'is_correct' => false];
    }

    public function removeOption($index)
    {
        if (count($this->options) > 2) {
            unset($this->options[$index]);
            $this->options = array_values($this->options);
        }
    }

    public function setCorrectOption($index)
    {
        if ($this->type === 'multiple_choice' || $this->type === 'true_false') {
            foreach ($this->options as $k => $v) {
                $this->options[$k]['is_correct'] = false;
            }
            $this->options[$index]['is_correct'] = true;
        }
    }

    public function saveQuestion()
    {
        $this->validate([
            'questionText' => 'required|string',
            'points' => 'required|numeric|min:1',
            'type' => 'required|in:multiple_choice,true_false,short_answer',
            'options' => 'required|array|min:1',
            'options.*.text' => 'required|string',
        ], [
            'questionText.required' => 'نص السؤال مطلوب',
            'options.*.text.required' => 'نص الخيار مطلوب',
            'points.min' => 'النقاط يجب أن تكون 1 على الأقل',
        ]);

        // Validate at least one correct answer
        $hasCorrect = collect($this->options)->contains('is_correct', true);
        if (!$hasCorrect) {
            $this->addError('options', 'يجب تحديد إجابة صحيحة واحدة على الأقل.');
            return;
        }

        DB::transaction(function () {
            if ($this->isEdit) {
                $question = Question::findOrFail($this->editingQuestionId);
                $question->update([
                    'question' => $this->questionText,
                    'type' => $this->type,
                    'points' => $this->points,
                ]);
                $question->options()->delete();
            } else {
                $question = Question::create([
                    'question' => $this->questionText,
                    'type' => $this->type,
                    'points' => $this->points,
                ]);

                $sortOrder = DB::table('quiz_question')->where('quiz_id', $this->quiz->id)->max('sort_order') + 1;
                $this->quiz->questions()->attach($question->id, ['sort_order' => $sortOrder, 'marks' => $this->points]);
            }

            foreach ($this->options as $opt) {
                $question->options()->create([
                    'option' => $opt['text'],
                    'is_correct' => $opt['is_correct']
                ]);
            }
        });

        $this->showModal = false;
        $this->dispatch('question-saved');
        session()->flash('message', 'تم حفظ السؤال بنجاح.');
    }

    public function confirmDelete($id)
    {
        $this->deletingQuestionId = $id;
        
        if ($this->hasAttempts) {
            $this->showDeleteWarning = true;
        } else {
            $this->deleteQuestion();
        }
    }

    public function deleteQuestion()
    {
        if ($this->deletingQuestionId) {
            $question = Question::findOrFail($this->deletingQuestionId);
            // Since it's a pivot, we detach it. If we want to delete it fully from question bank, we can, 
            // but normally we just detach it from this quiz if it's reused.
            // If it's not reused, we can delete it.
            $count = DB::table('quiz_question')->where('question_id', $question->id)->count();
            $this->quiz->questions()->detach($question->id);
            
            if ($count <= 1) {
                // Not used in other quizzes, safe to delete entirely
                // But keep it if there are attempt answers linked to it?
                $hasAnswers = DB::table('quiz_attempt_answers')->where('question_id', $question->id)->exists();
                if (!$hasAnswers) {
                    $question->delete();
                }
            }
            
            $this->showDeleteWarning = false;
            $this->deletingQuestionId = null;
            session()->flash('message', 'تم إزالة السؤال بنجاح.');
        }
    }

    public function cancelDelete()
    {
        $this->showDeleteWarning = false;
        $this->deletingQuestionId = null;
    }

    public function moveUp($questionId)
    {
        $questions = $this->questions;
        $index = $questions->search(function($q) use ($questionId) { return $q->id == $questionId; });
        
        if ($index > 0) {
            $current = $questions[$index];
            $previous = $questions[$index - 1];
            
            $currentPivot = $current->pivot->sort_order;
            $previousPivot = $previous->pivot->sort_order;
            
            DB::table('quiz_question')->where('quiz_id', $this->quiz->id)->where('question_id', $current->id)->update(['sort_order' => $previousPivot]);
            DB::table('quiz_question')->where('quiz_id', $this->quiz->id)->where('question_id', $previous->id)->update(['sort_order' => $currentPivot]);
        }
    }

    public function moveDown($questionId)
    {
        $questions = $this->questions;
        $index = $questions->search(function($q) use ($questionId) { return $q->id == $questionId; });
        
        if ($index !== false && $index < $questions->count() - 1) {
            $current = $questions[$index];
            $next = $questions[$index + 1];
            
            $currentPivot = $current->pivot->sort_order;
            $nextPivot = $next->pivot->sort_order;
            
            DB::table('quiz_question')->where('quiz_id', $this->quiz->id)->where('question_id', $current->id)->update(['sort_order' => $nextPivot]);
            DB::table('quiz_question')->where('quiz_id', $this->quiz->id)->where('question_id', $next->id)->update(['sort_order' => $currentPivot]);
        }
    }

    public function render()
    {
        return view('livewire.teacher.quiz.manage-questions');
    }
}
