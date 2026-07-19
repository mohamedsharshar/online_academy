<!-- Popular Courses section -->
<section class="py-24 bg-slate-50 dark:bg-[#0A101A] overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row justify-between items-end mb-12" data-aos="fade-up">
            <div class="max-w-2xl">
                <h2 class="text-3xl font-extrabold text-sahaba-dark dark:text-white sm:text-4xl mb-4">أفضل الكورسات</h2>
                <p class="text-xl text-slate-500 dark:text-slate-400">اكتشف أشهر الكورسات لدينا والمقدمة من خبراء المجال.</p>
            </div>
            <div class="mt-6 md:mt-0 flex gap-2">
                <button class="swiper-button-prev-courses w-12 h-12 rounded-full border border-slate-200 dark:border-slate-800 flex items-center justify-center text-slate-600 dark:text-slate-400 hover:bg-sky-600 hover:text-white hover:border-sky-600 transition-colors disabled:opacity-50"><i data-lucide="arrow-left" class="w-5 h-5 rtl:hidden"></i><i data-lucide="arrow-right" class="w-5 h-5 hidden rtl:block"></i></button>
                <button class="swiper-button-next-courses w-12 h-12 rounded-full border border-slate-200 dark:border-slate-800 flex items-center justify-center text-slate-600 dark:text-slate-400 hover:bg-sky-600 hover:text-white hover:border-sky-600 transition-colors disabled:opacity-50"><i data-lucide="arrow-right" class="w-5 h-5 rtl:hidden"></i><i data-lucide="arrow-left" class="w-5 h-5 hidden rtl:block"></i></button>
            </div>
        </div>

        <div class="swiper courses-swiper" data-aos="fade-up" data-aos-delay="200">
            <div class="swiper-wrapper pb-16">
                <!-- Course Card 1 -->
                @for ($i = 1; $i <= 6; $i++)
                <div class="swiper-slide h-auto">
                    <div class="bg-white dark:bg-[#080C14] rounded-2xl overflow-hidden border border-slate-100 dark:border-slate-800 shadow-sm hover:shadow-xl transition-shadow duration-300 h-full flex flex-col group">
                        <div class="relative h-48 overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?q=80&w=800&auto=format&fit=crop" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" alt="Course Cover">
                            <div class="absolute top-4 left-4 flex gap-2">
                                <span class="px-2.5 py-1 bg-white dark:bg-[#080C14]/90 backdrop-blur text-sky-600 text-xs font-bold rounded-md">برمجة</span>
                            </div>
                            <button class="absolute top-4 right-4 w-8 h-8 rounded-full bg-white dark:bg-[#080C14]/20 backdrop-blur-md flex items-center justify-center text-white hover:bg-rose-500 transition-colors">
                                <i data-lucide="heart" class="w-4 h-4"></i>
                            </button>
                        </div>
                        <div class="p-6 flex flex-col flex-grow">
                            <div class="flex justify-between items-center mb-3">
                                <div class="flex items-center gap-1 text-amber-500 text-sm font-medium">
                                    <i data-lucide="star" class="w-4 h-4 fill-current"></i> 4.8 (1,234)
                                </div>
                                <span class="text-xs font-semibold text-slate-500 dark:text-slate-400 bg-slate-100 dark:bg-[#0D1522] px-2 py-1 rounded">مبتدئ</span>
                            </div>
                            <h3 class="text-xl font-bold text-sahaba-dark dark:text-white mb-2 line-clamp-2"><a href="{{ route('courses') }}" class="hover:text-sky-600 transition-colors">Full-Stack Web برمجة Bootcamp {{ $i }}</a></h3>
                            <p class="text-sm text-slate-500 dark:text-slate-400 mb-4 line-clamp-2 flex-grow">تعلم بناء تطبيقات ويب متكاملة من الصفر باستخدام أحدث التقنيات.</p>
                            
                            <div class="flex items-center gap-4 text-xs text-slate-500 dark:text-slate-400 mb-6">
                                <span class="flex items-center gap-1"><i data-lucide="clock" class="w-4 h-4"></i> 42 ساعة</span>
                                <span class="flex items-center gap-1"><i data-lucide="book-open" class="w-4 h-4"></i> 145 درس</span>
                            </div>

                            <div class="flex items-center justify-between border-t border-slate-100 dark:border-slate-800 pt-4 mt-auto">
                                <div class="flex items-center gap-2">
                                    <img src="https://i.pravatar.cc/100?img={{ $i+10 }}" class="w-8 h-8 rounded-full" alt="Teacher">
                                    <span class="text-sm font-medium text-sahaba-dark dark:text-white dark:text-white">John Doe</span>
                                </div>
                                <div class="text-lg font-bold text-sky-600">٩٩ ج.م</div>
                            </div>
                        </div>
                    </div>
                </div>
                @endfor
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    if(typeof Swiper !== 'undefined') {
        new Swiper('.courses-swiper', {
            slidesPerView: 1,
            spaceBetween: 24,
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            navigation: {
                nextEl: '.swiper-button-next-courses',
                prevEl: '.swiper-button-prev-courses',
            },
            breakpoints: {
                640: { slidesPerView: 2 },
                1024: { slidesPerView: 3 },
                1280: { slidesPerView: 4 },
            }
        });
    }
});
</script>