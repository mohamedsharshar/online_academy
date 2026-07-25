<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\User;
use App\Models\Wallet;

class StudentDashboardService
{
    /**
     * Aggregate all data required for the student dashboard view.
     *
     * @return array{completedCoursesCount: int, walletBalance: float|int, points: int, activeEnrollment: mixed}
     */
    public function getDashboardData(User $user): array
    {
        $student = $user->student;

        $completedCoursesCount = $student
            ? $student->enrollments()->where('status', 'completed')->count()
            : 0;

        $walletBalance = Wallet::where('user_id', $user->id)->first()?->balance ?? 0;

        $points = $student ? $student->points : 0;

        $activeEnrollment = $student
            ? $student->enrollments()
                ->with('course')
                ->where('status', 'active')
                ->latest('updated_at')
                ->first()
            : null;

        return compact(
            'completedCoursesCount',
            'walletBalance',
            'points',
            'activeEnrollment',
        );
    }
}