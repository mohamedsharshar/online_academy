<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="rtl" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'مسارات') }} - لوحة تحكم المعلم</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <!-- FontAwesome Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <!-- Google Fonts: Almarai -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Almarai:wght@300;400;700;800&display=swap" rel="stylesheet">

    @include('partials.theme-sync')

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    @livewireStyles
    @livewireScripts

    <!-- Livewire Sortable Plugin -->
    <script src="https://cdn.jsdelivr.net/gh/livewire/sortable@v1.x.x/dist/livewire-sortable.js"></script>

    <style>
        body {
            font-family: 'Almarai', sans-serif;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        /* Dot Grid Pattern for Masarat Brand */
        .teacher-bg-pattern {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 0;
            background-image: radial-gradient(rgba(77, 184, 200, 0.15) 1px, transparent 1px);
            background-size: 24px 24px;
        }
        .dark .teacher-bg-pattern {
            background-image: radial-gradient(rgba(77, 184, 200, 0.08) 1px, transparent 1px);
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        .dark ::-webkit-scrollbar-thumb { background: #334155; }

        /* Sun/Moon Toggle Styles */
        .theme-toggle-btn {
            position: relative;
            display: inline-flex;
            height: 32px;
            width: 60px;
            align-items: center;
            border-radius: 9999px;
            transition: background-color 0.3s;
            cursor: pointer;
        }
        .light .theme-toggle-btn { background-color: #E2E8F0; }
        .dark .theme-toggle-btn { background-color: #1e293b; border: 1px solid #334155; }

        .theme-toggle-circle {
            position: absolute;
            height: 24px;
            width: 24px;
            border-radius: 50%;
            transition: transform 0.3s ease, background-color 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .light .theme-toggle-circle {
            transform: translateX(-32px);
            background-color: white;
        }
        .dark .theme-toggle-circle {
            transform: translateX(-4px);
            background-color: #4DB8C8;
        }
    </style>
</head>
<body class="bg-gray-50 dark:bg-darkBg text-slate-800 dark:text-slate-200 transition-colors duration-300 overflow-hidden">
    <!-- Alpine Wrapper -->
    <div x-data="{
          sidebarOpen: false,
          isDark: document.documentElement.classList.contains('dark'),
          toggleTheme() {
              window.toggleTheme();
              this.isDark = document.documentElement.classList.contains('dark');
          }
      }" @theme-changed.window="isDark = $event.detail.isDark" class="h-full w-full relative">

    <div class="teacher-bg-pattern"></div>

    <div class="flex h-screen relative w-full">

        <!-- Sidebar Overlay for Mobile -->
        <div x-show="sidebarOpen"
             x-transition.opacity
             class="fixed inset-0 bg-black/50 z-20 md:hidden"
             @click="sidebarOpen = false"
             style="display: none;"></div>

        <!-- Sidebar Navigation -->
        <aside :class="sidebarOpen ? 'translate-x-0' : 'translate-x-full md:translate-x-0'"
               class="fixed md:relative w-64 bg-white dark:bg-darkCard border-l border-gray-200 dark:border-slate-800 flex flex-col h-full z-30 transition-transform duration-300">

            <!-- Logo -->
            <div class="h-20 flex flex-col items-center justify-center border-b border-gray-100 dark:border-slate-800 px-6 shrink-0">
                <a href="{{ route('home') }}" class="flex items-center gap-2 text-2xl font-black text-slate-800 dark:text-white">
                    <svg class="w-8 h-8 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 19l8-8 3 3 5-5"></path>
                        <circle cx="4" cy="19" r="2" fill="currentColor"></circle>
                        <circle cx="20" cy="9" r="2" fill="currentColor"></circle>
                        <circle cx="12" cy="11" r="2" fill="currentColor"></circle>
                    </svg>
                    <span>مسارات</span>
                </a>
                <span class="text-[10px] text-primary font-bold bg-primary/10 px-2 py-0.5 rounded-full mt-1">بوابة المعلم</span>
            </div>

            <!-- Navigation Links -->
            <nav class="flex-1 overflow-y-auto py-6 px-4 space-y-1.5 custom-scrollbar">

                <div class="px-4 pb-2 pt-2">
                    <p class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider">الإدارة</p>
                </div>

                <a href="{{ route('teacher.dashboard') }}" class="{{ request()->routeIs('teacher.dashboard') ? 'bg-primary text-white shadow-md shadow-primary/20' : 'text-slate-600 dark:text-slate-400 hover:bg-gray-100 dark:hover:bg-slate-800 hover:text-primary' }} flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all font-bold">
                    <i class="fa-solid fa-chart-line w-5 text-center"></i>
                    <span>نظرة عامة</span>
                </a>

                <a href="{{ route('teacher.courses') }}" class="{{ request()->routeIs('teacher.courses*') ? 'bg-primary text-white shadow-md shadow-primary/20' : 'text-slate-600 dark:text-slate-400 hover:bg-gray-100 dark:hover:bg-slate-800 hover:text-primary' }} flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all font-bold">
                    <i class="fa-solid fa-layer-group w-5"></i>
                    <span>إدارة الكورسات</span>
                </a>
                
                <a href="{{ route('teacher.live-sessions') }}" class="{{ request()->routeIs('teacher.live-sessions*') ? 'bg-primary text-white shadow-md shadow-primary/20' : 'text-slate-600 dark:text-slate-400 hover:bg-gray-100 dark:hover:bg-slate-800 hover:text-primary' }} flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all font-bold">
                    <i class="fa-solid fa-video w-5"></i>
                    <span>البث المباشر</span>
                </a>

                <a href="{{ route('teacher.students') }}" class="{{ request()->routeIs('teacher.students') ? 'bg-primary text-white shadow-md shadow-primary/20' : 'text-slate-600 dark:text-slate-400 hover:bg-gray-100 dark:hover:bg-slate-800 hover:text-primary' }} flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all font-bold">
                    <i class="fa-solid fa-users w-5 text-center"></i>
                    <span>طلابي</span>
                </a>

                <a href="{{ route('teacher.quizzes') }}" class="{{ request()->routeIs('teacher.quizzes*') ? 'bg-primary text-white shadow-md shadow-primary/20' : 'text-slate-600 dark:text-slate-400 hover:bg-gray-100 dark:hover:bg-slate-800 hover:text-primary' }} flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all font-bold">
                    <i class="fa-solid fa-clipboard-question w-5 text-center"></i>
                    <span>الاختبارات</span>
                </a>

                <a href="{{ route('teacher.assignments') }}" class="{{ request()->routeIs('teacher.assignments*') ? 'bg-primary text-white shadow-md shadow-primary/20' : 'text-slate-600 dark:text-slate-400 hover:bg-gray-100 dark:hover:bg-slate-800 hover:text-primary' }} flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all font-bold">
                    <i class="fa-solid fa-file-pen w-5 text-center"></i>
                    <span>الواجبات</span>
                </a>

                <div class="px-4 pb-2 pt-4 border-t border-gray-100 dark:border-slate-800 mt-2">
                    <p class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider">المالية والتواصل</p>
                </div>

                <a href="{{ route('teacher.revenue') }}" class="{{ request()->routeIs('teacher.revenue') ? 'bg-primary text-white shadow-md shadow-primary/20' : 'text-slate-600 dark:text-slate-400 hover:bg-gray-100 dark:hover:bg-slate-800 hover:text-primary' }} flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all font-bold">
                    <i class="fa-solid fa-money-bill-wave w-5 text-center"></i>
                    <span>الأرباح والمحفظة</span>
                </a>

                <a href="{{ route('chat.index') }}" class="{{ request()->routeIs('chat.index') ? 'bg-primary text-white shadow-md shadow-primary/20' : 'text-slate-600 dark:text-slate-400 hover:bg-gray-100 dark:hover:bg-slate-800 hover:text-primary' }} flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all font-bold">
                    <i class="fa-regular fa-comments w-5 text-center"></i>
                    <span>الرسائل</span>
                </a>

                <div class="px-4 pb-2 pt-4 border-t border-gray-100 dark:border-slate-800 mt-2">
                    <p class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider">الحساب</p>
                </div>

                <a href="{{ route('profile.settings') }}" class="{{ request()->routeIs('profile.settings') ? 'bg-primary text-white shadow-md shadow-primary/20' : 'text-slate-600 dark:text-slate-400 hover:bg-gray-100 dark:hover:bg-slate-800 hover:text-primary' }} flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all font-bold">
                    <i class="fa-solid fa-gear w-5 text-center"></i>
                    <span>الإعدادات</span>
                </a>
            </nav>

            <!-- Logout -->
            <div class="p-4 border-t border-gray-100 dark:border-slate-800 shrink-0">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-red-500 hover:bg-red-50 dark:hover:bg-red-500/10 transition-colors font-bold">
                        <i class="fa-solid fa-arrow-right-from-bracket w-5 text-center"></i>
                        <span>تسجيل خروج</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content Area -->
        <main class="flex-1 flex flex-col h-screen overflow-hidden relative z-10 w-full">

            <!-- Header -->
            <header class="h-20 bg-white/80 dark:bg-darkCard/80 backdrop-blur-md border-b border-gray-200 dark:border-slate-800 flex items-center justify-between px-4 md:px-8 z-10 shrink-0">

                <div class="flex items-center gap-4">
                    <button @click="sidebarOpen = true" class="md:hidden text-slate-500 hover:text-primary transition-colors">
                        <i class="fa-solid fa-bars text-xl"></i>
                    </button>
                    <h2 class="text-lg md:text-xl font-black dark:text-white flex items-center gap-2">
                        مرحباً، أ. {{ explode(' ', auth()->user()->name)[0] }} 👋
                    </h2>
                </div>

                <div class="flex items-center gap-4 md:gap-6">
                    <button id="theme-toggle-btn" class="theme-toggle-btn" @click="toggleTheme()" aria-label="Toggle Dark Mode">
                        <div class="theme-toggle-circle">
                            <i class="fa-solid fa-sun text-yellow-500 text-xs" x-show="!isDark"></i>
                            <i class="fa-solid fa-moon text-white text-xs" x-show="isDark" x-cloak></i>
                        </div>
                    </button>

                    <div class="hidden md:block w-px h-8 bg-gray-200 dark:bg-slate-700"></div>

                    <div x-data="{ profileOpen: false }" class="relative z-50" data-profile-dropdown>
                        <button data-profile-trigger @click="profileOpen = !profileOpen" @click.away="profileOpen = false" class="flex items-center gap-3 group focus:outline-none">
                            <img src="{{ auth()->user()->avatar ? asset('storage/' . auth()->user()->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name) . '&background=0D8ABC&color=fff' }}" alt="Teacher" class="w-10 h-10 rounded-full border-2 border-primary/20 group-hover:border-primary transition-colors object-cover">
                            <div class="hidden md:block text-left">
                                <p class="text-sm font-bold dark:text-white">{{ auth()->user()->name }}</p>
                                <p class="text-xs text-slate-500 font-medium">معلم منصة</p>
                            </div>
                            <i class="fa-solid fa-chevron-down text-xs text-slate-400 group-hover:text-primary transition-colors"></i>
                        </button>

                        <div data-profile-panel x-show="profileOpen"
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 translate-y-2"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 translate-y-0"
                             x-transition:leave-end="opacity-0 translate-y-2"
                             style="display: none;"
                             class="absolute left-0 top-full mt-4 w-56 bg-white dark:bg-slate-800 rounded-2xl shadow-xl border border-slate-200 dark:border-slate-700 overflow-hidden z-[100]">

                            <div class="p-2">
                                <a href="{{ route('teacher.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors font-bold text-sm">
                                    <i class="fa-solid fa-chart-line text-primary w-4"></i>
                                    لوحة التحكم
                                </a>
                                <a href="{{ route('profile.settings') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors font-bold text-sm">
                                    <i class="fa-solid fa-gear text-primary w-4"></i>
                                    الإعدادات
                                </a>
                            </div>

                            <div class="p-2 border-t border-slate-100 dark:border-slate-700">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-red-500 hover:bg-red-50 dark:hover:bg-red-500/10 transition-colors font-bold text-sm">
                                        <i class="fa-solid fa-arrow-right-from-bracket w-4"></i>
                                        تسجيل خروج
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Scrollable Content -->
            <div class="flex-1 overflow-y-auto p-4 md:p-8 scroll-smooth">
                @isset($slot)
                    {{ $slot }}
                @else
                    @yield('content')
                @endif
            </div>

            <x-ui.toast />
        </main>
    </div>
    </div> <!-- End Alpine Wrapper -->

    <style>
        [x-cloak] { display: none !important; }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (window.Alpine) {
                return;
            }

            const setTheme = function (isDark) {
                document.documentElement.classList.toggle('dark', isDark);
                document.documentElement.classList.toggle('light', !isDark);
                localStorage.setItem('theme', isDark ? 'dark' : 'light');
            };

            const themeButton = document.getElementById('theme-toggle-btn');
            if (themeButton) {
                themeButton.addEventListener('click', function () {
                    const isDark = document.documentElement.classList.contains('dark');
                    setTheme(!isDark);
                });
            }

            const closeAllFallbackDropdowns = function () {
                document.querySelectorAll('[data-fallback-open="true"]').forEach(function (dropdown) {
                    dropdown.setAttribute('data-fallback-open', 'false');
                    const panel = dropdown.querySelector('[data-notification-panel], [data-profile-panel]');
                    if (panel) {
                        panel.style.display = 'none';
                    }
                });
            };

            const bindDropdown = function (containerSelector, triggerSelector, panelSelector) {
                const container = document.querySelector(containerSelector);
                if (!container) {
                    return;
                }

                const trigger = container.querySelector(triggerSelector);
                const panel = container.querySelector(panelSelector);
                if (!trigger || !panel) {
                    return;
                }

                panel.style.display = 'none';

                trigger.addEventListener('click', function (event) {
                    event.preventDefault();
                    event.stopPropagation();
                    const willOpen = container.getAttribute('data-fallback-open') !== 'true';
                    closeAllFallbackDropdowns();
                    container.setAttribute('data-fallback-open', willOpen ? 'true' : 'false');
                    panel.style.display = willOpen ? 'block' : 'none';
                });
            };

            bindDropdown('[data-profile-dropdown]', '[data-profile-trigger]', '[data-profile-panel]');

            document.addEventListener('click', function () {
                closeAllFallbackDropdowns();
            });
        });
    </script>
</body>
</html>
