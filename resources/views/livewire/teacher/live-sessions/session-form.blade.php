<div>
    <div class="p-6">
        <!-- Header -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                    {{ $isEdit ? 'تعديل البث: ' . $title : 'جدولة بث مباشر جديد' }}
                </h1>
                <p class="text-gray-500 dark:text-gray-400 mt-1">أدخل تفاصيل وموعد البث للتواصل المباشر مع طلابك</p>
            </div>
            <a href="{{ route('teacher.live-sessions') }}" class="bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 px-6 py-2.5 rounded-3xl font-medium hover:bg-gray-200 dark:hover:bg-gray-700 transition-colors flex items-center gap-2">
                <i class="fa-solid fa-arrow-right"></i>
                <span>عودة لحصص البث</span>
            </a>
        </div>

        <form wire:submit.prevent="save" class="space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Main Info -->
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white dark:bg-[#080C14] rounded-3xl p-6 shadow-sm border border-gray-100 dark:border-gray-800">
                        <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-4 border-b border-gray-100 dark:border-gray-800 pb-3">معلومات البث</h2>
                        
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">عنوان البث <span class="text-red-500">*</span></label>
                                <input wire:model="title" type="text" class="w-full bg-gray-50 dark:bg-[#0A101A] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-primary focus:border-primary dark:text-white transition-all" placeholder="مثال: مراجعة نهائية للفصل الأول">
                                @error('title') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">وصف البث (اختياري)</label>
                                <textarea wire:model="description" rows="4" class="w-full bg-gray-50 dark:bg-[#0A101A] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-primary focus:border-primary dark:text-white transition-all" placeholder="ما هي المحاور التي سيتم مناقشتها؟..."></textarea>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">تاريخ ووقت البث <span class="text-red-500">*</span></label>
                                    <input wire:model="starts_at" type="datetime-local" class="w-full bg-gray-50 dark:bg-[#0A101A] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-primary focus:border-primary dark:text-white transition-all">
                                    @error('starts_at') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">منصة البث <span class="text-red-500">*</span></label>
                                    <select wire:model="meeting_provider" class="w-full bg-gray-50 dark:bg-[#0A101A] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-primary focus:border-primary dark:text-white transition-all">
                                        <option value="zoom">Zoom</option>
                                        <option value="google_meet">Google Meet</option>
                                        <option value="teams">Microsoft Teams</option>
                                        <option value="other">منصة أخرى</option>
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">رابط الاجتماع (Meeting URL)</label>
                                <input wire:model="meeting_url" type="url" class="w-full bg-gray-50 dark:bg-[#0A101A] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-primary focus:border-primary dark:text-white transition-all text-left" dir="ltr" placeholder="https://zoom.us/j/...">
                                @error('meeting_url') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>

                            @if($isEdit)
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">رابط التسجيل (عد البث) - اختياري</label>
                                <input wire:model="recorded_url" type="url" class="w-full bg-gray-50 dark:bg-[#0A101A] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-primary focus:border-primary dark:text-white transition-all text-left" dir="ltr" placeholder="https://youtube.com/...">
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Sidebar Info -->
                <div class="space-y-6">
                    <div class="bg-white dark:bg-[#080C14] rounded-3xl p-6 shadow-sm border border-gray-100 dark:border-gray-800">
                        <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-4 border-b border-gray-100 dark:border-gray-800 pb-3">الارتباطات</h2>
                        
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">ربط بكورس (اختياري)</label>
                                <select wire:model="course_id" class="w-full bg-gray-50 dark:bg-[#0A101A] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-primary focus:border-primary dark:text-white transition-all">
                                    <option value="">بث عام (مفتوح للجميع)</option>
                                    @foreach($courses as $course)
                                        <option value="{{ $course->id }}">{{ $course->title }}</option>
                                    @endforeach
                                </select>
                                <p class="text-xs text-gray-500 mt-1">إذا تم تحديد كورس، سيتمكن طلاب الكورس فقط من الدخول للبث.</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">المادة</label>
                                <select wire:model="subject_id" class="w-full bg-gray-50 dark:bg-[#0A101A] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-primary focus:border-primary dark:text-white transition-all">
                                    <option value="">بدون مادة</option>
                                    @foreach($subjects as $subject)
                                        <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-[#080C14] rounded-3xl p-6 shadow-sm border border-gray-100 dark:border-gray-800">
                        <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-4 border-b border-gray-100 dark:border-gray-800 pb-3">الصورة المصغرة</h2>
                        
                        <div class="space-y-4">
                            <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 dark:border-gray-700 border-dashed rounded-xl relative overflow-hidden bg-gray-50 dark:bg-[#0A101A]">
                                <div class="space-y-1 text-center">
                                    @if ($thumbnail)
                                        <img src="{{ $thumbnail->temporaryUrl() }}" class="mx-auto h-32 object-cover rounded-lg">
                                    @elseif ($existing_thumbnail)
                                        <img src="{{ Storage::url($existing_thumbnail) }}" class="mx-auto h-32 object-cover rounded-lg">
                                    @else
                                        <i class="fa-solid fa-image text-3xl text-gray-400"></i>
                                        <div class="flex text-sm text-gray-600 dark:text-gray-400 mt-2">
                                            <span>اختر صورة</span>
                                        </div>
                                    @endif
                                    <input id="thumbnail-input" wire:model="thumbnail" type="file" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" accept="image/*">
                                </div>
                            </div>
                            <div wire:loading wire:target="thumbnail" class="text-sm text-primary mt-1">جاري الرفع...</div>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-[#080C14] rounded-3xl p-6 shadow-sm border border-gray-100 dark:border-gray-800">
                        <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-4 border-b border-gray-100 dark:border-gray-800 pb-3">نشر وحفظ</h2>
                        
                        <div class="space-y-4">
                            @if($isEdit)
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">حالة البث</label>
                                <select wire:model="status" class="w-full bg-gray-50 dark:bg-[#0A101A] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-primary focus:border-primary dark:text-white transition-all">
                                    <option value="upcoming">قادم (مجدول)</option>
                                    <option value="live">مباشر الآن</option>
                                    <option value="recorded">منتهي (مسجل)</option>
                                    <option value="cancelled">ملغي</option>
                                </select>
                            </div>
                            @endif

                            <button type="submit" class="w-full bg-primary hover:bg-primary/90 text-white font-bold py-3 px-4 rounded-2xl transition-colors shadow-lg shadow-primary/30 flex items-center justify-center gap-2">
                                <i class="fa-solid fa-save"></i>
                                <span>{{ $isEdit ? 'حفظ التعديلات' : 'جدولة البث' }}</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
