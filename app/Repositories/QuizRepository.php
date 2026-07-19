<?php

namespace App\Repositories;

use App\Models\Quiz;

class QuizRepository
{
    public function getPublishedQuizzes()
    {
        return Quiz::where('quiz_status', 'published')->get();
    }
}