<?php

$partialsPath = __DIR__ . '/../../resources/views/landing/partials';

// Testimonials
file_put_contents("$partialsPath/testimonials.blade.php", <<<'BLADE'
<!-- Testimonials section -->
<section class="py-24 bg-slate-50 dark:bg-slate-900 overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16" data-aos="fade-up">
            <h2 class="text-indigo-600 dark:text-indigo-400 font-semibold tracking-wide uppercase mb-3">Student Success</h2>
            <p class="mt-2 text-4xl font-extrabold text-slate-900 dark:text-white sm:text-5xl">Don't just take our word for it</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @for ($i = 1; $i <= 3; $i++)
            <div class="bg-white dark:bg-slate-950 p-8 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-sm relative" data-aos="fade-up" data-aos-delay="{{ $i * 100 }}">
                <i data-lucide="quote" class="absolute top-8 right-8 w-10 h-10 text-slate-100 dark:text-slate-800 rotate-180 rtl:rotate-0"></i>
                <div class="flex gap-1 text-amber-500 mb-6">
                    <i data-lucide="star" class="w-5 h-5 fill-current"></i>
                    <i data-lucide="star" class="w-5 h-5 fill-current"></i>
                    <i data-lucide="star" class="w-5 h-5 fill-current"></i>
                    <i data-lucide="star" class="w-5 h-5 fill-current"></i>
                    <i data-lucide="star" class="w-5 h-5 fill-current"></i>
                </div>
                <p class="text-slate-600 dark:text-slate-400 text-lg mb-8 leading-relaxed">"This platform completely changed my career trajectory. The quality of the courses and the support from the community are unmatched. I landed my dream job just 3 months after completing the frontend track."</p>
                <div class="flex items-center gap-4">
                    <img src="https://i.pravatar.cc/100?img={{ $i+30 }}" alt="Student" class="w-12 h-12 rounded-full object-cover">
                    <div>
                        <h4 class="font-bold text-slate-900 dark:text-white">Student Name {{ $i }}</h4>
                        <p class="text-sm text-slate-500 dark:text-slate-400">Frontend Developer at Tech Corp</p>
                    </div>
                </div>
            </div>
            @endfor
        </div>
    </div>
</section>
BLADE);

// CTA Section
file_put_contents("$partialsPath/cta.blade.php", <<<'BLADE'
<!-- CTA Section -->
<section class="py-24 relative overflow-hidden">
    <div class="absolute inset-0 bg-indigo-600 dark:bg-indigo-900"></div>
    <!-- Abstract shapes -->
    <div class="absolute top-0 right-0 w-96 h-96 bg-purple-500 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob"></div>
    <div class="absolute top-0 left-0 w-96 h-96 bg-cyan-500 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob animation-delay-2000"></div>
    <div class="absolute -bottom-32 left-1/2 w-96 h-96 bg-pink-500 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob animation-delay-4000"></div>
    
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center" data-aos="zoom-in">
        <h2 class="text-4xl md:text-5xl font-extrabold text-white mb-6">Ready to transform your future?</h2>
        <p class="text-xl text-indigo-100 mb-10 max-w-2xl mx-auto">Join over 100,000 students already learning and advancing their careers on EduPlatform.</p>
        
        <div class="flex flex-col sm:flex-row justify-center gap-4">
            <a href="{{ route('register') }}" class="px-8 py-4 bg-white text-indigo-600 font-bold rounded-xl hover:bg-slate-50 transition-colors shadow-xl hover:scale-105 active:scale-95 duration-200">
                Get Started for Free
            </a>
            <a href="{{ route('pricing') }}" class="px-8 py-4 bg-indigo-500/30 text-white border border-indigo-400/50 font-bold rounded-xl hover:bg-indigo-500/50 transition-colors backdrop-blur-sm">
                View Pricing Plans
            </a>
        </div>
        <p class="text-sm text-indigo-200 mt-6">No credit card required for the free tier.</p>
    </div>
</section>

<style>
    @keyframes blob {
        0% { transform: translate(0px, 0px) scale(1); }
        33% { transform: translate(30px, -50px) scale(1.1); }
        66% { transform: translate(-20px, 20px) scale(0.9); }
        100% { transform: translate(0px, 0px) scale(1); }
    }
    .animate-blob {
        animation: blob 7s infinite;
    }
    .animation-delay-2000 {
        animation-delay: 2s;
    }
    .animation-delay-4000 {
        animation-delay: 4s;
    }
</style>
BLADE);

echo "Testimonials, CTA generated.\n";
