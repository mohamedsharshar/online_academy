<div>
    <div class="p-6">
        <!-- Header -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                    {{ $isEdit ? 'تعديل الكورس: ' . $title : 'إضافة كورس جديد' }}
                </h1>
                <p class="text-gray-500 dark:text-gray-400 mt-1">أدخل تفاصيل الكورس، يمكنك حفظه كمسودة ونشره لاحقاً</p>
            </div>
            <a href="{{ route('teacher.courses') }}" class="bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 px-6 py-2.5 rounded-3xl font-medium hover:bg-gray-200 dark:hover:bg-gray-700 transition-colors flex items-center gap-2">
                <i class="fa-solid fa-arrow-right"></i>
                <span>عودة للكورسات</span>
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
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">عنوان الكورس <span class="text-red-500">*</span></label>
                                <input wire:model.live="title" type="text" class="w-full bg-gray-50 dark:bg-[#0A101A] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-primary focus:border-primary dark:text-white transition-all" placeholder="مثال: دورة الفيزياء الشاملة للثانوية العامة">
                                @error('title') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">الرابط المخصص (Slug) <span class="text-red-500">*</span></label>
                                <input wire:model="slug" type="text" class="w-full bg-gray-50 dark:bg-[#0A101A] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-primary focus:border-primary dark:text-white transition-all text-left" dir="ltr">
                                @error('slug') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">وصف قصير</label>
                                <textarea wire:model="short_description" rows="2" class="w-full bg-gray-50 dark:bg-[#0A101A] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-primary focus:border-primary dark:text-white transition-all" placeholder="نبذة مختصرة عن الكورس..."></textarea>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">الوصف الكامل</label>
                                <textarea wire:model="full_description" rows="5" class="w-full bg-gray-50 dark:bg-[#0A101A] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-primary focus:border-primary dark:text-white transition-all" placeholder="اكتب كل التفاصيل وما سيتعلمه الطالب..."></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Pricing -->
                    <div class="bg-white dark:bg-[#080C14] rounded-3xl p-6 shadow-sm border border-gray-100 dark:border-gray-800">
                        <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-4 border-b border-gray-100 dark:border-gray-800 pb-3">التسعير</h2>
                        
                        <div class="space-y-4">
                            <label class="flex items-center gap-3 cursor-pointer p-3 border border-gray-200 dark:border-gray-700 rounded-xl bg-gray-50 dark:bg-[#0A101A] hover:border-primary transition-colors">
                                <input wire:model.live="is_free" type="checkbox" class="w-5 h-5 text-primary bg-white border-gray-300 rounded focus:ring-primary focus:ring-2">
                                <span class="text-gray-700 dark:text-gray-300 font-medium">كورس مجاني (لا يتطلب دفع)</span>
                            </label>

                            @if(!$is_free)
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">السعر (ر.س) <span class="text-red-500">*</span></label>
                                        <input wire:model="price" type="number" step="0.01" min="0" class="w-full bg-gray-50 dark:bg-[#0A101A] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-primary focus:border-primary dark:text-white transition-all">
                                        @error('price') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">الخصم (ر.س) - اختياري</label>
                                        <input wire:model="discount" type="number" step="0.01" min="0" class="w-full bg-gray-50 dark:bg-[#0A101A] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-primary focus:border-primary dark:text-white transition-all">
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Sidebar Info -->
                <div class="space-y-6">
                    <div class="bg-white dark:bg-[#080C14] rounded-3xl p-6 shadow-sm border border-gray-100 dark:border-gray-800">
                        <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-4 border-b border-gray-100 dark:border-gray-800 pb-3">التصنيف</h2>
                        
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">القسم</label>
                                <select wire:model="category_id" class="w-full bg-gray-50 dark:bg-[#0A101A] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-primary focus:border-primary dark:text-white transition-all">
                                    <option value="">اختر القسم...</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">المرحلة الدراسية</label>
                                <select wire:model.live="grade_id" class="w-full bg-gray-50 dark:bg-[#0A101A] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-primary focus:border-primary dark:text-white transition-all">
                                    <option value="">بدون مرحلة محددة</option>
                                    @foreach($grades as $grade)
                                        <option value="{{ $grade->id }}">{{ $grade->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            @if(count($subjects) > 0)
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">المادة</label>
                                <select wire:model="subject_id" class="w-full bg-gray-50 dark:bg-[#0A101A] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-primary focus:border-primary dark:text-white transition-all">
                                    <option value="">اختر المادة...</option>
                                    @foreach($subjects as $subject)
                                        <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @endif
                        </div>
                    </div>

                    <div class="bg-white dark:bg-[#080C14] rounded-3xl p-6 shadow-sm border border-gray-100 dark:border-gray-800">
                        <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-4 border-b border-gray-100 dark:border-gray-800 pb-3">الوسائط</h2>
                        
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">الصورة المصغرة (Thumbnail)</label>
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
                                @error('thumbnail') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-[#080C14] rounded-3xl p-6 shadow-sm border border-gray-100 dark:border-gray-800">
                        <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-4 border-b border-gray-100 dark:border-gray-800 pb-3">حالة النشر</h2>
                        
                        <div class="space-y-4">
                            <select wire:model="status" class="w-full bg-gray-50 dark:bg-[#0A101A] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-primary focus:border-primary dark:text-white transition-all">
                                <option value="draft">مسودة (غير منشور)</option>
                                <option value="published">منشور للطلاب</option>
                            </select>

                            <button type="submit" class="w-full bg-primary hover:bg-primary/90 text-white font-bold py-3 px-4 rounded-2xl transition-colors shadow-lg shadow-primary/30 flex items-center justify-center gap-2">
                                <i class="fa-solid fa-save"></i>
                                <span>{{ $isEdit ? 'حفظ التعديلات' : 'إنشاء الكورس' }}</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
