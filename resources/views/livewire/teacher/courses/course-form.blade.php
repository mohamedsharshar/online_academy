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

        @if(session('success'))
            <div class="mb-6 bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10 dark:text-emerald-400 p-4 rounded-xl font-bold border border-emerald-100 dark:border-emerald-500/20">
                <i class="fa-solid fa-circle-check mr-2"></i> {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 bg-rose-50 text-rose-600 dark:bg-rose-500/10 dark:text-rose-400 p-4 rounded-xl font-bold border border-rose-100 dark:border-rose-500/20">
                <i class="fa-solid fa-circle-xmark mr-2"></i> {{ session('error') }}
            </div>
        @endif

        <form wire:submit.prevent="save" class="space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- ═══════════════════════════════════════════
                     MAIN CONTENT (2/3)
                ════════════════════════════════════════════ -->
                <div class="lg:col-span-2 space-y-6">

                    <!-- Basic Info Card -->
                    <div class="bg-white dark:bg-[#080C14] rounded-3xl p-6 shadow-sm border border-gray-100 dark:border-gray-800">
                        <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-4 border-b border-gray-100 dark:border-gray-800 pb-3">المعلومات الأساسية</h2>

                        <div class="space-y-4">
                            <!-- Title -->
                            <div>
                                <label for="course-title" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    عنوان الكورس <span class="text-red-500">*</span>
                                </label>
                                <input id="course-title"
                                       wire:model.live="title"
                                       type="text"
                                       class="w-full bg-gray-50 dark:bg-[#0A101A] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-primary focus:border-primary dark:text-white transition-all"
                                       placeholder="مثال: دورة الفيزياء الشاملة للثانوية العامة">
                                @error('title') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <!-- Slug -->
                            <div>
                                <label for="course-slug" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    الرابط المخصص (Slug)
                                </label>
                                <input id="course-slug"
                                       wire:model="slug"
                                       type="text"
                                       class="w-full bg-gray-50 dark:bg-[#0A101A] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-primary focus:border-primary dark:text-white transition-all text-left font-mono text-sm"
                                       dir="ltr">
                                @error('slug') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <!-- Short Description -->
                            <div>
                                <label for="course-short-desc" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    وصف قصير
                                    <span class="text-gray-400 font-normal text-xs mr-1">(يظهر في بطاقات الكورس)</span>
                                </label>
                                <textarea id="course-short-desc"
                                          wire:model="short_description"
                                          rows="2"
                                          maxlength="500"
                                          class="w-full bg-gray-50 dark:bg-[#0A101A] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-primary focus:border-primary dark:text-white transition-all resize-none"
                                          placeholder="نبذة مختصرة عن الكورس..."></textarea>
                                @error('short_description') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <!-- Full Description -->
                            <div wire:ignore>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    الوصف الكامل
                                    <span class="text-gray-400 font-normal text-xs mr-1">(محرر نصوص متكامل)</span>
                                </label>
                                <textarea id="full-description-editor" wire:model="full_description" class="hidden"></textarea>
                                <div id="full-description-container" class="rounded-xl overflow-hidden border border-gray-200 dark:border-gray-700 ring-primary focus-within:ring-2"></div>
                            </div>
                            @error('full_description') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Course Content Details -->
                    <div class="bg-white dark:bg-[#080C14] rounded-3xl p-6 shadow-sm border border-gray-100 dark:border-gray-800">
                        <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-4 border-b border-gray-100 dark:border-gray-800 pb-3">تفاصيل المحتوى</h2>

                        <div class="space-y-4">
                            <!-- Objectives -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">ماذا سيتعلم الطالب؟ (Objectives)</label>
                                <textarea wire:model="objectives" rows="3" class="w-full bg-gray-50 dark:bg-[#0A101A] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-primary focus:border-primary dark:text-white transition-all" placeholder="اكتب كل نقطة في سطر منفصل..."></textarea>
                                @error('objectives') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <!-- Requirements -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">متطلبات الكورس (Requirements)</label>
                                <textarea wire:model="requirements" rows="3" class="w-full bg-gray-50 dark:bg-[#0A101A] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-primary focus:border-primary dark:text-white transition-all" placeholder="مثال: يجب أن يكون الطالب ملماً بأساسيات..."></textarea>
                                @error('requirements') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- SEO -->
                    <div class="bg-white dark:bg-[#080C14] rounded-3xl p-6 shadow-sm border border-gray-100 dark:border-gray-800">
                        <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-4 border-b border-gray-100 dark:border-gray-800 pb-3">تحسين محركات البحث (SEO)</h2>

                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">عنوان الـ SEO</label>
                                <input wire:model="seo_title" type="text" class="w-full bg-gray-50 dark:bg-[#0A101A] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-primary focus:border-primary dark:text-white transition-all" placeholder="عنوان يظهر في نتائج بحث جوجل...">
                                @error('seo_title') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">وصف الـ SEO</label>
                                <textarea wire:model="seo_description" rows="2" class="w-full bg-gray-50 dark:bg-[#0A101A] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-primary focus:border-primary dark:text-white transition-all"></textarea>
                                @error('seo_description') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">الكلمات المفتاحية (Keywords)</label>
                                <input wire:model="meta_keywords" type="text" class="w-full bg-gray-50 dark:bg-[#0A101A] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-primary focus:border-primary dark:text-white transition-all" placeholder="فيزياء, ثانوية عامة, مراجعة...">
                                @error('meta_keywords') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                </div>

                <!-- ═══════════════════════════════════════════
                     SIDEBAR (1/3)
                ════════════════════════════════════════════ -->
                <div class="space-y-6">

                    <!-- Publish Status Card -->
                    <div class="bg-white dark:bg-[#080C14] rounded-3xl p-6 shadow-sm border border-gray-100 dark:border-gray-800">
                        <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-4 border-b border-gray-100 dark:border-gray-800 pb-3">حالة النشر</h2>

                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">الحالة</label>
                                <select wire:model="status" class="w-full bg-gray-50 dark:bg-[#0A101A] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-primary focus:border-primary dark:text-white transition-all">
                                    <option value="draft">مسودة (غير منشور)</option>
                                    <option value="published">منشور للطلاب</option>
                                    <option value="hidden">مخفي</option>
                                    <option value="archived">مؤرشف</option>
                                </select>
                                @error('status') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <button type="submit"
                                    class="w-full bg-primary hover:bg-primary/90 text-white font-bold py-3 px-4 rounded-2xl transition-all shadow-lg shadow-primary/20 flex items-center justify-center gap-2 disabled:opacity-60 disabled:cursor-not-allowed"
                                    wire:loading.attr="disabled"
                                    wire:loading.class="opacity-60">
                                <span wire:loading.remove wire:target="save">
                                    <i class="fa-solid fa-save"></i>
                                    {{ $isEdit ? 'حفظ التعديلات' : 'إنشاء الكورس' }}
                                </span>
                                <span wire:loading wire:target="save" class="flex items-center gap-2">
                                    <i class="fa-solid fa-spinner fa-spin"></i>
                                    جاري الحفظ...
                                </span>
                            </button>
                        </div>
                    </div>

                    <!-- Classification -->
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

                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">المستوى</label>
                                    <select wire:model="level" class="w-full bg-gray-50 dark:bg-[#0A101A] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-primary dark:text-white">
                                        <option value="all">جميع المستويات</option>
                                        <option value="beginner">مبتدئ</option>
                                        <option value="intermediate">متوسط</option>
                                        <option value="advanced">متقدم</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">اللغة</label>
                                    <select wire:model="language" class="w-full bg-gray-50 dark:bg-[#0A101A] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-primary dark:text-white">
                                        <option value="ar">العربية</option>
                                        <option value="en">English</option>
                                    </select>
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">المدة (ساعات)</label>
                                <input wire:model="duration_hours" type="number" step="0.5" class="w-full bg-gray-50 dark:bg-[#0A101A] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-primary dark:text-white">
                            </div>
                        </div>
                    </div>

                    <!-- Pricing Card -->
                    <div class="bg-white dark:bg-[#080C14] rounded-3xl p-6 shadow-sm border border-gray-100 dark:border-gray-800">
                        <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-4 border-b border-gray-100 dark:border-gray-800 pb-3 flex items-center justify-between">
                            <span>التسعير والخصومات</span>
                            <i class="fa-solid fa-tags text-primary/60 text-sm"></i>
                        </h2>

                        <div class="space-y-4">
                            <label class="flex items-center gap-3 cursor-pointer p-3 border border-gray-200 dark:border-gray-700 rounded-xl bg-gray-50 dark:bg-[#0A101A] hover:border-primary transition-colors">
                                <input wire:model.live="is_free" type="checkbox" class="w-5 h-5 text-primary bg-white border-gray-300 rounded focus:ring-primary focus:ring-2">
                                <span class="text-gray-700 dark:text-gray-300 font-medium">كورس مجاني (لا يتطلب دفع)</span>
                            </label>

                            @if(!$is_free)
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-4">
                                    {{-- Original Price Input --}}
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                            السعر الأساسي (ج.م) <span class="text-rose-500">*</span>
                                        </label>
                                        <div class="relative rounded-xl shadow-sm">
                                            <input wire:model.live.debounce.300ms="price"
                                                   type="number"
                                                   step="0.01"
                                                   min="0"
                                                   class="w-full bg-gray-50 dark:bg-[#0A101A] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-2.5 pl-12 focus:ring-2 focus:ring-primary dark:text-white text-base font-semibold transition-all placeholder:text-gray-400"
                                                   placeholder="مثال: 2500">
                                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-xs font-bold text-gray-400">
                                                ج.م
                                            </div>
                                        </div>
                                        @error('price') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                                    </div>

                                    {{-- Discount Percentage Input --}}
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 flex items-center justify-between">
                                            <span>نسبة الخصم (%)</span>
                                            <span class="text-[11px] text-primary font-normal">بالنسبة المئوية %</span>
                                        </label>
                                        <div class="relative rounded-xl shadow-sm">
                                            <input wire:model.live.debounce.300ms="discount"
                                                   type="number"
                                                   step="1"
                                                   min="0"
                                                   max="100"
                                                   class="w-full bg-gray-50 dark:bg-[#0A101A] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-2.5 pl-10 focus:ring-2 focus:ring-primary dark:text-white text-base font-semibold transition-all placeholder:text-gray-400"
                                                   placeholder="مثال: 40">
                                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-sm font-bold text-primary">
                                                %
                                            </div>
                                        </div>
                                        @error('discount') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                                    </div>
                                </div>

                                {{-- Quick Discount Presets --}}
                                <div>
                                    <span class="text-xs text-gray-500 dark:text-gray-400 block mb-1.5">خصومات سريعة جاهزة:</span>
                                    <div class="flex flex-wrap gap-1.5">
                                        @foreach([10, 20, 25, 30, 40, 50, 70] as $preset)
                                            <button type="button"
                                                    wire:click="setDiscountPreset({{ $preset }})"
                                                    class="px-2.5 py-1 text-xs font-bold rounded-lg border transition-all {{ (float)$discount === (float)$preset ? 'bg-primary text-white border-primary shadow-sm shadow-primary/20' : 'bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-300 border-transparent hover:border-primary/40' }}">
                                                {{ $preset }}%
                                            </button>
                                        @endforeach
                                        @if((float)$discount > 0)
                                            <button type="button"
                                                    wire:click="setDiscountPreset(0)"
                                                    class="px-2.5 py-1 text-xs font-bold rounded-lg bg-rose-50 dark:bg-rose-950/40 text-rose-600 dark:text-rose-400 hover:bg-rose-100 transition-all">
                                                إلغاء الخصم
                                            </button>
                                        @endif
                                    </div>
                                </div>

                                {{-- Real-time Price Breakdown Card --}}
                                @if((float)$price > 0)
                                    <div class="p-4 rounded-2xl bg-slate-50 dark:bg-[#0A101A] border border-slate-200 dark:border-slate-800/80 transition-all">
                                        <div class="flex items-center justify-between pb-2 mb-2 border-b border-slate-200/70 dark:border-slate-800">
                                            <span class="text-xs font-bold text-gray-500 dark:text-gray-400 flex items-center gap-1.5">
                                                <i class="fa-solid fa-calculator text-primary text-[11px]"></i>
                                                تفاصيل السعر المحسوب:
                                            </span>
                                            @if((float)$discount > 0 && (float)$discount <= 100)
                                                <span class="inline-flex items-center gap-1 text-xs font-extrabold px-2.5 py-0.5 rounded-full bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-500/20">
                                                    <i class="fa-solid fa-bolt text-[10px]"></i>
                                                    خصم {{ (float)$discount }}% فعال
                                                </span>
                                            @else
                                                <span class="text-xs text-gray-400 font-medium">بدون خصم</span>
                                            @endif
                                        </div>

                                        <div class="space-y-2 text-sm">
                                            @if((float)$discount > 0 && (float)$discount <= 100)
                                                <div class="flex justify-between items-center text-xs text-gray-600 dark:text-gray-400">
                                                    <span>السعر قبل الخصم:</span>
                                                    <span class="line-through font-bold text-gray-400">{{ number_format((float)$price, 2) }} ج.م</span>
                                                </div>

                                                <div class="flex justify-between items-center text-xs text-rose-500 font-semibold">
                                                    <span>قيمة الخصم المقتطعة ({{ (float)$discount }}%):</span>
                                                    <span class="font-bold">- {{ number_format($this->calculatedDiscountAmount, 2) }} ج.م</span>
                                                </div>

                                                <div class="pt-2 border-t border-slate-200 dark:border-slate-800 flex justify-between items-center">
                                                    <span class="font-bold text-gray-900 dark:text-white">السعر النهائي للبيع:</span>
                                                    <span class="text-xl font-black text-primary">{{ number_format($this->calculatedFinalPrice, 2) }} ج.م</span>
                                                </div>

                                                <div class="mt-1 p-2 rounded-xl bg-emerald-50 dark:bg-emerald-950/30 text-emerald-700 dark:text-emerald-300 text-xs font-medium flex items-center gap-2">
                                                    <i class="fa-solid fa-circle-check text-emerald-500"></i>
                                                    <span>سيدفع الطالب <strong>{{ number_format($this->calculatedFinalPrice, 2) }} ج.م</strong> بدلاً من <strong>{{ number_format((float)$price, 2) }} ج.م</strong> (وفرت {{ number_format($this->calculatedDiscountAmount, 2) }} ج.م).</span>
                                                </div>
                                            @else
                                                <div class="flex justify-between items-center">
                                                    <span class="text-xs text-gray-600 dark:text-gray-400 font-medium">السعر النهائي للبيع:</span>
                                                    <span class="text-lg font-black text-primary">{{ number_format((float)$price, 2) }} ج.م</span>
                                                </div>
                                                <p class="text-[11px] text-gray-400 leading-relaxed">
                                                    💡 أدخل نسبة مئوية في خانة الخصم (مثلاً <strong>40</strong> تعني خصم 40%) ليتم احتساب قيمة الخصم والسعر النهائي فورياً.
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                @endif
                            @endif
                        </div>
                    </div>

                    <!-- Media Card -->
                    <div class="bg-white dark:bg-[#080C14] rounded-3xl p-6 shadow-sm border border-gray-100 dark:border-gray-800">
                        <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-4 border-b border-gray-100 dark:border-gray-800 pb-3">الوسائط والصور</h2>

                        <div class="space-y-6">
                            <!-- Thumbnail Upload -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    الصورة المصغرة (Thumbnail)
                                </label>
                                <div class="relative mt-1 group">
                                    <label for="thumbnail-input" class="cursor-pointer block">
                                        <div class="relative aspect-video rounded-xl border-2 border-dashed border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-[#0A101A] overflow-hidden flex items-center justify-center hover:border-primary transition-colors group-hover:bg-gray-100 dark:group-hover:bg-[#0A101A]/80">
                                            @if($thumbnail)
                                                <img src="{{ $thumbnail->temporaryUrl() }}" class="absolute inset-0 w-full h-full object-cover rounded-xl">
                                                <div class="absolute inset-0 bg-black/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity"><span class="text-white text-xs font-bold bg-black/60 px-3 py-1 rounded-full">تغيير الصورة</span></div>
                                            @elseif($existing_thumbnail)
                                                <img src="{{ asset('storage/' . $existing_thumbnail) }}" class="absolute inset-0 w-full h-full object-cover rounded-xl">
                                                <div class="absolute inset-0 bg-black/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity"><span class="text-white text-xs font-bold bg-black/60 px-3 py-1 rounded-full">تغيير الصورة</span></div>
                                            @else
                                                <div class="text-center py-6 px-4">
                                                    <i class="fa-solid fa-image text-3xl text-gray-300 dark:text-gray-600 mb-2 block"></i>
                                                    <p class="text-xs text-gray-500">اضغط لرفع الصورة المصغرة</p>
                                                </div>
                                            @endif
                                        </div>
                                    </label>
                                    <input id="thumbnail-input" wire:model="thumbnail" type="file" class="sr-only" accept="image/*" data-draft-ignore>
                                </div>
                                <div wire:loading wire:target="thumbnail" class="text-sm text-primary mt-2 flex items-center gap-2"><i class="fa-solid fa-spinner fa-spin"></i> جاري الرفع...</div>
                                @error('thumbnail') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <!-- Cover Upload -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    صورة الغلاف (Cover)
                                </label>
                                <div class="relative mt-1 group">
                                    <label for="cover-input" class="cursor-pointer block">
                                        <div class="relative aspect-video rounded-xl border-2 border-dashed border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-[#0A101A] overflow-hidden flex items-center justify-center hover:border-primary transition-colors group-hover:bg-gray-100 dark:group-hover:bg-[#0A101A]/80">
                                            @if($cover)
                                                <img src="{{ $cover->temporaryUrl() }}" class="absolute inset-0 w-full h-full object-cover rounded-xl">
                                                <div class="absolute inset-0 bg-black/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity"><span class="text-white text-xs font-bold bg-black/60 px-3 py-1 rounded-full">تغيير الغلاف</span></div>
                                            @elseif($existing_cover)
                                                <img src="{{ asset('storage/' . $existing_cover) }}" class="absolute inset-0 w-full h-full object-cover rounded-xl">
                                                <div class="absolute inset-0 bg-black/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity"><span class="text-white text-xs font-bold bg-black/60 px-3 py-1 rounded-full">تغيير الغلاف</span></div>
                                            @else
                                                <div class="text-center py-6 px-4">
                                                    <i class="fa-solid fa-panorama text-3xl text-gray-300 dark:text-gray-600 mb-2 block"></i>
                                                    <p class="text-xs text-gray-500">اضغط لرفع صورة الغلاف</p>
                                                </div>
                                            @endif
                                        </div>
                                    </label>
                                    <input id="cover-input" wire:model="cover" type="file" class="sr-only" accept="image/*" data-draft-ignore>
                                </div>
                                <div wire:loading wire:target="cover" class="text-sm text-primary mt-2 flex items-center gap-2"><i class="fa-solid fa-spinner fa-spin"></i> جاري الرفع...</div>
                                @error('cover') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </form>
    </div>

    {{-- TinyMCE Rich Text Editor --}}
    <script src="https://cdn.jsdelivr.net/npm/tinymce@7/tinymce.min.js" referrerpolicy="origin"></script>
    <script>
    (function () {
        const DARK_BG   = '#0A101A';
        const LIGHT_BG  = '#F9FAFB';

        function isDark() {
            return document.documentElement.classList.contains('dark');
        }

        function initTiny() {
            if (typeof tinymce === 'undefined') return;
            tinymce.remove('#full-description-editor');

            tinymce.init({
                selector: '#full-description-editor',
                license_key: 'gpl',
                target_list: false,
                link_assume_external_targets: true,
                fixed_toolbar_container: '#full-description-container',
                inline: false,
                height: 380,
                directionality: 'rtl',
                skin: isDark() ? 'oxide-dark' : 'oxide',
                content_css: isDark() ? 'dark' : 'default',
                plugins: [
                    'advlist', 'autolink', 'lists', 'link', 'image',
                    'charmap', 'preview', 'anchor', 'searchreplace',
                    'visualblocks', 'code', 'fullscreen', 'insertdatetime',
                    'media', 'table', 'wordcount'
                ],
                toolbar: [
                    'blocks fontsize | bold italic underline strikethrough | forecolor backcolor',
                    'alignright aligncenter alignleft alignjustify | bullist numlist outdent indent | link image table | removeformat code fullscreen'
                ],
                toolbar_mode: 'wrap',
                block_formats: 'عنوان رئيسي=h2;عنوان ثانوي=h3;عنوان فرعي=h4;فقرة=p;كود مضمّن=pre',
                content_style: `
                    @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap');
                    body {
                        font-family: 'Cairo', sans-serif;
                        font-size: 15px;
                        line-height: 1.8;
                        padding: 12px 16px;
                        background-color: ${isDark() ? DARK_BG : LIGHT_BG};
                        color: ${isDark() ? '#e2e8f0' : '#1e293b'};
                        direction: rtl;
                    }
                    h2, h3, h4 { font-weight: 900; margin-top: 1.25em; }
                    p { margin: 0.6em 0; }
                    ul, ol { padding-right: 1.5em; }
                    a { color: #06b6d4; }
                `,
                setup(editor) {
                    editor.on('init', function () {
                        const value = @json($full_description ?? '');
                        if (value) editor.setContent(value);
                    });
                    editor.on('input change keyup', function () {
                        const textarea = document.getElementById('full-description-editor');
                        if (textarea) {
                            textarea.value = editor.getContent();
                            textarea.dispatchEvent(new Event('input', { bubbles: true }));
                        }
                    });
                },
            });
        }

        document.addEventListener('DOMContentLoaded', initTiny);
        document.addEventListener('livewire:navigated', initTiny);

        const observer = new MutationObserver(function (mutations) {
            mutations.forEach(function (m) {
                if (m.attributeName === 'class') {
                    setTimeout(initTiny, 50);
                }
            });
        });
        observer.observe(document.documentElement, { attributes: true });
    })();
    </script>
</div>
