<?php

namespace App\Services;

use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;

class ExportService
{
    public function exportExcel($exportClass, string $filename)
    {
        return Excel::download(new $exportClass, $filename . '.xlsx');
    }

    public function exportCsv($exportClass, string $filename)
    {
        return Excel::download(new $exportClass, $filename . '.csv', \Maatwebsite\Excel\Excel::CSV);
    }

    public function exportPdf($view, array $data, string $filename)
    {
        $pdf = Pdf::loadView($view, $data);
        return $pdf->download($filename . '.pdf');
    }
}
