<div>
    <div class="p-6">
        <!-- Header -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                    {{ $isEdit ? 'تعديل الواجب: ' . $title : 'إنشاء واجب جديد' }}
                </h1>
                <p class="text-gray-500 dark:text-gray-400 mt-1">قم بإعداد الواجب وتحديد درجاته وموعد التسليم</p>
            </div>
            <a href="{{ route('teacher.assignments') }}" class="bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 px-6 py-2.5 rounded-3xl font-medium hover:bg-gray-200 dark:hover:bg-gray-700 transition-colors flex items-center gap-2">
                <i class="fa-solid fa-arrow-right"></i>
                <span>عودة للواجبات</span>
            </a>
        </div>

        <form wire:submit.prevent="save" class="space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Main Info -->
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white dark:bg-[#080C14] rounded-3xl p-6 shadow-sm border border-gray-100 dark:border-gray-800">
                        <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-4 border-b border-gray-100 dark:border-gray-800 pb-3">المعلومات الأساسية</h2>
                        
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">عنوان الواجب <span class="text-red-500">*</span></label>
                                <input wire:model="title" type="text" class="w-full bg-gray-50 dark:bg-[#0A101A] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-primary focus:border-primary dark:text-white transition-all" placeholder="مثال: واجب الدرس الأول">
                                @error('title') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">وصف الواجب</label>
                                <textarea wire:model="description" rows="2" class="w-full bg-gray-50 dark:bg-[#0A101A] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-primary focus:border-primary dark:text-white transition-all" placeholder="نبذة عن الواجب..."></textarea>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">تعليمات مفصلة للطالب</label>
                                <textarea wire:model="instructions" rows="4" class="w-full bg-gray-50 dark:bg-[#0A101A] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-primary focus:border-primary dark:text-white transition-all" placeholder="الخطوات المطلوبة لحل الواجب بالتفصيل..."></textarea>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">الدرجة النهائية <span class="text-red-500">*</span></label>
                                    <input wire:model="max_grade" type="number" min="1" class="w-full bg-gray-50 dark:bg-[#0A101A] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-primary focus:border-primary dark:text-white transition-all">
                                    @error('max_grade') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">درجة النجاح <span class="text-red-500">*</span></label>
                                    <input wire:model="passing_grade" type="number" min="1" class="w-full bg-gray-50 dark:bg-[#0A101A] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-primary focus:border-primary dark:text-white transition-all">
                                    @error('passing_grade') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-[#080C14] rounded-3xl p-6 shadow-sm border border-gray-100 dark:border-gray-800">
                        <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-4 border-b border-gray-100 dark:border-gray-800 pb-3">إعدادات التسليم</h2>
                        
                        <div class="space-y-4">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">متاح من (اختياري)</label>
                                    <input wire:model="available_from" type="datetime-local" class="w-full bg-gray-50 dark:bg-[#0A101A] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-primary focus:border-primary dark:text-white transition-all">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">آخر موعد للتسليم (اختياري)</label>
                                    <input wire:model="due_date" type="datetime-local" class="w-full bg-gray-50 dark:bg-[#0A101A] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-primary focus:border-primary dark:text-white transition-all">
                                    @error('due_date') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            
                            <div class="space-y-3 pt-2">
                                <label class="flex items-center gap-3 cursor-pointer">
                                    <input wire:model="allow_late_submission" type="checkbox" class="w-5 h-5 text-primary bg-white border-gray-300 rounded focus:ring-primary focus:ring-2">
                                    <span class="text-gray-700 dark:text-gray-300 font-medium">السماح بالتسليم المتأخر (بعد انتهاء الوقت)</span>
                                </label>
                                <label class="flex items-center gap-3 cursor-pointer">
                                    <input wire:model="allow_resubmission" type="checkbox" class="w-5 h-5 text-primary bg-white border-gray-300 rounded focus:ring-primary focus:ring-2">
                                    <span class="text-gray-700 dark:text-gray-300 font-medium">السماح بإعادة التسليم (لتحسين الدرجة)</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar Info -->
                <div class="space-y-6">
                    <div class="bg-white dark:bg-[#080C14] rounded-3xl p-6 shadow-sm border border-gray-100 dark:border-gray-800">
                        <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-4 border-b border-gray-100 dark:border-gray-800 pb-3">الارتباطات</h2>
                        
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">ربط بكورس <span class="text-red-500">*</span></label>
                                <select wire:model="course_id" class="w-full bg-gray-50 dark:bg-[#0A101A] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-primary focus:border-primary dark:text-white transition-all">
                                    <option value="">اختر الكورس...</option>
                                    @foreach($courses as $course)
                                        <option value="{{ $course->id }}">{{ $course->title }}</option>
                                    @endforeach
                                </select>
                                @error('course_id') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-[#080C14] rounded-3xl p-6 shadow-sm border border-gray-100 dark:border-gray-800">
                        <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-4 border-b border-gray-100 dark:border-gray-800 pb-3">نشر وحفظ</h2>
                        
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">حالة الواجب</label>
                                <select wire:model="status" class="w-full bg-gray-50 dark:bg-[#0A101A] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-primary focus:border-primary dark:text-white transition-all">
                                    <option value="draft">مسودة (غير ظاهر)</option>
                                    <option value="published">منشور</option>
                                    <option value="archived">مؤرشف</option>
                                </select>
                            </div>

                            <button type="submit" class="w-full bg-primary hover:bg-primary/90 text-white font-bold py-3 px-4 rounded-2xl transition-colors shadow-lg shadow-primary/30 flex items-center justify-center gap-2">
                                <i class="fa-solid fa-save"></i>
                                <span>{{ $isEdit ? 'حفظ التعديلات' : 'إنشاء الواجب' }}</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
