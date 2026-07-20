<?php

namespace App\Livewire\Admin\Reports;

use Livewire\Component;
use Livewire\WithPagination;
use App\Services\AdminReportService;
use App\Services\ExportService;

class PaymentReports extends Component
{
    use WithPagination;

    public $status;
    public $gateway;

    public function export(ExportService $exportService)
    {
        return $exportService->exportExcel(
            \App\Exports\PaymentReportExport::class, 
            'payment_report_' . date('Y_m_d')
        );
    }

    public function render(AdminReportService $reportService)
    {
        return view('livewire.admin.reports.payment-reports', [
            'reports' => $reportService->getPaymentReports([
                'status' => $this->status,
                'gateway' => $this->gateway,
            ])
        ])->layout('layouts.admin');
    }
}
