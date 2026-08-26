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

    <div class="space-y-6" wire:sortable="updateLessonOrder" wire:sortable-group="sections">
        @forelse($sections as $section)
        <div wire:sortable.item="{{ $section->id }}" wire:key="section-{{ $section->id }}" class="bg-white dark:bg-[#080C14] border border-gray-100 dark:border-gray-800 rounded-3xl overflow-hidden shadow-sm transition-all hover:shadow-md">
            <div wire:sortable.handle class="bg-gray-50 dark:bg-[#0A101A] px-6 py-4 border-b border-gray-100 dark:border-gray-800 flex justify-between items-center cursor-move">
                <div class="flex items-center gap-3">
                    <i class="fa-solid fa-grip-vertical text-gray-400"></i>
                    <i class="fa-solid fa-folder-open text-primary"></i>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">{{ $section->title }}</h3>
                </div>
                <div class="flex gap-2" onmousedown="event.stopPropagation()">
                    <button wire:click="editSection({{ $section->id }})" class="text-gray-500 hover:text-primary dark:text-gray-400 dark:hover:text-primary transition-colors p-2 rounded-full hover:bg-white dark:hover:bg-[#080C14]">
                        <i class="fa-solid fa-pen"></i>
                    </button>
                    <button wire:click="confirmDelete('section', {{ $section->id }})" class="text-gray-500 hover:text-red-500 dark:text-gray-400 dark:hover:text-red-500 transition-colors p-2 rounded-full hover:bg-white dark:hover:bg-[#080C14]">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                </div>
            </div>
            
            <ul class="divide-y divide-gray-100 dark:divide-gray-800" wire:sortable-group.item-group="{{ $section->id }}">
                @forelse($section->lessons as $lesson)
                <li wire:sortable-group.item="{{ $lesson->id }}" wire:key="lesson-{{ $lesson->id }}" class="px-6 py-4 flex flex-col md:flex-row md:justify-between md:items-center gap-4 hover:bg-gray-50/50 dark:hover:bg-[#0A101A]/50 transition-colors bg-white dark:bg-[#080C14]">
                    <div class="flex items-center gap-3">
                        <div wire:sortable-group.handle class="cursor-move text-gray-300 hover:text-gray-500 dark:text-gray-600 dark:hover:text-gray-400 p-1">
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
                            <button wire:click="previewLesson({{ $lesson->id }})" class="text-gray-400 hover:text-primary dark:hover:text-primary transition-colors p-2 bg-gray-50 dark:bg-[#0A101A] rounded-xl hover:bg-primary/10" title="معاينة الدرس">
                                <i class="fa-solid fa-eye"></i>
                            </button>
                            <button wire:click="editLesson({{ $lesson->id }})" class="text-gray-400 hover:text-primary dark:hover:text-primary transition-colors p-2 bg-gray-50 dark:bg-[#0A101A] rounded-xl hover:bg-primary/10" title="تعديل الدرس">
                                <i class="fa-solid fa-pen"></i>
                            </button>
                            <button wire:click="confirmDelete('lesson', {{ $lesson->id }})" class="text-gray-400 hover:text-red-500 dark:hover:text-red-500 transition-colors p-2 bg-gray-50 dark:bg-[#0A101A] rounded-xl hover:bg-red-50 dark:hover:bg-red-900/10" title="حذف الدرس">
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
                <h3 class="text-xl font-bold text-gray-900 dark:text-white">{{ $editSectionId ? 'تعديل القسم' : 'إضافة قسم جديد' }}</h3>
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
                <button type="button" wire:click="closeSectionModal" class="px-6 py-2.5 rounded-2xl text-gray-700 dark:text-gray-300 font-medium hover:bg-gray-200 dark:hover:bg-gray-800 transition-colors">إلغاء</button>
                <button wire:click="saveSection" class="px-6 py-2.5 rounded-2xl bg-primary text-white font-medium hover:bg-primary/90 transition-colors flex items-center gap-2">
                    <i class="fa-solid fa-save"></i> {{ $editSectionId ? 'تحديث القسم' : 'حفظ القسم' }}
                </button>
            </div>
        </div>
    </div>
    @endif

    <!-- Lesson Modal -->
    @if($showLessonModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm">
        <div class="bg-white dark:bg-[#080C14] rounded-3xl w-full max-w-4xl shadow-xl overflow-hidden flex flex-col max-h-[90vh]" @click.away="$wire.closeLessonModal()">
            <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-800 flex justify-between items-center shrink-0">
                <h3 class="text-xl font-bold text-gray-900 dark:text-white">{{ $editLessonId ? 'تعديل الدرس' : 'إضافة درس جديد' }}</h3>
                <button wire:click="closeLessonModal" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                    <i class="fa-solid fa-xmark text-xl"></i>
                </button>
            </div>
            <div class="p-6 space-y-6 overflow-y-auto custom-scrollbar">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    
                    <!-- Column 1: Basic Info -->
                    <div class="space-y-4">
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
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">نوع الدرس <span class="text-red-500">*</span></label>
                                <select wire:model.live="lessonType" class="w-full bg-gray-50 dark:bg-[#0A101A] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-3 focus:ring-2 focus:ring-primary focus:border-primary dark:text-white transition-all">
                                    <option value="video">فيديو</option>
                                    <option value="document">ملف (PDF/مستند)</option>
                                    <option value="text">نص (مقال)</option>
                                    <option value="quiz">اختبار (Quiz)</option>
                                </select>
                                @error('lessonType') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">المدة (بالدقائق)</label>
                                <input wire:model="lessonDuration" type="number" min="0" class="w-full bg-gray-50 dark:bg-[#0A101A] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-3 focus:ring-2 focus:ring-primary focus:border-primary dark:text-white transition-all">
                                @error('lessonDuration') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">وصف الدرس (اختياري)</label>
                            <textarea wire:model="lessonDescription" rows="4" class="w-full bg-gray-50 dark:bg-[#0A101A] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-3 focus:ring-2 focus:ring-primary focus:border-primary dark:text-white transition-all"></textarea>
                            @error('lessonDescription') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Column 2: Additional Details & Media -->
                    <div class="space-y-4">
                        @if($lessonType === 'video')
                        <div class="p-4 bg-gray-50 dark:bg-[#0A101A] border border-gray-200 dark:border-gray-800 rounded-xl space-y-4">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">مصدر الفيديو <span class="text-red-500">*</span></label>
                                <select wire:model.live="videoProvider" class="w-full bg-white dark:bg-[#080C14] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-3 focus:ring-2 focus:ring-primary focus:border-primary dark:text-white transition-all">
                                    <option value="youtube">يوتيوب (YouTube)</option>
                                    <option value="vimeo">فيميو (Vimeo)</option>
                                    <option value="local">رفع فيديو (Upload)</option>
                                </select>
                                @error('videoProvider') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            @if($videoProvider === 'local')
                            <div>
                                <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">ملف الفيديو</label>
                                <input wire:model="videoFile" type="file" accept="video/mp4,video/x-m4v,video/*" class="w-full bg-white dark:bg-[#080C14] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-3 focus:ring-2 focus:ring-primary focus:border-primary dark:text-white transition-all">
                                <div wire:loading wire:target="videoFile" class="text-primary text-sm mt-2"><i class="fa-solid fa-spinner fa-spin mr-1"></i> جاري الرفع...</div>
                                @error('videoFile') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>
                            @else
                            <div>
                                <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">رابط الفيديو (URL) <span class="text-red-500">*</span></label>
                                <input wire:model="videoUrl" type="url" placeholder="https://..." class="w-full bg-white dark:bg-[#080C14] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-3 focus:ring-2 focus:ring-primary focus:border-primary dark:text-white transition-all text-left" dir="ltr">
                                @error('videoUrl') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>
                            @endif
                        </div>
                        @endif
                        
                        <!-- Attachments Section -->
                        <div class="p-4 bg-gray-50 dark:bg-[#0A101A] border border-gray-200 dark:border-gray-800 rounded-xl space-y-4">
                            <h4 class="text-sm font-bold text-gray-700 dark:text-gray-300">المرفقات الإضافية (ملفات، كويزات PDF، الخ)</h4>
                            
                            @if(!empty($existingAttachments) && count($existingAttachments) > 0)
                            <div class="space-y-2">
                                @foreach($existingAttachments as $attachment)
                                <div class="flex items-center justify-between p-3 bg-white dark:bg-[#080C14] border border-gray-200 dark:border-gray-700 rounded-lg">
                                    <div class="flex items-center gap-3 overflow-hidden">
                                        <div class="w-8 h-8 rounded bg-primary/10 text-primary flex items-center justify-center shrink-0">
                                            <i class="fa-solid fa-file-alt"></i>
                                        </div>
                                        <div class="truncate text-sm font-medium text-gray-700 dark:text-gray-300">
                                            {{ $attachment->original_name }}
                                        </div>
                                    </div>
                                    <button type="button" wire:click="deleteAttachment({{ $attachment->id }})" wire:confirm="هل أنت متأكد من حذف هذا المرفق؟" class="text-red-500 hover:bg-red-50 dark:hover:bg-red-500/10 p-2 rounded-lg transition-colors shrink-0">
                                        <i class="fa-solid fa-trash text-sm"></i>
                                    </button>
                                </div>
                                @endforeach
                            </div>
                            @endif

                            <div>
                                <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 mb-2">إضافة مرفقات جديدة (يمكنك تحديد عدة ملفات)</label>
                                <input wire:model="newAttachments" type="file" multiple class="w-full bg-white dark:bg-[#080C14] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-3 focus:ring-2 focus:ring-primary focus:border-primary dark:text-white transition-all text-sm">
                                <div wire:loading wire:target="newAttachments" class="text-primary text-sm mt-2"><i class="fa-solid fa-spinner fa-spin mr-1"></i> جاري الرفع...</div>
                                @error('newAttachments.*') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                </div> <!-- End Grid -->
            </div>
            <div class="px-6 py-4 border-t border-gray-100 dark:border-gray-800 flex justify-end gap-2 bg-gray-50 dark:bg-[#0A101A]/50 shrink-0">
                <button type="button" wire:click="closeLessonModal" class="px-6 py-2.5 rounded-2xl text-gray-700 dark:text-gray-300 font-medium hover:bg-gray-200 dark:hover:bg-gray-800 transition-colors">إلغاء</button>
                <button wire:click="saveLesson" class="px-6 py-2.5 rounded-2xl bg-primary text-white font-medium hover:bg-primary/90 transition-colors flex items-center gap-2">
                    <i class="fa-solid fa-save"></i> {{ $editLessonId ? 'تحديث الدرس' : 'إضافة الدرس' }}
                </button>
            </div>
        </div>
    </div>
    @endif

    <!-- Preview Modal -->
    @if($showPreviewModal && $previewLessonData)
    <div class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-black/70 backdrop-blur-sm">
        <div class="bg-white dark:bg-[#080C14] rounded-3xl w-full max-w-4xl shadow-2xl overflow-hidden flex flex-col max-h-[90vh]" @click.away="$wire.closePreviewModal()">
            <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-800 flex justify-between items-center shrink-0">
                <div class="flex items-center gap-3">
                    <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-primary/10 text-primary">
                        @if($previewLessonData->lesson_type === 'video')
                            <i class="fa-solid fa-play"></i>
                        @elseif($previewLessonData->lesson_type === 'quiz')
                            <i class="fa-solid fa-question"></i>
                        @elseif($previewLessonData->lesson_type === 'document')
                            <i class="fa-solid fa-file-pdf"></i>
                        @else
                            <i class="fa-solid fa-book"></i>
                        @endif
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white">{{ $previewLessonData->title }}</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400 flex items-center gap-2 mt-1">
                            <span><i class="fa-regular fa-clock"></i> {{ $previewLessonData->duration ?? '0' }} دقيقة</span>
                            <span>&bull;</span>
                            <span class="px-2 py-0.5 rounded bg-gray-100 dark:bg-gray-800 text-xs">{{ $previewLessonData->lesson_type === 'video' ? 'فيديو' : 'مستند/نص' }}</span>
                        </p>
                    </div>
                </div>
                <button wire:click="closePreviewModal" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 bg-gray-50 dark:bg-[#0A101A] p-2 rounded-xl transition-colors">
                    <i class="fa-solid fa-xmark text-xl w-5 h-5 flex items-center justify-center"></i>
                </button>
            </div>
            
            <div class="p-6 overflow-y-auto custom-scrollbar flex-grow space-y-6">
                <!-- Video Player -->
                @if($previewLessonData->lesson_type === 'video' && $previewLessonData->video)
                    <div class="aspect-video bg-black rounded-2xl overflow-hidden shadow-lg border border-gray-100 dark:border-gray-800">
                        @if($previewLessonData->video->provider === 'youtube')
                            @php
                                preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/i', $previewLessonData->video->video_url, $match);
                                $youtubeId = $match[1] ?? null;
                            @endphp
                            @if($youtubeId)
                                <iframe class="w-full h-full" src="https://www.youtube.com/embed/{{ $youtubeId }}" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                            @else
                                <div class="w-full h-full flex items-center justify-center text-gray-400">رابط يوتيوب غير صالح</div>
                            @endif
                        @elseif($previewLessonData->video->provider === 'local')
                            <video class="w-full h-full" controls controlsList="nodownload">
                                <source src="{{ Storage::url($previewLessonData->video->video_url) }}" type="video/mp4">
                                المتصفح الخاص بك لا يدعم تشغيل الفيديو.
                            </video>
                        @elseif($previewLessonData->video->provider === 'vimeo')
                            <!-- Simplified vimeo check -->
                            @php
                                preg_match('/vimeo\.com\/([0-9]+)/i', $previewLessonData->video->video_url, $match);
                                $vimeoId = $match[1] ?? null;
                            @endphp
                            @if($vimeoId)
                                <iframe src="https://player.vimeo.com/video/{{ $vimeoId }}" class="w-full h-full" frameborder="0" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen></iframe>
                            @else
                                <div class="w-full h-full flex items-center justify-center text-gray-400">رابط فيميو غير صالح</div>
                            @endif
                        @endif
                    </div>
                @endif

                <!-- Description -->
                @if($previewLessonData->description)
                <div class="bg-gray-50 dark:bg-[#0A101A] p-5 rounded-2xl border border-gray-100 dark:border-gray-800">
                    <h4 class="font-bold text-gray-900 dark:text-white mb-2">وصف الدرس</h4>
                    <p class="text-gray-600 dark:text-gray-400 leading-relaxed whitespace-pre-line">{{ $previewLessonData->description }}</p>
                </div>
                @endif

                <!-- Attachments -->
                @if($previewLessonData->attachments && $previewLessonData->attachments->count() > 0)
                <div>
                    <h4 class="font-bold text-gray-900 dark:text-white mb-3 flex items-center gap-2">
                        <i class="fa-solid fa-paperclip text-primary"></i>
                        المرفقات ({{ $previewLessonData->attachments->count() }})
                    </h4>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach($previewLessonData->attachments as $attachment)
                        <a href="{{ Storage::url($attachment->file_path) }}" target="_blank" class="flex items-center gap-3 p-3 bg-white dark:bg-[#080C14] border border-gray-200 dark:border-gray-800 rounded-xl hover:border-primary transition-colors group">
                            <div class="w-10 h-10 rounded-lg bg-primary/10 text-primary flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-file-alt text-lg"></i>
                            </div>
                            <div class="overflow-hidden">
                                <div class="truncate text-sm font-bold text-gray-900 dark:text-white group-hover:text-primary transition-colors">
                                    {{ $attachment->original_name }}
                                </div>
                                <div class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                                    {{ number_format($attachment->file_size / 1024 / 1024, 2) }} MB
                                </div>
                            </div>
                            <i class="fa-solid fa-download ml-auto text-gray-400 group-hover:text-primary transition-colors"></i>
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
            
            <div class="px-6 py-4 border-t border-gray-100 dark:border-gray-800 bg-gray-50 dark:bg-[#0A101A]/50 shrink-0 flex justify-end">
                <button type="button" wire:click="closePreviewModal" class="px-6 py-2.5 rounded-2xl bg-gray-200 dark:bg-gray-800 text-gray-700 dark:text-gray-300 font-medium hover:bg-gray-300 dark:hover:bg-gray-700 transition-colors">إغلاق المعاينة</button>
            </div>
        </div>
    </div>
    @endif
    
    <!-- Delete Modal -->
    @if($showDeleteModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm">
        <div class="bg-white dark:bg-[#080C14] rounded-3xl w-full max-w-sm shadow-xl overflow-hidden text-center p-6" @click.away="$wire.closeDeleteModal()">
            <div class="w-16 h-16 bg-red-100 dark:bg-red-900/30 rounded-full flex items-center justify-center mx-auto mb-4 text-red-500">
                <i class="fa-solid fa-triangle-exclamation text-3xl"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">تأكيد الحذف</h3>
            <p class="text-gray-500 dark:text-gray-400 mb-6">
                هل أنت متأكد أنك تريد حذف هذا {{ $deleteType === 'section' ? 'القسم' : 'الدرس' }}؟ 
                @if($deleteType === 'section') <br><span class="text-xs text-red-500 mt-1 block">ملاحظة: سيتم حذف جميع الدروس المرتبطة بهذا القسم أيضاً.</span> @endif
            </p>
            <div class="flex justify-center gap-3">
                <button type="button" wire:click="closeDeleteModal" class="px-6 py-2.5 rounded-2xl bg-gray-100 dark:bg-[#0A101A] text-gray-700 dark:text-gray-300 font-medium hover:bg-gray-200 dark:hover:bg-gray-800 transition-colors">إلغاء</button>
                <button wire:click="executeDelete" class="px-6 py-2.5 rounded-2xl bg-red-500 text-white font-medium hover:bg-red-600 transition-colors">
                    نعم، احذف
                </button>
            </div>
        </div>
    </div>
    @endif
</div>