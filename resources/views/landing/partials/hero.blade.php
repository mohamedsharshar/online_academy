<!-- Hero section -->
<section class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden flex items-center justify-center min-h-[90vh]">
    <!-- Background Decor -->
    <div class="absolute inset-0 -z-10 bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-sky-100/50 via-white to-white"></div>
    <div class="absolute top-0 right-0 -translate-y-12 translate-x-1/3 w-[800px] h-[800px] opacity-30 pointer-events-none">
        <div class="absolute inset-0 bg-gradient-to-tr from-sky-500 to-cyan-500 rounded-full blur-3xl"></div>
    </div>
    <div class="absolute bottom-0 left-0 translate-y-1/3 -translate-x-1/3 w-[600px] h-[600px] opacity-30 pointer-events-none">
        <div class="absolute inset-0 bg-gradient-to-tr from-sky-500 to-cyan-500 rounded-full blur-3xl"></div>
    </div>

    <!-- Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative w-full">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-8 items-center">
            
            <!-- Text Content -->
            <div class="text-center lg:text-left rtl:lg:text-right" data-aos="fade-up" data-aos-duration="1000">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-sky-50 text-sky-600 font-medium text-sm mb-6 border border-sky-100">
                    <span class="flex h-2 w-2 rounded-full bg-sky-600 animate-pulse"></span>
                    مستقبل التعلم يبدأ هنا
                </div>
                
                <h1 class="text-5xl lg:text-7xl font-extrabold tracking-tight text-sahaba-dark dark:text-white leading-[1.1] mb-6">
                    احترف البرمجة مع <br class="hidden lg:block"/>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-sky-600 to-cyan-600">
                        نخبة من الخبراء
                    </span>
                </h1>
                
                <p class="text-xl text-slate-600 dark:text-slate-400 mb-8 max-w-2xl mx-auto lg:mx-0 leading-relaxed">
                    ارتقِ بمهاراتك من خلال كورسات متميزة، مهام تفاعلية، وتوجيه شخصي. ابدأ رحلتك الآن.
                </p>
                
                <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4">
                    <a href="{{ route('courses') }}" class="w-full sm:w-auto inline-flex justify-center items-center gap-2 px-8 py-4 bg-slate-900 text-white font-semibold rounded-xl hover:bg-slate-800 dark:hover:bg-slate-100 dark:bg-[#0D1522] transition-all hover:scale-105 active:scale-95 shadow-xl shadow-slate-900/20 group">
                        ابدأ التعلم الآن
                        <i data-lucide="arrow-right" class="w-5 h-5 group-hover:translate-x-1 rtl:group-hover:-translate-x-1 transition-transform"></i>
                    </a>
                    <a href="{{ route('about') }}" class="w-full sm:w-auto inline-flex justify-center items-center gap-2 px-8 py-4 bg-white dark:bg-[#080C14] text-sahaba-dark dark:text-white font-semibold rounded-xl border border-slate-200 dark:border-slate-800 hover:bg-slate-50 dark:hover:bg-[#0A101A] transition-all">
                        <i data-lucide="play-circle" class="w-5 h-5 text-sky-600"></i>
                        شاهد المقدمة
                    </a>
                </div>
                
                <div class="mt-10 flex items-center justify-center lg:justify-start gap-4 text-sm text-slate-500 dark:text-slate-400">
                    <div class="flex -space-x-3 rtl:space-x-reverse">
                        <img class="w-10 h-10 rounded-full border-2 border-white object-cover" src="https://i.pravatar.cc/100?img=1" alt="Student">
                        <img class="w-10 h-10 rounded-full border-2 border-white object-cover" src="https://i.pravatar.cc/100?img=2" alt="Student">
                        <img class="w-10 h-10 rounded-full border-2 border-white object-cover" src="https://i.pravatar.cc/100?img=3" alt="Student">
                        <div class="w-10 h-10 rounded-full border-2 border-white bg-slate-100 dark:bg-[#0D1522] flex items-center justify-center text-xs font-medium text-slate-600 dark:text-slate-400">
                            +2k
                        </div>
                    </div>
                    <div>
                        <div class="flex items-center gap-1 text-amber-500 mb-0.5">
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                        </div>
                        <span class="font-medium text-sahaba-dark dark:text-white dark:text-white">4.9/5</span> من أكثر من ٢٠٠٠ تقييم
                    </div>
                </div>
            </div>

            <!-- Visual Content -->
            <div class="relative hidden lg:block" data-aos="fade-left" data-aos-duration="1200" data-aos-delay="200">
                <!-- Main Image/Card -->
                <div class="relative z-10 bg-white dark:bg-[#080C14] rounded-3xl shadow-2xl border border-slate-200 dark:border-slate-800/50 overflow-hidden transform -rotate-2 hover:rotate-0 transition-transform duration-500">
                    <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?q=80&w=1000&auto=format&fit=crop" alt="Students learning" class="w-full h-auto object-cover opacity-90">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 via-transparent to-transparent"></div>
                    <div class="absolute bottom-0 left-0 p-8">
                        <div class="flex items-center gap-3 mb-3">
                            <span class="px-3 py-1 bg-white dark:bg-[#080C14]/20 backdrop-blur-md rounded-full text-white text-xs font-semibold uppercase tracking-wider">تطوير الويب</span>
                            <span class="px-3 py-1 bg-sky-500 rounded-full text-white text-xs font-semibold">الأكثر مبيعاً</span>
                        </div>
                        <h3 class="text-2xl font-bold text-white mb-2">برمجة المواقع المتقدمة</h3>
                        <p class="text-white/80 flex items-center gap-2"><i data-lucide="user" class="w-4 h-4"></i> Sarah Jenkins</p>
                    </div>
                </div>

                <!-- Floating Element 1 -->
                <div class="absolute -top-8 -right-8 z-20 bg-white dark:bg-[#080C14] p-4 rounded-2xl shadow-xl border border-slate-100 dark:border-slate-800 animate-bounce" style="animation-duration: 3s;">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center">
                            <i data-lucide="check-circle" class="w-6 h-6"></i>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-sahaba-dark dark:text-white dark:text-white">تم الحصول على الشهادة</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">الآن</p>
                        </div>
                    </div>
                </div>

                <!-- Floating Element 2 -->
                <div class="absolute -bottom-12 -left-8 z-20 bg-white dark:bg-[#080C14] p-5 rounded-2xl shadow-xl border border-slate-100 dark:border-slate-800 animate-pulse" style="animation-duration: 4s;">
                    <p class="text-sm font-semibold text-slate-500 dark:text-slate-400 mb-2">تقدم الكورس</p>
                    <div class="flex items-end gap-3">
                        <span class="text-3xl font-bold text-sahaba-dark dark:text-white dark:text-white">85%</span>
                        <div class="w-32 h-2 bg-slate-100 dark:bg-[#0D1522] rounded-full mb-1.5 overflow-hidden">
                            <div class="h-full bg-sky-600 rounded-full" style="width: 85%"></div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>