<?php

$partialsPath = __DIR__ . '/../../resources/views/landing/partials';

// Stats Section
file_put_contents("$partialsPath/stats.blade.php", <<<'BLADE'
<!-- Statistics section -->
<section class="py-16 bg-white dark:bg-slate-950 border-y border-slate-100 dark:border-slate-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center divide-x divide-slate-100 dark:divide-slate-800 rtl:divide-x-reverse">
            <div data-aos="fade-up" data-aos-delay="0">
                <p class="text-4xl font-extrabold text-indigo-600 dark:text-indigo-400 mb-2">100k+</p>
                <p class="text-sm font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wide">Active Students</p>
            </div>
            <div data-aos="fade-up" data-aos-delay="100">
                <p class="text-4xl font-extrabold text-indigo-600 dark:text-indigo-400 mb-2">500+</p>
                <p class="text-sm font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wide">Expert Teachers</p>
            </div>
            <div data-aos="fade-up" data-aos-delay="200">
                <p class="text-4xl font-extrabold text-indigo-600 dark:text-indigo-400 mb-2">1,200+</p>
                <p class="text-sm font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wide">Premium Courses</p>
            </div>
            <div data-aos="fade-up" data-aos-delay="300">
                <p class="text-4xl font-extrabold text-indigo-600 dark:text-indigo-400 mb-2">4.9/5</p>
                <p class="text-sm font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wide">Average Rating</p>
            </div>
        </div>
    </div>
</section>
BLADE);

// Partners Section
file_put_contents("$partialsPath/partners.blade.php", <<<'BLADE'
<!-- Partners section -->
<section class="py-12 overflow-hidden bg-slate-50 dark:bg-slate-900/50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-8 text-center">
        <p class="text-sm font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-widest">Trusted by leading universities & companies</p>
    </div>
    
    <!-- Infinite Marquee -->
    <div class="flex overflow-hidden group">
        <div class="flex space-x-12 rtl:space-x-reverse animate-marquee items-center opacity-50 dark:opacity-40 grayscale group-hover:grayscale-0 transition-all duration-500">
            <!-- Logos -->
            <h3 class="text-2xl font-bold text-slate-800 dark:text-slate-200 whitespace-nowrap px-8">Google</h3>
            <h3 class="text-2xl font-bold text-slate-800 dark:text-slate-200 whitespace-nowrap px-8">Microsoft</h3>
            <h3 class="text-2xl font-bold text-slate-800 dark:text-slate-200 whitespace-nowrap px-8">Amazon</h3>
            <h3 class="text-2xl font-bold text-slate-800 dark:text-slate-200 whitespace-nowrap px-8">Harvard</h3>
            <h3 class="text-2xl font-bold text-slate-800 dark:text-slate-200 whitespace-nowrap px-8">MIT</h3>
            <h3 class="text-2xl font-bold text-slate-800 dark:text-slate-200 whitespace-nowrap px-8">Stanford</h3>
            <!-- Duplicated for infinite scroll -->
            <h3 class="text-2xl font-bold text-slate-800 dark:text-slate-200 whitespace-nowrap px-8">Google</h3>
            <h3 class="text-2xl font-bold text-slate-800 dark:text-slate-200 whitespace-nowrap px-8">Microsoft</h3>
            <h3 class="text-2xl font-bold text-slate-800 dark:text-slate-200 whitespace-nowrap px-8">Amazon</h3>
            <h3 class="text-2xl font-bold text-slate-800 dark:text-slate-200 whitespace-nowrap px-8">Harvard</h3>
            <h3 class="text-2xl font-bold text-slate-800 dark:text-slate-200 whitespace-nowrap px-8">MIT</h3>
            <h3 class="text-2xl font-bold text-slate-800 dark:text-slate-200 whitespace-nowrap px-8">Stanford</h3>
        </div>
    </div>
</section>

<style>
    .animate-marquee {
        animation: marquee 25s linear infinite;
    }
    @keyframes marquee {
        0% { transform: translateX(0%); }
        100% { transform: translateX(-50%); }
    }
    html[dir="rtl"] .animate-marquee {
        animation: marquee-rtl 25s linear infinite;
    }
    @keyframes marquee-rtl {
        0% { transform: translateX(0%); }
        100% { transform: translateX(50%); }
    }
</style>
BLADE);

// Features Section
file_put_contents("$partialsPath/features.blade.php", <<<'BLADE'
<!-- Features section -->
<section class="py-24 bg-white dark:bg-slate-950 relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16" data-aos="fade-up">
            <h2 class="text-indigo-600 dark:text-indigo-400 font-semibold tracking-wide uppercase mb-3">Why Choose Us</h2>
            <p class="mt-2 text-4xl font-extrabold text-slate-900 dark:text-white sm:text-5xl">Everything you need to excel</p>
            <p class="mt-4 text-xl text-slate-500 dark:text-slate-400">Our platform is designed to provide the best learning experience with state-of-the-art tools and resources.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Feature 1 -->
            <div class="bg-slate-50 dark:bg-slate-900 rounded-3xl p-8 border border-slate-100 dark:border-slate-800 hover:-translate-y-2 transition-transform duration-300 group" data-aos="fade-up" data-aos-delay="100">
                <div class="w-14 h-14 bg-indigo-100 dark:bg-indigo-500/20 text-indigo-600 dark:text-indigo-400 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                    <i data-lucide="video" class="w-7 h-7"></i>
                </div>
                <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-3">4K Video Lessons</h3>
                <p class="text-slate-600 dark:text-slate-400 leading-relaxed">Crystal clear video lessons with adaptive streaming to match your internet connection.</p>
            </div>

            <!-- Feature 2 -->
            <div class="bg-slate-50 dark:bg-slate-900 rounded-3xl p-8 border border-slate-100 dark:border-slate-800 hover:-translate-y-2 transition-transform duration-300 group" data-aos="fade-up" data-aos-delay="200">
                <div class="w-14 h-14 bg-purple-100 dark:bg-purple-500/20 text-purple-600 dark:text-purple-400 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-purple-600 group-hover:text-white transition-colors">
                    <i data-lucide="file-text" class="w-7 h-7"></i>
                </div>
                <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-3">Interactive Quizzes</h3>
                <p class="text-slate-600 dark:text-slate-400 leading-relaxed">Test your knowledge immediately after each lesson with AI-powered interactive quizzes.</p>
            </div>

            <!-- Feature 3 -->
            <div class="bg-slate-50 dark:bg-slate-900 rounded-3xl p-8 border border-slate-100 dark:border-slate-800 hover:-translate-y-2 transition-transform duration-300 group" data-aos="fade-up" data-aos-delay="300">
                <div class="w-14 h-14 bg-emerald-100 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                    <i data-lucide="award" class="w-7 h-7"></i>
                </div>
                <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-3">Verified Certificates</h3>
                <p class="text-slate-600 dark:text-slate-400 leading-relaxed">Earn industry-recognized certificates upon completion to boost your resume and LinkedIn.</p>
            </div>
            
             <!-- Feature 4 -->
            <div class="bg-slate-50 dark:bg-slate-900 rounded-3xl p-8 border border-slate-100 dark:border-slate-800 hover:-translate-y-2 transition-transform duration-300 group" data-aos="fade-up" data-aos-delay="400">
                <div class="w-14 h-14 bg-amber-100 dark:bg-amber-500/20 text-amber-600 dark:text-amber-400 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-amber-600 group-hover:text-white transition-colors">
                    <i data-lucide="users" class="w-7 h-7"></i>
                </div>
                <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-3">Community Support</h3>
                <p class="text-slate-600 dark:text-slate-400 leading-relaxed">Join a vibrant community of learners. Ask questions, share projects, and network.</p>
            </div>

            <!-- Feature 5 -->
            <div class="bg-slate-50 dark:bg-slate-900 rounded-3xl p-8 border border-slate-100 dark:border-slate-800 hover:-translate-y-2 transition-transform duration-300 group" data-aos="fade-up" data-aos-delay="500">
                <div class="w-14 h-14 bg-rose-100 dark:bg-rose-500/20 text-rose-600 dark:text-rose-400 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-rose-600 group-hover:text-white transition-colors">
                    <i data-lucide="smartphone" class="w-7 h-7"></i>
                </div>
                <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-3">Learn Anywhere</h3>
                <p class="text-slate-600 dark:text-slate-400 leading-relaxed">Fully responsive design plus native mobile apps for iOS and Android. Learn on the go.</p>
            </div>

            <!-- Feature 6 -->
            <div class="bg-slate-50 dark:bg-slate-900 rounded-3xl p-8 border border-slate-100 dark:border-slate-800 hover:-translate-y-2 transition-transform duration-300 group" data-aos="fade-up" data-aos-delay="600">
                <div class="w-14 h-14 bg-cyan-100 dark:bg-cyan-500/20 text-cyan-600 dark:text-cyan-400 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-cyan-600 group-hover:text-white transition-colors">
                    <i data-lucide="bar-chart" class="w-7 h-7"></i>
                </div>
                <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-3">Progress Analytics</h3>
                <p class="text-slate-600 dark:text-slate-400 leading-relaxed">Detailed insights into your learning journey. Track your performance and stay motivated.</p>
            </div>
        </div>
    </div>
</section>
BLADE);

echo "Stats, Partners, Features generated.\n";
