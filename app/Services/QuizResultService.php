<?php

namespace App\Services;

use App\Models\QuizAttempt;

class QuizResultService
{
    public function calculateResult(QuizAttempt $attempt)
    {
        $totalScore = $attempt->answers()->sum('marks_awarded');
        $maxScore = $attempt->quiz->questions()->sum('points'); // This should use the pivot 'marks' in reality
        
        $percentage = $maxScore > 0 ? ($totalScore / $maxScore) * 100 : 0;
        
        $attempt->update([
            'score' => $totalScore,
            'percentage' => $percentage,
            'status' => $percentage >= $attempt->quiz->passing_score ? 'passed' : 'failed',
            'finished_at' => now(),
        ]);
        
        return $attempt;
    }
}