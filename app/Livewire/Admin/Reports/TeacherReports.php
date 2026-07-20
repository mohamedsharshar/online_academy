<?php

namespace App\Livewire\Admin\Reports;

use Livewire\Component;
use Livewire\WithPagination;
use App\Services\AdminReportService;
use App\Services\ExportService;

class TeacherReports extends Component
{
    use WithPagination;

    public function export(ExportService $exportService)
    {
        return $exportService->exportExcel(
            \App\Exports\TeacherReportExport::class, 
            'teacher_report_' . date('Y_m_d')
        );
    }

    public function render(AdminReportService $reportService)
    {
        return view('livewire.admin.reports.teacher-reports', [
            'reports' => $reportService->getTeacherReports([])
        ])->layout('layouts.admin');
    }
}
