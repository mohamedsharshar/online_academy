<?php

declare(strict_types=1);

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\OrderItem;
use App\Models\Review;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the teacher dashboard with real-time statistics.
     */
    public function __invoke(): View
    {
        $user = auth()->user();
        $teacher = $user->teacher;
        $teacherId = $user->id;

        // Get teacher's course IDs
        $courseIds = Course::where('teacher_id', $teacherId)->pluck('id');

        // Total courses
        $totalCourses = $courseIds->count();
        $publishedCourses = Course::where('teacher_id', $teacherId)
            ->where('status', 'published')
            ->count();

        // Total unique students (through enrollments)
        $totalStudents = Enrollment::whereIn('course_id', $courseIds)
            ->distinct('student_id')
            ->count('student_id');

        // New students this month
        $newStudentsThisMonth = Enrollment::whereIn('course_id', $courseIds)
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->distinct('student_id')
            ->count('student_id');

        // Total revenue (from order items for teacher's courses where order is paid)
        $totalRevenue = OrderItem::whereIn('course_id', $courseIds)
            ->whereHas('order', function ($query) {
                $query->where('payment_status', 'paid');
            })
            ->sum('total');

        // Revenue this month
        $revenueThisMonth = OrderItem::whereIn('course_id', $courseIds)
            ->whereHas('order', function ($query) {
                $query->where('payment_status', 'paid');
            })
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('total');

        // Average rating from reviews
        $averageRating = Review::whereIn('course_id', $courseIds)->avg('rating') ?? 0;
        $totalReviews = Review::whereIn('course_id', $courseIds)->count();

        // Recent enrollments (last 10)
        $recentEnrollments = Enrollment::whereIn('course_id', $courseIds)
            ->with(['student.user', 'course'])
            ->latest()
            ->take(10)
            ->get();

        // Top courses by enrollment
        $topCourses = Course::where('teacher_id', $teacherId)
            ->withCount('enrollments')
            ->orderByDesc('enrollments_count')
            ->take(5)
            ->get();

        return view('teacher.dashboard', compact(
            'teacher',
            'totalCourses',
            'publishedCourses',
            'totalStudents',
            'newStudentsThisMonth',
            'totalRevenue',
            'revenueThisMonth',
            'averageRating',
            'totalReviews',
            'recentEnrollments',
            'topCourses',
        ));
    }
}
