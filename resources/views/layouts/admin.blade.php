<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="rtl" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {!! SEO::generate() !!}

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">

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

        window.addEventListener('storage', function(e) {
            if (e.key === 'theme') {
                const isDark = e.newValue === 'dark';
                document.documentElement.classList.toggle('dark', isDark);
                document.documentElement.classList.toggle('light', !isDark);
            }
        });
    </script>

    <!-- Icons (Lucide) -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- Scripts -->
    <!-- Tailwind CSS v4 CDN -->
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    
    <!-- Custom CSS -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet" type="text/tailwindcss">

    @livewireStyles
</head>
<body class="font-cairo text-slate-900 bg-slate-50 dark:bg-[#0A0D14] dark:text-slate-100 antialiased transition-colors duration-300" x-data="{ sidebarOpen: false }">
    
    <div class="min-h-screen flex">
        
        {{-- Sidebar --}}
        <aside class="fixed inset-y-0 right-0 z-50 w-64 bg-white dark:bg-[#0D1117] border-l border-slate-200 dark:border-slate-800 transition-transform duration-300 transform lg:translate-x-0 lg:static lg:inset-auto flex flex-col"
               :class="{ 'translate-x-full': !sidebarOpen, 'translate-x-0': sidebarOpen }">
            
            <div class="h-16 flex items-center px-6 border-b border-slate-200 dark:border-slate-800 shrink-0">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-sahaba-dark to-sahaba-light flex items-center justify-center text-white font-bold text-xl">
                        م
                    </div>
                    <span class="font-bold text-lg text-slate-800 dark:text-white">منصة التعليم</span>
                </a>
            </div>

            <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-medium {{ request()->routeIs('admin.dashboard') ? 'bg-sahaba-dark text-white' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800/50' }}">
                    <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                    الرئيسية
                </a>

                <div class="pt-4 pb-2">
                    <span class="px-3 text-xs font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">إدارة المحتوى</span>
                </div>
                
                <a href="{{ route('admin.grades') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-medium {{ request()->routeIs('admin.grades') ? 'bg-sahaba-dark text-white' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800/50' }}">
                    <i data-lucide="layers" class="w-5 h-5"></i>
                    المراحل الدراسية
                </a>

                <a href="{{ route('admin.subjects') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-medium {{ request()->routeIs('admin.subjects') ? 'bg-sahaba-dark text-white' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800/50' }}">
                    <i data-lucide="book" class="w-5 h-5"></i>
                    المواد الدراسية
                </a>

                <a href="{{ route('admin.categories') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-medium {{ request()->routeIs('admin.categories') ? 'bg-sahaba-dark text-white' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800/50' }}">
                    <i data-lucide="grid" class="w-5 h-5"></i>
                    التصنيفات
                </a>
            </nav>

        </aside>

        {{-- Mobile Overlay --}}
        <div x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 z-40 bg-slate-900/50 backdrop-blur-sm lg:hidden transition-opacity"></div>

        {{-- Main Content --}}
        <main class="flex-1 flex flex-col min-w-0 h-screen overflow-hidden">
            
            {{-- Top Header --}}
            <header class="h-16 bg-white dark:bg-[#0D1117] border-b border-slate-200 dark:border-slate-800 flex items-center justify-between px-4 sm:px-6 shrink-0">
                <div class="flex items-center gap-4">
                    <button @click="sidebarOpen = !sidebarOpen" class="p-2 -mr-2 text-slate-400 hover:text-slate-500 lg:hidden focus:outline-none focus:ring-2 focus:ring-sahaba-dark rounded-lg">
                        <i data-lucide="menu" class="w-6 h-6"></i>
                    </button>
                </div>
                
                <div class="flex items-center gap-4">
                    {{-- Dark Mode Toggle --}}
                    <livewire:theme-toggle type="admin" />

                    {{-- Profile Dropdown Placeholder --}}
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold">
                            {{ substr(auth()->user()->name ?? 'A', 0, 1) }}
                        </div>
                        <div class="hidden sm:block text-right">
                            <div class="text-sm font-bold text-slate-700 dark:text-slate-200">{{ auth()->user()->name ?? 'Admin' }}</div>
                            <div class="text-xs text-slate-500">مدير النظام</div>
                        </div>
                    </div>
                </div>
            </header>

            {{-- Page Content --}}
            <div class="flex-1 overflow-y-auto bg-slate-50 dark:bg-[#0A0D14] p-4 sm:p-6 lg:p-8">
                {{ $slot }}
            </div>
            
        </main>
    </div>

    @livewireScripts
    
    <!-- Third Party JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="https://unpkg.com/@studio-freight/lenis@1.0.42/dist/lenis.min.js"></script>
    
    <!-- Custom JS -->
    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
