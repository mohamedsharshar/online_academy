<div>
    <!-- Page Header (Professional Banner) -->
    <header class="relative py-16 lg:py-24 overflow-hidden bg-white dark:bg-darkSurface border-b border-slate-200 dark:border-slate-800/50 transition-colors duration-300">
        <!-- Abstract Background Elements -->
        <div class="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none z-0">
            <div class="absolute -top-32 -right-32 w-[30rem] h-[30rem] bg-primary/5 dark:bg-primary/10 rounded-full blur-3xl"></div>
            <div class="absolute -bottom-32 -left-32 w-[30rem] h-[30rem] bg-blue-500/5 dark:bg-blue-500/10 rounded-full blur-3xl"></div>
        </div>

        <div class="max-w-[1300px] mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
            <!-- Badge -->
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-primary/10 border border-primary/20 text-primary text-sm font-bold mb-6 shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477-4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                الكتالوج التعليمي
            </div>
            
            <!-- Title -->
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-black text-textColor dark:text-white mb-6 tracking-tight">جميع الكورسات</h1>
            
            <!-- Subtitle -->
            <p class="text-lg md:text-xl text-slate-600 dark:text-slate-300 font-medium max-w-3xl mx-auto leading-relaxed">
                ابحث واستكشف الكورسات والمراجعات المتاحة على منصة مسارات، صمم باقتك وانطلق نحو التفوق بخطى ثابتة.
            </p>
        </div>
    </header>

    <!-- Main Catalog Section -->
    <section class="py-12 relative z-20" x-data="{ sidebarOpen: false }">
        <div class="max-w-[1300px] mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Mobile Filter Toggle Button -->
            <div class="lg:hidden mb-6">
                <button @click="sidebarOpen = !sidebarOpen" class="w-full bg-white dark:bg-darkSurface border border-slate-200 dark:border-slate-700 text-textColor dark:text-white font-bold py-3.5 rounded-xl flex items-center justify-center gap-2 shadow-sm transition-all hover:bg-slate-50 dark:hover:bg-slate-800">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
                    تصفية وبحث الكورسات
                </button>
            </div>

            <div class="flex flex-col lg:flex-row gap-8">
                
                <!-- Left Sidebar: Filters -->
                <aside :class="sidebarOpen ? 'block' : 'hidden'" class="lg:block w-full lg:w-1/4 shrink-0 space-y-6">
                    
                    <!-- Search Filter -->
                    <div class="bg-white dark:bg-darkSurface p-5 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm relative">
                        <input wire:model.live.debounce.300ms="searchQuery" type="text" placeholder="ابحث عن كورس أو مادة..." class="w-full bg-slate-50 dark:bg-darkBg border border-slate-200 dark:border-slate-700 rounded-xl py-3 pr-12 pl-10 text-sm text-textColor dark:text-white focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors font-bold">
                        <svg class="w-4 h-4 absolute top-1/2 right-5 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        
                        <!-- Loading Indicator -->
                        <div wire:loading wire:target="searchQuery" class="absolute top-1/2 left-4 -translate-y-1/2">
                            <svg class="animate-spin h-4 w-4 text-primary" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </div>
                    </div>

                    <!-- Filter Group: Grade -->
                    <div class="bg-white dark:bg-darkSurface p-5 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm">
                        <h3 class="font-black text-lg mb-4 text-textColor dark:text-white flex items-center justify-between border-b border-slate-100 dark:border-slate-800 pb-3">
                            المرحلة الدراسية
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </h3>
                        <div class="space-y-3 max-h-48 overflow-y-auto custom-scrollbar pr-1">
                            <label class="flex items-center gap-3 cursor-pointer group">
                                <div class="relative flex items-center">
                                    <button type="button" wire:click="$set('selectedGrades', [])" class="peer sr-only"></button>
                                    <div class="w-5 h-5 border-2 border-slate-300 dark:border-slate-600 rounded transition-all flex items-center justify-center {{ empty($selectedGrades) ? 'bg-primary border-primary' : 'bg-white dark:bg-darkBg' }}">
                                        <svg class="w-3 h-3 text-white stroke-white transition-opacity {{ empty($selectedGrades) ? 'opacity-100' : 'opacity-0' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                    </div>
                                </div>
                                <span class="text-sm font-bold transition-colors {{ empty($selectedGrades) ? 'text-primary' : 'text-slate-600 dark:text-slate-300 group-hover:text-primary' }}">الكل</span>
                            </label>
                            @foreach($grades as $grade)
                            <label wire:key="grade-{{ $grade->id }}" class="flex items-center gap-3 cursor-pointer group">
                                <div class="relative flex items-center">
                                    <input type="checkbox" wire:model.live="selectedGrades" value="{{ $grade->id }}" class="peer sr-only" />
                                    <div class="w-5 h-5 border-2 border-slate-300 dark:border-slate-600 rounded bg-white dark:bg-darkBg peer-checked:bg-primary peer-checked:border-primary dark:peer-checked:bg-primary dark:peer-checked:border-primary peer-checked:[&>svg]:opacity-100 transition-all flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white stroke-white opacity-0 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                    </div>
                                </div>
                                <span class="text-sm font-bold text-slate-600 dark:text-slate-300 group-hover:text-primary transition-colors">{{ $grade->name }}</span>
                                <span class="mr-auto text-xs text-slate-400 font-bold bg-slate-100 dark:bg-darkBg px-2 py-0.5 rounded-md">{{ $grade->courses_count }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Filter Group: Category -->
                    <div class="bg-white dark:bg-darkSurface p-5 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm">
                        <h3 class="font-black text-lg mb-4 text-textColor dark:text-white flex items-center justify-between border-b border-slate-100 dark:border-slate-800 pb-3">
                            الأقسام
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </h3>
                        <div class="space-y-3 max-h-48 overflow-y-auto custom-scrollbar pr-1">
                            <label class="flex items-center gap-3 cursor-pointer group">
                                <div class="relative flex items-center">
                                    <button type="button" wire:click="$set('selectedCategories', [])" class="peer sr-only"></button>
                                    <div class="w-5 h-5 border-2 border-slate-300 dark:border-slate-600 rounded transition-all flex items-center justify-center {{ empty($selectedCategories) ? 'bg-primary border-primary' : 'bg-white dark:bg-darkBg' }}">
                                        <svg class="w-3 h-3 text-white stroke-white transition-opacity {{ empty($selectedCategories) ? 'opacity-100' : 'opacity-0' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                    </div>
                                </div>
                                <span class="text-sm font-bold transition-colors {{ empty($selectedCategories) ? 'text-primary' : 'text-slate-600 dark:text-slate-300 group-hover:text-primary' }}">الكل</span>
                            </label>
                            @foreach($categories as $category)
                            <label wire:key="category-{{ $category->id }}" class="flex items-center gap-3 cursor-pointer group">
                                <div class="relative flex items-center">
                                    <input type="checkbox" wire:model.live="selectedCategories" value="{{ $category->id }}" class="peer sr-only" />
                                    <div class="w-5 h-5 border-2 border-slate-300 dark:border-slate-600 rounded bg-white dark:bg-darkBg peer-checked:bg-primary peer-checked:border-primary dark:peer-checked:bg-primary dark:peer-checked:border-primary peer-checked:[&>svg]:opacity-100 transition-all flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white stroke-white opacity-0 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                    </div>
                                </div>
                                <span class="text-sm font-bold text-slate-600 dark:text-slate-300 group-hover:text-primary transition-colors">{{ $category->name }}</span>
                                <span class="mr-auto text-xs text-slate-400 font-bold bg-slate-100 dark:bg-darkBg px-2 py-0.5 rounded-md">{{ $category->courses_count }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Filter Group: Subject -->
                    <div class="bg-white dark:bg-darkSurface p-5 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm">
                        <h3 class="font-black text-lg mb-4 text-textColor dark:text-white flex items-center justify-between border-b border-slate-100 dark:border-slate-800 pb-3">
                            المواد الدراسية
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </h3>
                        <div class="space-y-3 max-h-48 overflow-y-auto custom-scrollbar pr-1">
                            <label class="flex items-center gap-3 cursor-pointer group">
                                <div class="relative flex items-center">
                                    <button type="button" wire:click="$set('selectedSubjects', [])" class="peer sr-only"></button>
                                    <div class="w-5 h-5 border-2 border-slate-300 dark:border-slate-600 rounded transition-all flex items-center justify-center {{ empty($selectedSubjects) ? 'bg-primary border-primary' : 'bg-white dark:bg-darkBg' }}">
                                        <svg class="w-3 h-3 text-white stroke-white transition-opacity {{ empty($selectedSubjects) ? 'opacity-100' : 'opacity-0' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                    </div>
                                </div>
                                <span class="text-sm font-bold transition-colors {{ empty($selectedSubjects) ? 'text-primary' : 'text-slate-600 dark:text-slate-300 group-hover:text-primary' }}">الكل</span>
                            </label>
                            @foreach($subjects as $subject)
                            <label wire:key="subject-{{ $subject->id }}" class="flex items-center gap-3 cursor-pointer group">
                                <div class="relative flex items-center">
                                    <input type="checkbox" wire:model.live="selectedSubjects" value="{{ $subject->id }}" class="peer sr-only" />
                                    <div class="w-5 h-5 border-2 border-slate-300 dark:border-slate-600 rounded bg-white dark:bg-darkBg peer-checked:bg-primary peer-checked:border-primary dark:peer-checked:bg-primary dark:peer-checked:border-primary peer-checked:[&>svg]:opacity-100 transition-all flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white stroke-white opacity-0 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                    </div>
                                </div>
                                <span class="text-sm font-bold text-slate-600 dark:text-slate-300 group-hover:text-primary transition-colors">{{ $subject->name }}</span>
                                <span class="mr-auto text-xs text-slate-400 font-bold bg-slate-100 dark:bg-darkBg px-2 py-0.5 rounded-md">{{ $subject->courses_count }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Filter Group: Price -->
                    <div class="bg-white dark:bg-darkSurface p-5 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm">
                        <h3 class="font-black text-lg mb-4 text-textColor dark:text-white flex items-center justify-between border-b border-slate-100 dark:border-slate-800 pb-3">
                            التسعير
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </h3>
                        <div class="space-y-3">
                            <label class="flex items-center gap-3 cursor-pointer group">
                                <div class="relative flex items-center">
                                    <input type="radio" wire:model.live="priceFilter" value="all" class="peer sr-only" />
                                    <div class="w-5 h-5 border-2 border-slate-300 dark:border-slate-600 rounded-full bg-white dark:bg-darkBg peer-checked:bg-primary peer-checked:border-primary dark:peer-checked:bg-primary dark:peer-checked:border-primary transition-all flex items-center justify-center before:content-[''] before:w-2 before:h-2 before:rounded-full before:bg-white before:scale-0 peer-checked:before:scale-100 before:transition-transform">
                                    </div>
                                </div>
                                <span class="text-sm font-bold text-slate-600 dark:text-slate-300 group-hover:text-primary transition-colors">الكل</span>
                            </label>
                            <label class="flex items-center gap-3 cursor-pointer group">
                                <div class="relative flex items-center">
                                    <input type="radio" wire:model.live="priceFilter" value="paid" class="peer sr-only" />
                                    <div class="w-5 h-5 border-2 border-slate-300 dark:border-slate-600 rounded-full bg-white dark:bg-darkBg peer-checked:bg-primary peer-checked:border-primary dark:peer-checked:bg-primary dark:peer-checked:border-primary transition-all flex items-center justify-center before:content-[''] before:w-2 before:h-2 before:rounded-full before:bg-white before:scale-0 peer-checked:before:scale-100 before:transition-transform">
                                    </div>
                                </div>
                                <span class="text-sm font-bold text-slate-600 dark:text-slate-300 group-hover:text-primary transition-colors">مدفوع</span>
                            </label>
                            <label class="flex items-center gap-3 cursor-pointer group">
                                <div class="relative flex items-center">
                                    <input type="radio" wire:model.live="priceFilter" value="free" class="peer sr-only" />
                                    <div class="w-5 h-5 border-2 border-slate-300 dark:border-slate-600 rounded-full bg-white dark:bg-darkBg peer-checked:bg-primary peer-checked:border-primary dark:peer-checked:bg-primary dark:peer-checked:border-primary transition-all flex items-center justify-center before:content-[''] before:w-2 before:h-2 before:rounded-full before:bg-white before:scale-0 peer-checked:before:scale-100 before:transition-transform">
                                    </div>
                                </div>
                                <span class="text-sm font-bold text-slate-600 dark:text-slate-300 group-hover:text-primary transition-colors">مجاني</span>
                            </label>
                        </div>
                    </div>

                </aside>

                <!-- Right Content: Course Grid -->
                <div class="w-full lg:w-3/4">
                    
                    <!-- Sorting Bar -->
                    <div class="flex flex-col sm:flex-row justify-between items-center mb-6 bg-white dark:bg-darkSurface p-4 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm gap-4">
                        <p class="font-bold text-slate-500 dark:text-slate-400">
                            تم العثور على <span class="text-primary font-black">{{ $courses->total() }}</span> كورس
                        </p>
                        <div class="flex items-center gap-3 w-full sm:w-auto relative">
                            <div wire:loading wire:target="sortField" class="absolute -right-6">
                                <svg class="animate-spin h-4 w-4 text-primary" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                            </div>
                            <label class="text-sm font-bold text-slate-500 dark:text-slate-400 whitespace-nowrap">ترتيب حسب:</label>
                            <select wire:model.live="sortField" class="w-full sm:w-48 bg-slate-50 dark:bg-darkBg border border-slate-200 dark:border-slate-700 rounded-xl py-2 px-3 text-sm font-bold text-textColor dark:text-white focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors cursor-pointer appearance-none">
                                <option value="latest">الأحدث</option>
                                <option value="lowest_price">الأقل سعراً</option>
                                <option value="best_selling">الأكثر مبيعاً</option>
                            </select>
                        </div>
                    </div>

                    <!-- Courses Grid -->
                    @if($courses->count() > 0)
                    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6 relative" wire:loading.class="opacity-50" wire:target="searchQuery, selectedGrades, selectedSubjects, selectedCategories, priceFilter, sortField">
                        @foreach($courses as $course)
                        <div class="bg-white dark:bg-darkSurface rounded-3xl border border-slate-200 dark:border-slate-800 shadow-sm hover:shadow-xl hover:-translate-y-1.5 transition-all duration-300 overflow-hidden group flex flex-col relative">
                            @if($course->is_featured)
                            <div class="absolute top-4 left-4 z-10 bg-yellow-400 text-white text-xs font-bold px-3 py-1.5 rounded-lg shadow-sm">الأكثر مبيعاً</div>
                            @elseif($course->has_discount)
                            <div class="absolute top-4 left-4 z-10 bg-rose-500 text-white text-xs font-bold px-3 py-1.5 rounded-lg shadow-sm">خصم {{ rtrim(rtrim(number_format($course->discount, 2), '0'), '.') }}%</div>
                            @endif

                            <div class="relative aspect-video bg-slate-200 dark:bg-slate-800 overflow-hidden shrink-0">
                                @if($course->display_image_url)
                                <img src="{{ $course->display_image_url }}" alt="{{ $course->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 opacity-90">
                                @else
                                <div class="w-full h-full flex items-center justify-center">
                                    <svg class="w-12 h-12 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                                @endif
                            </div>

                            <div class="p-5 flex flex-col flex-grow">
                                <div class="flex items-center justify-between mb-3">
                                    @if($course->subject)
                                    <span class="bg-primary/10 text-primary text-xs font-bold px-3 py-1 rounded-md">{{ $course->subject->name }} @if($course->grade) - {{ $course->grade->name }} @endif</span>
                                    @else
                                    <span class="bg-primary/10 text-primary text-xs font-bold px-3 py-1 rounded-md">كورس عام</span>
                                    @endif
                                </div>
                                
                                <h3 class="text-lg font-black mb-2 line-clamp-2 text-textColor dark:text-white group-hover:text-primary transition-colors">
                                    <a href="{{ route('course.show', $course->slug ?? $course->id) }}" class="focus:outline-none">
                                        <span class="absolute inset-0 z-10" aria-hidden="true"></span>
                                        {{ $course->title }}
                                    </a>
                                </h3>
                                
                                <div class="mt-auto relative z-20">
                                    <div class="flex items-center gap-3 mb-4 pt-4 border-t border-slate-100 dark:border-slate-800">
                                        @if($course->teacher && $course->teacher->avatar)
                                        <img src="{{ asset('storage/' . $course->teacher->avatar) }}" alt="{{ $course->teacher->name }}" class="w-8 h-8 rounded-full object-cover">
                                        @else
                                        <div class="w-8 h-8 rounded-full bg-slate-300 flex items-center justify-center shrink-0">
                                            <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path></svg>
                                        </div>
                                        @endif
                                        <p class="text-xs font-bold text-slate-500 dark:text-slate-400">أ. {{ $course->teacher->name ?? 'غير محدد' }}</p>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        @if($course->is_free)
                                            <span class="text-xl font-black text-emerald-500">مجانـاً</span>
                                        @else
                                            <div class="flex flex-col">
                                                <span class="text-xl font-black text-textColor dark:text-white">{{ number_format($course->final_price, 0) }} <span class="text-xs font-bold text-slate-400">ج.م</span></span>
                                                @if($course->has_discount)
                                                <span class="text-xs font-medium text-slate-400 line-through">{{ number_format($course->price, 0) }} ج.م</span>
                                                @endif
                                            </div>
                                        @endif
                                        
                                        <a href="{{ route('course.show', $course->slug ?? $course->id) }}" class="{{ $course->is_free ? 'bg-primary text-white hover:bg-primaryHover' : 'bg-primary/10 text-primary hover:bg-primary hover:text-white' }} font-bold py-2 px-4 rounded-xl transition-colors text-sm shadow-sm relative z-10">
                                            {{ $course->is_free ? 'انضم الآن' : 'التفاصيل' }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="mt-12" dir="ltr">
                        {{ $courses->links(data: ['scrollTo' => false]) }}
                    </div>
                    @else
                    
                    <!-- Empty State -->
                    <div class="bg-white dark:bg-darkSurface rounded-3xl border border-slate-200 dark:border-slate-800 shadow-sm p-12 flex flex-col items-center justify-center text-center">
                        <div class="w-24 h-24 bg-slate-100 dark:bg-slate-800 rounded-full flex items-center justify-center mb-6">
                            <svg class="w-12 h-12 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <h3 class="text-2xl font-black text-textColor dark:text-white mb-2">لا توجد كورسات مطابقة!</h3>
                        <p class="text-slate-500 dark:text-slate-400 mb-6 max-w-md">لم نتمكن من العثور على أي كورسات تطابق معايير البحث والفلترة التي اخترتها. جرب إزالة بعض الفلاتر.</p>
                        <button wire:click="$set('searchQuery', ''); $set('selectedGrades', []); $set('selectedSubjects', []); $set('selectedCategories', []); $set('priceFilter', 'all')" class="bg-primary text-white hover:bg-primaryHover font-bold py-3 px-6 rounded-xl transition-colors shadow-sm">
                            إعادة ضبط الفلاتر
                        </button>
                    </div>

                    @endif

                </div>
            </div>

        </div>
    </section>

</div>
