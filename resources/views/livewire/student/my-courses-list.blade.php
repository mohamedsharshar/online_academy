<div class="max-w-[1200px] mx-auto space-y-8 pb-10 relative">
    <!-- Loading Overlay -->
    <div wire:loading class="absolute inset-0 z-50 bg-gray-50/50 dark:bg-[#080C14]/50 backdrop-blur-sm rounded-3xl flex items-center justify-center">
        <div class="w-12 h-12 border-4 border-primary border-t-transparent rounded-full animate-spin"></div>
    </div>

    <!-- Header & Filters -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-black dark:text-white mb-2 flex items-center gap-3">كورساتي <i class="fa-solid fa-graduation-cap text-primary"></i></h1>
            <p class="text-slate-500 dark:text-slate-400 font-medium">تابع تقدمك في التعلم واستكمل دراستك</p>
        </div>

        <div class="flex items-center gap-2 bg-white dark:bg-[#131E32] p-1.5 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm">
            <a href="{{ route('student.my-courses', ['filter' => 'all']) }}" wire:click.prevent="$set('filter', 'all')" class="px-6 py-2 rounded-xl text-sm font-bold transition-all {{ $filter === 'all' ? 'bg-primary text-white shadow-md shadow-primary/20' : 'text-slate-600 dark:text-slate-400 hover:bg-gray-50 dark:hover:bg-slate-800' }}">الكل</a>
            <a href="{{ route('student.my-courses', ['filter' => 'active']) }}" wire:click.prevent="$set('filter', 'active')" class="px-6 py-2 rounded-xl text-sm font-bold transition-all {{ $filter === 'active' ? 'bg-primary text-white shadow-md shadow-primary/20' : 'text-slate-600 dark:text-slate-400 hover:bg-gray-50 dark:hover:bg-slate-800' }}">قيد الدراسة</a>
            <a href="{{ route('student.my-courses', ['filter' => 'completed']) }}" wire:click.prevent="$set('filter', 'completed')" class="px-6 py-2 rounded-xl text-sm font-bold transition-all {{ $filter === 'completed' ? 'bg-primary text-white shadow-md shadow-primary/20' : 'text-slate-600 dark:text-slate-400 hover:bg-gray-50 dark:hover:bg-slate-800' }}">المكتملة</a>
        </div>
    </div>

    <!-- Courses Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($enrollments as $enrollment)
            <div wire:key="enrollment-{{ $enrollment->id }}" class="bg-white dark:bg-[#131E32] rounded-3xl border border-gray-100 dark:border-slate-800 shadow-sm overflow-hidden flex flex-col hover:-translate-y-1 transition-transform group">
                <!-- Thumbnail -->
                <div class="h-48 bg-slate-200 dark:bg-slate-700 relative overflow-hidden shrink-0">
                    @php $img = $enrollment->course->thumbnail ?? $enrollment->course->cover; @endphp
                    <img src="{{ $img ? asset('storage/'.$img) : 'https://placehold.co/600x400/1e293b/ffffff?text=Course+Cover' }}" alt="{{ $enrollment->course->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">

                    @if($enrollment->status === 'completed')
                        <div class="absolute top-4 right-4 bg-green-500 text-white text-xs font-bold px-3 py-1.5 rounded-xl shadow-lg backdrop-blur-md flex items-center gap-1.5">
                            <i class="fa-solid fa-check-circle"></i> مكتمل
                        </div>
                    @endif
                </div>

                <!-- Info -->
                <div class="p-6 flex-1 flex flex-col justify-between">
                    <div>
                        <span class="text-xs font-bold text-primary bg-primary/10 px-3 py-1.5 rounded-lg mb-3 inline-block">{{ $enrollment->course->subject->name ?? 'مادة عامة' }}</span>
                        <h3 class="text-lg font-black dark:text-white mb-2 line-clamp-2">{{ $enrollment->course->title }}</h3>
                    </div>

                    <div class="mt-4">
                        <div class="flex justify-between text-xs font-bold text-slate-600 dark:text-slate-300 mb-2">
                            <span>اكتمل {{ $enrollment->progress ?? 0 }}%</span>
                        </div>
                        <div class="w-full bg-slate-100 dark:bg-slate-800 rounded-full h-2 overflow-hidden mb-6">
                            <div class="bg-primary h-full rounded-full transition-all duration-1000" style="width: {{ $enrollment->progress ?? 0 }}%"></div>
                        </div>

                        @if($enrollment->status === 'completed')
                            <a href="{{ route('student.course.learn', $enrollment->course->slug) }}" class="block w-full text-center bg-green-50 hover:bg-green-100 text-green-600 dark:bg-green-500/10 dark:hover:bg-green-500/20 dark:text-green-500 font-bold py-3 rounded-xl transition-colors">
                                <i class="fa-solid fa-certificate ml-2"></i> مراجعة الكورس
                            </a>
                        @else
                            <a href="{{ route('student.course.learn', $enrollment->course->slug) }}" class="block w-full text-center bg-primary text-white hover:bg-primary/90 font-bold py-3 rounded-xl shadow-md shadow-primary/20 hover:-translate-y-0.5 transition-all">
                                <i class="fa-solid fa-play ml-2"></i> مواصلة التعلم
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white dark:bg-[#131E32] rounded-3xl border border-gray-100 dark:border-slate-800 shadow-sm p-12 text-center flex flex-col items-center justify-center">
                <div class="w-20 h-20 bg-slate-50 dark:bg-slate-800 text-slate-400 rounded-full flex items-center justify-center text-4xl mb-4">
                    <i class="fa-solid fa-photo-film"></i>
                </div>
                <h3 class="text-xl font-black dark:text-white mb-2">لا توجد كورسات هنا</h3>
                <p class="text-slate-500 font-medium mb-6 max-w-sm">لم تقم بالاشتراك في أي كورس بعد في هذا القسم.</p>
                @if($filter !== 'all')
                    <button wire:click="$set('filter', 'all')" class="text-primary font-bold hover:underline">عرض كل الكورسات</button>
                @else
                    <a href="{{ route('courses') }}" class="bg-primary text-white font-bold py-3 px-8 rounded-xl inline-block shadow-lg shadow-primary/30 hover:-translate-y-0.5 transition-transform">تصفح الكورسات المتاحة</a>
                @endif
            </div>
        @endforelse
    </div>
</div>
