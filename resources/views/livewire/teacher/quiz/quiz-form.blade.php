<div>
    <div class="p-6">
        <!-- Header -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                    {{ $isEdit ? 'تعديل الاختبار: ' . $title : 'إنشاء اختبار جديد' }}
                </h1>
                <p class="text-gray-500 dark:text-gray-400 mt-1">قم بإعداد الاختبار الخاص بطلابك وحدد القواعد والدرجات</p>
            </div>
            <a href="{{ route('teacher.quizzes') }}" class="bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 px-6 py-2.5 rounded-3xl font-medium hover:bg-gray-200 dark:hover:bg-gray-700 transition-colors flex items-center gap-2">
                <i class="fa-solid fa-arrow-right"></i>
                <span>عودة للاختبارات</span>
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
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">عنوان الاختبار <span class="text-red-500">*</span></label>
                                <input wire:model="title" type="text" class="w-full bg-gray-50 dark:bg-[#0A101A] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-primary focus:border-primary dark:text-white transition-all" placeholder="مثال: اختبار الوحدة الأولى">
                                @error('title') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">وصف الاختبار (تعليمات)</label>
                                <textarea wire:model="description" rows="3" class="w-full bg-gray-50 dark:bg-[#0A101A] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-primary focus:border-primary dark:text-white transition-all" placeholder="تعليمات للطلاب قبل البدء في الاختبار..."></textarea>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">مدة الاختبار (بالدقائق)</label>
                                    <input wire:model="duration" type="number" min="1" class="w-full bg-gray-50 dark:bg-[#0A101A] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-primary focus:border-primary dark:text-white transition-all" placeholder="مثال: 30">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">درجة النجاح (%) <span class="text-red-500">*</span></label>
                                    <input wire:model="passing_score" type="number" min="1" max="100" class="w-full bg-gray-50 dark:bg-[#0A101A] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-primary focus:border-primary dark:text-white transition-all" placeholder="مثال: 50">
                                    @error('passing_score') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">عدد المحاولات المسموحة <span class="text-red-500">*</span></label>
                                    <input wire:model="maximum_attempts" type="number" min="1" class="w-full bg-gray-50 dark:bg-[#0A101A] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-primary focus:border-primary dark:text-white transition-all" placeholder="مثال: 1">
                                    @error('maximum_attempts') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-[#080C14] rounded-3xl p-6 shadow-sm border border-gray-100 dark:border-gray-800">
                        <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-4 border-b border-gray-100 dark:border-gray-800 pb-3">إعدادات العرض والتوقيت</h2>
                        
                        <div class="space-y-4">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">متاح من (اختياري)</label>
                                    <input wire:model="available_from" type="datetime-local" class="w-full bg-gray-50 dark:bg-[#0A101A] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-primary focus:border-primary dark:text-white transition-all">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">متاح حتى (اختياري)</label>
                                    <input wire:model="available_until" type="datetime-local" class="w-full bg-gray-50 dark:bg-[#0A101A] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-primary focus:border-primary dark:text-white transition-all">
                                    @error('available_until') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            
                            <div class="space-y-3 pt-2">
                                <label class="flex items-center gap-3 cursor-pointer">
                                    <input wire:model="random_questions" type="checkbox" class="w-5 h-5 text-primary bg-white border-gray-300 rounded focus:ring-primary focus:ring-2">
                                    <span class="text-gray-700 dark:text-gray-300 font-medium">ترتيب عشوائي للأسئلة</span>
                                </label>
                                <label class="flex items-center gap-3 cursor-pointer">
                                    <input wire:model="random_options" type="checkbox" class="w-5 h-5 text-primary bg-white border-gray-300 rounded focus:ring-primary focus:ring-2">
                                    <span class="text-gray-700 dark:text-gray-300 font-medium">ترتيب عشوائي للإجابات</span>
                                </label>
                                <label class="flex items-center gap-3 cursor-pointer">
                                    <input wire:model="show_score" type="checkbox" class="w-5 h-5 text-primary bg-white border-gray-300 rounded focus:ring-primary focus:ring-2">
                                    <span class="text-gray-700 dark:text-gray-300 font-medium">عرض النتيجة للطالب بعد الانتهاء</span>
                                </label>
                                <label class="flex items-center gap-3 cursor-pointer">
                                    <input wire:model="show_correct_answers" type="checkbox" class="w-5 h-5 text-primary bg-white border-gray-300 rounded focus:ring-primary focus:ring-2">
                                    <span class="text-gray-700 dark:text-gray-300 font-medium">عرض الإجابات الصحيحة للطالب بعد الانتهاء</span>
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
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">حالة الاختبار</label>
                                <select wire:model="quiz_status" class="w-full bg-gray-50 dark:bg-[#0A101A] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-primary focus:border-primary dark:text-white transition-all">
                                    <option value="draft">مسودة (غير ظاهر)</option>
                                    <option value="published">منشور</option>
                                    <option value="archived">مؤرشف</option>
                                </select>
                            </div>

                            <button type="submit" class="w-full bg-primary hover:bg-primary/90 text-white font-bold py-3 px-4 rounded-2xl transition-colors shadow-lg shadow-primary/30 flex items-center justify-center gap-2">
                                <i class="fa-solid fa-save"></i>
                                <span>{{ $isEdit ? 'حفظ التعديلات' : 'إنشاء الاختبار' }}</span>
                            </button>
                            
                            @if($isEdit)
                            <p class="text-xs text-center text-gray-500 mt-2">
                                يمكنك إضافة وإدارة الأسئلة بعد حفظ الاختبار من صفحة إدارة الأسئلة.
                            </p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
