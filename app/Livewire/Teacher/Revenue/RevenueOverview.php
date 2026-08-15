<?php

namespace App\Livewire\Teacher\Revenue;

use App\Models\Course;
use App\Models\OrderItem;
use Livewire\Component;
use Carbon\Carbon;

class RevenueOverview extends Component
{
    public $dateRange = 'all';

    public function render()
    {
        $teacherId = \App\Models\Teacher::where('user_id', auth()->id())->value('id');
        $teacherCourseIds = Course::where('teacher_id', $teacherId)->pluck('id');
        
        $query = OrderItem::whereHas('order', function($q) {
                $q->where('payment_status', 'paid');
            })
            ->whereIn('course_id', $teacherCourseIds)
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('courses', 'order_items.course_id', '=', 'courses.id')
            ->select('order_items.*', 'courses.title as course_title', 'orders.created_at as order_date', 'courses.price as course_price');

        if ($this->dateRange === 'this_month') {
            $query->whereMonth('orders.created_at', Carbon::now()->month)
                  ->whereYear('orders.created_at', Carbon::now()->year);
        } elseif ($this->dateRange === 'last_month') {
            $query->whereMonth('orders.created_at', Carbon::now()->subMonth()->month)
                  ->whereYear('orders.created_at', Carbon::now()->subMonth()->year);
        } elseif ($this->dateRange === 'last_3_months') {
            $query->where('orders.created_at', '>=', Carbon::now()->subMonths(3));
        }

        $orderItems = $query->get();

        $totalRevenue = $orderItems->sum(function($item) {
            return $item->price ?? $item->course_price ?? 0;
        });

        $thisMonthRevenue = OrderItem::whereHas('order', function($q) {
                $q->where('payment_status', 'paid')
                  ->whereMonth('created_at', Carbon::now()->month)
                  ->whereYear('created_at', Carbon::now()->year);
            })
            ->whereIn('course_id', $teacherCourseIds)
            ->join('courses', 'order_items.course_id', '=', 'courses.id')
            ->get()
            ->sum(function($item) {
                return $item->price ?? $item->course_price ?? 0;
            });

        $revenuePerCourse = $orderItems->groupBy('course_id')->map(function($items) {
            $course = $items->first();
            return [
                'id' => $course->course_id,
                'title' => $course->course_title,
                'sales' => $items->count(),
                'revenue' => $items->sum(function($item) { return $item->price ?? $item->course_price ?? 0; })
            ];
        })->sortByDesc('revenue')->values();

        $activeCoursesEarning = $revenuePerCourse->count();
        $avgPerCourse = $activeCoursesEarning > 0 ? $totalRevenue / $activeCoursesEarning : 0;

        return view('livewire.teacher.revenue.revenue-overview', [
            'totalRevenue' => $totalRevenue,
            'thisMonthRevenue' => $thisMonthRevenue,
            'activeCoursesEarning' => $activeCoursesEarning,
            'avgPerCourse' => $avgPerCourse,
            'revenuePerCourse' => $revenuePerCourse
        ])->layout('layouts.teacher');
    }
}
