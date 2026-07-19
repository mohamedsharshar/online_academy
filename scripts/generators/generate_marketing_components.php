<?php

$basePath = __DIR__ . '/../../';
$marketingPath = $basePath . 'resources/views/components/marketing';

if (!is_dir($marketingPath)) mkdir($marketingPath, 0755, true);

// Navbar
file_put_contents("$marketingPath/navbar.blade.php", <<<'BLADE'
<header class="sticky top-0 z-50 w-full backdrop-blur-xl bg-white/80 dark:bg-slate-950/80 border-b border-slate-200 dark:border-slate-800 transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">
            <!-- Logo -->
            <div class="flex-shrink-0 flex items-center">
                <a href="{{ route('home') }}" class="flex items-center gap-2 group">
                    <div class="bg-indigo-600 text-white p-2 rounded-xl group-hover:scale-105 transition-transform">
                        <i data-lucide="graduation-cap" class="w-6 h-6"></i>
                    </div>
                    <span class="font-bold text-xl tracking-tight text-slate-900 dark:text-white">EduPlatform</span>
                </a>
            </div>

            <!-- Desktop Navigation -->
            <nav class="hidden md:flex space-x-8 items-center" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
                <a href="{{ route('home') }}" class="text-slate-600 hover:text-indigo-600 dark:text-slate-300 dark:hover:text-indigo-400 font-medium transition-colors">Home</a>
                <a href="{{ route('about') }}" class="text-slate-600 hover:text-indigo-600 dark:text-slate-300 dark:hover:text-indigo-400 font-medium transition-colors">About</a>
                
                <!-- Mega Menu Trigger -->
                <div class="relative group">
                    <button class="flex items-center gap-1 text-slate-600 hover:text-indigo-600 dark:text-slate-300 dark:hover:text-indigo-400 font-medium transition-colors">
                        Courses
                        <i data-lucide="chevron-down" class="w-4 h-4 group-hover:rotate-180 transition-transform duration-300"></i>
                    </button>
                    <!-- Mega Menu Dropdown -->
                    <div class="absolute top-full left-1/2 -translate-x-1/2 pt-4 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 w-[600px]">
                        <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-xl border border-slate-200 dark:border-slate-800 p-6 grid grid-cols-2 gap-6 relative overflow-hidden">
                            <!-- Background accent -->
                            <div class="absolute top-0 right-0 w-64 h-64 bg-indigo-500/10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
                            
                            <div>
                                <h3 class="text-sm font-semibold text-slate-900 dark:text-white mb-4 uppercase tracking-wider">Top Categories</h3>
                                <ul class="space-y-3">
                                    <li><a href="{{ route('courses') }}" class="flex items-center gap-3 text-slate-600 hover:text-indigo-600 dark:text-slate-400 dark:hover:text-indigo-400 group/link"><div class="p-2 rounded-lg bg-slate-50 dark:bg-slate-800 group-hover/link:bg-indigo-50 dark:group-hover/link:bg-indigo-900/30 transition-colors"><i data-lucide="code" class="w-4 h-4"></i></div> Programming</a></li>
                                    <li><a href="{{ route('courses') }}" class="flex items-center gap-3 text-slate-600 hover:text-indigo-600 dark:text-slate-400 dark:hover:text-indigo-400 group/link"><div class="p-2 rounded-lg bg-slate-50 dark:bg-slate-800 group-hover/link:bg-indigo-50 dark:group-hover/link:bg-indigo-900/30 transition-colors"><i data-lucide="pen-tool" class="w-4 h-4"></i></div> Design</a></li>
                                    <li><a href="{{ route('courses') }}" class="flex items-center gap-3 text-slate-600 hover:text-indigo-600 dark:text-slate-400 dark:hover:text-indigo-400 group/link"><div class="p-2 rounded-lg bg-slate-50 dark:bg-slate-800 group-hover/link:bg-indigo-50 dark:group-hover/link:bg-indigo-900/30 transition-colors"><i data-lucide="briefcase" class="w-4 h-4"></i></div> Business</a></li>
                                </ul>
                            </div>
                            <div class="bg-slate-50 dark:bg-slate-800/50 rounded-xl p-4 border border-slate-100 dark:border-slate-800 flex flex-col justify-center items-center text-center">
                                <i data-lucide="star" class="w-8 h-8 text-amber-500 mb-2"></i>
                                <h4 class="font-bold text-slate-900 dark:text-white">Premium Mastery</h4>
                                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1 mb-3">Unlock all courses with our yearly subscription.</p>
                                <x-ui.button href="{{ route('pricing') }}" size="sm" class="w-full justify-center">View Pricing</x-ui.button>
                            </div>
                        </div>
                    </div>
                </div>

                <a href="{{ route('teachers') }}" class="text-slate-600 hover:text-indigo-600 dark:text-slate-300 dark:hover:text-indigo-400 font-medium transition-colors">Teachers</a>
            </nav>

            <!-- Actions -->
            <div class="hidden md:flex items-center space-x-4" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
                <div class="flex items-center space-x-2 border-r border-slate-200 dark:border-slate-700 pr-4 mr-2 rtl:border-l rtl:border-r-0 rtl:pl-4 rtl:pr-0 rtl:ml-2">
                    <button class="text-slate-500 hover:text-indigo-600 dark:text-slate-400 dark:hover:text-indigo-400 transition-colors" aria-label="Search">
                        <i data-lucide="search" class="w-5 h-5"></i>
                    </button>
                    <!-- Simple Theme/Lang toggles for UI mockup -->
                    <button class="text-slate-500 hover:text-indigo-600 dark:text-slate-400 dark:hover:text-indigo-400 transition-colors" aria-label="Theme">
                        <i data-lucide="moon" class="w-5 h-5"></i>
                    </button>
                    <button class="text-slate-500 hover:text-indigo-600 dark:text-slate-400 dark:hover:text-indigo-400 transition-colors font-medium text-sm px-2" aria-label="Language">
                        AR
                    </button>
                </div>

                @auth
                    <a href="{{ route('dashboard') }}" class="text-slate-600 hover:text-indigo-600 dark:text-slate-300 dark:hover:text-indigo-400 font-medium transition-colors">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="text-slate-600 hover:text-indigo-600 dark:text-slate-300 dark:hover:text-indigo-400 font-medium transition-colors">Log in</a>
                    <x-ui.button href="{{ route('register') }}">Sign up</x-ui.button>
                @endauth
            </div>

            <!-- Mobile menu button -->
            <div class="md:hidden flex items-center">
                <button class="text-slate-600 hover:text-indigo-600 dark:text-slate-300 focus:outline-none">
                    <i data-lucide="menu" class="w-6 h-6"></i>
                </button>
            </div>
        </div>
    </div>
</header>
BLADE);

// Footer
file_put_contents("$marketingPath/footer.blade.php", <<<'BLADE'
<footer class="bg-white dark:bg-slate-950 border-t border-slate-200 dark:border-slate-800 pt-16 pb-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-12">
            <!-- Brand -->
            <div class="space-y-4">
                <a href="{{ route('home') }}" class="flex items-center gap-2">
                    <div class="bg-indigo-600 text-white p-2 rounded-xl">
                        <i data-lucide="graduation-cap" class="w-6 h-6"></i>
                    </div>
                    <span class="font-bold text-xl tracking-tight text-slate-900 dark:text-white">EduPlatform</span>
                </a>
                <p class="text-slate-500 dark:text-slate-400 text-sm leading-relaxed">
                    Empowering the next generation of creators, builders, and thinkers through premium online education.
                </p>
                <div class="flex space-x-4">
                    <a href="#" class="text-slate-400 hover:text-indigo-600 transition-colors"><i data-lucide="twitter" class="w-5 h-5"></i></a>
                    <a href="#" class="text-slate-400 hover:text-indigo-600 transition-colors"><i data-lucide="facebook" class="w-5 h-5"></i></a>
                    <a href="#" class="text-slate-400 hover:text-indigo-600 transition-colors"><i data-lucide="instagram" class="w-5 h-5"></i></a>
                    <a href="#" class="text-slate-400 hover:text-indigo-600 transition-colors"><i data-lucide="linkedin" class="w-5 h-5"></i></a>
                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h4 class="font-semibold text-slate-900 dark:text-white mb-4">Platform</h4>
                <ul class="space-y-3">
                    <li><a href="{{ route('courses') }}" class="text-sm text-slate-500 hover:text-indigo-600 dark:text-slate-400 dark:hover:text-indigo-400 transition-colors">All Courses</a></li>
                    <li><a href="{{ route('teachers') }}" class="text-sm text-slate-500 hover:text-indigo-600 dark:text-slate-400 dark:hover:text-indigo-400 transition-colors">Our Teachers</a></li>
                    <li><a href="{{ route('pricing') }}" class="text-sm text-slate-500 hover:text-indigo-600 dark:text-slate-400 dark:hover:text-indigo-400 transition-colors">Pricing & Plans</a></li>
                    <li><a href="{{ route('faq') }}" class="text-sm text-slate-500 hover:text-indigo-600 dark:text-slate-400 dark:hover:text-indigo-400 transition-colors">FAQ</a></li>
                </ul>
            </div>

            <!-- Company -->
            <div>
                <h4 class="font-semibold text-slate-900 dark:text-white mb-4">Company</h4>
                <ul class="space-y-3">
                    <li><a href="{{ route('about') }}" class="text-sm text-slate-500 hover:text-indigo-600 dark:text-slate-400 dark:hover:text-indigo-400 transition-colors">About Us</a></li>
                    <li><a href="{{ route('blog') }}" class="text-sm text-slate-500 hover:text-indigo-600 dark:text-slate-400 dark:hover:text-indigo-400 transition-colors">Blog</a></li>
                    <li><a href="{{ route('contact') }}" class="text-sm text-slate-500 hover:text-indigo-600 dark:text-slate-400 dark:hover:text-indigo-400 transition-colors">Contact</a></li>
                    <li><a href="#" class="text-sm text-slate-500 hover:text-indigo-600 dark:text-slate-400 dark:hover:text-indigo-400 transition-colors">Careers</a></li>
                </ul>
            </div>

            <!-- Newsletter -->
            <div>
                <h4 class="font-semibold text-slate-900 dark:text-white mb-4">Subscribe</h4>
                <p class="text-sm text-slate-500 dark:text-slate-400 mb-4">Get the latest news and updates delivered to your inbox.</p>
                <form class="flex gap-2">
                    <x-ui.input type="email" placeholder="Email address" class="w-full bg-slate-50 dark:bg-slate-900" />
                    <x-ui.button type="submit" variant="primary" class="shrink-0"><i data-lucide="send" class="w-4 h-4"></i></x-ui.button>
                </form>
            </div>
        </div>

        <div class="border-t border-slate-200 dark:border-slate-800 pt-8 mt-8 flex flex-col md:flex-row justify-between items-center gap-4">
            <p class="text-sm text-slate-500 dark:text-slate-400">
                &copy; {{ date('Y') }} EduPlatform. All rights reserved.
            </p>
            <div class="flex space-x-6">
                <a href="{{ route('terms') }}" class="text-sm text-slate-500 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white transition-colors">Terms of Service</a>
                <a href="{{ route('privacy') }}" class="text-sm text-slate-500 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white transition-colors">Privacy Policy</a>
            </div>
        </div>
    </div>
</footer>
BLADE);

echo "Marketing Components Generated.\n";
