<?php

namespace App\Repositories\Interfaces;

interface ReportRepositoryInterface
{
    public function getDashboardStats(): array;
    public function getRevenueChartData(string $period = 'monthly'): array;
    public function getCourseCompletionStats(): array;
    public function getStudentRegistrations(array $filters = []): \Illuminate\Contracts\Pagination\LengthAwarePaginator;
    public function getTeacherPerformance(array $filters = []): \Illuminate\Contracts\Pagination\LengthAwarePaginator;
    public function getCourseMetrics(array $filters = []): \Illuminate\Contracts\Pagination\LengthAwarePaginator;
    public function getPaymentTransactions(array $filters = []): \Illuminate\Contracts\Pagination\LengthAwarePaginator;
    public function getExportData(string $type, array $filters = []): \Illuminate\Support\Collection;
}
