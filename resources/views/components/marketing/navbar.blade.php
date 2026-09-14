    <!-- Navigation -->
    <nav class="w-full py-3 sm:pt-6 sm:pb-4 z-50 sticky top-0 bg-lightBg/80 dark:bg-darkBg/80 backdrop-blur-md transition-colors duration-300">
        <div class="max-w-[1300px] mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center">
            
            <!-- Right Side: Logo & Menu Links -->
            <div class="flex items-center gap-6 lg:gap-10">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="flex items-center gap-2 cursor-pointer shrink-0">
                    <svg class="w-7 h-7 sm:w-8 sm:h-8 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 19l8-8 3 3 5-5"></path>
                        <circle cx="4" cy="19" r="2" fill="currentColor"></circle>
                        <circle cx="20" cy="9" r="2" fill="currentColor"></circle>
                        <circle cx="12" cy="11" r="2" fill="currentColor"></circle>
                    </svg>
                    <span class="text-2xl sm:text-3xl font-extrabold tracking-tight">مسارات</span>
                </a>

                <!-- Desktop Menu -->
                <div class="hidden lg:flex items-center gap-6 font-bold text-sm">
                    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-primary' : 'text-slate-500 dark:text-slate-300' }} hover:text-primaryHover transition-colors">الرئيسية</a>
                    <a href="{{ route('courses') }}" class="{{ request()->routeIs('courses', 'course.show') ? 'text-primary' : 'text-slate-500 dark:text-slate-300' }} hover:text-primary transition-colors">الكورسات</a>
                    <a href="{{ route('teachers') }}" class="{{ request()->routeIs('teachers') ? 'text-primary' : 'text-slate-500 dark:text-slate-300' }} hover:text-primary transition-colors">المدرسين</a>
                    <a href="{{ route('courses', ['q' => 'مراجعة']) }}" class="{{ request()->fullUrlIs(route('courses', ['q' => 'مراجعة'])) ? 'text-primary' : 'text-slate-500 dark:text-slate-300' }} hover:text-primary transition-colors">المراجعات النهائية</a>
                </div>
            </div>

            <!-- Left Side: Theme & Auth Buttons -->
            <div class="flex items-center gap-2 sm:gap-4">
                
                <!-- Theme Toggle -->
                <button onclick="toggleTheme()" aria-label="Toggle Dark Mode" class="relative flex items-center justify-center w-10 h-10 rounded-full bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 hover:bg-slate-200 dark:hover:bg-slate-700 transition-all overflow-hidden text-slate-600 dark:text-slate-300 group">
                    {{-- Moon Icon (Visible in Light Mode) --}}
                    <svg width="22" height="22" fill="none" class="absolute transition-all duration-500 transform text-slate-600 opacity-100 scale-100 group-hover:rotate-12 dark:opacity-0 dark:-rotate-90 dark:scale-50">
                        <path d="M18 15.63c-.977.52-1.945.481-3.13.481A6.981 6.981 0 0 1 7.89 9.13c0-1.185-.04-2.153.481-3.13C6.166 7.174 5 9.347 5 12.018A6.981 6.981 0 0 0 11.982 19c2.67 0 4.844-1.166 6.018-3.37ZM16 5c0 2.08-.96 4-3 4 2.04 0 3 .92 3 3 0-2.08.96-3 3-3-2.04 0-3-1.92-3-4Z" fill="currentColor" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>

                    {{-- Sun Icon (Visible in Dark Mode) --}}
                    <svg width="22" height="22" fill="none" class="absolute transition-all duration-500 transform text-yellow-400 opacity-0 scale-50 rotate-90 dark:opacity-100 dark:scale-100 dark:rotate-0 group-hover:rotate-45">
                        <path d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" fill="currentColor" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path d="M12 4v1M18 6l-1 1M20 12h-1M18 18l-1-1M12 19v1M7 17l-1 1M5 12H4M7 7 6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </button>

                @auth
                    @livewire('cart.cart-icon')
                @endauth

                <!-- Desktop Auth Buttons -->
                <div class="hidden lg:flex items-center gap-3">
                    @auth
                        <div x-data="{ open: false }" class="relative z-50">
                            <!-- Trigger Button -->
                            <button @click="open = !open" @click.away="open = false" class="flex items-center gap-3 group focus:outline-none">
                                <!-- Avatar -->
                                <div class="w-11 h-11 rounded-full shadow-md overflow-hidden bg-primary shrink-0 border-2 border-white dark:border-slate-800">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=0D8ABC&color=fff" alt="Avatar" class="w-full h-full object-cover">
                                </div>
                                
                                <!-- Wallet Pill -->
                                <div class="flex items-center gap-3 bg-[#131A29] dark:bg-slate-700 text-white rounded-full py-1 pr-1 pl-4 transition-transform group-hover:-translate-y-0.5 shadow-sm">
                                    <div class="w-8 h-8 rounded-full bg-slate-600 flex items-center justify-center shrink-0">
                                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                                    </div>
                                    <span class="font-bold text-sm">{{ auth()->user()->wallet?->balance ?? 0 }} جنيه</span>
                                </div>
                            </button>

                            <!-- Dropdown Menu -->
                            <div x-show="open" 
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0 translate-y-2"
                                 x-transition:enter-end="opacity-100 translate-y-0"
                                 x-transition:leave="transition ease-in duration-150"
                                 x-transition:leave-start="opacity-100 translate-y-0"
                                 x-transition:leave-end="opacity-0 translate-y-2"
                                 style="display: none;"
                                 class="absolute left-0 top-full mt-3 w-64 bg-slate-50 dark:bg-slate-800 rounded-2xl shadow-xl border border-slate-200 dark:border-slate-700 overflow-hidden z-[100]">
                                
                                <div class="p-2 flex flex-col gap-1">
                                    <a href="{{ route('home') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors font-semibold text-sm">
                                        <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                                        الصفحة الرئيسية
                                    </a>
                                </div>

                                <hr class="border-slate-200 dark:border-slate-700 mx-4">

                                <div class="px-4 py-3 bg-white dark:bg-slate-800">
                                    <p class="font-bold text-slate-800 dark:text-white truncate">أهلاً {{ explode(' ', auth()->user()->name)[0] }}</p>
                                </div>

                                <div class="p-2 flex flex-col gap-1">
                                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors font-semibold text-sm">
                                        <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                                        لوحة التحكم
                                    </a>
                                    
                                    @if(auth()->user()->hasRole('student'))
                                    <a href="{{ route('student.charge-code') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors font-semibold text-sm">
                                        <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm14 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                                        شحن كود سنتر
                                    </a>
                                    @endif

                                    <a href="{{ route('profile.settings') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors font-semibold text-sm">
                                        <svg class="w-5 h-5 text-sky-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                        حسابي
                                    </a>

                                    @if(auth()->user()->hasRole('student'))
                                    <a href="{{ route('student.wallet') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors font-semibold text-sm">
                                        <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                        محفظتي
                                    </a>
                                    <a href="{{ route('student.my-courses') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors font-semibold text-sm">
                                        <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
                                        كورساتي
                                    </a>
                                    @elseif(auth()->user()->hasRole('teacher'))
                                    <a href="{{ route('teacher.revenue') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors font-semibold text-sm">
                                        <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                        الأرباح
                                    </a>
                                    <a href="{{ route('teacher.courses') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors font-semibold text-sm">
                                        <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
                                        كورساتي
                                    </a>
                                    @endif
                                </div>
                                
                                <div class="p-2 border-t border-slate-200 dark:border-slate-700">
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-rose-500 hover:bg-rose-50 dark:hover:bg-rose-500/10 transition-colors font-semibold text-sm">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                            تسجيل خروج
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="flex items-center gap-2 border-2 border-primary text-primary hover:bg-primary/10 font-bold py-2 px-5 rounded-xl transition-all text-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                            سجل دخولك
                        </a>
                        <a href="{{ route('register') }}" class="flex items-center gap-2 bg-primary text-white hover:bg-primaryHover font-bold py-2 px-5 rounded-xl transition-all shadow-lg shadow-primary/30 text-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                            أنشئ حسابك
                        </a>
                    @endauth
                </div>

                <!-- Mobile Menu Button -->
                <div x-data="{ open: false }" class="lg:hidden relative">
                    <button @click="open = !open" class="text-textColor dark:text-white p-1">
                        <svg x-show="!open" class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                        <svg x-show="open" x-cloak class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>

                    <!-- Mobile Menu Dropdown -->
                    <div x-show="open" 
                         @click.away="open = false" 
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 -translate-y-2"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 -translate-y-2"
                         class="absolute top-14 left-0 right-auto sm:right-0 sm:left-auto bg-white dark:bg-darkSurface shadow-2xl rounded-2xl p-6 w-72 flex flex-col gap-1 z-50 border border-slate-100 dark:border-slate-800">
                        
                        <!-- Nav Links -->
                        <a href="{{ route('home') }}" class="font-bold py-2.5 px-3 rounded-xl transition-colors {{ request()->routeIs('home') ? 'text-primary bg-primary/5' : 'text-slate-600 dark:text-slate-300 hover:text-primary hover:bg-primary/5' }}">الرئيسية</a>
                        <a href="{{ route('courses') }}" class="font-bold py-2.5 px-3 rounded-xl transition-colors {{ request()->routeIs('courses', 'course.show') ? 'text-primary bg-primary/5' : 'text-slate-600 dark:text-slate-300 hover:text-primary hover:bg-primary/5' }}">الكورسات</a>
                        <a href="{{ route('teachers') }}" class="font-bold py-2.5 px-3 rounded-xl transition-colors {{ request()->routeIs('teachers') ? 'text-primary bg-primary/5' : 'text-slate-600 dark:text-slate-300 hover:text-primary hover:bg-primary/5' }}">المدرسين</a>
                        <a href="{{ route('courses', ['q' => 'مراجعة']) }}" class="font-bold py-2.5 px-3 rounded-xl transition-colors {{ request()->fullUrlIs(route('courses', ['q' => 'مراجعة'])) ? 'text-primary bg-primary/5' : 'text-slate-600 dark:text-slate-300 hover:text-primary hover:bg-primary/5' }}">المراجعات النهائية</a>
                        
                        <hr class="my-3 border-slate-100 dark:border-slate-800">
                        
                        <!-- Auth Buttons in Mobile -->
                        @auth
                            <div class="flex flex-col gap-2 mt-2">
                                <div class="flex items-center gap-3 p-3 bg-slate-50 dark:bg-slate-800 rounded-xl border border-slate-100 dark:border-slate-700">
                                    <div class="w-10 h-10 rounded-full border-2 border-white dark:border-slate-800 shadow-sm overflow-hidden bg-primary shrink-0">
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=0D8ABC&color=fff" alt="Avatar" class="w-full h-full object-cover">
                                    </div>
                                    <div>
                                        <p class="font-bold text-slate-800 dark:text-white text-sm">أهلاً {{ explode(' ', auth()->user()->name)[0] }}</p>
                                        <p class="text-xs text-slate-500 font-semibold mt-0.5">الرصيد: {{ auth()->user()->wallet?->balance ?? 0 }} جنيه</p>
                                    </div>
                                </div>
                                <a href="{{ route('dashboard') }}" class="text-center font-bold bg-primary text-white py-2.5 px-5 rounded-xl">لوحة التحكم</a>
                                <form method="POST" action="{{ route('logout') }}" class="w-full">
                                    @csrf
                                    <button type="submit" class="w-full text-center font-bold text-rose-500 bg-rose-50 dark:bg-rose-500/10 py-2.5 px-5 rounded-xl">تسجيل الخروج</button>
                                </form>
                            </div>
                        @else
                            <a href="{{ route('login') }}" class="text-center font-bold border-2 border-primary text-primary py-2.5 px-5 rounded-xl">سجل دخولك</a>
                            <a href="{{ route('register') }}" class="text-center font-bold bg-primary text-white py-2.5 px-5 rounded-xl mt-2">أنشئ حسابك</a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </nav>