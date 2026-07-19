<?php

namespace App\Repositories;

use App\Models\LearningSession;
use Carbon\Carbon;

class HistoryRepository
{
    public function getTodaySession($studentId)
    {
        return LearningSession::firstOrCreate([
            'student_id' => $studentId,
            'session_date' => Carbon::today(),
        ]);
    }
    
    public function getYesterdaySession($studentId)
    {
        return LearningSession::where('student_id', $studentId)
            ->where('session_date', Carbon::yesterday())
            ->first();
    }
}