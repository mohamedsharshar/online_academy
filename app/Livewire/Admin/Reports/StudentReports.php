<?php

namespace App\Livewire\Admin\Reports;

use Livewire\Component;
use Livewire\WithPagination;
use App\Services\AdminReportService;
use App\Services\ExportService;

class StudentReports extends Component
{
    use WithPagination;

    public $date_from;
    public $date_to;

    public function export(ExportService $exportService)
    {
        return $exportService->exportExcel(
            \App\Exports\StudentReportExport::class, 
            'student_report_' . date('Y_m_d')
        );
    }

    public function render(AdminReportService $reportService)
    {
        return view('livewire.admin.reports.student-reports', [
            'reports' => $reportService->getStudentReports([
                'date_from' => $this->date_from,
                'date_to' => $this->date_to,
            ])
        ])->layout('layouts.admin');
    }
}
