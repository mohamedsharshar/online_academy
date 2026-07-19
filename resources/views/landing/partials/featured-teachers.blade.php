<!-- Featured Teachers section -->
<section class="py-24 bg-white dark:bg-[#080C14]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16" data-aos="fade-up">
            <h2 class="text-sky-600 font-semibold tracking-wide uppercase mb-3">معلمينا</h2>
            <p class="mt-2 text-4xl font-extrabold text-sahaba-dark dark:text-white sm:text-5xl">تعلم من الخبراء</p>
            <p class="mt-4 text-xl text-slate-500 dark:text-slate-400">معلمونا هم قادة في مجالاتهم بخبرات عملية طويلة.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @for ($i = 1; $i <= 4; $i++)
            <div class="group text-center" data-aos="fade-up" data-aos-delay="{{ $i * 100 }}">
                <div class="relative w-48 h-48 mx-auto mb-6">
                    <div class="absolute inset-0 bg-sky-600 rounded-full scale-0 group-hover:scale-105 transition-transform duration-500 opacity-20"></div>
                    <img src="https://i.pravatar.cc/300?img={{ $i+20 }}" alt="Teacher" class="w-full h-full object-cover rounded-full border-4 border-white shadow-xl relative z-10">
                </div>
                <h3 class="text-xl font-bold text-sahaba-dark dark:text-white mb-1">أستاذ {{ $i }}</h3>
                <p class="text-sky-600 font-medium mb-3">مهندس برمجيات أول</p>
                <div class="flex justify-center gap-3">
                    <a href="#" class="w-8 h-8 rounded-full bg-slate-100 dark:bg-[#0D1522] flex items-center justify-center text-slate-600 dark:text-slate-400 hover:bg-sky-600 hover:text-white transition-colors"><i data-lucide="twitter" class="w-4 h-4"></i></a>
                    <a href="#" class="w-8 h-8 rounded-full bg-slate-100 dark:bg-[#0D1522] flex items-center justify-center text-slate-600 dark:text-slate-400 hover:bg-sky-600 hover:text-white transition-colors"><i data-lucide="linkedin" class="w-4 h-4"></i></a>
                    <a href="#" class="w-8 h-8 rounded-full bg-slate-100 dark:bg-[#0D1522] flex items-center justify-center text-slate-600 dark:text-slate-400 hover:bg-sky-600 hover:text-white transition-colors"><i data-lucide="github" class="w-4 h-4"></i></a>
                </div>
            </div>
            @endfor
        </div>
        
        <div class="text-center mt-12" data-aos="fade-up">
            <x-ui.button href="{{ route('teachers') }}" variant="secondary">عرض جميع المعلمين</x-ui.button>
        </div>
    </div>
</section>