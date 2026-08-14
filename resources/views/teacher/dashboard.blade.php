<x-teacher-layout>
    <div class="space-y-6">
        
        <!-- Welcome Message -->
        <div class="bg-gradient-to-l from-primary/10 to-primary/5 dark:from-primary/20 dark:to-transparent p-6 rounded-3xl border border-primary/20 flex flex-col md:flex-row items-center justify-between gap-6">
            <div>
                <h1 class="text-2xl font-black text-slate-800 dark:text-white mb-2">مرحباً بك في لوحة تحكم المعلم، أ. {{ explode(' ', auth()->user()->name)[0] }}! 🌟</h1>
                <p class="text-slate-600 dark:text-slate-400 font-bold">هنا يمكنك إدارة كورساتك، متابعة أرباحك، والتواصل مع طلابك بكل سهولة.</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('teacher.courses') }}" class="bg-primary hover:bg-primaryHover text-white px-6 py-2.5 rounded-xl font-bold shadow-lg shadow-primary/30 transition-all flex items-center gap-2">
                    <i class="fa-solid fa-plus"></i> كورس جديد
                </a>
                <a href="{{ route('teacher.students') }}" class="bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:text-primary dark:hover:text-primary px-6 py-2.5 rounded-xl font-bold shadow-sm border border-slate-200 dark:border-slate-700 transition-all flex items-center gap-2">
                    <i class="fa-solid fa-users"></i> طلابي
                </a>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            
            <!-- Stat 1: Revenue -->
            <div class="bg-white dark:bg-darkSurface p-6 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-sm relative overflow-hidden group">
                <div class="absolute top-0 right-0 w-24 h-24 bg-primary/5 rounded-bl-full -z-10 group-hover:scale-110 transition-transform"></div>
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <p class="text-slate-500 dark:text-slate-400 text-sm font-bold mb-1">إجمالي الأرباح</p>
                        <h3 class="text-3xl font-black text-slate-800 dark:text-white">{{ number_format($totalRevenue, 0) }} <span class="text-sm text-slate-500">ج.م</span></h3>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-primary/10 text-primary flex items-center justify-center text-xl">
                        <i class="fa-solid fa-wallet"></i>
                    </div>
                </div>
                <div class="flex items-center gap-2 text-sm">
                    <span class="text-emerald-500 font-bold flex items-center gap-1"><i class="fa-solid fa-arrow-trend-up"></i> {{ number_format($revenueThisMonth, 0) }} ج.م</span>
                    <span class="text-slate-400">هذا الشهر</span>
                </div>
            </div>

            <!-- Stat 2: Students -->
            <div class="bg-white dark:bg-darkSurface p-6 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-sm relative overflow-hidden group">
                <div class="absolute top-0 right-0 w-24 h-24 bg-indigo-500/5 rounded-bl-full -z-10 group-hover:scale-110 transition-transform"></div>
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <p class="text-slate-500 dark:text-slate-400 text-sm font-bold mb-1">إجمالي الطلاب</p>
                        <h3 class="text-3xl font-black text-slate-800 dark:text-white">{{ $totalStudents }}</h3>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-indigo-500/10 text-indigo-500 flex items-center justify-center text-xl">
                        <i class="fa-solid fa-users"></i>
                    </div>
                </div>
                <div class="flex items-center gap-2 text-sm">
                    <span class="text-emerald-500 font-bold flex items-center gap-1"><i class="fa-solid fa-arrow-trend-up"></i> {{ $newStudentsThisMonth }}</span>
                    <span class="text-slate-400">طالب جديد هذا الشهر</span>
                </div>
            </div>

            <!-- Stat 3: Courses -->
            <div class="bg-white dark:bg-darkSurface p-6 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-sm relative overflow-hidden group">
                <div class="absolute top-0 right-0 w-24 h-24 bg-amber-500/5 rounded-bl-full -z-10 group-hover:scale-110 transition-transform"></div>
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <p class="text-slate-500 dark:text-slate-400 text-sm font-bold mb-1">الكورسات النشطة</p>
                        <h3 class="text-3xl font-black text-slate-800 dark:text-white">{{ $publishedCourses }} <span class="text-base text-slate-400 font-bold">/ {{ $totalCourses }}</span></h3>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-amber-500/10 text-amber-500 flex items-center justify-center text-xl">
                        <i class="fa-solid fa-layer-group"></i>
                    </div>
                </div>
                <div class="flex items-center gap-2 text-sm">
                    <a href="{{ route('teacher.courses') }}" class="text-primary hover:underline font-bold">عرض الكورسات</a>
                </div>
            </div>

            <!-- Stat 4: Rating -->
            <div class="bg-white dark:bg-darkSurface p-6 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-sm relative overflow-hidden group">
                <div class="absolute top-0 right-0 w-24 h-24 bg-rose-500/5 rounded-bl-full -z-10 group-hover:scale-110 transition-transform"></div>
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <p class="text-slate-500 dark:text-slate-400 text-sm font-bold mb-1">التقييم العام</p>
                        <h3 class="text-3xl font-black text-slate-800 dark:text-white">{{ number_format($averageRating, 1) }}</h3>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-rose-500/10 text-rose-500 flex items-center justify-center text-xl">
                        <i class="fa-solid fa-star"></i>
                    </div>
                </div>
                <div class="flex items-center gap-2 text-sm">
                    @php $fullStars = floor($averageRating); $hasHalf = ($averageRating - $fullStars) >= 0.5; @endphp
                    <div class="flex items-center gap-1 text-amber-400">
                        @for($i = 0; $i < $fullStars; $i++)
                            <i class="fa-solid fa-star"></i>
                        @endfor
                        @if($hasHalf)
                            <i class="fa-solid fa-star-half-stroke"></i>
                        @endif
                        @for($i = $fullStars + ($hasHalf ? 1 : 0); $i < 5; $i++)
                            <i class="fa-regular fa-star"></i>
                        @endfor
                    </div>
                    <span class="text-slate-400">({{ $totalReviews }} تقييم)</span>
                </div>
            </div>

        </div>

        <!-- Recent Enrollments & Top Courses -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <!-- Recent Enrollments -->
            <div class="lg:col-span-2 bg-white dark:bg-darkSurface rounded-3xl border border-slate-100 dark:border-slate-800 shadow-sm overflow-hidden flex flex-col">
                <div class="p-6 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
                    <h3 class="text-lg font-bold text-slate-800 dark:text-white">أحدث الاشتراكات</h3>
                    <a href="{{ route('teacher.students') }}" class="text-sm font-bold text-primary hover:underline">عرض الكل</a>
                </div>
                
                @if($recentEnrollments->count() > 0)
                    <div class="divide-y divide-slate-50 dark:divide-slate-800">
                        @foreach($recentEnrollments as $enrollment)
                            <div class="px-6 py-4 flex items-center justify-between hover:bg-slate-50/50 dark:hover:bg-slate-800/30 transition-colors">
                                <div class="flex items-center gap-4">
                                    <img src="{{ $enrollment->student?->user?->avatar ? asset('storage/' . $enrollment->student->user->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode($enrollment->student?->user?->name ?? 'طالب') . '&background=4DB8C8&color=fff&size=40' }}" 
                                         alt="" class="w-10 h-10 rounded-full object-cover border-2 border-slate-100 dark:border-slate-700">
                                    <div>
                                        <p class="font-bold text-slate-800 dark:text-white text-sm">{{ $enrollment->student?->user?->name ?? 'طالب' }}</p>
                                        <p class="text-xs text-slate-500 font-medium">{{ $enrollment->course?->title ?? 'كورس' }}</p>
                                    </div>
                                </div>
                                <div class="text-left">
                                    <span class="text-xs text-slate-400 font-medium">{{ $enrollment->created_at?->diffForHumans() }}</span>
                                    <div class="mt-1">
                                        <div class="w-20 bg-slate-100 dark:bg-slate-800 rounded-full h-1.5">
                                            <div class="bg-primary h-1.5 rounded-full" style="width: {{ $enrollment->progress ?? 0 }}%"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="p-6 flex-1 flex flex-col items-center justify-center text-center">
                        <div class="w-24 h-24 bg-slate-50 dark:bg-slate-800 rounded-full flex items-center justify-center mb-4">
                            <i class="fa-solid fa-user-graduate text-4xl text-slate-300 dark:text-slate-600"></i>
                        </div>
                        <h4 class="font-bold text-slate-700 dark:text-slate-300 mb-2">لا توجد اشتراكات جديدة</h4>
                        <p class="text-sm text-slate-500 max-w-sm">بمجرد اشتراك الطلاب في كورساتك، ستظهر بياناتهم هنا لمتابعتهم والتواصل معهم.</p>
                    </div>
                @endif
            </div>

            <!-- Top Courses -->
            <div class="bg-white dark:bg-darkSurface rounded-3xl border border-slate-100 dark:border-slate-800 shadow-sm overflow-hidden flex flex-col">
                <div class="p-6 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
                    <h3 class="text-lg font-bold text-slate-800 dark:text-white">أفضل الكورسات</h3>
                    <a href="{{ route('teacher.courses') }}" class="text-sm font-bold text-primary hover:underline">الكل</a>
                </div>
                
                @if($topCourses->count() > 0)
                    <div class="divide-y divide-slate-50 dark:divide-slate-800">
                        @foreach($topCourses as $course)
                            <div class="px-6 py-4 flex items-center gap-4 hover:bg-slate-50/50 dark:hover:bg-slate-800/30 transition-colors">
                                <div class="w-12 h-12 rounded-xl overflow-hidden bg-slate-100 dark:bg-slate-800 shrink-0">
                                    @if($course->thumbnail)
                                        <img src="{{ asset('storage/' . $course->thumbnail) }}" alt="" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-slate-400">
                                            <i class="fa-solid fa-play"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="font-bold text-slate-800 dark:text-white text-sm truncate">{{ $course->title }}</p>
                                    <div class="flex items-center gap-3 mt-1">
                                        <span class="text-xs text-slate-500 flex items-center gap-1">
                                            <i class="fa-solid fa-users text-[10px]"></i> {{ $course->enrollments_count }}
                                        </span>
                                        <span class="text-xs {{ $course->status === 'published' ? 'text-emerald-500' : 'text-amber-500' }} font-bold">
                                            {{ $course->status === 'published' ? 'منشور' : 'مسودة' }}
                                        </span>
                                    </div>
                                </div>
                                <a href="{{ route('teacher.courses.curriculum', $course->id) }}" class="text-primary hover:bg-primary/10 w-8 h-8 rounded-lg flex items-center justify-center transition-colors shrink-0">
                                    <i class="fa-solid fa-arrow-left text-sm"></i>
                                </a>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="p-6 flex-1 flex flex-col items-center justify-center text-center">
                        <div class="w-20 h-20 bg-slate-50 dark:bg-slate-800 rounded-full flex items-center justify-center mb-4">
                            <i class="fa-solid fa-layer-group text-3xl text-slate-300 dark:text-slate-600"></i>
                        </div>
                        <h4 class="font-bold text-slate-700 dark:text-slate-300 mb-2">لا توجد كورسات بعد</h4>
                        <a href="{{ route('teacher.courses') }}" class="text-primary hover:underline text-sm font-bold mt-2">أنشئ كورسك الأول</a>
                    </div>
                @endif
            </div>
        </div>

    </div>
</x-teacher-layout>
