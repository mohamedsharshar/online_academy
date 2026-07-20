<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Services\SystemHealthService;
use App\Models\ActivityLog;

class SystemHealthDashboard extends Component
{
    public $healthMetrics = [];
    public $recentLogs = [];

    public function mount(SystemHealthService $healthService)
    {
        $this->healthMetrics = $healthService->checkAll();
        
        // Fetch recent security/activity logs for the monitoring dashboard
        if (class_exists(ActivityLog::class)) {
            $this->recentLogs = ActivityLog::with('user')
                                           ->latest()
                                           ->take(10)
                                           ->get();
        }
    }

    public function refreshMetrics(SystemHealthService $healthService)
    {
        $this->healthMetrics = $healthService->checkAll();
    }

    public function render()
    {
        return view('livewire.admin.system-health')->layout('layouts.admin');
    }
}
