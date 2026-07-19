<?php

namespace App\Services;

use App\Repositories\HistoryRepository;
use Carbon\Carbon;

class StatisticsService
{
    protected $historyRepo;

    public function __construct(HistoryRepository $historyRepo)
    {
        $this->historyRepo = $historyRepo;
    }

    public function updateStudyTime($studentId, $seconds)
    {
        $todaySession = $this->historyRepo->getTodaySession($studentId);
        
        // Calculate Streak
        if ($todaySession->duration_seconds == 0) {
            $yesterdaySession = $this->historyRepo->getYesterdaySession($studentId);
            $todaySession->current_streak = $yesterdaySession ? ($yesterdaySession->current_streak + 1) : 1;
        }

        $todaySession->duration_seconds += $seconds;
        $todaySession->save();

        return $todaySession;
    }
}