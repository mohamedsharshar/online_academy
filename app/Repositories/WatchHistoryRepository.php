<?php

namespace App\Repositories;

use App\Models\LessonProgress;

class WatchHistoryRepository
{
    public function findByStudentAndLesson($studentId, $lessonId)
    {
        return LessonProgress::firstOrCreate(
            ['student_id' => $studentId, 'lesson_id' => $lessonId]
        );
    }

    public function updateProgress($progressId, array $data)
    {
        $progress = LessonProgress::findOrFail($progressId);
        $progress->update($data);
        return $progress;
    }
}