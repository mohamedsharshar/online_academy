<?php

namespace App\Services;

use App\Repositories\Interfaces\ReportRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class AdminReportService
{
    public function __construct(
        protected ReportRepositoryInterface $reportRepository
    ) {}

    public function getStudentReports(array $filters): LengthAwarePaginator
    {
        return $this->reportRepository->getStudentRegistrations($filters);
    }

    public function getTeacherReports(array $filters): LengthAwarePaginator
    {
        return $this->reportRepository->getTeacherPerformance($filters);
    }

    public function getCourseReports(array $filters): LengthAwarePaginator
    {
        return $this->reportRepository->getCourseMetrics($filters);
    }

    public function getPaymentReports(array $filters): LengthAwarePaginator
    {
        return $this->reportRepository->getPaymentTransactions($filters);
    }
}