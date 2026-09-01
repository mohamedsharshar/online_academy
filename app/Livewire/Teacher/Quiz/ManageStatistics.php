<?php

namespace App\Livewire\Teacher\Quiz;

use App\Models\Quiz;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class ManageStatistics extends Component
{
    public Quiz $quiz;

    public function mount(Quiz $quiz)
    {
        $this->quiz = $quiz;
    }

    public function getStatsProperty()
    {
        $attempts = $this->quiz->attempts()->whereIn('status', ['passed', 'failed'])->get();
        $totalAttempts = $attempts->count();
        
        if ($totalAttempts === 0) {
            return null;
        }

        $passedCount = $attempts->where('status', 'passed')->count();
        
        return [
            'total_attempts' => $totalAttempts,
            'passed_count' => $passedCount,
            'failed_count' => $totalAttempts - $passedCount,
            'pass_rate' => round(($passedCount / $totalAttempts) * 100),
            'average_score' => round($attempts->avg('percentage'), 1),
            'highest_score' => $attempts->max('percentage'),
            'lowest_score' => $attempts->min('percentage'),
            'average_duration' => round($attempts->avg('duration') / 60, 1), // in minutes
        ];
    }

    public function getQuestionStatsProperty()
    {
        // Get correct vs incorrect count for each question
        return DB::table('quiz_attempt_answers')
            ->join('quiz_attempts', 'quiz_attempt_answers.quiz_attempt_id', '=', 'quiz_attempts.id')
            ->join('questions', 'quiz_attempt_answers.question_id', '=', 'questions.id')
            ->select('questions.id', 'questions.question', 
                DB::raw('SUM(CASE WHEN quiz_attempt_answers.is_correct = 1 THEN 1 ELSE 0 END) as correct_count'),
                DB::raw('COUNT(quiz_attempt_answers.id) as total_answers')
            )
            ->where('quiz_attempts.quiz_id', $this->quiz->id)
            ->whereIn('quiz_attempts.status', ['passed', 'failed'])
            ->groupBy('questions.id', 'questions.question')
            ->get()
            ->map(function($stat) {
                $stat->correct_percentage = $stat->total_answers > 0 ? round(($stat->correct_count / $stat->total_answers) * 100) : 0;
                return $stat;
            });
    }

    public function render()
    {
        return view('livewire.teacher.quiz.manage-statistics', [
            'stats' => $this->stats,
            'questionStats' => $this->questionStats
        ]);
    }
}
