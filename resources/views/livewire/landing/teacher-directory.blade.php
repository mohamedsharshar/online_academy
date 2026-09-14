<div>
    <!-- Page Header (Professional Banner) -->
    <header class="relative py-16 lg:py-24 overflow-hidden bg-white dark:bg-darkSurface border-b border-slate-200 dark:border-slate-800/50 transition-colors duration-300">
        <!-- Abstract Background Elements -->
        <div class="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none z-0">
            <div class="absolute -top-32 -right-32 w-[30rem] h-[30rem] bg-primary/5 dark:bg-primary/10 rounded-full blur-3xl"></div>
            <div class="absolute -bottom-32 -left-32 w-[30rem] h-[30rem] bg-blue-500/5 dark:bg-blue-500/10 rounded-full blur-3xl"></div>
        </div>

        <div class="max-w-[1300px] mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
            <!-- Title -->
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-black text-textColor dark:text-white mb-6 tracking-tight">نخبة المدرسين</h1>
            
            <!-- Subtitle -->
            <p class="text-lg md:text-xl text-slate-600 dark:text-slate-300 font-medium max-w-3xl mx-auto leading-relaxed">
                تعلم مع أفضل الكفاءات التعليمية المتخصصة لضمان تفوقك الأكاديمي.
            </p>
        </div>
    </header>

    <!-- Main Directory Section -->
    <section class="py-12 relative z-20" x-data="{ sidebarOpen: false }">
        <div class="max-w-[1300px] mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Mobile Filter Toggle Button -->
            <div class="lg:hidden mb-6">
                <button @click="sidebarOpen = !sidebarOpen" class="w-full bg-white dark:bg-darkSurface border border-slate-200 dark:border-slate-700 text-textColor dark:text-white font-bold py-3.5 rounded-xl flex items-center justify-center gap-2 shadow-sm transition-all hover:bg-slate-50 dark:hover:bg-slate-800">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
                    تصفية وبحث المدرسين
                </button>
            </div>

            <div class="flex flex-col lg:flex-row gap-8">
                
                <!-- Left Sidebar: Filters -->
                <aside :class="sidebarOpen ? 'block' : 'hidden'" class="lg:block w-full lg:w-1/4 shrink-0 space-y-6">
                    
                    <!-- Search Filter -->
                    <div class="bg-white dark:bg-darkSurface p-5 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm relative">
                        <input wire:model.live.debounce.300ms="searchQuery" type="text" placeholder="ابحث باسم المدرس..." class="w-full bg-slate-50 dark:bg-darkBg border border-slate-200 dark:border-slate-700 rounded-xl py-3 pr-12 pl-10 text-sm text-textColor dark:text-white focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors font-bold">
                        <svg class="w-4 h-4 absolute top-1/2 right-5 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        
                        <!-- Loading Indicator -->
                        <div wire:loading wire:target="searchQuery" class="absolute top-1/2 left-4 -translate-y-1/2">
                            <svg class="animate-spin h-4 w-4 text-primary" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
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
                            </label>
                            @endforeach
                        </div>
                    </div>

                </aside>

                <!-- Right Content: Teachers Grid -->
                <div class="w-full lg:w-3/4">
                    
                    <!-- Sorting Bar -->
                    <div class="flex flex-col sm:flex-row justify-between items-center mb-6 bg-white dark:bg-darkSurface p-4 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm gap-4">
                        <p class="font-bold text-slate-500 dark:text-slate-400">
                            تم العثور على <span class="text-primary font-black">{{ $teachers->total() }}</span> مدرس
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
                                <option value="highest_rated">الأعلى تقييماً</option>
                                <option value="most_experienced">الأكثر خبرة</option>
                            </select>
                        </div>
                    </div>

                    <!-- Teachers Grid -->
                    @if($teachers->count() > 0)
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 relative" wire:loading.class="opacity-50" wire:target="searchQuery, selectedSubjects, sortField">
                        @foreach($teachers as $teacher)
                        <a href="{{ route('teacher.profile', $teacher->user->id) }}" class="block h-full">
                            <div class="bg-lightBg dark:bg-darkBg rounded-3xl p-8 text-center shadow-sm hover:shadow-xl hover:-translate-y-2 transition-all duration-300 cursor-pointer border border-slate-100 dark:border-slate-800 h-full flex flex-col">
                                <div class="relative w-28 h-28 mx-auto mb-6 flex-shrink-0">
                                    <img src="{{ $teacher->user->avatar_url ?? 'https://ui-avatars.com/api/?name='.urlencode($teacher->user->name).'&color=7F9CF5&background=EBF4FF' }}" alt="{{ $teacher->user->name }}" class="w-full h-full rounded-full object-cover border-4 border-white dark:border-darkSurface shadow-lg">
                                    @if($teacher->rating && $teacher->rating >= 4.5)
                                        <div class="absolute bottom-0 right-0 bg-yellow-400 text-white rounded-full p-1 border-2 border-white dark:border-darkSurface" title="مدرس متميز">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                        </div>
                                    @endif
                                </div>
                                <h3 class="text-xl font-bold mb-1">{{ $teacher->user->name }}</h3>
                                <p class="text-sm text-primary font-medium mb-4">{{ $teacher->specialization ?? 'مدرس' }}</p>
                                
                                @if($teacher->bio)
                                    <p class="text-xs text-slate-500 dark:text-slate-400 line-clamp-2 mt-auto">
                                        {{ $teacher->bio }}
                                    </p>
                                @endif
                            </div>
                        </a>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="mt-12" dir="ltr">
                        {{ $teachers->links(data: ['scrollTo' => false]) }}
                    </div>
                    @else
                    
                    <!-- Empty State -->
                    <div class="bg-white dark:bg-darkSurface rounded-3xl border border-slate-200 dark:border-slate-800 shadow-sm p-12 flex flex-col items-center justify-center text-center">
                        <div class="w-24 h-24 bg-slate-100 dark:bg-slate-800 rounded-full flex items-center justify-center mb-6">
                            <svg class="w-12 h-12 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        </div>
                        <h3 class="text-2xl font-black text-textColor dark:text-white mb-2">لا يوجد مدرسين مطابقين!</h3>
                        <p class="text-slate-500 dark:text-slate-400 mb-6 max-w-md">لم نتمكن من العثور على أي مدرس يطابق معايير البحث التي اخترتها. جرب إزالة بعض الفلاتر.</p>
                        <button wire:click="$set('searchQuery', ''); $set('selectedSubjects', [])" class="bg-primary text-white hover:bg-primaryHover font-bold py-3 px-6 rounded-xl transition-colors shadow-sm">
                            إعادة ضبط الفلاتر
                        </button>
                    </div>

                    @endif

                </div>
            </div>

        </div>
    </section>

</div>
