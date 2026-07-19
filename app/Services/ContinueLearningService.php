<?php

namespace App\Services;

use App\Models\Enrollment;

class ContinueLearningService
{
    public function getNextLesson(Enrollment $enrollment)
    {
        // Simple logic for next lesson
        if ($enrollment->current_lesson_id) {
            return $enrollment->currentLesson;
        }
        
        return $enrollment->course->lessons()->orderBy('sort_order')->first();
    }
}