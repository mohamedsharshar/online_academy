<x-marketing-layout>
    <x-slot:seo>
        <x-seo title="الأسئلة الشائعة | منصة مسارات" description="إجابات للأسئلة الشائعة حول كيفية استخدام منصة مسارات التعليمية." />
    </x-slot:seo>

    <div class="pt-32 pb-20 bg-slate-50 dark:bg-[#0A101A] min-h-[60vh]">
        <div class="max-w-4xl mx-auto px-4">
            
            <div class="text-center mb-16">
                <h1 class="text-4xl md:text-5xl font-extrabold text-sahaba-dark dark:text-white mb-6">الأسئلة الشائعة</h1>
                <p class="text-xl text-slate-600 dark:text-slate-400 max-w-2xl mx-auto">
                    جمعنا لك الإجابات لأكثر الأسئلة التي تصلنا لمساعدتك على بدء رحلتك التعليمية بسلاسة.
                </p>
            </div>

            <div class="space-y-6">
                <!-- FAQ Item -->
                <div class="bg-white dark:bg-darkSurface p-6 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-sm" x-data="{ open: false }">
                    <button @click="open = !open" class="w-full flex justify-between items-center text-right font-bold text-lg focus:outline-none">
                        <span>كيف يمكنني الاشتراك في الكورسات؟</span>
                        <svg class="w-5 h-5 text-primary transform transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    <div x-show="open" x-collapse class="mt-4 text-slate-600 dark:text-slate-400 leading-relaxed text-sm font-medium">
                        يمكنك الاشتراك بإنشاء حساب جديد في المنصة، ثم شحن محفظتك باستخدام الأكواد أو وسائل الدفع المتاحة، وبعدها الدخول لصفحة الكورس المرغوب والضغط على "اشتراك الآن".
                    </div>
                </div>

                <!-- FAQ Item -->
                <div class="bg-white dark:bg-darkSurface p-6 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-sm" x-data="{ open: false }">
                    <button @click="open = !open" class="w-full flex justify-between items-center text-right font-bold text-lg focus:outline-none">
                        <span>هل الفيديوهات مسجلة أم بث مباشر؟</span>
                        <svg class="w-5 h-5 text-primary transform transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    <div x-show="open" x-collapse class="mt-4 text-slate-600 dark:text-slate-400 leading-relaxed text-sm font-medium">
                        توفر منصة مسارات كلاً من الدروس المسجلة بجودة عالية والتي يمكنك مشاهدتها في أي وقت، وجلسات البث المباشر (Live Sessions) للتفاعل المباشر مع المدرسين لطرح الأسئلة والمراجعات.
                    </div>
                </div>

                <!-- FAQ Item -->
                <div class="bg-white dark:bg-darkSurface p-6 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-sm" x-data="{ open: false }">
                    <button @click="open = !open" class="w-full flex justify-between items-center text-right font-bold text-lg focus:outline-none">
                        <span>ما هي طرق الدفع المتاحة؟</span>
                        <svg class="w-5 h-5 text-primary transform transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    <div x-show="open" x-collapse class="mt-4 text-slate-600 dark:text-slate-400 leading-relaxed text-sm font-medium">
                        نوفر طرق دفع متعددة تشمل: الدفع عن طريق فودافون كاش، بطاقات الائتمان (فيزا / ماستركارد)، وأكواد الشحن التي تباع في المكتبات المعتمدة.
                    </div>
                </div>

                <!-- FAQ Item -->
                <div class="bg-white dark:bg-darkSurface p-6 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-sm" x-data="{ open: false }">
                    <button @click="open = !open" class="w-full flex justify-between items-center text-right font-bold text-lg focus:outline-none">
                        <span>ماذا أفعل إذا واجهت مشكلة تقنية؟</span>
                        <svg class="w-5 h-5 text-primary transform transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    <div x-show="open" x-collapse class="mt-4 text-slate-600 dark:text-slate-400 leading-relaxed text-sm font-medium">
                        فريق الدعم الفني متواجد طوال أيام الأسبوع لمساعدتك! يمكنك التواصل معنا عبر الواتساب المتاح في الموقع أو مراسلتنا على البريد الإلكتروني وسنحل المشكلة فوراً.
                    </div>
                </div>

            </div>
            
            <div class="mt-16 text-center">
                <p class="text-slate-500 mb-4">لم تجد إجابة لسؤالك؟</p>
                <a href="{{ route('contact') }}" class="inline-block bg-primary text-white font-bold px-8 py-3 rounded-xl hover:bg-primary/90 transition-colors shadow-lg shadow-primary/20">تواصل معنا</a>
            </div>

        </div>
    </div>
</x-marketing-layout>