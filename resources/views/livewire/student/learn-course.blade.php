<div>
    <div class="flex flex-col h-screen w-full bg-gray-50 dark:bg-darkBg text-slate-800 dark:text-slate-200 transition-colors duration-300">
    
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
            <button type="button"
                    onclick="window.toggleTheme();"
                    class="relative flex items-center gap-1.5 px-3 py-1.5 rounded-full border border-slate-200 dark:border-darkBorder bg-slate-100 dark:bg-slate-800 hover:border-primary/50 transition-all duration-200 focus:outline-none cursor-pointer group shadow-sm"
                    title="تبديل الوضع (مظلم / مضيء)">
                <span class="flex items-center justify-center w-5 h-5 rounded-full transition-all duration-200 text-amber-500 dark:text-slate-400 group-hover:dark:text-slate-300 bg-white dark:bg-transparent shadow-sm dark:shadow-none scale-110 dark:scale-100">
                    <i class="fa-solid fa-sun text-xs"></i>
                </span>
                <span class="flex items-center justify-center w-5 h-5 rounded-full transition-all duration-200 text-slate-400 dark:text-sky-400 group-hover:text-slate-600 dark:group-hover:text-sky-300 dark:bg-slate-700 dark:shadow-sm dark:scale-110 scale-100">
                    <i class="fa-solid fa-moon text-xs"></i>
                </span>
            </button>
        </div>
    </header>

    <!-- Main Player Area -->
    <div class="flex-1 flex flex-col md:flex-row overflow-hidden relative">
        
        <!-- Video/Content Area -->
        <main class="flex-1 flex flex-col relative h-full bg-slate-100 dark:bg-black overflow-y-auto">
            
            @if($activeLesson)
                <div class="w-full bg-slate-100 dark:bg-black flex items-center justify-center relative shadow-sm dark:shadow-2xl">
                    <div wire:key="video-{{ $activeLesson->id }}"
                         class="w-full max-w-5xl mx-auto aspect-video relative bg-black shadow-2xl"
                         id="video-container"
                         data-lesson-id="{{ $activeLesson->id }}"
                         data-last-position="{{ $lastPosition }}"
                         data-lesson-completed="{{ $lessonCompleted ? '1' : '0' }}">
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
                                <div id="youtube-player" class="absolute top-0 left-0 w-full h-full" data-video-id="{{ $youtubeId }}"></div>
                            @elseif($isLocalMp4)
                                <video id="html5-player" class="absolute top-0 left-0 w-full h-full outline-none" controls controlsList="nodownload">
                                    <source src="{{ asset('storage/' . $videoUrl) }}" type="video/mp4">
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
                        <button type="button"
                                wire:click="togglePanel('notes')"
                                class="{{ $activePanel === 'notes' ? 'ring-2 ring-primary bg-primary/10 text-primary' : 'bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-500 dark:text-slate-300' }} w-10 h-10 rounded-full flex items-center justify-center transition-colors cursor-pointer" title="ملاحظاتي">
                            <i class="fa-regular fa-note-sticky"></i>
                        </button>
                        <button type="button"
                                wire:click="togglePanel('qa')"
                                class="{{ $activePanel === 'qa' ? 'ring-2 ring-primary bg-primary/10 text-primary' : 'bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-500 dark:text-slate-300' }} w-10 h-10 rounded-full flex items-center justify-center transition-colors cursor-pointer" title="سؤال وجواب">
                            <i class="fa-regular fa-comments"></i>
                        </button>
                        <button type="button" wire:click.prevent="openChat"
                           class="bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-500 dark:text-slate-300 w-10 h-10 rounded-full flex items-center justify-center transition-colors cursor-pointer" title="تواصل مع المدرس">
                            <i class="fa-solid fa-headset"></i>
                        </button>
                    </div>

                    <div class="flex items-center gap-3 w-full sm:w-auto">
                        @if(!in_array($activeLesson->id, $completedLessonIds))
                            <button type="button" wire:click="markAsCompleted({{ $activeLesson->id }})" wire:loading.attr="disabled" wire:target="markAsCompleted" class="flex-1 sm:flex-none bg-primary hover:bg-primary/90 disabled:opacity-60 text-white px-6 py-2.5 rounded-xl font-bold transition-all shadow-md shadow-primary/20 flex items-center justify-center gap-2 cursor-pointer">
                                <span wire:loading.remove wire:target="markAsCompleted" class="flex items-center gap-2">
                                    <i class="fa-solid fa-check"></i> اكتمال ومتابعة
                                </span>
                                <span wire:loading wire:target="markAsCompleted" class="flex items-center gap-2">
                                    <i class="fa-solid fa-spinner fa-spin"></i> جاري الحفظ...
                                </span>
                            </button>
                        @else
                            <button type="button" wire:click="goToNextLesson({{ $activeLesson->id }})" wire:loading.attr="disabled" wire:target="goToNextLesson" class="flex-1 sm:flex-none bg-slate-200 dark:bg-slate-800 hover:bg-slate-300 dark:hover:bg-slate-700 disabled:opacity-60 text-slate-800 dark:text-white px-6 py-2.5 rounded-xl font-bold transition-all flex items-center justify-center gap-2 cursor-pointer">
                                <span wire:loading.remove wire:target="goToNextLesson" class="flex items-center gap-2">
                                    التالي <i class="fa-solid fa-arrow-left mr-2"></i>
                                </span>
                                <span wire:loading wire:target="goToNextLesson" class="flex items-center gap-2">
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
                        
                        <!-- Attachments Section -->
                        @if(isset($activeLesson->attachments) && $activeLesson->attachments->count() > 0)
                            <div class="mt-8 pt-6 border-t border-slate-200 dark:border-darkBorder">
                                <h4 class="text-lg font-bold mb-4 text-slate-800 dark:text-slate-200">مرفقات الدرس</h4>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    @foreach($activeLesson->attachments as $attachment)
                                        <a href="{{ route('student.course.lesson.attachment.download', ['course' => $course->slug, 'lesson' => $activeLesson->id, 'attachment' => $attachment->id]) }}" class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 dark:border-slate-700 hover:border-primary hover:bg-primary/5 transition-colors group">
                                            <div class="w-10 h-10 rounded-lg bg-primary/10 text-primary flex items-center justify-center shrink-0">
                                                @if(in_array(strtolower($attachment->extension), ['pdf']))
                                                    <i class="fa-solid fa-file-pdf text-lg"></i>
                                                @elseif(in_array(strtolower($attachment->extension), ['doc', 'docx']))
                                                    <i class="fa-solid fa-file-word text-lg"></i>
                                                @elseif(in_array(strtolower($attachment->extension), ['zip', 'rar']))
                                                    <i class="fa-solid fa-file-zipper text-lg"></i>
                                                @elseif(in_array(strtolower($attachment->extension), ['png', 'jpg', 'jpeg']))
                                                    <i class="fa-solid fa-file-image text-lg"></i>
                                                @else
                                                    <i class="fa-solid fa-file text-lg"></i>
                                                @endif
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <p class="text-sm font-bold text-slate-800 dark:text-slate-200 truncate group-hover:text-primary transition-colors">{{ $attachment->title }}</p>
                                                <p class="text-xs text-slate-500">{{ round($attachment->file_size / 1024 / 1024, 2) }} MB</p>
                                            </div>
                                            <div class="w-8 h-8 rounded-full bg-slate-100 dark:bg-slate-800 group-hover:bg-primary text-slate-400 group-hover:text-white flex items-center justify-center transition-colors">
                                                <i class="fa-solid fa-download text-xs"></i>
                                            </div>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif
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
        <button type="button" wire:click="toggleMobileSidebar" class="md:hidden absolute bottom-6 right-6 w-14 h-14 bg-primary text-white rounded-full shadow-lg flex items-center justify-center z-40 cursor-pointer">
            <i class="fa-solid fa-list-ul text-xl"></i>
        </button>

        <!-- Overlay for Mobile Sidebar -->
        @if($mobileSidebar)
            <div wire:click="toggleMobileSidebar" class="fixed inset-0 bg-black/60 z-30 md:hidden"></div>
        @endif

        <!-- Sidebar (Course Content) -->
        <aside class="{{ $mobileSidebar ? 'translate-x-0' : 'translate-x-full md:translate-x-0' }} fixed md:relative top-0 right-0 h-full w-80 bg-white dark:bg-darkCard border-r border-gray-200 dark:border-darkBorder flex flex-col shrink-0 z-40 transition-transform duration-300 shadow-2xl md:shadow-none">
            <div class="p-4 border-b border-gray-200 dark:border-darkBorder flex items-center justify-between bg-white dark:bg-darkCard sticky top-0 z-10 shrink-0 transition-colors">
                <h3 class="font-black text-slate-900 dark:text-white text-lg">محتوى الكورس</h3>
                <button type="button" wire:click="toggleMobileSidebar" class="md:hidden text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white cursor-pointer">
                    <i class="fa-solid fa-xmark text-xl"></i>
                </button>
            </div>
            
            <div class="flex-1 overflow-y-auto form-scrollbar">
                @foreach($sections as $sectionIndex => $section)
                    <div wire:key="section-{{ $section->id }}" class="border-b border-gray-100 dark:border-darkBorder/50 last:border-0">
                        <button type="button" wire:click="toggleSection({{ $section->id }})" class="w-full flex items-center justify-between p-4 bg-slate-50 dark:bg-slate-800/20 hover:bg-slate-100 dark:hover:bg-slate-800/50 transition-colors text-right cursor-pointer">
                            <div>
                                <h4 class="font-bold text-sm text-slate-800 dark:text-slate-200">{{ $section->title }}</h4>
                                <p class="text-xs text-slate-500 mt-1">{{ $section->lessons->count() }} دروس</p>
                            </div>
                            <i class="{{ ($openSections[$section->id] ?? true) ? 'rotate-180' : '' }} fa-solid fa-chevron-down text-slate-400 dark:text-slate-500 text-xs transition-transform"></i>
                        </button>
                        
                        @if($openSections[$section->id] ?? true)
                        <div class="py-2">
                            @foreach($section->lessons as $lesson)
                                @php
                                    $isActive = $activeLesson && $activeLesson->id === $lesson->id;
                                    $isCompleted = in_array($lesson->id, $completedLessonIds);
                                @endphp
                                <button type="button"
                                        wire:key="lesson-{{ $lesson->id }}"
                                        wire:click="setActiveLesson({{ $lesson->id }})"
                                        class="w-full text-right flex items-start gap-3 py-3 px-4 transition-colors hover:bg-slate-50 dark:hover:bg-slate-800/40 relative cursor-pointer {{ $isActive ? 'bg-primary/5 dark:bg-primary/10 before:absolute before:right-0 before:top-0 before:bottom-0 before:w-1 before:bg-primary' : '' }}">
                                    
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
                                </button>
                            @endforeach
                        </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </aside>

        {{-- Overlay for side panels --}}
        @if($activePanel !== null)
            <div wire:click="$set('activePanel', null)" class="fixed inset-0 bg-black/50 z-40"></div>

        {{-- Side Panel (Notes & Q&A) --}}
        <aside class="fixed top-0 right-0 h-full w-full sm:w-[430px] bg-white dark:bg-darkCard border-l border-gray-200 dark:border-darkBorder z-50 shadow-2xl transition-all duration-300 flex flex-col">
            {{-- Panel Header --}}
            <div class="p-4 border-b border-gray-200 dark:border-darkBorder flex items-center justify-between sticky top-0 bg-white dark:bg-darkCard shrink-0">
                <h3 class="font-black text-slate-900 dark:text-white flex items-center gap-2 text-base">
                    @if($activePanel === 'notes')
                        <span class="flex items-center gap-1.5"><i class="fa-regular fa-note-sticky text-primary"></i> ملاحظاتي</span>
                    @endif
                    @if($activePanel === 'qa')
                        <span class="flex items-center gap-1.5"><i class="fa-regular fa-comments text-primary"></i> سؤال وجواب</span>
                    @endif
                </h3>
                <button type="button" wire:click="$set('activePanel', null)" class="text-slate-500 hover:text-slate-800 dark:hover:text-white w-8 h-8 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center justify-center transition-colors cursor-pointer">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            {{-- ===== Notes Panel ===== --}}
            @if($activePanel === 'notes')
            <div class="flex-1 overflow-y-auto p-4 space-y-4">
                {{-- Note Form --}}
                <form wire:submit.prevent="saveNote" class="space-y-3">
                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-200">اكتب ملاحظة على الدرس الحالي</label>
                    <textarea wire:model="noteContent" rows="4" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 p-3 focus:outline-none focus:ring-2 focus:ring-primary resize-none transition-colors" placeholder="اكتب هنا..."></textarea>
                    @error('noteContent')
                        <p class="text-xs text-red-500">{{ $message }}</p>
                    @enderror
                    <button type="submit" wire:loading.attr="disabled" wire:target="saveNote" class="bg-primary hover:bg-primary/90 disabled:opacity-60 text-white font-bold px-5 py-2 rounded-xl transition-colors flex items-center gap-2 cursor-pointer">
                        <span wire:loading.remove wire:target="saveNote" class="flex items-center gap-2">
                            <i class="fa-solid fa-floppy-disk"></i> حفظ الملاحظة
                        </span>
                        <span wire:loading wire:target="saveNote" class="flex items-center gap-2">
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
                            <div wire:key="note-{{ $note->id }}" class="rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700 p-3 group relative">
                                <p class="text-sm text-slate-700 dark:text-slate-200 whitespace-pre-wrap leading-relaxed">{{ $note->content }}</p>
                                <div class="flex items-center justify-between mt-2">
                                    <p class="text-[11px] text-slate-500">{{ $note->created_at->diffForHumans() }}</p>
                                    <button type="button" wire:click="deleteNote({{ $note->id }})" wire:confirm="هل تريد حذف هذه الملاحظة؟" class="opacity-0 group-hover:opacity-100 text-red-400 hover:text-red-500 transition-all text-xs px-2 py-1 rounded-lg hover:bg-red-50 dark:hover:bg-red-900/20 cursor-pointer">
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
            @endif

            {{-- ===== Q&A Panel ===== --}}
            @if($activePanel === 'qa')
            <div class="flex-1 overflow-y-auto p-4 space-y-4">
                {{-- Question Form --}}
                <form wire:submit.prevent="submitQuestion" class="space-y-3">
                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-200">اسأل سؤالك عن هذا الدرس</label>
                    <textarea wire:model="questionContent" rows="4" class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 p-3 focus:outline-none focus:ring-2 focus:ring-primary resize-none transition-colors" placeholder="اكتب سؤالك هنا بوضوح..."></textarea>
                    @error('questionContent')
                        <p class="text-xs text-red-500">{{ $message }}</p>
                    @enderror
                    <button type="submit" wire:loading.attr="disabled" wire:target="submitQuestion" class="bg-primary hover:bg-primary/90 disabled:opacity-60 text-white font-bold px-5 py-2 rounded-xl transition-colors flex items-center gap-2 cursor-pointer">
                        <span wire:loading.remove wire:target="submitQuestion" class="flex items-center gap-2">
                            <i class="fa-solid fa-paper-plane"></i> إرسال السؤال
                        </span>
                        <span wire:loading wire:target="submitQuestion" class="flex items-center gap-2">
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
                            <div wire:key="qa-{{ $qa->id }}" class="rounded-xl border border-slate-200 dark:border-slate-700 overflow-hidden">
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
            @endif
        </aside>
        @endif
    </div>

    <!-- Chat Modal Widget -->
    @if($showChatModal && $conversation)
        <div class="fixed bottom-6 left-6 w-[90vw] md:w-[450px] h-[80vh] max-h-[700px] bg-white dark:bg-[#121D28] rounded-2xl shadow-[0_10px_40px_-10px_rgba(0,0,0,0.3)] border border-slate-200 dark:border-slate-700/50 overflow-hidden z-[90] flex flex-col transition-all duration-300 animate-fade-in-up">
            <!-- Close button overlay for the chat -->
            <div class="absolute top-4 left-4 z-50">
                <button wire:click="$set('showChatModal', false)" class="text-slate-400 hover:text-red-500 dark:hover:text-red-400 bg-white/80 dark:bg-[#121D28]/80 backdrop-blur rounded-full w-8 h-8 flex items-center justify-center transition-colors shadow-sm">
                    <i class="fa-solid fa-times"></i>
                </button>
            </div>
            
            <div class="flex-1 w-full h-full relative">
                <livewire:chat.chat-window :conversation="$conversation" :key="'chat-modal-'.$conversation->id" />
            </div>
        </div>
    @endif

    <!-- Toast Container -->
    <div id="toastContainer" class="fixed bottom-6 left-6 z-[100] space-y-2"></div>

    <!-- Session Flash Message -->
    @if (session()->has('message'))
        <div id="flashMsg" class="fixed bottom-6 left-6 z-50 bg-green-500 text-white px-6 py-3 rounded-xl shadow-lg flex items-center gap-3 font-bold">
            <i class="fa-solid fa-circle-check text-xl"></i>
            {{ session('message') }}
        </div>
    @endif

    @script
    <script>
        /**
         * VideoProgressTracker — Tracks and persists video playback position.
         *
         * Supports both HTML5 <video> and YouTube IFrame API players.
         * Saves progress via throttled POST requests and sendBeacon on unload.
         */
        class VideoProgressTracker {
            constructor() {
                this.lessonId = null;
                this.lastPosition = 0;
                this.videoDuration = 0;
                this.isCompleted = false;
                this.playerType = null; // 'html5' | 'youtube'
                this.ytPlayer = null;
                this.html5Player = null;
                this.saveInterval = null;
                this.ytPollInterval = null;
                this.lastSavedPosition = -1;
                this.isSaving = false;
                this.saveUrl = '{{ route("student.video-progress.store") }}';
                this.csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
                this.SAVE_INTERVAL_MS = 10000; // Save every 10 seconds
                this.MIN_POSITION_CHANGE = 2;   // Minimum seconds change to trigger save
                this.NEAR_END_THRESHOLD = 5;     // Seconds from end to consider "near end"
            }

            /**
             * Initialize the tracker by reading data attributes and setting up the player.
             */
            init() {
                const container = document.getElementById('video-container');
                if (!container) return;

                this.lessonId = parseInt(container.dataset.lessonId, 10);
                this.lastPosition = parseInt(container.dataset.lastPosition, 10) || 0;
                this.isCompleted = container.dataset.lessonCompleted === '1';

                // Detect player type
                const ytDiv = document.getElementById('youtube-player');
                const html5El = document.getElementById('html5-player');

                if (ytDiv && ytDiv.dataset.videoId) {
                    this.playerType = 'youtube';
                    this.initYouTubePlayer(ytDiv.dataset.videoId);
                } else if (html5El) {
                    this.playerType = 'html5';
                    this.html5Player = html5El;
                    this.initHTML5Player();
                }

                // Bind page lifecycle events for saving on leave
                this.bindLifecycleEvents();
            }

            /**
             * Set up HTML5 <video> event listeners and restore position.
             */
            initHTML5Player() {
                const video = this.html5Player;
                if (!video) return;

                video.addEventListener('loadedmetadata', () => {
                    this.videoDuration = video.duration;
                    this.restorePosition(video);
                });

                // If metadata already loaded (cached video)
                if (video.readyState >= 1) {
                    this.videoDuration = video.duration;
                    this.restorePosition(video);
                }

                video.addEventListener('play', () => this.startPeriodicSave());
                video.addEventListener('pause', () => {
                    this.saveCurrentPosition();
                    this.stopPeriodicSave();
                });
                video.addEventListener('ended', () => {
                    this.saveCurrentPosition();
                    this.stopPeriodicSave();
                });
                video.addEventListener('seeked', () => this.saveCurrentPosition());
            }

            /**
             * Restore saved position on an HTML5 video element.
             * Avoids setting position if lesson is completed and near the end.
             */
            restorePosition(videoEl) {
                if (!this.lastPosition || this.lastPosition <= 0) return;
                if (!this.videoDuration || this.videoDuration <= 0) return;

                let position = this.lastPosition;

                // Clamp to valid range
                position = Math.max(0, Math.min(position, this.videoDuration));

                // If near end and completed, start from beginning
                if (this.isCompleted && (this.videoDuration - position) < this.NEAR_END_THRESHOLD) {
                    return; // Start from 0
                }

                // If near end but not completed, back up slightly
                if ((this.videoDuration - position) < this.NEAR_END_THRESHOLD) {
                    position = Math.max(0, this.videoDuration - this.NEAR_END_THRESHOLD);
                }

                videoEl.currentTime = position;
            }

            /**
             * Load YouTube IFrame API and initialize the player.
             */
            initYouTubePlayer(videoId) {
                // Load the API script if not already loaded
                if (!window.YT || !window.YT.Player) {
                    const tag = document.createElement('script');
                    tag.src = 'https://www.youtube.com/iframe_api';
                    const firstScript = document.getElementsByTagName('script')[0];
                    firstScript.parentNode.insertBefore(tag, firstScript);

                    window.onYouTubeIframeAPIReady = () => this.createYTPlayer(videoId);
                } else {
                    this.createYTPlayer(videoId);
                }
            }

            /**
             * Create the YT.Player instance with event hooks.
             */
            createYTPlayer(videoId) {
                const self = this;
                this.ytPlayer = new YT.Player('youtube-player', {
                    videoId: videoId,
                    playerVars: {
                        rel: 0,
                        modestbranding: 1,
                        showinfo: 0,
                        controls: 1,
                        enablejsapi: 1,
                        origin: window.location.origin,
                    },
                    events: {
                        onReady: (event) => self.onYTPlayerReady(event),
                        onStateChange: (event) => self.onYTStateChange(event),
                    },
                });
            }

            /**
             * When YouTube player is ready, get duration and restore position.
             */
            onYTPlayerReady(event) {
                this.videoDuration = event.target.getDuration();

                if (this.lastPosition > 0 && this.videoDuration > 0) {
                    let position = Math.max(0, Math.min(this.lastPosition, this.videoDuration));

                    if (this.isCompleted && (this.videoDuration - position) < this.NEAR_END_THRESHOLD) {
                        return;
                    }

                    if ((this.videoDuration - position) < this.NEAR_END_THRESHOLD) {
                        position = Math.max(0, this.videoDuration - this.NEAR_END_THRESHOLD);
                    }

                    event.target.seekTo(position, true);
                }
            }

            /**
             * Handle YouTube player state changes (playing, paused, ended).
             */
            onYTStateChange(event) {
                const state = event.data;

                if (state === YT.PlayerState.PLAYING) {
                    this.startPeriodicSave();
                    this.startYTPoll();
                } else if (state === YT.PlayerState.PAUSED) {
                    this.saveCurrentPosition();
                    this.stopPeriodicSave();
                    this.stopYTPoll();
                } else if (state === YT.PlayerState.ENDED) {
                    this.saveCurrentPosition();
                    this.stopPeriodicSave();
                    this.stopYTPoll();
                }
            }

            /**
             * Start polling YouTube player for current time (YT has no timeupdate event).
             */
            startYTPoll() {
                this.stopYTPoll();
                this.ytPollInterval = setInterval(() => {
                    if (this.ytPlayer && typeof this.ytPlayer.getCurrentTime === 'function') {
                        this.lastPosition = this.ytPlayer.getCurrentTime();
                    }
                }, 1000);
            }

            stopYTPoll() {
                if (this.ytPollInterval) {
                    clearInterval(this.ytPollInterval);
                    this.ytPollInterval = null;
                }
            }

            /**
             * Get the current playback position from whichever player is active.
             */
            getCurrentPosition() {
                if (this.playerType === 'html5' && this.html5Player) {
                    return this.html5Player.currentTime || 0;
                } else if (this.playerType === 'youtube' && this.ytPlayer && typeof this.ytPlayer.getCurrentTime === 'function') {
                    return this.ytPlayer.getCurrentTime() || 0;
                }
                return 0;
            }

            /**
             * Get the video duration from whichever player is active.
             */
            getDuration() {
                if (this.playerType === 'html5' && this.html5Player) {
                    return this.html5Player.duration || this.videoDuration;
                } else if (this.playerType === 'youtube' && this.ytPlayer && typeof this.ytPlayer.getDuration === 'function') {
                    return this.ytPlayer.getDuration() || this.videoDuration;
                }
                return this.videoDuration;
            }

            /**
             * Start the periodic save interval (every 10 seconds while playing).
             */
            startPeriodicSave() {
                this.stopPeriodicSave();
                this.saveInterval = setInterval(() => this.saveCurrentPosition(), this.SAVE_INTERVAL_MS);
            }

            stopPeriodicSave() {
                if (this.saveInterval) {
                    clearInterval(this.saveInterval);
                    this.saveInterval = null;
                }
            }

            /**
             * Save the current position to the server.
             * Skips if the position hasn't changed significantly or a save is in flight.
             */
            saveCurrentPosition() {
                const position = this.getCurrentPosition();
                const duration = this.getDuration();

                if (!this.isValidPosition(position, duration)) return;
                if (this.isSaving) return;

                // Skip if position hasn't changed enough
                if (Math.abs(position - this.lastSavedPosition) < this.MIN_POSITION_CHANGE) return;

                this.isSaving = true;
                this.lastSavedPosition = position;

                const payload = {
                    lesson_id: this.lessonId,
                    current_position: Math.round(position),
                    video_duration: Math.round(duration),
                };

                fetch(this.saveUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': this.csrfToken,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify(payload),
                })
                .catch(() => {}) // Silently fail — will retry on next interval
                .finally(() => {
                    this.isSaving = false;
                });
            }

            /**
             * Save progress using sendBeacon (reliable for tab close / navigation).
             */
            saveViaBeacon() {
                const position = this.getCurrentPosition();
                const duration = this.getDuration();

                if (!this.isValidPosition(position, duration)) return;
                if (Math.abs(position - this.lastSavedPosition) < this.MIN_POSITION_CHANGE) return;

                const payload = new FormData();
                payload.append('lesson_id', this.lessonId);
                payload.append('current_position', Math.round(position));
                payload.append('video_duration', Math.round(duration));
                payload.append('_token', this.csrfToken);

                navigator.sendBeacon(this.saveUrl, payload);
            }

            /**
             * Validate that a position value is safe to save.
             */
            isValidPosition(position, duration) {
                if (!this.lessonId || this.lessonId <= 0) return false;
                if (typeof position !== 'number' || !isFinite(position)) return false;
                if (typeof duration !== 'number' || !isFinite(duration) || duration <= 0) return false;
                if (position < 0 || position > duration) return false;
                return true;
            }

            /**
             * Bind browser lifecycle events to save on leave / close / navigate.
             */
            bindLifecycleEvents() {
                // beforeunload — fires when tab/window closes or navigates away
                this._onBeforeUnload = () => this.saveViaBeacon();
                window.addEventListener('beforeunload', this._onBeforeUnload);

                // pagehide — more reliable on mobile and modern browsers
                this._onPageHide = (e) => {
                    if (e.persisted) return; // bfcache, don't double-save
                    this.saveViaBeacon();
                };
                window.addEventListener('pagehide', this._onPageHide);

                // visibilitychange — fires when user switches tabs
                this._onVisibilityChange = () => {
                    if (document.visibilityState === 'hidden') {
                        this.saveViaBeacon();
                    }
                };
                document.addEventListener('visibilitychange', this._onVisibilityChange);
            }

            /**
             * Clean up all intervals and event listeners.
             */
            destroy() {
                this.saveViaBeacon();
                this.stopPeriodicSave();
                this.stopYTPoll();

                window.removeEventListener('beforeunload', this._onBeforeUnload);
                window.removeEventListener('pagehide', this._onPageHide);
                document.removeEventListener('visibilitychange', this._onVisibilityChange);

                if (this.ytPlayer && typeof this.ytPlayer.destroy === 'function') {
                    try { this.ytPlayer.destroy(); } catch (e) {}
                }
                this.ytPlayer = null;
                this.html5Player = null;
            }
        }

        // Initialize the tracker
        let tracker = new VideoProgressTracker();
        tracker.init();

        // Re-initialize when Livewire switches lessons
        $wire.on('lesson-changed', (params) => {
            // Destroy old tracker cleanly
            if (tracker) {
                tracker.destroy();
            }

            // Small delay to let Livewire re-render the DOM
            setTimeout(() => {
                tracker = new VideoProgressTracker();
                tracker.init();
            }, 300);
        });

        // Clean up on Livewire navigate-away
        document.addEventListener('livewire:navigating', () => {
            if (tracker) tracker.destroy();
        });

        // Livewire toast listener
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
</div>
</div>
