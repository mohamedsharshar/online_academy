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
            <button id="learnDarkToggle" class="toggle-switch flex-shrink-0" aria-label="Toggle Dark Mode">
                <div class="toggle-ball flex items-center justify-center">
                    <i id="learnSunIcon" class="fa-solid fa-sun text-yellow-500 text-[10px]"></i>
                    <i id="learnMoonIcon" class="fa-solid fa-moon text-white text-[10px]" style="display:none;"></i>
                </div>
            </button>

        </div>
    </header>

    <!-- Main Player Area -->
    <div class="flex-1 flex flex-col md:flex-row overflow-hidden relative">
        
        <!-- Video/Content Area -->
        <main class="flex-1 flex flex-col relative h-full bg-slate-100 dark:bg-black overflow-y-auto">
            
            @if($activeLesson)
                <div class="w-full bg-slate-100 dark:bg-black flex items-center justify-center relative shadow-sm dark:shadow-2xl">
                    <div class="w-full max-w-5xl mx-auto aspect-video relative bg-black shadow-2xl">
                        @if($activeLesson->lesson_type === 'video' && $activeLesson->video)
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
                        <button id="openNotesBtn" class="w-10 h-10 rounded-full bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 flex items-center justify-center transition-colors tooltip" title="ملاحظاتي">
                            <i class="fa-regular fa-note-sticky text-slate-500 dark:text-slate-300"></i>
                        </button>
                        <button id="openQaBtn" class="w-10 h-10 rounded-full bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 flex items-center justify-center transition-colors tooltip" title="سؤال وجواب">
                            <i class="fa-regular fa-comments text-slate-500 dark:text-slate-300"></i>
                        </button>
                    </div>

                    <div class="flex items-center gap-3 w-full sm:w-auto">
                        @if(!in_array($activeLesson->id, $completedLessonIds))
                            <button wire:click="markAsCompleted({{ $activeLesson->id }})" wire:loading.attr="disabled" wire:target="markAsCompleted" class="flex-1 sm:flex-none bg-primary hover:bg-primaryDark disabled:opacity-60 text-white px-6 py-2.5 rounded-xl font-bold transition-colors flex items-center justify-center gap-2">
                                <span wire:loading.remove wire:target="markAsCompleted">
                                    <i class="fa-solid fa-check"></i> اكتمال ومتابعة
                                </span>
                                <span wire:loading wire:target="markAsCompleted">
                                    <i class="fa-solid fa-spinner fa-spin"></i> جاري...
                                </span>
                            </button>
                        @else
                            <button wire:click="goToNextLesson({{ $activeLesson->id }})" wire:loading.attr="disabled" wire:target="goToNextLesson" class="flex-1 sm:flex-none bg-slate-200 dark:bg-slate-800 hover:bg-slate-300 dark:hover:bg-slate-700 disabled:opacity-60 text-slate-800 dark:text-white px-6 py-2.5 rounded-xl font-bold transition-colors flex items-center justify-center gap-2">
                                <span wire:loading.remove wire:target="goToNextLesson">
                                    التالي <i class="fa-solid fa-arrow-left mr-2"></i>
                                </span>
                                <span wire:loading wire:target="goToNextLesson">
                                    <i class="fa-solid fa-spinner fa-spin"></i> جاري...
                                </span>
                            </button>
                        @endif
                    </div>
                </div>

                <!-- Tabs Area (Overview) -->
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
        <button id="sidebarToggleBtn" class="md:hidden absolute bottom-6 right-6 w-14 h-14 bg-primary text-white rounded-full shadow-lg flex items-center justify-center z-40">
            <i class="fa-solid fa-list-ul text-xl"></i>
        </button>

        <!-- Overlay for Mobile Sidebar -->
        <div id="sidebarOverlay" class="fixed inset-0 bg-black/60 z-30 md:hidden hidden" style="display: none;"></div>

        <!-- Sidebar (Course Content) -->
        <aside id="courseSidebar" class="fixed md:relative top-0 right-0 h-full w-80 bg-white dark:bg-darkCard border-r border-gray-200 dark:border-darkBorder flex flex-col shrink-0 z-40 transition-transform duration-300 md:translate-x-0 shadow-2xl md:shadow-none translate-x-full">
            <div class="p-4 border-b border-gray-200 dark:border-darkBorder flex items-center justify-between bg-white dark:bg-darkCard sticky top-0 z-10 shrink-0 transition-colors">
                <h3 class="font-black text-slate-900 dark:text-white text-lg">محتوى الكورس</h3>
                <button id="closeSidebarBtn" class="md:hidden text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white">
                    <i class="fa-solid fa-xmark text-xl"></i>
                </button>
            </div>
            
            <div class="flex-1 overflow-y-auto form-scrollbar">
                @foreach($sections as $sectionIndex => $section)
                    <div class="border-b border-gray-100 dark:border-darkBorder/50 last:border-0">
                        <button onclick="toggleSection(this)" class="section-toggle w-full flex items-center justify-between p-4 bg-slate-50 dark:bg-slate-800/20 hover:bg-slate-100 dark:hover:bg-slate-800/50 transition-colors text-right">
                            <div>
                                <h4 class="font-bold text-sm text-slate-800 dark:text-slate-200">{{ $section->title }}</h4>
                                <p class="text-xs text-slate-500 mt-1">{{ $section->lessons->count() }} دروس</p>
                            </div>
                            <i class="fa-solid fa-chevron-down text-slate-400 dark:text-slate-500 text-xs transition-transform rotate-180"></i>
                        </button>
                        
                        <div class="section-content">
                            <div class="py-2">
                                @foreach($section->lessons as $lesson)
                                    @php
                                        $isActive = $activeLesson && $activeLesson->id === $lesson->id;
                                        $isCompleted = in_array($lesson->id, $completedLessonIds);
                                    @endphp
                                    <a href="#" wire:click.prevent="setActiveLesson({{ $lesson->id }})" class="flex items-start gap-3 py-3 px-4 transition-colors hover:bg-slate-50 dark:hover:bg-slate-800/40 relative {{ $isActive ? 'bg-primary/5 dark:bg-primary/10 before:absolute before:right-0 before:top-0 before:bottom-0 before:w-1 before:bg-primary' : '' }}">
                                        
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

        {{-- Overlay for side panels --}}
        <div id="panelOverlay" class="fixed inset-0 bg-black/50 z-40" style="display: none;"></div>

        {{-- Side Panel (Notes & Q&A) --}}
        <aside id="sidePanel" class="fixed top-0 right-0 h-full w-full sm:w-[430px] bg-white dark:bg-darkCard border-l border-gray-200 dark:border-darkBorder z-50 shadow-2xl transition-transform duration-300 flex flex-col translate-x-full">
            {{-- Panel Header --}}
            <div class="p-4 border-b border-gray-200 dark:border-darkBorder flex items-center justify-between sticky top-0 bg-white dark:bg-darkCard shrink-0">
                <h3 id="panelTitle" class="font-black text-slate-900 dark:text-white"></h3>
                <button id="closePanelBtn" class="text-slate-500 hover:text-slate-800 dark:hover:text-white w-8 h-8 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center justify-center transition-colors">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            {{-- ===== Notes Panel ===== --}}
            <div id="notesPanel" class="flex-1 overflow-y-auto p-4 space-y-4" style="display: none;">
                {{-- Note Form --}}
                <form wire:submit.prevent="saveNote" class="space-y-3">
                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-200">اكتب ملاحظة على الدرس الحالي</label>
                    <textarea wire:model.defer="noteContent" rows="4" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 p-3 focus:outline-none focus:ring-2 focus:ring-primary resize-none transition-colors" placeholder="اكتب هنا..."></textarea>
                    @error('noteContent')
                        <p class="text-xs text-red-500">{{ $message }}</p>
                    @enderror
                    <button type="submit" wire:loading.attr="disabled" wire:target="saveNote" class="bg-primary hover:bg-primaryDark disabled:opacity-60 text-white font-bold px-5 py-2 rounded-xl transition-colors flex items-center gap-2">
                        <span wire:loading.remove wire:target="saveNote">
                            <i class="fa-solid fa-floppy-disk"></i> حفظ الملاحظة
                        </span>
                        <span wire:loading wire:target="saveNote">
                            <i class="fa-solid fa-spinner fa-spin"></i> جاري الحفظ...
                        </span>
                    </button>
                </form>

                {{-- Notes List --}}
                <div class="border-t border-slate-200 dark:border-slate-700 pt-4">
                    <h4 class="font-bold text-slate-800 dark:text-slate-100 mb-3">
                        <i class="fa-solid fa-list-ul text-sm text-primary ml-1"></i>
                        آخر ملاحظاتك
                        @if($lessonNotes->count() > 0)
                            <span class="text-xs font-normal text-slate-500 mr-1">({{ $lessonNotes->count() }})</span>
                        @endif
                    </h4>
                    <div class="space-y-2 max-h-[45vh] overflow-y-auto pr-1">
                        @forelse($lessonNotes as $note)
                            <div class="rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700 p-3 group relative">
                                <p class="text-sm text-slate-700 dark:text-slate-200 whitespace-pre-wrap leading-relaxed">{{ $note->content }}</p>
                                <div class="flex items-center justify-between mt-2">
                                    <p class="text-[11px] text-slate-500">{{ $note->created_at->diffForHumans() }}</p>
                                    <button wire:click="deleteNote({{ $note->id }})" wire:confirm="هل تريد حذف هذه الملاحظة؟" class="opacity-0 group-hover:opacity-100 text-red-400 hover:text-red-500 transition-all text-xs px-2 py-1 rounded-lg hover:bg-red-50 dark:hover:bg-red-900/20">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-8">
                                <i class="fa-regular fa-note-sticky text-3xl text-slate-300 dark:text-slate-600 mb-3"></i>
                                <p class="text-sm text-slate-500">لا توجد ملاحظات محفوظة لهذا الدرس.</p>
                                <p class="text-xs text-slate-400 mt-1">اكتب ملاحظتك الأولى أعلاه!</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- ===== Q&A Panel ===== --}}
            <div id="qaPanel" class="flex-1 overflow-y-auto p-4 space-y-4" style="display: none;">
                {{-- Question Form --}}
                <form wire:submit.prevent="submitQuestion" class="space-y-3">
                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-200">اسأل سؤالك عن هذا الدرس</label>
                    <textarea wire:model.defer="questionContent" rows="4" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 p-3 focus:outline-none focus:ring-2 focus:ring-primary resize-none transition-colors" placeholder="اكتب سؤالك هنا بوضوح..."></textarea>
                    @error('questionContent')
                        <p class="text-xs text-red-500">{{ $message }}</p>
                    @enderror
                    <button type="submit" wire:loading.attr="disabled" wire:target="submitQuestion" class="bg-primary hover:bg-primaryDark disabled:opacity-60 text-white font-bold px-5 py-2 rounded-xl transition-colors flex items-center gap-2">
                        <span wire:loading.remove wire:target="submitQuestion">
                            <i class="fa-solid fa-paper-plane"></i> إرسال السؤال
                        </span>
                        <span wire:loading wire:target="submitQuestion">
                            <i class="fa-solid fa-spinner fa-spin"></i> جاري الإرسال...
                        </span>
                    </button>
                </form>

                {{-- Questions List --}}
                <div class="border-t border-slate-200 dark:border-slate-700 pt-4">
                    <h4 class="font-bold text-slate-800 dark:text-slate-100 mb-3">
                        <i class="fa-solid fa-comments text-sm text-primary ml-1"></i>
                        أسئلتك السابقة
                        @if($lessonQuestions->count() > 0)
                            <span class="text-xs font-normal text-slate-500 mr-1">({{ $lessonQuestions->count() }})</span>
                        @endif
                    </h4>
                    <div class="space-y-3 max-h-[45vh] overflow-y-auto pr-1">
                        @forelse($lessonQuestions as $qa)
                            <div class="rounded-xl border border-slate-200 dark:border-slate-700 overflow-hidden">
                                {{-- Question --}}
                                <div class="p-3 bg-slate-50 dark:bg-slate-800/60">
                                    <div class="flex items-start gap-2">
                                        <div class="w-6 h-6 rounded-full bg-primary/10 text-primary flex items-center justify-center shrink-0 mt-0.5">
                                            <i class="fa-solid fa-circle-question text-xs"></i>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm text-slate-700 dark:text-slate-200 whitespace-pre-wrap leading-relaxed">{{ $qa->question }}</p>
                                            <p class="text-[11px] text-slate-500 mt-1.5">{{ $qa->created_at->diffForHumans() }}</p>
                                        </div>
                                    </div>
                                </div>
                                {{-- Answer --}}
                                @if($qa->answer)
                                    <div class="p-3 bg-green-50/50 dark:bg-green-900/10 border-t border-slate-200 dark:border-slate-700">
                                        <div class="flex items-start gap-2">
                                            <div class="w-6 h-6 rounded-full bg-green-500/10 text-green-500 flex items-center justify-center shrink-0 mt-0.5">
                                                <i class="fa-solid fa-circle-check text-xs"></i>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <p class="text-xs font-bold text-green-600 dark:text-green-400 mb-1">إجابة المدرس</p>
                                                <p class="text-sm text-slate-700 dark:text-slate-200 whitespace-pre-wrap leading-relaxed">{{ $qa->answer }}</p>
                                                @if($qa->answered_at)
                                                    <p class="text-[11px] text-slate-500 mt-1.5">{{ $qa->answered_at->diffForHumans() }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div class="p-2.5 bg-amber-50/50 dark:bg-amber-900/10 border-t border-slate-200 dark:border-slate-700 flex items-center gap-2">
                                        <i class="fa-solid fa-clock text-amber-500 text-xs"></i>
                                        <p class="text-xs text-amber-600 dark:text-amber-400 font-bold">في انتظار رد المدرس...</p>
                                    </div>
                                @endif
                            </div>
                        @empty
                            <div class="text-center py-8">
                                <i class="fa-regular fa-comments text-3xl text-slate-300 dark:text-slate-600 mb-3"></i>
                                <p class="text-sm text-slate-500">لم تسأل أي سؤال بعد على هذا الدرس.</p>
                                <p class="text-xs text-slate-400 mt-1">اسأل سؤالك الأول أعلاه!</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </aside>
    </div>

    <!-- Toast Container -->
    <div id="toastContainer" class="fixed bottom-6 left-6 z-[100] space-y-2"></div>

    <!-- Session Flash Message (for page redirects) -->
    @if (session()->has('message'))
        <div id="flashMsg" class="fixed bottom-6 left-6 z-50 bg-green-500 text-white px-6 py-3 rounded-xl shadow-lg flex items-center gap-3 font-bold">
            <i class="fa-solid fa-circle-check text-xl"></i>
            {{ session('message') }}
        </div>
    @endif
</div>

@script
<script>
    // ============================================================
    // Dark Mode Toggle
    // ============================================================
    const darkToggle = document.getElementById('learnDarkToggle');
    const sunIcon = document.getElementById('learnSunIcon');
    const moonIcon = document.getElementById('learnMoonIcon');

    function syncDarkIcons() {
        const isDark = document.documentElement.classList.contains('dark');
        if (sunIcon) sunIcon.style.display = isDark ? 'none' : '';
        if (moonIcon) moonIcon.style.display = isDark ? '' : 'none';
    }

    syncDarkIcons();

    if (darkToggle) {
        darkToggle.addEventListener('click', function() {
            if (window.toggleTheme) {
                window.toggleTheme();
            }
            syncDarkIcons();
        });
    }

    window.addEventListener('theme-changed', syncDarkIcons);

    // ============================================================
    // Mobile Sidebar
    // ============================================================
    const sidebarToggle = document.getElementById('sidebarToggleBtn');
    const closeSidebar = document.getElementById('closeSidebarBtn');
    const sidebar = document.getElementById('courseSidebar');
    const sidebarOverlay = document.getElementById('sidebarOverlay');

    function openSidebar() {
        if (sidebar) sidebar.classList.remove('translate-x-full');
        if (sidebarOverlay) sidebarOverlay.style.display = '';
    }
    function closeSidebarFn() {
        if (sidebar) sidebar.classList.add('translate-x-full');
        if (sidebarOverlay) sidebarOverlay.style.display = 'none';
    }

    if (sidebarToggle) sidebarToggle.addEventListener('click', openSidebar);
    if (closeSidebar) closeSidebar.addEventListener('click', closeSidebarFn);
    if (sidebarOverlay) sidebarOverlay.addEventListener('click', closeSidebarFn);

    // ============================================================
    // Section Collapse/Expand
    // ============================================================
    window.toggleSection = function(btn) {
        const content = btn.nextElementSibling;
        const icon = btn.querySelector('.fa-chevron-down');
        if (!content) return;

        if (content.style.display === 'none') {
            content.style.display = '';
            if (icon) icon.classList.add('rotate-180');
        } else {
            content.style.display = 'none';
            if (icon) icon.classList.remove('rotate-180');
        }
    };

    // ============================================================
    // Side Panel (Notes & Q&A)
    // ============================================================
    const sidePanel = document.getElementById('sidePanel');
    const panelOverlay = document.getElementById('panelOverlay');
    const panelTitle = document.getElementById('panelTitle');
    const notesPanel = document.getElementById('notesPanel');
    const qaPanel = document.getElementById('qaPanel');
    const openNotesBtn = document.getElementById('openNotesBtn');
    const openQaBtn = document.getElementById('openQaBtn');
    const closePanelBtn = document.getElementById('closePanelBtn');

    function openPanel(type) {
        if (!sidePanel) return;

        // Show panel
        sidePanel.classList.remove('translate-x-full');
        if (panelOverlay) panelOverlay.style.display = '';

        if (type === 'notes') {
            if (panelTitle) panelTitle.innerHTML = '<i class="fa-regular fa-note-sticky text-primary ml-2"></i> ملاحظاتي';
            if (notesPanel) notesPanel.style.display = '';
            if (qaPanel) qaPanel.style.display = 'none';
            // Highlight active button
            if (openNotesBtn) openNotesBtn.classList.add('ring-2', 'ring-primary', 'bg-primary/10');
            if (openQaBtn) openQaBtn.classList.remove('ring-2', 'ring-primary', 'bg-primary/10');
        } else {
            if (panelTitle) panelTitle.innerHTML = '<i class="fa-regular fa-comments text-primary ml-2"></i> سؤال وجواب';
            if (notesPanel) notesPanel.style.display = 'none';
            if (qaPanel) qaPanel.style.display = '';
            // Highlight active button
            if (openQaBtn) openQaBtn.classList.add('ring-2', 'ring-primary', 'bg-primary/10');
            if (openNotesBtn) openNotesBtn.classList.remove('ring-2', 'ring-primary', 'bg-primary/10');
        }
    }

    function closePanel() {
        if (sidePanel) sidePanel.classList.add('translate-x-full');
        if (panelOverlay) panelOverlay.style.display = 'none';
        if (openNotesBtn) openNotesBtn.classList.remove('ring-2', 'ring-primary', 'bg-primary/10');
        if (openQaBtn) openQaBtn.classList.remove('ring-2', 'ring-primary', 'bg-primary/10');
    }

    if (openNotesBtn) openNotesBtn.addEventListener('click', () => openPanel('notes'));
    if (openQaBtn) openQaBtn.addEventListener('click', () => openPanel('qa'));
    if (closePanelBtn) closePanelBtn.addEventListener('click', closePanel);
    if (panelOverlay) panelOverlay.addEventListener('click', closePanel);

    // ============================================================
    // Toast Notification (Livewire event)
    // ============================================================
    $wire.on('notify', (params) => {
        const container = document.getElementById('toastContainer');
        if (!container) return;

        const data = Array.isArray(params) ? params[0] : params;
        const message = data.message || '';
        const type = data.type || 'success';

        const bgColor = type === 'error' ? 'bg-red-500' : type === 'info' ? 'bg-blue-500' : 'bg-green-500';
        const icon = type === 'error' ? 'fa-circle-xmark' : type === 'info' ? 'fa-circle-info' : 'fa-circle-check';

        const toast = document.createElement('div');
        toast.className = `${bgColor} text-white px-6 py-3 rounded-xl shadow-lg flex items-center gap-3 font-bold transition-all duration-300 opacity-0 translate-y-4`;
        toast.innerHTML = `<i class="fa-solid ${icon} text-xl"></i><span>${message}</span>`;
        container.appendChild(toast);

        requestAnimationFrame(() => {
            toast.classList.remove('opacity-0', 'translate-y-4');
        });

        setTimeout(() => {
            toast.classList.add('opacity-0', 'translate-y-4');
            setTimeout(() => toast.remove(), 300);
        }, 4000);
    });

    // ============================================================
    // Auto-hide flash message
    // ============================================================
    const flashMsg = document.getElementById('flashMsg');
    if (flashMsg) {
        setTimeout(() => {
            flashMsg.style.transition = 'opacity 0.3s ease';
            flashMsg.style.opacity = '0';
            setTimeout(() => flashMsg.remove(), 300);
        }, 4000);
    }
</script>
@endscript
