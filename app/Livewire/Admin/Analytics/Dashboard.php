<?php

namespace App\Livewire\Admin\Analytics;

use Livewire\Component;
use App\Services\AnalyticsService;

class Dashboard extends Component
{
    public $period = 'monthly';

    public function render(AnalyticsService $analyticsService)
    {
        return view('livewire.admin.analytics.dashboard', [
            'stats' => $analyticsService->getDashboardStats(),
            'revenueChart' => $analyticsService->getRevenueChart($this->period),
            'courseCompletion' => $analyticsService->getCourseCompletionStats()
        ])->layout('layouts.admin');
    }
}
