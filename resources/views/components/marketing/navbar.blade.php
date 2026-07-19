<header x-data="{ mobileOpen: false }" class="sticky top-0 z-50 w-full backdrop-blur-xl bg-white/90 dark:bg-[#080C14]/90 border-b border-slate-200 dark:border-slate-800 transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">

            {{-- ===== Logo ===== --}}
            <div class="flex-shrink-0 flex items-center">
                <a href="{{ route('home') }}" class="flex items-center gap-2 group">
                    <div class="bg-sahaba-light text-sahaba-dark dark:text-white font-bold hover:bg-sahaba-dark hover:text-white transition-all duration-300 p-2 rounded-xl group-hover:scale-105">
                        <i data-lucide="graduation-cap" class="w-6 h-6"></i>
                    </div>
                    <span class="font-bold text-xl tracking-tight text-sahaba-dark dark:text-white">مسارات</span>
                </a>
            </div>

            {{-- ===== Desktop Navigation ===== --}}
            <nav class="hidden md:flex items-center gap-6 rtl:flex-row-reverse" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
                <a href="{{ route('home') }}"
                   class="text-slate-600 dark:text-slate-400 hover:text-sky-600 dark:hover:text-sky-400 font-medium transition-colors text-sm">
                    الرئيسية
                </a>

                <a href="{{ route('about') }}"
                   class="text-slate-600 dark:text-slate-400 hover:text-sky-600 dark:hover:text-sky-400 font-medium transition-colors text-sm">
                    من نحن
                </a>

                {{-- Courses Mega Menu --}}
                <div class="relative group">
                    <button class="flex items-center gap-1 text-slate-600 dark:text-slate-400 hover:text-sky-600 dark:hover:text-sky-400 font-medium transition-colors text-sm">
                        الكورسات
                        <i data-lucide="chevron-down" class="w-4 h-4 group-hover:rotate-180 transition-transform duration-300"></i>
                    </button>

                    {{-- Mega Dropdown --}}
                    <div class="absolute top-full ltr:left-1/2 rtl:right-1/2 ltr:-translate-x-1/2 rtl:translate-x-1/2 pt-4 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 w-[560px]">
                        <div class="bg-white dark:bg-[#0D1424] rounded-2xl shadow-2xl border border-slate-200 dark:border-slate-800 p-6 grid grid-cols-2 gap-6 relative overflow-hidden">
                            {{-- Background Accent --}}
                            <div class="absolute top-0 right-0 w-64 h-64 bg-sky-500/10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2 pointer-events-none"></div>

                            <div class="relative z-10">
                                <h3 class="text-xs font-semibold text-sahaba-dark dark:text-white mb-4 uppercase tracking-wider">أهم التصنيفات</h3>
                                <ul class="space-y-3">
                                    {{-- Categories populated dynamically --}}
                                </ul>
                            </div>

                            <div class="relative z-10 bg-slate-50 dark:bg-[#0A101A] rounded-xl p-4 border border-slate-100 dark:border-slate-800 flex flex-col justify-center items-center text-center">
                                <i data-lucide="star" class="w-8 h-8 text-amber-500 mb-2"></i>
                                <h4 class="font-bold text-sahaba-dark dark:text-white">الاشتراك المميز</h4>
                                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1 mb-3">افتح جميع الكورسات باشتراك سنوي.</p>
                                <x-ui.button href="{{ route('pricing') }}" size="sm" class="w-full justify-center">الأسعار</x-ui.button>
                            </div>
                        </div>
                    </div>
                </div>

                <a href="{{ route('teachers') }}"
                   class="text-slate-600 dark:text-slate-400 hover:text-sky-600 dark:hover:text-sky-400 font-medium transition-colors text-sm">
                    المعلمين
                </a>
            </nav>

            {{-- ===== Desktop Actions ===== --}}
            <div class="hidden md:flex items-center gap-3" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

                {{-- Utility Icons --}}
                <div class="flex items-center gap-2 pe-3 me-1 border-e border-slate-200 dark:border-slate-800">
                    <button class="text-slate-500 dark:text-slate-400 hover:text-sky-600 dark:hover:text-sky-400 transition-colors p-1 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800"
                            aria-label="Search">
                        <i data-lucide="search" class="w-5 h-5"></i>
                    </button>

                    {{-- Pill Dark Mode Toggle (sahaba-edu style) --}}
                    <button @click="darkMode = !darkMode"
                            class="relative flex items-center gap-1 p-1 rounded-full border border-slate-200 dark:border-slate-700 bg-slate-100 dark:bg-slate-800 hover:border-sky-400 transition-all duration-200"
                            aria-label="Toggle Theme">
                        {{-- Sun icon --}}
                        <span class="flex items-center justify-center w-6 h-6 rounded-full transition-all duration-200"
                              :class="darkMode ? 'text-slate-400' : 'bg-white text-amber-500 shadow-sm'">
                            <i data-lucide="sun" class="w-3.5 h-3.5"></i>
                        </span>
                        {{-- Moon icon --}}
                        <span class="flex items-center justify-center w-6 h-6 rounded-full transition-all duration-200"
                              :class="darkMode ? 'bg-slate-600 text-sky-300 shadow-sm' : 'text-slate-400'">
                            <i data-lucide="moon" class="w-3.5 h-3.5"></i>
                        </span>
                    </button>

                    <button class="text-slate-500 dark:text-slate-400 hover:text-sky-600 dark:hover:text-sky-400 transition-colors font-medium text-xs px-2 py-1 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800"
                            aria-label="Language">
                        AR
                    </button>
                </div>

                {{-- Auth Buttons --}}
                @auth
                    <a href="{{ route('dashboard') }}"
                       class="text-slate-600 dark:text-slate-400 hover:text-sky-600 dark:hover:text-sky-400 font-medium transition-colors text-sm px-3 py-1.5 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800">
                        لوحة التحكم
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="text-slate-600 dark:text-slate-400 hover:text-sahaba-dark dark:hover:text-sahaba-light font-medium transition-colors text-sm px-4 py-2 rounded-xl border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800">
                        تسجيل الدخول
                    </a>
                    <x-ui.button href="{{ route('register') }}">حساب جديد</x-ui.button>
                @endauth
            </div>

            {{-- ===== Mobile Menu Button ===== --}}
            <div class="md:hidden flex items-center">
                <button @click="mobileOpen = !mobileOpen"
                        class="text-slate-600 dark:text-slate-400 hover:text-sky-600 dark:hover:text-sky-400 p-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors focus:outline-none"
                        aria-label="Toggle Mobile Menu">
                    <i data-lucide="menu" class="w-6 h-6" x-show="!mobileOpen"></i>
                    <i data-lucide="x"    class="w-6 h-6" x-show="mobileOpen" style="display:none;"></i>
                </button>
            </div>
        </div>
    </div>

    {{-- ===== Mobile Menu ===== --}}
    <div x-show="mobileOpen"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2"
         class="md:hidden border-t border-slate-200 dark:border-slate-800 bg-white dark:bg-[#080C14]"
         style="display:none;">
        <div class="px-4 py-4 space-y-1" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
            <a href="{{ route('home') }}"
               class="block px-4 py-2.5 text-slate-700 dark:text-slate-300 hover:text-sky-600 dark:hover:text-sky-400 hover:bg-slate-50 dark:hover:bg-slate-800 rounded-xl font-medium transition-colors text-sm">
                الرئيسية
            </a>
            <a href="{{ route('about') }}"
               class="block px-4 py-2.5 text-slate-700 dark:text-slate-300 hover:text-sky-600 dark:hover:text-sky-400 hover:bg-slate-50 dark:hover:bg-slate-800 rounded-xl font-medium transition-colors text-sm">
                من نحن
            </a>
            <a href="#"
               class="block px-4 py-2.5 text-slate-700 dark:text-slate-300 hover:text-sky-600 dark:hover:text-sky-400 hover:bg-slate-50 dark:hover:bg-slate-800 rounded-xl font-medium transition-colors text-sm">
                الكورسات
            </a>
            <a href="{{ route('teachers') }}"
               class="block px-4 py-2.5 text-slate-700 dark:text-slate-300 hover:text-sky-600 dark:hover:text-sky-400 hover:bg-slate-50 dark:hover:bg-slate-800 rounded-xl font-medium transition-colors text-sm">
                المعلمين
            </a>

            <div class="pt-3 mt-3 border-t border-slate-200 dark:border-slate-800 flex items-center gap-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="flex-1 text-center px-4 py-2.5 text-sm font-medium text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-slate-700 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors">
                        لوحة التحكم
                    </a>
                @else
                    <a href="{{ route('login') }}" class="flex-1 text-center px-4 py-2.5 text-sm font-medium text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-slate-700 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors">
                        تسجيل الدخول
                    </a>
                    <a href="{{ route('register') }}" class="flex-1 text-center px-4 py-2.5 text-sm font-medium text-white bg-sky-600 hover:bg-sky-700 rounded-xl transition-colors">
                        حساب جديد
                    </a>
                @endauth
            </div>
        </div>
    </div>
</header>