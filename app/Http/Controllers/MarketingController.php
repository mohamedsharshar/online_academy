<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MarketingController extends Controller
{
    public function home()
    {
        return view('landing.home');
    }

    public function about()
    {
        return view('landing.about');
    }

    public function teachers()
    {
        $teachers = \App\Models\Teacher::with('user')->where('status', 1)->get();
        return view('landing.teachers', compact('teachers'));
    }

    public function teacherProfile(\App\Models\User $user)
    {
        $teacher = \App\Models\Teacher::with('user')->where('user_id', $user->id)->where('status', 1)->firstOrFail();
        
        $courses = \App\Models\Course::with(['teacher', 'subject', 'grade', 'category'])
            ->where('teacher_id', $user->id)
            ->where('status', \App\Enums\CourseStatus::PUBLISHED)
            ->latest()
            ->get();
            
        return view('landing.teacher-profile', compact('teacher', 'courses'));
    }

    public function courseShow($slug)
    {
        $course = \App\Models\Course::where('slug', $slug)
            ->where('status', \App\Enums\CourseStatus::PUBLISHED)
            ->with(['teacher', 'subject', 'grade', 'sections.lessons'])
            ->firstOrFail();
            
        return view('landing.course-show', compact('course'));
    }

    public function pricing()
    {
        return view('landing.pricing');
    }

    public function faq()
    {
        return view('landing.faq');
    }

    public function blog()
    {
        return view('landing.blog');
    }

    public function contact()
    {
        return view('landing.contact');
    }

    public function terms()
    {
        return view('landing.legal', ['page' => 'terms']);
    }

    public function privacy()
    {
        return view('landing.legal', ['page' => 'privacy']);
    }
}