<div class="flex flex-col h-screen w-full bg-gray-50 dark:bg-darkBg text-slate-800 dark:text-slate-200">
    <!-- Header -->
    <header class="h-16 bg-white dark:bg-darkCard border-b border-gray-200 dark:border-darkBorder flex items-center justify-between px-6 shrink-0 z-20 shadow-sm transition-colors">
        <div class="flex items-center gap-4">
            <a href="{{ route('student.my-courses') }}" class="text-slate-500 dark:text-slate-400 hover:text-slate-800 dark:hover:text-white transition-colors p-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800" title="العودة لكورساتي">
                <i class="fa-solid fa-arrow-right"></i>
            </a>
            <div class="w-px h-6 bg-gray-200 dark:bg-darkBorder"></div>
            <div>
                <h1 class="text-sm md:text-base font-bold text-slate-900 dark:text-white line-clamp-1">{{ $course->title }}</h1>
                @if($activeLesson)
                    <p class="text-xs text-primary mt-0.5 line-clamp-1">{{ $activeLesson->title }}</p>
                @endif
            </div>
        </div>
        
        <div class="flex items-center gap-4">
            <!-- Progress -->
            <div class="hidden md:flex items-center gap-3">
                <div class="text-xs font-bold text-slate-600 dark:text-slate-300">
                    <i class="fa-solid fa-trophy text-yellow-500 ml-1"></i>
                    {{ number_format($enrollment->progress, 0) }}% مكتمل
                </div>
                <div class="w-32 bg-slate-200 dark:bg-slate-800 rounded-full h-2 overflow-hidden">
                    <div class="bg-primary h-full rounded-full transition-all duration-500" style="width: {{ $enrollment->progress }}%"></div>
                </div>
            </div>

            <div class="w-px h-6 bg-gray-200 dark:bg-darkBorder hidden md:block mx-2"></div>

            <!-- Theme Toggle Switch -->
            <button class="toggle-switch flex-shrink-0" @click="toggleTheme()" aria-label="Toggle Dark Mode">
                <div class="toggle-ball flex items-center justify-center">
                    <i class="fa-solid fa-sun text-yellow-500 text-[10px]" x-show="!isDark"></i>
                    <i class="fa-solid fa-moon text-white text-[10px]" x-show="isDark" x-cloak></i>
                </div>
            </button>

        </div>
    </header>

    <!-- Main Player Area -->
    <div class="flex-1 flex flex-col md:flex-row overflow-hidden relative" x-data="{ sidebarOpen: false }">
        
        <!-- Video/Content Area -->
        <main class="flex-1 flex flex-col relative h-full bg-slate-100 dark:bg-black overflow-y-auto">
            
            @if($activeLesson)
                <div class="w-full bg-slate-100 dark:bg-black flex items-center justify-center relative shadow-sm dark:shadow-2xl">
                    <div class="w-full max-w-5xl mx-auto aspect-video relative bg-black shadow-2xl">
                        @if($activeLesson->lesson_type === 'video' && $activeLesson->video)
                            <!-- Generic YouTube Embed for Demo -->
                            @php
                                $youtubeId = '';
                                $isLocalMp4 = false;
                                $videoUrl = $activeLesson->video->video_url;
                                if (preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $videoUrl, $match)) {
                                    $youtubeId = $match[1];
                                } elseif (str_ends_with(strtolower($videoUrl), '.mp4') || str_starts_with($videoUrl, '/videos/')) {
                                    $isLocalMp4 = true;
                                }
                            @endphp
                            
                            @if($youtubeId)
                                <iframe class="absolute top-0 left-0 w-full h-full" src="https://www.youtube.com/embed/{{ $youtubeId }}?rel=0&modestbranding=1&autohide=1&showinfo=0&controls=1" frameborder="0" allowfullscreen></iframe>
                            @elseif($isLocalMp4)
                                <video class="absolute top-0 left-0 w-full h-full outline-none" controls controlsList="nodownload">
                                    <source src="{{ asset($videoUrl) }}" type="video/mp4">
                                    متصفحك لا يدعم تشغيل الفيديو.
                                </video>
                            @else
                                <div class="text-center text-slate-500 absolute inset-0 flex flex-col items-center justify-center">
                                    <i class="fa-brands fa-youtube text-6xl mb-4 text-slate-700"></i>
                                    <p>رابط الفيديو غير مدعوم حالياً</p>
                                </div>
                            @endif
                        @else
                            <!-- Text/PDF Content Placeholder -->
                            <div class="p-8 w-full h-full bg-white dark:bg-darkCard overflow-y-auto">
                                <h2 class="text-2xl font-bold mb-4 text-slate-900 dark:text-white">{{ $activeLesson->title }}</h2>
                                <div class="prose dark:prose-invert max-w-none text-slate-700 dark:text-slate-300">
                                    {{ $activeLesson->description ?? 'لا يوجد محتوى نصي لهذا الدرس.' }}
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Action Bar Below Video -->
                <div class="bg-white dark:bg-darkCard border-b border-gray-200 dark:border-darkBorder p-4 flex flex-col sm:flex-row items-center justify-between gap-4 shrink-0 transition-colors">
                    <div class="flex items-center gap-3">
                        <button class="w-10 h-10 rounded-full bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 flex items-center justify-center transition-colors tooltip" title="ملاحظاتي">
                            <i class="fa-regular fa-note-sticky text-slate-500 dark:text-slate-300"></i>
                        </button>
                        <button class="w-10 h-10 rounded-full bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 flex items-center justify-center transition-colors tooltip" title="سؤال وجواب">
                            <i class="fa-regular fa-comments text-slate-500 dark:text-slate-300"></i>
                        </button>
                    </div>

                    <div class="flex items-center gap-3 w-full sm:w-auto">
                        @if(!in_array($activeLesson->id, $completedLessonIds))
                            <button wire:click="markAsCompleted({{ $activeLesson->id }})" class="flex-1 sm:flex-none bg-primary hover:bg-primaryDark text-white px-6 py-2.5 rounded-xl font-bold transition-colors flex items-center justify-center gap-2">
                                <i class="fa-solid fa-check"></i> اكتمال ومتابعة
                            </button>
                        @else
                            <button wire:click="goToNextLesson({{ $activeLesson->id }})" class="flex-1 sm:flex-none bg-slate-200 dark:bg-slate-800 hover:bg-slate-300 dark:hover:bg-slate-700 text-slate-800 dark:text-white px-6 py-2.5 rounded-xl font-bold transition-colors flex items-center justify-center gap-2">
                                التالي <i class="fa-solid fa-arrow-left mr-2"></i>
                            </button>
                        @endif
                    </div>
                </div>

                <!-- Tabs Area (Overview, Resources) -->
                <div class="p-6 md:p-8 bg-gray-50 dark:bg-darkBg flex-1 transition-colors">
                    <div class="max-w-4xl mx-auto">
                        <h3 class="text-xl font-black mb-4 text-slate-900 dark:text-white">عن هذا الدرس</h3>
                        <p class="text-slate-600 dark:text-slate-400 leading-relaxed text-sm md:text-base">
                            {{ $activeLesson->description ?? 'لا يوجد وصف متاح.' }}
                        </p>
                    </div>
                </div>
            @else
                <div class="flex-1 flex items-center justify-center bg-gray-50 dark:bg-darkBg text-slate-500 flex-col transition-colors">
                    <i class="fa-solid fa-film text-6xl mb-4 text-slate-300 dark:text-slate-700"></i>
                    <p class="text-lg">برجاء اختيار درس للبدء</p>
                </div>
            @endif
        </main>

        <!-- Sidebar Mobile Toggle -->
        <button @click="sidebarOpen = !sidebarOpen" class="md:hidden absolute bottom-6 right-6 w-14 h-14 bg-primary text-white rounded-full shadow-lg flex items-center justify-center z-40">
            <i class="fa-solid fa-list-ul text-xl"></i>
        </button>

        <!-- Overlay for Mobile -->
        <div x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 bg-black/60 z-30 md:hidden" style="display: none;" x-transition></div>

        <!-- Sidebar (Course Content) -->
        <aside :class="sidebarOpen ? 'translate-x-0' : 'translate-x-full'" class="fixed md:relative top-0 right-0 h-full w-80 bg-white dark:bg-darkCard border-r border-gray-200 dark:border-darkBorder flex flex-col shrink-0 z-40 transition-transform duration-300 md:translate-x-0 shadow-2xl md:shadow-none">
            <div class="p-4 border-b border-gray-200 dark:border-darkBorder flex items-center justify-between bg-white dark:bg-darkCard sticky top-0 z-10 shrink-0 transition-colors">
                <h3 class="font-black text-slate-900 dark:text-white text-lg">محتوى الكورس</h3>
                <button @click="sidebarOpen = false" class="md:hidden text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white">
                    <i class="fa-solid fa-xmark text-xl"></i>
                </button>
            </div>
            
            <div class="flex-1 overflow-y-auto no-scrollbar">
                @foreach($sections as $section)
                    <div x-data="{ expanded: true }" class="border-b border-gray-100 dark:border-darkBorder/50 last:border-0">
                        <button @click="expanded = !expanded" class="w-full flex items-center justify-between p-4 bg-slate-50 dark:bg-slate-800/20 hover:bg-slate-100 dark:hover:bg-slate-800/50 transition-colors text-right">
                            <div>
                                <h4 class="font-bold text-sm text-slate-800 dark:text-slate-200">{{ $section->title }}</h4>
                                <p class="text-xs text-slate-500 mt-1">{{ $section->lessons->count() }} دروس</p>
                            </div>
                            <i class="fa-solid fa-chevron-down text-slate-400 dark:text-slate-500 text-xs transition-transform" :class="expanded ? 'rotate-180' : ''"></i>
                        </button>
                        
                        <div x-show="expanded" x-collapse>
                            <div class="py-2">
                                @foreach($section->lessons as $lesson)
                                    @php
                                        $isActive = $activeLesson && $activeLesson->id === $lesson->id;
                                        $isCompleted = in_array($lesson->id, $completedLessonIds);
                                    @endphp
                                    <a href="#" wire:click.prevent="$set('activeLesson', {{ $lesson->id }})" class="flex items-start gap-3 py-3 px-4 transition-colors hover:bg-slate-50 dark:hover:bg-slate-800/40 relative {{ $isActive ? 'bg-primary/5 dark:bg-primary/10 before:absolute before:right-0 before:top-0 before:bottom-0 before:w-1 before:bg-primary' : '' }}">
                                        
                                        <!-- Status Icon -->
                                        <div class="shrink-0 mt-0.5">
                                            @if($isCompleted)
                                                <div class="w-5 h-5 rounded-full bg-green-500/20 text-green-500 flex items-center justify-center border border-green-500/30">
                                                    <i class="fa-solid fa-check text-[10px]"></i>
                                                </div>
                                            @else
                                                <div class="w-5 h-5 rounded-full border border-slate-600 flex items-center justify-center {{ $isActive ? 'border-primary text-primary' : 'text-slate-500' }}">
                                                    @if($lesson->lesson_type === 'video')
                                                        <i class="fa-solid fa-play text-[8px] ml-0.5"></i>
                                                    @elseif($lesson->lesson_type === 'pdf')
                                                        <i class="fa-solid fa-file-pdf text-[10px]"></i>
                                                    @else
                                                        <i class="fa-regular fa-file-lines text-[10px]"></i>
                                                    @endif
                                                </div>
                                            @endif
                                        </div>

                                        <!-- Title -->
                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm font-bold truncate {{ $isActive ? 'text-primary' : ($isCompleted ? 'text-slate-400 dark:text-slate-300' : 'text-slate-600 dark:text-slate-400') }}">
                                                {{ $lesson->title }}
                                            </p>
                                            <div class="flex items-center gap-2 mt-1 text-[11px] text-slate-500">
                                                @if($lesson->lesson_type === 'video')
                                                    <i class="fa-solid fa-clock"></i> {{ $lesson->duration ?? 0 }} دقيقة
                                                @endif
                                            </div>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </aside>
    </div>

    <!-- Success Message Toast -->
    @if (session()->has('message'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" class="fixed bottom-6 left-6 z-50 bg-green-500 text-white px-6 py-3 rounded-xl shadow-lg flex items-center gap-3 font-bold" x-transition>
            <i class="fa-solid fa-circle-check text-xl"></i>
            {{ session('message') }}
        </div>
    @endif
</div>
