<footer class="bg-white dark:bg-[#080C14] border-t border-slate-200 dark:border-slate-800 pt-16 pb-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-12">
            <!-- Brand -->
            <div class="space-y-4">
                <a href="{{ route('home') }}" class="flex items-center gap-2">
                    <div class="bg-sahaba-light text-sahaba-dark dark:text-white font-bold hover:bg-sahaba-dark hover:text-white transition-colors duration-300 p-2 rounded-xl">
                        <i data-lucide="graduation-cap" class="w-6 h-6"></i>
                    </div>
                    <span class="font-bold text-xl tracking-tight text-sahaba-dark dark:text-white dark:text-white">مسارات</span>
                </a>
                <p class="text-slate-500 dark:text-slate-400 text-sm leading-relaxed">
                    تمكين الجيل القادم من المبدعين والمبرمجين من خلال تعليم إلكتروني متميز.
                </p>
                <div class="flex space-x-4">
                    <a href="#" class="text-slate-400 hover:text-sky-600 transition-colors"><i data-lucide="twitter" class="w-5 h-5"></i></a>
                    <a href="#" class="text-slate-400 hover:text-sky-600 transition-colors"><i data-lucide="facebook" class="w-5 h-5"></i></a>
                    <a href="#" class="text-slate-400 hover:text-sky-600 transition-colors"><i data-lucide="instagram" class="w-5 h-5"></i></a>
                    <a href="#" class="text-slate-400 hover:text-sky-600 transition-colors"><i data-lucide="linkedin" class="w-5 h-5"></i></a>
                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h4 class="font-semibold text-sahaba-dark dark:text-white mb-4">المنصة</h4>
                <ul class="space-y-3">
                    <li><a href="{{ route('courses') }}" class="text-sm text-slate-500 dark:text-slate-400 hover:text-sky-600:text-sky-400 transition-colors">جميع الكورسات</a></li>
                    <li><a href="{{ route('teachers') }}" class="text-sm text-slate-500 dark:text-slate-400 hover:text-sky-600:text-sky-400 transition-colors">معلمينا</a></li>
                    <li><a href="{{ route('pricing') }}" class="text-sm text-slate-500 dark:text-slate-400 hover:text-sky-600:text-sky-400 transition-colors">الأسعار والخطط</a></li>
                    <li><a href="{{ route('faq') }}" class="text-sm text-slate-500 dark:text-slate-400 hover:text-sky-600:text-sky-400 transition-colors">الأسئلة الشائعة</a></li>
                </ul>
            </div>

            <!-- الشركة -->
            <div>
                <h4 class="font-semibold text-sahaba-dark dark:text-white mb-4">الشركة</h4>
                <ul class="space-y-3">
                    <li><a href="{{ route('about') }}" class="text-sm text-slate-500 dark:text-slate-400 hover:text-sky-600:text-sky-400 transition-colors">من نحن</a></li>
                    <li><a href="{{ route('blog') }}" class="text-sm text-slate-500 dark:text-slate-400 hover:text-sky-600:text-sky-400 transition-colors">المدونة</a></li>
                    <li><a href="{{ route('contact') }}" class="text-sm text-slate-500 dark:text-slate-400 hover:text-sky-600:text-sky-400 transition-colors">تواصل معنا</a></li>
                    <li><a href="#" class="text-sm text-slate-500 dark:text-slate-400 hover:text-sky-600:text-sky-400 transition-colors">الوظائف</a></li>
                </ul>
            </div>

            <!-- Newsletter -->
            <div>
                <h4 class="font-semibold text-sahaba-dark dark:text-white mb-4">النشرة البريدية</h4>
                <p class="text-sm text-slate-500 dark:text-slate-400 mb-4">احصل على أحدث الأخبار والتحديثات في بريدك الإلكتروني.</p>
                <form class="flex gap-2">
                    <x-ui.input type="email" placeholder="البريد الإلكتروني" class="w-full bg-slate-50 dark:bg-[#0A101A]" />
                    <x-ui.button type="submit" variant="primary" class="shrink-0"><i data-lucide="send" class="w-4 h-4"></i></x-ui.button>
                </form>
            </div>
        </div>

        <div class="border-t border-slate-200 dark:border-slate-800 pt-8 mt-8 flex flex-col md:flex-row justify-between items-center gap-4">
            <p class="text-sm text-slate-500 dark:text-slate-400">
                &copy; {{ date('Y') }} مسارات. جميع الحقوق محفوظة.
            </p>
            <div class="flex space-x-6">
                <a href="{{ route('terms') }}" class="text-sm text-slate-500 dark:text-slate-400 hover:text-sahaba-dark:text-white transition-colors">شروط الخدمة</a>
                <a href="{{ route('privacy') }}" class="text-sm text-slate-500 dark:text-slate-400 hover:text-sahaba-dark:text-white transition-colors">سياسة الخصوصية</a>
            </div>
        </div>
    </div>
</footer>