<?php

namespace App\Livewire\Student;

use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\QuizAttemptAnswer;
use Livewire\Component;

class TakeExam extends Component
{
    public Quiz $quiz;
    public ?QuizAttempt $attempt = null;
    
    public $questions = [];
    public $answers = []; // [question_id => option_id]
    
    public $isFinished = false;

    // Timer and security
    public $timeLeft = 0; // in seconds
    public $warnings = 0;

    public function mount(Quiz $quiz)
    {
        $this->quiz = $quiz;
        $student = auth()->user()->student;

        if (!$student) {
            abort(403, 'Unauthorized access.');
        }

        // Check if there is already an in_progress attempt
        $this->attempt = QuizAttempt::where('quiz_id', $quiz->id)
            ->where('student_id', $student->id)
            ->where('status', 'in_progress')
            ->first();

        // If no in_progress attempt, check if they can take it (just create one for now)
        if (!$this->attempt) {
            $this->attempt = QuizAttempt::firstOrCreate(
                ['student_id' => $student->id, 'quiz_id' => $this->quiz->id, 'status' => 'in_progress'],
                ['attempt_number' => $this->quiz->attempts()->where('student_id', $student->id)->count() + 1, 'started_at' => now()]
            );
        }

        $this->warnings = $this->attempt->warnings ?? 0;

        // Calculate time left based on started_at and quiz duration
        if ($this->quiz->duration) {
            // Carbon returns fractional values by default; the countdown uses
            // whole seconds so it can be rendered as HH:MM:SS.
            $elapsedSeconds = (int) floor($this->attempt->started_at->diffInSeconds(now()));
            $totalDurationSeconds = (int) $this->quiz->duration * 60;
            $this->timeLeft = max(0, $totalDurationSeconds - $elapsedSeconds);
            
            if ($this->timeLeft <= 0) {
                // If time already expired, auto submit
                $this->submit();
            }
        } else {
            $this->timeLeft = -1; // Unlimited time
        }

        // Load questions and options
        $this->questions = $quiz->questions()->with('options')->orderBy('quiz_question.sort_order')->get();
        
        // Initialize answers array
        foreach ($this->questions as $question) {
            $this->answers[$question->id] = null;
        }
    }

    public function handleWarning()
    {
        if ($this->isFinished) return;

        $this->warnings++;
        $this->attempt->update(['warnings' => $this->warnings]);

        if ($this->warnings >= 3) {
            // Auto submit and fail
            $this->submit();
        }
    }

    public function submit()
    {
        // Simple validation to ensure all questions are answered
        // foreach ($this->questions as $question) {
        //     if (empty($this->answers[$question->id])) {
        //         $this->addError('answers.'.$question->id, 'يرجى الإجابة على هذا السؤال');
        //         return;
        //     }
        // }

        $totalScore = 0;
        $maxScore = 0;

        foreach ($this->questions as $question) {
            $selectedOptionId = $this->answers[$question->id] ?? null;
            $points = $question->points ?? 1; // Or from pivot if overriding marks
            $maxScore += $points;

            $isCorrect = false;
            if ($selectedOptionId) {
                $option = $question->options->where('id', $selectedOptionId)->first();
                if ($option && $option->is_correct) {
                    $isCorrect = true;
                    $totalScore += $points;
                }
            }

            QuizAttemptAnswer::create([
                'quiz_attempt_id' => $this->attempt->id,
                'question_id' => $question->id,
                'question_option_id' => $selectedOptionId,
                'is_correct' => $isCorrect,
                'marks_awarded' => $isCorrect ? $points : 0,
            ]);
        }

        $percentage = $maxScore > 0 ? ($totalScore / $maxScore) * 100 : 0;
        // Calculate score out of 100 or keep raw? The DB says score. Usually score is points or percentage. Let's save percentage in score, or percentage in percentage.
        // The DB has 'score' (int) and 'percentage' (decimal). Let's save score as totalScore and percentage as percentage.
        
        // Let's assume passing_score is a percentage.
        $status = $percentage >= $this->quiz->passing_score ? 'passed' : 'failed';

        $this->attempt->update([
            'score' => $totalScore,
            'percentage' => $percentage,
            'status' => $status,
            'finished_at' => now(),
            'duration' => (int) floor($this->attempt->started_at->diffInSeconds(now())),
        ]);

        $this->isFinished = true;
    }

    public function render()
    {
        return view('livewire.student.take-exam')->layout('layouts.student');
    }
}
