<?php

namespace App\Services;

use App\Repositories\WatchHistoryRepository;
use App\Models\Video;

class ProgressService
{
    protected $repository;

    public function __construct(WatchHistoryRepository $repository)
    {
        $this->repository = $repository;
    }

    public function syncProgress($studentId, $lessonId, $currentPosition, $videoDuration)
    {
        $progress = $this->repository->findByStudentAndLesson($studentId, $lessonId);
        
        $percentage = ($videoDuration > 0) ? min(100, round(($currentPosition / $videoDuration) * 100)) : 0;
        
        $data = [
            'last_position' => $currentPosition,
            'completion_percentage' => $percentage,
            'watch_time' => $progress->watch_time + 5, // assuming synced every 5 sec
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