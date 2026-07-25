<?php

declare(strict_types=1);

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Services\StudentDashboardService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly StudentDashboardService $dashboardService,
    ) {}

    /**
     * Display the student dashboard with aggregated data.
     */
    public function __invoke(): View
    {
        $data = $this->dashboardService->getDashboardData(auth()->user());

        return view('student.dashboard', $data);
    }
}
