<?php

namespace App\Repositories;

use App\Models\User;
use App\Models\Course;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Enrollment;
use App\Models\LessonProgress;
use App\Repositories\Interfaces\ReportRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Carbon\Carbon;

class ReportRepository implements ReportRepositoryInterface
{
    public function getDashboardStats(): array
    {
        return [
            'total_students' => User::role('student')->count(),
            'total_teachers' => User::role('teacher')->count(),
            'total_courses' => Course::count(),
            'total_revenue' => Order::where('status', 'completed')->sum('total_amount'),
            'total_orders' => Order::count(),
            'daily_sales' => Order::where('status', 'completed')
                ->whereDate('created_at', Carbon::today())
                ->sum('total_amount'),
            'monthly_sales' => Order::where('status', 'completed')
                ->whereMonth('created_at', Carbon::now()->month)
                ->whereYear('created_at', Carbon::now()->year)
                ->sum('total_amount'),
            'course_completion_rate' => $this->calculateOverallCompletionRate(),
        ];
    }

    private function calculateOverallCompletionRate(): float
    {
        $totalEnrollments = Enrollment::count();
        if ($totalEnrollments === 0) return 0;
        
        $completedEnrollments = Enrollment::whereNotNull('completed_at')->count();
        return round(($completedEnrollments / $totalEnrollments) * 100, 2);
    }

    public function getRevenueChartData(string $period = 'monthly'): array
    {
        $query = Order::where('status', 'completed');
        
        if ($period === 'monthly') {
            $data = $query->select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('SUM(total_amount) as revenue')
            )
            ->whereYear('created_at', Carbon::now()->year)
            ->groupBy('month')
            ->orderBy('month')
            ->get();

            $formatted = array_fill(1, 12, 0);
            foreach ($data as $row) {
                $formatted[$row->month] = $row->revenue;
            }
            
            return [
                'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                'data' => array_values($formatted)
            ];
        } else {
            // Daily for last 30 days
            $data = $query->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(total_amount) as revenue')
            )
            ->where('created_at', '>=', Carbon::now()->subDays(29))
            ->groupBy('date')
            ->orderBy('date')
            ->get();
            
            $formattedData = [];
            $labels = [];
            
            for ($i = 29; $i >= 0; $i--) {
                $date = Carbon::now()->subDays($i)->format('Y-m-d');
                $labels[] = Carbon::now()->subDays($i)->format('M d');
                $match = $data->firstWhere('date', $date);
                $formattedData[] = $match ? $match->revenue : 0;
            }
            
            return [
                'labels' => $labels,
                'data' => $formattedData
            ];
        }
    }

    public function getCourseCompletionStats(): array
    {
        // For pie chart or area chart
        $total = Enrollment::count();
        $completed = Enrollment::whereNotNull('completed_at')->count();
        $inProgress = $total - $completed;
        
        return [
            'labels' => ['Completed', 'In Progress'],
            'data' => [$completed, $inProgress]
        ];
    }

    public function getStudentRegistrations(array $filters = []): LengthAwarePaginator
    {
        $query = User::role('student')->withCount('enrollments');
        
        if (!empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }
        
        return $query->latest()->paginate($filters['per_page'] ?? 15);
    }

    public function getTeacherPerformance(array $filters = []): LengthAwarePaginator
    {
        $query = User::role('teacher')
            ->withCount(['courses', 'students as total_students' => function ($query) {
                $query->join('courses', 'users.id', '=', 'courses.teacher_id')
                      ->join('enrollments', 'courses.id', '=', 'enrollments.course_id');
            }])
            ->withSum('courses as total_revenue', 'price'); // Simplified revenue
            
        return $query->latest()->paginate($filters['per_page'] ?? 15);
    }

    public function getCourseMetrics(array $filters = []): LengthAwarePaginator
    {
        $query = Course::with('teacher')->withCount('enrollments');
        
        if (!empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }
        if (!empty($filters['teacher_id'])) {
            $query->where('teacher_id', $filters['teacher_id']);
        }
        
        return $query->orderByDesc('enrollments_count')->paginate($filters['per_page'] ?? 15);
    }

    public function getPaymentTransactions(array $filters = []): LengthAwarePaginator
    {
        $query = Payment::with('order.user');
        
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        if (!empty($filters['gateway'])) {
            $query->where('gateway', $filters['gateway']);
        }
        
        return $query->latest()->paginate($filters['per_page'] ?? 15);
    }

    public function getExportData(string $type, array $filters = []): Collection
    {
        // Bypass pagination for exports
        switch ($type) {
            case 'students':
                return $this->getStudentRegistrations(array_merge($filters, ['per_page' => 100000]))->getCollection();
            case 'teachers':
                return $this->getTeacherPerformance(array_merge($filters, ['per_page' => 100000]))->getCollection();
            case 'courses':
                return $this->getCourseMetrics(array_merge($filters, ['per_page' => 100000]))->getCollection();
            case 'payments':
                return $this->getPaymentTransactions(array_merge($filters, ['per_page' => 100000]))->getCollection();
            default:
                return collect([]);
        }
    }
}
