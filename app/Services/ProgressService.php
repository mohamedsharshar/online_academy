<?php

namespace App\Services;

use App\Models\LessonProgress;
use App\Repositories\WatchHistoryRepository;

class ProgressService
{
    protected WatchHistoryRepository $repository;

    public function __construct(WatchHistoryRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Retrieve the lesson progress record for a given student and lesson.
     * Returns null if no progress exists yet.
     */
    public function getProgress(int $studentId, int $lessonId): ?LessonProgress
    {
        return LessonProgress::where('student_id', $studentId)
            ->where('lesson_id', $lessonId)
            ->first();
    }

    /**
     * Synchronize video playback progress for a student's lesson.
     *
     * Validates the position against the video duration, calculates
     * completion percentage, accumulates watch time, and auto-marks
     * the lesson as completed when ≥90% has been watched.
     *
     * @param int   $studentId       The student's ID
     * @param int   $lessonId        The lesson's ID
     * @param float $currentPosition The current playback position in seconds
     * @param float $videoDuration   The total video duration in seconds
     */
    public function syncProgress(int $studentId, int $lessonId, float $currentPosition, float $videoDuration): LessonProgress
    {
        // Sanitize: clamp position within valid bounds
        $currentPosition = max(0, min($currentPosition, $videoDuration));

        $progress = $this->repository->findByStudentAndLesson($studentId, $lessonId);

        $percentage = ($videoDuration > 0)
            ? min(100, round(($currentPosition / $videoDuration) * 100))
            : 0;

        // Calculate elapsed time since last sync based on position difference
        $elapsedTime = 0;
        if ($progress->last_position !== null && $currentPosition > $progress->last_position) {
            $elapsedTime = (int) min($currentPosition - $progress->last_position, 30);
        }

        $data = [
            'last_position' => (int) round($currentPosition),
            'completion_percentage' => $percentage,
            'watch_time' => $progress->watch_time + $elapsedTime,
        ];

        if (!$progress->started_at) {
            $data['started_at'] = now();
        }

        if ($percentage >= 90 && !$progress->completed) {
            $data['completed'] = true;
            $data['completed_at'] = now();
        }

        return $this->repository->updateProgress($progress->id, $data);
    }
}