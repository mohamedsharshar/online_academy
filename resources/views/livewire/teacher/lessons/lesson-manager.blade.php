<div>
    <div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">إدارة المنهج: {{ $courseTitle ?? 'الكورس' }}</h1>
            <p class="text-gray-500 dark:text-gray-400 mt-1">قم بإدارة الأقسام والدروس الخاصة بهذا الكورس</p>
        </div>
        <div class="flex gap-2">
            <button wire:click="openSectionModal" class="bg-gray-100 dark:bg-[#0A101A] text-gray-700 dark:text-gray-300 px-6 py-2.5 rounded-3xl font-medium hover:bg-gray-200 dark:hover:bg-gray-800 transition-colors flex items-center gap-2 border border-gray-200 dark:border-gray-800">
                <i class="fa-solid fa-plus"></i>
                <span>إضافة قسم</span>
            </button>
            <button wire:click="openLessonModal" class="bg-primary text-white px-6 py-2.5 rounded-3xl font-medium hover:bg-primary/90 transition-colors flex items-center gap-2">
                <i class="fa-solid fa-plus"></i>
                <span>إضافة درس</span>
            </button>
        </div>
    </div>

    @if (session()->has('message'))
        <div class="bg-green-100 dark:bg-green-900/30 border border-green-400 dark:border-green-800 text-green-700 dark:text-green-400 px-4 py-3 rounded-2xl mb-6 flex items-center gap-2">
            <i class="fa-solid fa-check-circle"></i>
            {{ session('message') }}
        </div>
    @endif

    <div class="space-y-6">
        @forelse($sections as $section)
        <div class="bg-white dark:bg-[#080C14] border border-gray-100 dark:border-gray-800 rounded-3xl overflow-hidden shadow-sm transition-all hover:shadow-md">
            <div class="bg-gray-50 dark:bg-[#0A101A] px-6 py-4 border-b border-gray-100 dark:border-gray-800 flex justify-between items-center">
                <div class="flex items-center gap-3">
                    <i class="fa-solid fa-folder-open text-primary"></i>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">{{ $section->title }}</h3>
                </div>
                <div class="flex gap-2">
                    <button class="text-gray-500 hover:text-primary dark:text-gray-400 dark:hover:text-primary transition-colors p-2 rounded-full hover:bg-white dark:hover:bg-[#080C14]">
                        <i class="fa-solid fa-pen"></i>
                    </button>
                    <button class="text-gray-500 hover:text-red-500 dark:text-gray-400 dark:hover:text-red-500 transition-colors p-2 rounded-full hover:bg-white dark:hover:bg-[#080C14]">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                </div>
            </div>
            
            <ul class="divide-y divide-gray-100 dark:divide-gray-800" wire:sortable="updateLessonOrder" wire:sortable-group="sections">
                @forelse($section->lessons as $lesson)
                <li wire:sortable.item="{{ $lesson->id }}" class="px-6 py-4 flex flex-col md:flex-row md:justify-between md:items-center gap-4 hover:bg-gray-50/50 dark:hover:bg-[#0A101A]/50 transition-colors bg-white dark:bg-[#080C14]">
                    <div class="flex items-center gap-3">
                        <div wire:sortable.handle class="cursor-move text-gray-300 hover:text-gray-500 dark:text-gray-600 dark:hover:text-gray-400 p-1">
                            <i class="fa-solid fa-grip-vertical"></i>
                        </div>
                        <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-primary/10 text-primary">
                            @if($lesson->lesson_type === 'video')
                                <i class="fa-solid fa-play"></i>
                            @elseif($lesson->lesson_type === 'quiz')
                                <i class="fa-solid fa-question"></i>
                            @elseif($lesson->lesson_type === 'document')
                                <i class="fa-solid fa-file-pdf"></i>
                            @else
                                <i class="fa-solid fa-book"></i>
                            @endif
                        </div>
                        <div class="flex flex-col">
                            <span class="font-medium text-gray-900 dark:text-white text-base">{{ $lesson->title }}</span>
                            <span class="text-xs text-gray-500 dark:text-gray-400 flex items-center gap-1 mt-1">
                                <i class="fa-regular fa-clock"></i> {{ $lesson->duration ?? '0' }} دقيقة
                            </span>
                        </div>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="px-3 py-1 text-xs font-medium rounded-full {{ $lesson->status == 'published' ? 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400' : 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300' }}">
                            {{ $lesson->status == 'published' ? 'منشور' : 'مسودة' }}
                        </span>
                        <div class="flex gap-2">
                            <button class="text-gray-400 hover:text-primary dark:hover:text-primary transition-colors p-2 bg-gray-50 dark:bg-[#0A101A] rounded-xl hover:bg-primary/10">
                                <i class="fa-solid fa-pen"></i>
                            </button>
                            <button class="text-gray-400 hover:text-red-500 dark:hover:text-red-500 transition-colors p-2 bg-gray-50 dark:bg-[#0A101A] rounded-xl hover:bg-red-50 dark:hover:bg-red-900/10">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </li>
                @empty
                <li class="px-6 py-8 text-center text-gray-500 dark:text-gray-400 flex flex-col items-center justify-center">
                    <i class="fa-solid fa-book-open mb-3 text-2xl text-gray-300 dark:text-gray-600"></i>
                    <span>لا توجد دروس في هذا القسم.</span>
                </li>
                @endforelse
            </ul>
        </div>
        @empty
        <div class="bg-white dark:bg-[#080C14] rounded-3xl p-12 text-center border border-gray-100 dark:border-gray-800">
            <div class="w-24 h-24 bg-gray-50 dark:bg-[#0A101A] rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fa-solid fa-folder-open text-4xl text-gray-400"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">لا توجد أقسام</h3>
            <p class="text-gray-500 dark:text-gray-400 mb-6 max-w-md mx-auto">لم تقم بإضافة أي أقسام أو دروس لهذا الكورس بعد.</p>
            <button wire:click="openSectionModal" class="inline-flex items-center gap-2 bg-primary text-white px-6 py-3 rounded-2xl font-medium hover:bg-primary/90 transition-colors">
                <i class="fa-solid fa-plus"></i>
                <span>إنشاء قسم جديد</span>
            </button>
        </div>
        @endforelse
    </div>

    <!-- Section Modal -->
    @if($showSectionModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm">
        <div class="bg-white dark:bg-[#080C14] rounded-3xl w-full max-w-lg shadow-xl overflow-hidden" @click.away="$wire.closeSectionModal()">
            <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-800 flex justify-between items-center">
                <h3 class="text-xl font-bold text-gray-900 dark:text-white">إضافة قسم جديد</h3>
                <button wire:click="closeSectionModal" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                    <i class="fa-solid fa-xmark text-xl"></i>
                </button>
            </div>
            <div class="p-6 space-y-4">
                <div>
                    <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">عنوان القسم <span class="text-red-500">*</span></label>
                    <input wire:model="sectionTitle" type="text" class="w-full bg-gray-50 dark:bg-[#0A101A] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-3 focus:ring-2 focus:ring-primary focus:border-primary dark:text-white transition-all">
                    @error('sectionTitle') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">وصف القسم (اختياري)</label>
                    <textarea wire:model="sectionDescription" rows="3" class="w-full bg-gray-50 dark:bg-[#0A101A] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-3 focus:ring-2 focus:ring-primary focus:border-primary dark:text-white transition-all"></textarea>
                    @error('sectionDescription') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>
            <div class="px-6 py-4 border-t border-gray-100 dark:border-gray-800 flex justify-end gap-2 bg-gray-50 dark:bg-[#0A101A]/50">
                <button wire:click="closeSectionModal" class="px-6 py-2.5 rounded-2xl text-gray-700 dark:text-gray-300 font-medium hover:bg-gray-200 dark:hover:bg-gray-800 transition-colors">إلغاء</button>
                <button wire:click="saveSection" class="px-6 py-2.5 rounded-2xl bg-primary text-white font-medium hover:bg-primary/90 transition-colors flex items-center gap-2">
                    <i class="fa-solid fa-save"></i> حفظ القسم
                </button>
            </div>
        </div>
    </div>
    @endif

    <!-- Lesson Modal -->
    @if($showLessonModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm">
        <div class="bg-white dark:bg-[#080C14] rounded-3xl w-full max-w-lg shadow-xl overflow-hidden" @click.away="$wire.closeLessonModal()">
            <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-800 flex justify-between items-center">
                <h3 class="text-xl font-bold text-gray-900 dark:text-white">إضافة درس جديد</h3>
                <button wire:click="closeLessonModal" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                    <i class="fa-solid fa-xmark text-xl"></i>
                </button>
            </div>
            <div class="p-6 space-y-4">
                <div>
                    <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">القسم التابع له <span class="text-red-500">*</span></label>
                    <select wire:model="lessonSectionId" class="w-full bg-gray-50 dark:bg-[#0A101A] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-3 focus:ring-2 focus:ring-primary focus:border-primary dark:text-white transition-all">
                        @foreach($sections as $section)
                            <option value="{{ $section->id }}">{{ $section->title }}</option>
                        @endforeach
                    </select>
                    @error('lessonSectionId') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">عنوان الدرس <span class="text-red-500">*</span></label>
                    <input wire:model="lessonTitle" type="text" class="w-full bg-gray-50 dark:bg-[#0A101A] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-3 focus:ring-2 focus:ring-primary focus:border-primary dark:text-white transition-all">
                    @error('lessonTitle') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">نوع الدرس <span class="text-red-500">*</span></label>
                    <select wire:model="lessonType" class="w-full bg-gray-50 dark:bg-[#0A101A] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-3 focus:ring-2 focus:ring-primary focus:border-primary dark:text-white transition-all">
                        <option value="video">فيديو</option>
                        <option value="document">ملف (PDF/مستند)</option>
                        <option value="text">نص (مقال)</option>
                        <option value="quiz">اختبار (Quiz)</option>
                        <option value="live">بث مباشر (Live)</option>
                    </select>
                    @error('lessonType') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>
            <div class="px-6 py-4 border-t border-gray-100 dark:border-gray-800 flex justify-end gap-2 bg-gray-50 dark:bg-[#0A101A]/50">
                <button wire:click="closeLessonModal" class="px-6 py-2.5 rounded-2xl text-gray-700 dark:text-gray-300 font-medium hover:bg-gray-200 dark:hover:bg-gray-800 transition-colors">إلغاء</button>
                <button wire:click="saveLesson" class="px-6 py-2.5 rounded-2xl bg-primary text-white font-medium hover:bg-primary/90 transition-colors flex items-center gap-2">
                    <i class="fa-solid fa-save"></i> إضافة الدرس
                </button>
            </div>
        </div>
    </div>
    @endif
</div>