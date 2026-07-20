<?php

namespace App\Livewire\Admin\Reports;

use Livewire\Component;
use Livewire\WithPagination;
use App\Services\AdminReportService;
use App\Services\ExportService;

class CourseReports extends Component
{
    use WithPagination;

    public function export(ExportService $exportService)
    {
        return $exportService->exportExcel(
            \App\Exports\CourseReportExport::class, 
            'course_report_' . date('Y_m_d')
        );
    }

    public function render(AdminReportService $reportService)
    {
        return view('livewire.admin.reports.course-reports', [
            'reports' => $reportService->getCourseReports([])
        ])->layout('layouts.admin');
    }
}
