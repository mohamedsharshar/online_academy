<!DOCTYPE html>
<html
    lang="{{ str_replace('_', '-', app()->getLocale()) }}"
    dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}"
    class="scroll-smooth"
>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'مسارات') }} – {{ $title ?? 'تسجيل الدخول / إنشاء حساب' }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Almarai:wght@400;700;800&display=swap" rel="stylesheet">

    <script>
        function applyTheme() {
            if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
                document.documentElement.classList.remove('light');
            } else {
                document.documentElement.classList.remove('dark');
                document.documentElement.classList.add('light');
            }
        }
        applyTheme();
        document.addEventListener('livewire:navigated', applyTheme);
    </script>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-lightBg dark:bg-darkBg text-textColor dark:text-white transition-colors duration-300" style="font-family: 'Almarai', sans-serif; overflow: hidden;">

    <div class="flex flex-col lg:flex-row h-screen w-full relative">

        <header class="absolute top-0 left-0 right-0 z-50 p-6 flex justify-between items-center w-full pointer-events-none">
            
            {{-- Links and Toggle --}}
            <div class="flex items-center gap-4 pointer-events-auto">
                <div class="hidden lg:flex bg-white/20 dark:bg-darkSurface/50 backdrop-blur-md rounded-2xl p-1.5 border border-white/30 dark:border-darkBorder items-center">
                    <a href="{{ route('login') }}" wire:navigate class="{{ request()->routeIs('login') ? 'px-6 py-2 rounded-xl text-sm font-bold transition-all bg-white text-primary shadow-sm' : 'px-6 py-2 rounded-xl text-sm font-bold transition-all text-white hover:text-white/80' }}">
                        تسجيل دخول
                        <svg class="w-4 h-4 inline-block mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                    </a>
                    <a href="{{ route('register') }}" wire:navigate class="{{ request()->routeIs('register') ? 'px-6 py-2 rounded-xl text-sm font-bold transition-all bg-white text-primary shadow-sm' : 'px-6 py-2 rounded-xl text-sm font-bold transition-all text-white hover:text-white/80' }}">
                        حساب جديد
                        <svg class="w-4 h-4 inline-block mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                    </a>
                </div>

                {{-- Dark Mode Toggle using User's SVGs --}}
                <button onclick="toggleTheme()" aria-label="Toggle Dark Mode" class="relative flex items-center justify-center p-2 rounded-full bg-slate-200/70 dark:bg-darkSurface/50 lg:bg-white/20 lg:dark:bg-darkSurface/50 backdrop-blur-md border border-slate-300/50 dark:border-darkBorder lg:border-white/30 hover:bg-slate-300/70 dark:hover:bg-darkSurface/70 lg:hover:bg-white/30 transition-colors">
                    {{-- Moon Icon (Hidden in dark mode) --}}
                    <svg width="24" height="24" fill="none" class="flex-none transition duration-500 transform text-slate-700 lg:text-white dark:hidden opacity-100 scale-100">
                        <path d="M18 15.63c-.977.52-1.945.481-3.13.481A6.981 6.981 0 0 1 7.89 9.13c0-1.185-.04-2.153.481-3.13C6.166 7.174 5 9.347 5 12.018A6.981 6.981 0 0 0 11.982 19c2.67 0 4.844-1.166 6.018-3.37ZM16 5c0 2.08-.96 4-3 4 2.04 0 3 .92 3 3 0-2.08.96-3 3-3-2.04 0-3-1.92-3-4Z" fill="currentColor" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>

                    {{-- Sun Icon (Hidden in light mode) --}}
                    <svg width="24" height="24" fill="none" class="flex-none transition duration-500 transform text-yellow-500 lg:text-yellow-300 hidden dark:block opacity-100 scale-100">
                        <path d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" fill="currentColor" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path d="M12 4v1M18 6l-1 1M20 12h-1M18 18l-1-1M12 19v1M7 17l-1 1M5 12H4M7 7 6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </button>
            </div>

            {{-- Logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2 pointer-events-auto cursor-pointer">
                <span class="text-2xl font-black text-textColor dark:text-white tracking-tight drop-shadow-sm">مسارات</span>
                <svg class="w-8 h-8 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 19l8-8 3 3 5-5"></path>
                    <circle cx="4" cy="19" r="2" fill="currentColor"></circle>
                    <circle cx="20" cy="9" r="2" fill="currentColor"></circle>
                    <circle cx="12" cy="11" r="2" fill="currentColor"></circle>
                </svg>
            </a>
        </header>

        <div class="hidden lg:flex w-1/2 relative overflow-hidden"
             style="background: linear-gradient(160deg, #4CC9D4 0%, #29A9B8 40%, #1A8FA0 100%);">
    
            {{-- Floating educational icons --}}
            {{-- Top-left: Video --}}
            <div class="absolute top-10 left-8 z-10 animate-bounce"
                 style="animation-duration: 3s; animation-delay: 0s;">
                <div class="w-11 h-11 bg-white/20 backdrop-blur-sm border border-white/30 rounded-2xl
                            flex items-center justify-center shadow-lg">
                    <i data-lucide="video" class="w-5 h-5 text-white"></i>
                </div>
            </div>
    
            {{-- Top-right: Star --}}
            <div class="absolute top-14 right-10 z-10 animate-bounce"
                 style="animation-duration: 2.5s; animation-delay: 0.5s;">
                <div class="w-10 h-10 bg-white/20 backdrop-blur-sm border border-white/30 rounded-2xl
                            flex items-center justify-center shadow-lg">
                    <i data-lucide="star" class="w-5 h-5 text-amber-300"></i>
                </div>
            </div>
    
            {{-- Middle-left: Zap --}}
            <div class="absolute top-1/3 left-6 z-10 animate-bounce"
                 style="animation-duration: 3.8s; animation-delay: 0.9s;">
                <div class="w-10 h-10 bg-white/20 backdrop-blur-sm border border-white/30 rounded-2xl
                            flex items-center justify-center shadow-lg">
                    <i data-lucide="zap" class="w-4 h-4 text-yellow-200"></i>
                </div>
            </div>
    
            {{-- Middle-right: Target --}}
            <div class="absolute top-2/5 right-8 z-10 animate-bounce"
                 style="animation-duration: 4s; animation-delay: 1.2s;">
                <div class="w-10 h-10 bg-white/20 backdrop-blur-sm border border-white/30 rounded-2xl
                            flex items-center justify-center shadow-lg">
                    <i data-lucide="target" class="w-5 h-5 text-white"></i>
                </div>
            </div>
    
            {{-- Lower-left: Book --}}
            <div class="absolute bottom-52 left-8 z-10 animate-bounce"
                 style="animation-duration: 3.2s; animation-delay: 0.7s;">
                <div class="w-10 h-10 bg-white/20 backdrop-blur-sm border border-white/30 rounded-2xl
                            flex items-center justify-center shadow-lg">
                    <i data-lucide="book-open" class="w-4 h-4 text-white"></i>
                </div>
            </div>
    
            {{-- Lower-right: Trophy --}}
            <div class="absolute bottom-60 right-6 z-10 animate-bounce"
                 style="animation-duration: 2.8s; animation-delay: 1.6s;">
                <div class="w-11 h-11 bg-white/20 backdrop-blur-sm border border-white/30 rounded-2xl
                            flex items-center justify-center shadow-lg">
                    <i data-lucide="trophy" class="w-5 h-5 text-yellow-300"></i>
                </div>
            </div>
    
            {{-- Big title --}}
            <div class="absolute top-24 right-0 left-0 text-center z-10 px-6">
                <h1 class="font-black text-white leading-tight"
                    style="font-size: clamp(2.2rem, 4.5vw, 4rem); text-shadow: 0 4px 20px rgba(0,0,0,0.15);">
                    {{ request()->routeIs('login') ? 'تسجيل الدخول' : 'إنشاء حساب' }}
                </h1>
            </div>
    
            {{-- Student image --}}
            <div class="absolute bottom-0 left-1/2 -translate-x-1/2 w-full flex justify-center">
                <img src="{{ asset('images/student-hero.png') }}"
                     alt="طالب"
                     class="object-contain object-bottom select-none pointer-events-none"
                     style="height: 75vh; max-height: 850px; min-height: 500px;
                            filter: drop-shadow(-4px 0 20px rgba(0,100,140,0.4));" />
            </div>
        </div>

        <div class="w-full lg:w-1/2 h-full relative overflow-hidden bg-lightBg dark:bg-darkBg">
            <div class="bg-pattern"></div>
            <div class="h-full w-full overflow-y-auto form-scrollbar px-6 sm:px-12 lg:px-20 relative z-10 block">
                <!-- Top spacer instead of vertical centering to prevent scroll cutoff -->
                <div class="h-24 lg:h-32 w-full pointer-events-none"></div>
                <div class="w-full pb-12">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    
    <script>
        function toggleTheme() {
            const htmlElement = document.documentElement;
            htmlElement.classList.toggle('dark');
            htmlElement.classList.toggle('light');
            localStorage.setItem('theme', htmlElement.classList.contains('dark') ? 'dark' : 'light');
        }

        // Synchronize dark mode across multiple open tabs
        window.addEventListener('storage', function(e) {
            if (e.key === 'theme') {
                const isDark = e.newValue === 'dark';
                document.documentElement.classList.toggle('dark', isDark);
                document.documentElement.classList.toggle('light', !isDark);
            }
        });
    </script>
    
    <script src="https://unpkg.com/lucide@latest" onload="lucide.createIcons()"></script>
    <script>
        document.addEventListener('livewire:navigated', () => {
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
        });
    </script>
</body>
</html>