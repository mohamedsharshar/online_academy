<?php

namespace App\Services;

use App\Repositories\Interfaces\ReportRepositoryInterface;

class AnalyticsService
{
    public function __construct(
        protected ReportRepositoryInterface $reportRepository
    ) {}

    public function getDashboardStats(): array
    {
        return $this->reportRepository->getDashboardStats();
    }

    public function getRevenueChart(string $period = 'monthly'): array
    {
        return $this->reportRepository->getRevenueChartData($period);
    }

    public function getCourseCompletionStats(): array
    {
        return $this->reportRepository->getCourseCompletionStats();
    }
}
