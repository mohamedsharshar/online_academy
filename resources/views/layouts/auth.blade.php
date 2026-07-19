<!DOCTYPE html>
<html
    lang="{{ str_replace('_', '-', app()->getLocale()) }}"
    dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}"
    x-data="{ darkMode: localStorage.getItem('darkMode') === 'true' }"
    x-init="$watch('darkMode', val => localStorage.setItem('darkMode', val))"
    :class="{ 'dark': darkMode }"
    class="scroll-smooth"
>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'مسارات') }} – {{ $title ?? 'تسجيل الدخول' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="font-sans antialiased bg-white dark:bg-[#0D1117] text-slate-900 dark:text-white
             flex flex-col min-h-screen transition-colors duration-300">

    {{-- ===== Compact Auth Navbar ===== --}}
    <header class="w-full border-b border-slate-200 dark:border-slate-800 bg-white/95 dark:bg-[#0D1117]/95 backdrop-blur-sm">
        <div class="max-w-screen-2xl mx-auto px-6 h-16 flex items-center justify-between" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

            {{-- Logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2 group flex-shrink-0">
                <div class="w-8 h-8 bg-sahaba-light dark:bg-sahaba-dark text-sahaba-dark dark:text-white rounded-lg flex items-center justify-center group-hover:scale-105 transition-transform">
                    <i data-lucide="graduation-cap" class="w-4 h-4"></i>
                </div>
                <span class="font-black text-lg text-sahaba-dark dark:text-white tracking-tight">مسارات</span>
            </a>

            {{-- Actions --}}
            <div class="flex items-center gap-3">
                {{-- Dark Mode Pill Toggle --}}
                <button @click="darkMode = !darkMode"
                        class="flex items-center gap-1 p-1 rounded-full border border-slate-200 dark:border-slate-700
                               bg-slate-100 dark:bg-slate-800 hover:border-sky-400 transition-all duration-200"
                        aria-label="Toggle Theme">
                    <span class="flex items-center justify-center w-6 h-6 rounded-full transition-all duration-200"
                          :class="darkMode ? 'text-slate-500' : 'bg-white text-amber-500 shadow-sm'">
                        <i data-lucide="sun" class="w-3.5 h-3.5"></i>
                    </span>
                    <span class="flex items-center justify-center w-6 h-6 rounded-full transition-all duration-200"
                          :class="darkMode ? 'bg-slate-600 text-sky-300 shadow-sm' : 'text-slate-400'">
                        <i data-lucide="moon" class="w-3.5 h-3.5"></i>
                    </span>
                </button>

                {{-- Login / Register buttons --}}
                <a href="{{ route('login') }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2 text-sm font-semibold rounded-xl
                          border border-sahaba-dark dark:border-sky-500 text-sahaba-dark dark:text-sky-400
                          hover:bg-sahaba-dark hover:text-white dark:hover:bg-sky-500 dark:hover:text-white
                          transition-all duration-200">
                    <i data-lucide="log-in" class="w-4 h-4"></i>
                    تسجيل دخول
                </a>
                <a href="{{ route('register') }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2 text-sm font-semibold rounded-xl
                          bg-sahaba-dark dark:bg-sky-600 text-white
                          hover:bg-[#1f4a5a] dark:hover:bg-sky-700
                          transition-all duration-200 shadow-sm">
                    <i data-lucide="user-plus" class="w-4 h-4"></i>
                    حساب جديد
                </a>
            </div>
        </div>
    </header>

    {{-- ===== Page Content ===== --}}
    <main class="flex-1 flex">
        {{ $slot }}
    </main>

    @livewireScripts
</body>
</html>