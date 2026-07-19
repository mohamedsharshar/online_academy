<?php

$partialsPath = __DIR__ . '/../../resources/views/landing/partials';

// Popular Courses (Swiper)
file_put_contents("$partialsPath/popular-courses.blade.php", <<<'BLADE'
<!-- Popular Courses section -->
<section class="py-24 bg-slate-50 dark:bg-slate-900/50 overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row justify-between items-end mb-12" data-aos="fade-up">
            <div class="max-w-2xl">
                <h2 class="text-3xl font-extrabold text-slate-900 dark:text-white sm:text-4xl mb-4">Top Rated Courses</h2>
                <p class="text-xl text-slate-500 dark:text-slate-400">Discover our most popular courses curated by industry experts.</p>
            </div>
            <div class="mt-6 md:mt-0 flex gap-2">
                <button class="swiper-button-prev-courses w-12 h-12 rounded-full border border-slate-200 dark:border-slate-700 flex items-center justify-center text-slate-600 dark:text-slate-400 hover:bg-indigo-600 hover:text-white hover:border-indigo-600 transition-colors disabled:opacity-50"><i data-lucide="arrow-left" class="w-5 h-5 rtl:hidden"></i><i data-lucide="arrow-right" class="w-5 h-5 hidden rtl:block"></i></button>
                <button class="swiper-button-next-courses w-12 h-12 rounded-full border border-slate-200 dark:border-slate-700 flex items-center justify-center text-slate-600 dark:text-slate-400 hover:bg-indigo-600 hover:text-white hover:border-indigo-600 transition-colors disabled:opacity-50"><i data-lucide="arrow-right" class="w-5 h-5 rtl:hidden"></i><i data-lucide="arrow-left" class="w-5 h-5 hidden rtl:block"></i></button>
            </div>
        </div>

        <div class="swiper courses-swiper" data-aos="fade-up" data-aos-delay="200">
            <div class="swiper-wrapper pb-16">
                <!-- Course Card 1 -->
                @for ($i = 1; $i <= 6; $i++)
                <div class="swiper-slide h-auto">
                    <div class="bg-white dark:bg-slate-950 rounded-2xl overflow-hidden border border-slate-100 dark:border-slate-800 shadow-sm hover:shadow-xl transition-shadow duration-300 h-full flex flex-col group">
                        <div class="relative h-48 overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?q=80&w=800&auto=format&fit=crop" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" alt="Course Cover">
                            <div class="absolute top-4 left-4 flex gap-2">
                                <span class="px-2.5 py-1 bg-white/90 backdrop-blur text-indigo-600 text-xs font-bold rounded-md">Development</span>
                            </div>
                            <button class="absolute top-4 right-4 w-8 h-8 rounded-full bg-white/20 backdrop-blur-md flex items-center justify-center text-white hover:bg-rose-500 transition-colors">
                                <i data-lucide="heart" class="w-4 h-4"></i>
                            </button>
                        </div>
                        <div class="p-6 flex flex-col flex-grow">
                            <div class="flex justify-between items-center mb-3">
                                <div class="flex items-center gap-1 text-amber-500 text-sm font-medium">
                                    <i data-lucide="star" class="w-4 h-4 fill-current"></i> 4.8 (1,234)
                                </div>
                                <span class="text-xs font-semibold text-slate-500 bg-slate-100 dark:bg-slate-800 px-2 py-1 rounded">Beginner</span>
                            </div>
                            <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-2 line-clamp-2"><a href="{{ route('courses') }}" class="hover:text-indigo-600 transition-colors">Full-Stack Web Development Bootcamp {{ $i }}</a></h3>
                            <p class="text-sm text-slate-500 dark:text-slate-400 mb-4 line-clamp-2 flex-grow">Learn to build complete web applications from scratch using Laravel, Vue, and TailwindCSS.</p>
                            
                            <div class="flex items-center gap-4 text-xs text-slate-500 dark:text-slate-400 mb-6">
                                <span class="flex items-center gap-1"><i data-lucide="clock" class="w-4 h-4"></i> 42 Hours</span>
                                <span class="flex items-center gap-1"><i data-lucide="book-open" class="w-4 h-4"></i> 145 Lessons</span>
                            </div>

                            <div class="flex items-center justify-between border-t border-slate-100 dark:border-slate-800 pt-4 mt-auto">
                                <div class="flex items-center gap-2">
                                    <img src="https://i.pravatar.cc/100?img={{ $i+10 }}" class="w-8 h-8 rounded-full" alt="Teacher">
                                    <span class="text-sm font-medium text-slate-900 dark:text-white">John Doe</span>
                                </div>
                                <div class="text-lg font-bold text-indigo-600 dark:text-indigo-400">$99.99</div>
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
BLADE);


// Featured Teachers
file_put_contents("$partialsPath/featured-teachers.blade.php", <<<'BLADE'
<!-- Featured Teachers section -->
<section class="py-24 bg-white dark:bg-slate-950">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16" data-aos="fade-up">
            <h2 class="text-indigo-600 dark:text-indigo-400 font-semibold tracking-wide uppercase mb-3">Our Instructors</h2>
            <p class="mt-2 text-4xl font-extrabold text-slate-900 dark:text-white sm:text-5xl">Learn from the experts</p>
            <p class="mt-4 text-xl text-slate-500 dark:text-slate-400">Our teachers are industry leaders with years of practical experience.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @for ($i = 1; $i <= 4; $i++)
            <div class="group text-center" data-aos="fade-up" data-aos-delay="{{ $i * 100 }}">
                <div class="relative w-48 h-48 mx-auto mb-6">
                    <div class="absolute inset-0 bg-indigo-600 rounded-full scale-0 group-hover:scale-105 transition-transform duration-500 opacity-20"></div>
                    <img src="https://i.pravatar.cc/300?img={{ $i+20 }}" alt="Teacher" class="w-full h-full object-cover rounded-full border-4 border-white dark:border-slate-900 shadow-xl relative z-10">
                </div>
                <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-1">Teacher Name {{ $i }}</h3>
                <p class="text-indigo-600 dark:text-indigo-400 font-medium mb-3">Senior Software Engineer</p>
                <div class="flex justify-center gap-3">
                    <a href="#" class="w-8 h-8 rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-slate-600 dark:text-slate-400 hover:bg-indigo-600 hover:text-white transition-colors"><i data-lucide="twitter" class="w-4 h-4"></i></a>
                    <a href="#" class="w-8 h-8 rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-slate-600 dark:text-slate-400 hover:bg-indigo-600 hover:text-white transition-colors"><i data-lucide="linkedin" class="w-4 h-4"></i></a>
                    <a href="#" class="w-8 h-8 rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-slate-600 dark:text-slate-400 hover:bg-indigo-600 hover:text-white transition-colors"><i data-lucide="github" class="w-4 h-4"></i></a>
                </div>
            </div>
            @endfor
        </div>
        
        <div class="text-center mt-12" data-aos="fade-up">
            <x-ui.button href="{{ route('teachers') }}" variant="secondary">View All Teachers</x-ui.button>
        </div>
    </div>
</section>
BLADE);

// Learning Journey
file_put_contents("$partialsPath/learning-journey.blade.php", <<<'BLADE'
<!-- Learning Journey -->
<section class="py-24 bg-slate-900 text-white relative overflow-hidden">
    <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-10"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <div data-aos="fade-right">
                <h2 class="text-indigo-400 font-semibold tracking-wide uppercase mb-3">How it works</h2>
                <h3 class="text-4xl font-extrabold mb-6">Your Path to Mastery</h3>
                <p class="text-slate-400 text-lg mb-8 leading-relaxed">Follow a structured curriculum designed to take you from beginner to job-ready professional in months, not years.</p>
                
                <div class="space-y-8">
                    <div class="flex gap-4">
                        <div class="shrink-0 w-12 h-12 rounded-full bg-indigo-600 flex items-center justify-center font-bold text-xl">1</div>
                        <div>
                            <h4 class="text-xl font-bold mb-2">Choose your path</h4>
                            <p class="text-slate-400">Select a career track that matches your goals. We offer comprehensive paths for various domains.</p>
                        </div>
                    </div>
                    <div class="flex gap-4">
                        <div class="shrink-0 w-12 h-12 rounded-full bg-indigo-600 flex items-center justify-center font-bold text-xl">2</div>
                        <div>
                            <h4 class="text-xl font-bold mb-2">Learn by doing</h4>
                            <p class="text-slate-400">Watch premium videos and immediately apply your knowledge through interactive coding challenges.</p>
                        </div>
                    </div>
                    <div class="flex gap-4">
                        <div class="shrink-0 w-12 h-12 rounded-full bg-indigo-600 flex items-center justify-center font-bold text-xl">3</div>
                        <div>
                            <h4 class="text-xl font-bold mb-2">Get certified & hired</h4>
                            <p class="text-slate-400">Earn a verified certificate and get access to our career services to land your dream job.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="relative" data-aos="fade-left">
                <div class="absolute inset-0 bg-gradient-to-tr from-indigo-500 to-purple-500 rounded-[3rem] blur-3xl opacity-30 transform rotate-6"></div>
                <img src="https://images.unsplash.com/photo-1521737604893-d14cc237f11d?q=80&w=800&auto=format&fit=crop" alt="Learning" class="rounded-[3rem] shadow-2xl relative z-10 border border-white/10">
            </div>
        </div>
    </div>
</section>
BLADE);

echo "Courses, Teachers, Journey generated.\n";
