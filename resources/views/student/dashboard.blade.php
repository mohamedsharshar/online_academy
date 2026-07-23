@extends('layouts.student')

@section('content')
<div class="max-w-[1200px] mx-auto space-y-8 pb-10">

    <!-- Top Statistics Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        
        <!-- Wallet Card -->
        <div class="bg-white dark:bg-[#131E32] rounded-3xl p-6 border border-gray-100 dark:border-slate-800 shadow-sm flex items-center gap-4 hover:-translate-y-1 transition-transform">
            <div class="w-14 h-14 rounded-2xl bg-green-100 dark:bg-green-500/10 text-green-500 flex items-center justify-center text-2xl shrink-0">
                <i class="fa-solid fa-wallet"></i>
            </div>
            <div>
                <p class="text-slate-500 dark:text-slate-400 text-sm font-bold mb-1">رصيد المحفظة</p>
                <h3 class="text-2xl font-black dark:text-white">{{ number_format($walletBalance, 0) }} <span class="text-sm font-bold text-slate-400">ج.م</span></h3>
            </div>
        </div>

        <!-- Completed Courses Card -->
        <div class="bg-white dark:bg-[#131E32] rounded-3xl p-6 border border-gray-100 dark:border-slate-800 shadow-sm flex items-center gap-4 hover:-translate-y-1 transition-transform">
            <div class="w-14 h-14 rounded-2xl bg-primary/10 text-primary flex items-center justify-center text-2xl shrink-0">
                <i class="fa-solid fa-graduation-cap"></i>
            </div>
            <div>
                <p class="text-slate-500 dark:text-slate-400 text-sm font-bold mb-1">الكورسات المكتملة</p>
                <h3 class="text-2xl font-black dark:text-white">{{ $completedCoursesCount }} <span class="text-sm font-bold text-slate-400">كورسات</span></h3>
            </div>
        </div>

        <!-- Points Card -->
        <div class="bg-white dark:bg-[#131E32] rounded-3xl p-6 border border-gray-100 dark:border-slate-800 shadow-sm flex items-center gap-4 hover:-translate-y-1 transition-transform sm:col-span-2 lg:col-span-1">
            <div class="w-14 h-14 rounded-2xl bg-purple-100 dark:bg-purple-500/10 text-purple-500 flex items-center justify-center text-2xl shrink-0">
                <i class="fa-solid fa-star"></i>
            </div>
            <div>
                <p class="text-slate-500 dark:text-slate-400 text-sm font-bold mb-1">نقاط التميز</p>
                <h3 class="text-2xl font-black dark:text-white">{{ $points }} <span class="text-sm font-bold text-slate-400">نقطة</span></h3>
            </div>
        </div>

    </div>

    <!-- Continue Learning Section -->
    <div>
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-black dark:text-white">مواصلة التعلم</h3>
            <a href="{{ route('student.my-courses') }}" class="text-sm font-bold text-primary hover:underline">عرض الكل</a>
        </div>
        
        @if($activeEnrollment && $activeEnrollment->course)
            <div class="bg-white dark:bg-[#131E32] rounded-3xl border border-gray-100 dark:border-slate-800 shadow-sm overflow-hidden flex flex-col md:flex-row items-center gap-6 p-4 md:p-6 hover:border-primary/30 transition-colors group">
                
                <!-- Course Thumbnail -->
                <div class="w-full md:w-64 h-40 bg-slate-200 dark:bg-slate-700 rounded-2xl overflow-hidden relative shrink-0">
                    <img src="{{ $activeEnrollment->course->thumbnail ? asset('storage/'.$activeEnrollment->course->thumbnail) : 'https://placehold.co/600x400/1e293b/ffffff?text='.urlencode($activeEnrollment->course->title) }}" alt="Course" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <a href="{{ route('student.course.learn', $activeEnrollment->course->slug) }}" class="absolute inset-0 bg-black/40 flex items-center justify-center group/play">
                        <div class="w-12 h-12 bg-primary text-white rounded-full flex items-center justify-center pl-1 shadow-lg backdrop-blur-md group-hover/play:scale-110 transition-transform">
                            <i class="fa-solid fa-play text-xl"></i>
                        </div>
                    </a>
                </div>
                
                <!-- Course Info -->
                <div class="flex-1 w-full flex flex-col justify-between h-full py-2">
                    <div>
                        <div class="flex justify-between items-start mb-2">
                            <span class="text-xs font-bold text-primary bg-primary/10 px-3 py-1.5 rounded-lg">{{ $activeEnrollment->course->subject->name ?? 'مادة عامة' }}</span>
                            <span class="text-xs font-bold text-slate-500 dark:text-slate-400"><i class="fa-regular fa-clock ml-1"></i> متبقي دقيقة</span>
                        </div>
                        <a href="{{ route('student.course.learn', $activeEnrollment->course->slug) }}" class="hover:underline">
                            <h4 class="text-xl font-black dark:text-white mt-2 mb-1">{{ $activeEnrollment->course->title }}</h4>
                        </a>
                        <p class="text-sm font-medium text-slate-500 dark:text-slate-400 mb-6">الدرس الحالي: {{ $activeEnrollment->current_lesson_id ? 'متابعة الدرس' : 'ابدأ التعلم الآن' }}</p>
                    </div>
                    
                    <!-- Progress Bar -->
                    <div>
                        <div class="flex justify-between text-xs font-bold text-slate-600 dark:text-slate-300 mb-2">
                            <span>اكتمل {{ $activeEnrollment->progress ?? 0 }}%</span>
                        </div>
                        <div class="w-full bg-slate-100 dark:bg-slate-800 rounded-full h-2.5 overflow-hidden">
                            <div class="bg-primary h-full rounded-full" style="width: {{ $activeEnrollment->progress ?? 0 }}%"></div>
                        </div>
                    </div>
                </div>

            </div>
        @else
            <div class="bg-white dark:bg-[#131E32] rounded-3xl border border-gray-100 dark:border-slate-800 shadow-sm p-8 text-center">
                <div class="w-16 h-16 bg-slate-100 dark:bg-slate-800 text-slate-400 rounded-full flex items-center justify-center text-3xl mx-auto mb-4">
                    <i class="fa-solid fa-book-open"></i>
                </div>
                <h4 class="text-lg font-bold dark:text-white mb-2">لا توجد كورسات نشطة حالياً</h4>
                <p class="text-sm text-slate-500 mb-6">ابدأ رحلتك التعليمية الآن واكتشف الكورسات المتاحة</p>
                <a href="{{ route('courses') }}" class="bg-primary text-white font-bold py-2.5 px-6 rounded-xl inline-block shadow-lg shadow-primary/30 hover:-translate-y-0.5 transition-transform">تصفح الكورسات</a>
            </div>
        @endif
    </div>

    <!-- Two Columns Section: Tasks & Announcements -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mt-8">
        
        <!-- Upcoming Tasks (Exams/Assignments) -->
        <div>
            <h3 class="text-xl font-black dark:text-white mb-4">المهام المطلوبة</h3>
            <div class="bg-white dark:bg-[#131E32] rounded-3xl border border-gray-100 dark:border-slate-800 shadow-sm overflow-hidden flex flex-col gap-px bg-gray-100 dark:bg-slate-800">
                
                <!-- Task 1: Exam -->
                <div class="p-5 bg-white dark:bg-[#131E32] flex items-center justify-between hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors group cursor-pointer">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-red-100 dark:bg-red-500/10 text-red-500 flex items-center justify-center text-xl shrink-0">
                            <i class="fa-solid fa-stopwatch"></i>
                        </div>
                        <div>
                            <p class="font-black dark:text-white text-base">امتحان شامل على الباب الأول</p>
                            <p class="text-xs font-bold text-slate-500 mt-1">الفيزياء • <span class="text-red-500">ينتهي غداً 11:59 م</span></p>
                        </div>
                    </div>
                    <button class="bg-red-50 text-red-500 dark:bg-red-500/10 hover:bg-red-500 hover:text-white text-sm font-bold px-4 py-2 rounded-xl transition-colors shadow-sm">ابدأ الآن</button>
                </div>

                <!-- Task 2: Assignment -->
                <div class="p-5 bg-white dark:bg-[#131E32] flex items-center justify-between hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors group cursor-pointer">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-primary/10 text-primary flex items-center justify-center text-xl shrink-0">
                            <i class="fa-solid fa-file-arrow-up"></i>
                        </div>
                        <div>
                            <p class="font-black dark:text-white text-base">تسليم واجب الغلاف المائي</p>
                            <p class="text-xs font-bold text-slate-500 mt-1">العلوم المتكاملة • متبقي 3 أيام</p>
                        </div>
                    </div>
                    <button class="bg-primary/10 text-primary hover:bg-primary hover:text-white text-sm font-bold px-4 py-2 rounded-xl transition-colors shadow-sm">تسليم</button>
                </div>

            </div>
        </div>

        <!-- Platform Announcements -->
        <div>
            <h3 class="text-xl font-black dark:text-white mb-4">إعلانات هامة</h3>
            <div class="bg-gradient-to-br from-primary to-blue-500 rounded-3xl p-6 text-white shadow-lg shadow-primary/20 relative overflow-hidden">
                <!-- Abstract decorative icon -->
                <i class="fa-solid fa-bullhorn absolute -left-6 -bottom-6 text-9xl text-white/10 rotate-[-15deg]"></i>
                
                <div class="relative z-10">
                    <span class="bg-white/20 px-3 py-1 rounded-lg text-xs font-bold backdrop-blur-md border border-white/20">تنبيه إداري</span>
                    
                    <h4 class="text-2xl font-black mt-4 mb-2">تحديث جدول المراجعات النهائية</h4>
                    
                    <p class="text-sm font-medium opacity-90 leading-relaxed mb-6">
                        تم إضافة مواعيد بث مباشر جديدة لمراجعة مادة الفيزياء مع الأستاذ أحمد الدميري. يرجى الاطلاع على الجدول الجديد لتنظيم وقتك.
                    </p>
                    
                    <button class="bg-white text-primary px-6 py-2.5 rounded-xl font-bold text-sm shadow-sm hover:bg-gray-50 hover:-translate-y-0.5 transition-all w-max">
                        عرض الجدول
                    </button>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection
