@extends('layouts.marketing')

@section('content')
    <header class="bg-darkSurface text-white pt-12 pb-24 lg:pt-16 lg:pb-32 relative overflow-hidden border-b border-slate-800 mt-[-1px]">
        <!-- Background Elements -->
        <div class="absolute inset-0 z-0 opacity-20">
            <div class="absolute -top-32 -right-32 w-96 h-96 bg-primary rounded-full blur-[100px]"></div>
        </div>

        <div class="max-w-[1300px] mx-auto px-4 sm:px-6 lg:px-8 relative z-10 grid grid-cols-1 lg:grid-cols-3 gap-12">
            
            <!-- Hero Content -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Back Button -->
                <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('courses') }}" class="inline-flex items-center gap-2 text-white bg-white/10 hover:bg-white/20 px-4 py-2 rounded-xl transition-colors font-bold w-fit mb-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    رجوع
                </a>

                <!-- Breadcrumb -->
                <div class="flex items-center gap-2 text-sm text-primary font-bold">
                    <a href="{{ route('courses') }}" class="hover:text-white transition-colors">الكورسات</a>
                    <span class="text-slate-500">/</span>
                    @if($course->grade)
                    <a href="{{ route('courses', ['grades[]' => $course->grade_id]) }}" class="hover:text-white transition-colors">{{ $course->grade->name }}</a>
                    <span class="text-slate-500">/</span>
                    @endif
                    @if($course->subject)
                    <span class="text-slate-300">{{ $course->subject->name }}</span>
                    @endif
                </div>

                <!-- Title & Description -->
                <h1 class="text-4xl md:text-5xl font-black leading-tight">{{ $course->title }}</h1>
                <p class="text-lg text-slate-300 font-medium leading-relaxed max-w-2xl">
                    {{ $course->short_description }}
                </p>

                <!-- Stats & Rating -->
                <div class="flex flex-wrap items-center gap-6 text-sm font-bold text-slate-300">
                    <!-- Rating (Hidden for now until implemented) -->
                    <!--
                    <div class="flex items-center gap-1 text-yellow-400">
                        <span class="text-lg">4.9</span>
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="..."></path></svg>
                        <span class="text-slate-400 font-medium ml-1">(0 تقييم)</span>
                    </div>
                    -->
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        <span>{{ $course->enrollments()->count() }} طالب مسجل</span>
                    </div>
                </div>

                <!-- Instructor Meta -->
                <div class="flex items-center gap-3 pt-2">
                    @if($course->teacher && $course->teacher->avatar)
                        <img src="{{ asset('storage/' . $course->teacher->avatar) }}" alt="{{ $course->teacher->name }}" class="w-10 h-10 rounded-full object-cover border-2 border-primary/50">
                    @else
                        <div class="w-10 h-10 rounded-full bg-slate-700 flex items-center justify-center border-2 border-primary/50">
                            <svg class="w-5 h-5 text-slate-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path></svg>
                        </div>
                    @endif
                    <div>
                        <p class="text-xs text-slate-400 font-medium">مقدم الكورس</p>
                        <p class="text-sm font-bold text-white hover:text-primary transition-colors cursor-pointer">أ. {{ $course->teacher->name ?? 'غير محدد' }}</p>
                    </div>
                </div>
            </div>
            
            <!-- Empty column for layout (Sticky card will overlap here on large screens) -->
            <div class="hidden lg:block"></div>
        </div>
    </header>

    <section class="max-w-[1300px] mx-auto px-4 sm:px-6 lg:px-8 relative -mt-10 pb-20">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Right Column: Main Course Details -->
            <div class="lg:col-span-2 space-y-10 mt-10 lg:mt-0">
                
                <!-- Course Description -->
                <div class="bg-white dark:bg-darkSurface border border-slate-200 dark:border-slate-800 rounded-3xl p-6 md:p-8 shadow-sm">
                    <h2 class="text-2xl font-black mb-6 text-textColor dark:text-white">تفاصيل ومحتوى الكورس</h2>
                    <div class="prose prose-slate dark:prose-invert max-w-none prose-p:leading-relaxed prose-headings:font-black">
                        {!! $course->full_description ?? 'لم يتم إضافة تفاصيل كاملة بعد.' !!}
                    </div>
                </div>

                <!-- Course Curriculum (Accordion) -->
                @if($course->sections && $course->sections->count() > 0)
                <div>
                    <h2 class="text-2xl font-black mb-6 text-textColor dark:text-white">محتوى الكورس</h2>
                    <div class="flex justify-between text-sm font-bold text-slate-500 mb-4 px-2">
                        <span>{{ $course->sections->count() }} فصول</span>
                    </div>

                    <div class="border border-slate-200 dark:border-slate-800 rounded-3xl overflow-hidden bg-white dark:bg-darkSurface shadow-sm" x-data="{ activeAccordion: 0 }">
                        
                        @foreach($course->sections as $index => $section)
                        <div class="border-b border-slate-200 dark:border-slate-800 last:border-0">
                            <button @click="activeAccordion = activeAccordion === {{ $index }} ? null : {{ $index }}" class="w-full bg-slate-50 dark:bg-slate-800/50 hover:bg-slate-100 dark:hover:bg-slate-800 px-6 py-4 flex items-center justify-between transition-colors">
                                <div class="flex items-center gap-3">
                                    <svg class="w-4 h-4 text-slate-400 transition-transform" :class="activeAccordion === {{ $index }} ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                    <span class="font-black text-slate-700 dark:text-slate-200">{{ $section->title }}</span>
                                </div>
                                <span class="text-xs font-bold text-slate-500">{{ $section->lessons->count() }} دروس</span>
                            </button>
                            
                            <div x-show="activeAccordion === {{ $index }}" x-collapse class="px-6 py-2 bg-white dark:bg-darkSurface" style="display: none;">
                                @if($section->lessons && $section->lessons->count() > 0)
                                    @foreach($section->lessons as $lesson)
                                    <div class="flex items-center justify-between py-3 border-b border-slate-100 dark:border-slate-800/50 last:border-0">
                                        <div class="flex items-center gap-3 text-sm">
                                            <svg class="w-4 h-4 text-primary" fill="currentColor" viewBox="0 0 20 20"><path d="M2 6a2 2 0 012-2h6a2 2 0 012 2v8a2 2 0 01-2-2H4a2 2 0 01-2-2V6zM14.553 7.106A1 1 0 0014 8v4a1 1 0 00.553.894l2 1A1 1 0 0018 13V7a1 1 0 00-1.447-.894l-2 1z"></path></svg>
                                            <span class="font-bold text-slate-600 dark:text-slate-300 hover:text-primary transition-colors cursor-pointer">{{ $lesson->title }}</span>
                                        </div>
                                    </div>
                                    @endforeach
                                @else
                                    <p class="text-sm text-slate-500 py-3">لا توجد دروس في هذا الفصل.</p>
                                @endif
                            </div>
                        </div>
                        @endforeach

                    </div>
                </div>
                @endif

                <!-- Instructor Info -->
                @if($course->teacher)
                <div>
                    <h2 class="text-2xl font-black mb-6 text-textColor dark:text-white">عن المدرس</h2>
                    <div class="bg-white dark:bg-darkSurface border border-slate-200 dark:border-slate-800 rounded-3xl p-6 md:p-8 shadow-sm">
                        <div class="flex flex-col md:flex-row gap-6 items-start">
                            @if($course->teacher->avatar)
                                <img src="{{ asset('storage/' . $course->teacher->avatar) }}" alt="أ. {{ $course->teacher->name }}" class="w-24 h-24 md:w-32 md:h-32 rounded-full object-cover border-4 border-slate-50 dark:border-darkBg shrink-0">
                            @else
                                <div class="w-24 h-24 md:w-32 md:h-32 rounded-full border-4 border-slate-50 dark:border-darkBg shrink-0 bg-slate-200 dark:bg-slate-700 flex items-center justify-center">
                                    <svg class="w-12 h-12 text-slate-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path></svg>
                                </div>
                            @endif
                            <div>
                                <h3 class="text-xl font-black text-textColor dark:text-white mb-1">أ. {{ $course->teacher->name }}</h3>
                                <p class="text-sm font-bold text-primary mb-4">أستاذ المادة</p>
                                
                                <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed font-medium">
                                    {{ $course->teacher->bio ?? 'لا يوجد نبذة تعريفية.' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

            </div>

            <!-- Left Column: Sticky Checkout Sidebar -->
            <div class="lg:col-span-1">
                <div class="bg-white dark:bg-darkSurface border border-slate-200 dark:border-slate-800 rounded-[2rem] shadow-xl overflow-hidden sticky top-28 z-20">
                    
                    <!-- Video Preview / Thumbnail -->
                    <div class="relative w-full aspect-video bg-slate-800 group border-b border-slate-200 dark:border-slate-800">
                        @if($course->display_image_url)
                        <img src="{{ $course->display_image_url }}" alt="Preview" class="w-full h-full object-cover">
                        @else
                        <div class="w-full h-full flex items-center justify-center text-slate-500">بدون غلاف</div>
                        @endif
                    </div>

                    <!-- Pricing & CTA -->
                    <div class="p-6 md:p-8">
                        @if($course->is_free)
                            <div class="mb-6">
                                <span class="text-4xl font-black text-emerald-500">مجانـاً</span>
                            </div>
                        @else
                            <div class="flex items-end gap-3 mb-6">
                                <span class="text-4xl font-black text-textColor dark:text-white">{{ number_format($course->final_price, 0) }} <span class="text-xl font-bold text-slate-400">ج.م</span></span>
                                @if($course->has_discount)
                                <span class="text-lg font-bold text-slate-400 line-through mb-1">{{ number_format($course->price, 0) }} ج.م</span>
                                <span class="bg-rose-500/10 text-rose-500 text-xs font-bold px-2.5 py-1 rounded-full mb-1">وفر {{ rtrim(rtrim(number_format($course->discount, 2), '0'), '.') }}%</span>
                                @endif
                            </div>
                            @if($course->has_discount)
                            <div class="flex items-center gap-2 text-rose-500 text-sm font-bold mb-6">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                خصم {{ rtrim(rtrim(number_format($course->discount, 2), '0'), '.') }}% متاح لفترة محدودة! (وفرت {{ number_format($course->discount_amount, 0) }} ج.م)
                            </div>
                            @endif
                        @endif

                        <div class="mb-6">
                            <livewire:cart.add-to-cart :course="$course" />
                        </div>

                        <!-- Course Includes -->
                        <div class="space-y-4 pt-6 border-t border-slate-100 dark:border-slate-800">
                            <!--
                            <h4 class="font-bold text-textColor dark:text-white">هذا الكورس يتضمن:</h4>
                            <div class="flex items-center gap-3 text-sm text-slate-600 dark:text-slate-300 font-bold">
                                <svg class="w-5 h-5 text-primary shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                                وصول مدى الحياة
                            </div>
                            <div class="flex items-center gap-3 text-sm text-slate-600 dark:text-slate-300 font-bold">
                                <svg class="w-5 h-5 text-primary shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                                جودة فيديو عالية HD
                            </div>
                            <div class="flex items-center gap-3 text-sm text-slate-600 dark:text-slate-300 font-bold">
                                <svg class="w-5 h-5 text-primary shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                شهادة إتمام متاحة
                            </div>
                            -->
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </section>
@endsection
