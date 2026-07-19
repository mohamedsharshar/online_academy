<!-- Testimonials section -->
<section class="py-24 bg-slate-50 dark:bg-[#0A101A] overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16" data-aos="fade-up">
            <h2 class="text-sky-600 font-semibold tracking-wide uppercase mb-3">نجاح الطلاب</h2>
            <p class="mt-2 text-4xl font-extrabold text-sahaba-dark dark:text-white sm:text-5xl">لا تأخذ بكلامنا فقط</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @for ($i = 1; $i <= 3; $i++)
            <div class="bg-white dark:bg-[#080C14] p-8 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-sm relative" data-aos="fade-up" data-aos-delay="{{ $i * 100 }}">
                <i data-lucide="quote" class="absolute top-8 right-8 w-10 h-10 text-slate-100 rotate-180 rtl:rotate-0"></i>
                <div class="flex gap-1 text-amber-500 mb-6">
                    <i data-lucide="star" class="w-5 h-5 fill-current"></i>
                    <i data-lucide="star" class="w-5 h-5 fill-current"></i>
                    <i data-lucide="star" class="w-5 h-5 fill-current"></i>
                    <i data-lucide="star" class="w-5 h-5 fill-current"></i>
                    <i data-lucide="star" class="w-5 h-5 fill-current"></i>
                </div>
                <p class="text-slate-600 dark:text-slate-400 text-lg mb-8 leading-relaxed">"هذه المنصة غيرت مساري المهني بالكامل. جودة الكورسات والدعم استثنائي. حصلت على وظيفة أحلامي بعد ٣ أشهر فقط."</p>
                <div class="flex items-center gap-4">
                    <img src="https://i.pravatar.cc/100?img={{ $i+30 }}" alt="Student" class="w-12 h-12 rounded-full object-cover">
                    <div>
                        <h4 class="font-bold text-sahaba-dark dark:text-white dark:text-white">طالب {{ $i }}</h4>
                        <p class="text-sm text-slate-500 dark:text-slate-400">مطور واجهات أمامية</p>
                    </div>
                </div>
            </div>
            @endfor
        </div>
    </div>
</section>