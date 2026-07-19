<div class="w-full min-h-[calc(100vh-64px)] flex" dir="rtl">

    {{-- ===== Right Panel – Image & Title ===== --}}
    <div class="hidden md:flex md:w-[45%] relative overflow-hidden"
         style="background: linear-gradient(160deg, #4CC9D4 0%, #29A9B8 40%, #1A8FA0 100%);">

        {{-- Floating educational icons --}}
        {{-- Top-left: Book --}}
        <div class="absolute top-10 left-8 z-10 animate-bounce"
             style="animation-duration: 3s; animation-delay: 0s;">
            <div class="w-11 h-11 bg-white/20 backdrop-blur-sm border border-white/30 rounded-2xl
                        flex items-center justify-center shadow-lg">
                <i data-lucide="book-open" class="w-5 h-5 text-white"></i>
            </div>
        </div>

        {{-- Top-right area: Star --}}
        <div class="absolute top-16 right-10 z-10 animate-bounce"
             style="animation-duration: 2.5s; animation-delay: 0.4s;">
            <div class="w-10 h-10 bg-white/20 backdrop-blur-sm border border-white/30 rounded-2xl
                        flex items-center justify-center shadow-lg">
                <i data-lucide="star" class="w-5 h-5 text-amber-300"></i>
            </div>
        </div>

        {{-- Middle-left: Pencil --}}
        <div class="absolute top-1/3 left-6 z-10 animate-bounce"
             style="animation-duration: 3.5s; animation-delay: 0.8s;">
            <div class="w-10 h-10 bg-white/20 backdrop-blur-sm border border-white/30 rounded-2xl
                        flex items-center justify-center shadow-lg">
                <i data-lucide="pencil" class="w-4 h-4 text-white"></i>
            </div>
        </div>

        {{-- Middle-right: Award --}}
        <div class="absolute top-2/5 right-8 z-10 animate-bounce"
             style="animation-duration: 4s; animation-delay: 1.2s;">
            <div class="w-10 h-10 bg-white/20 backdrop-blur-sm border border-white/30 rounded-2xl
                        flex items-center justify-center shadow-lg">
                <i data-lucide="award" class="w-5 h-5 text-yellow-300"></i>
            </div>
        </div>

        {{-- Lower-left: Lightbulb --}}
        <div class="absolute bottom-48 left-8 z-10 animate-bounce"
             style="animation-duration: 3.2s; animation-delay: 0.6s;">
            <div class="w-10 h-10 bg-white/20 backdrop-blur-sm border border-white/30 rounded-2xl
                        flex items-center justify-center shadow-lg">
                <i data-lucide="lightbulb" class="w-4 h-4 text-yellow-200"></i>
            </div>
        </div>

        {{-- Lower-right: Graduation --}}
        <div class="absolute bottom-56 right-6 z-10 animate-bounce"
             style="animation-duration: 2.8s; animation-delay: 1.5s;">
            <div class="w-11 h-11 bg-white/20 backdrop-blur-sm border border-white/30 rounded-2xl
                        flex items-center justify-center shadow-lg">
                <i data-lucide="graduation-cap" class="w-5 h-5 text-white"></i>
            </div>
        </div>

        {{-- Big title --}}
        <div class="absolute top-14 right-0 left-0 text-center z-10 px-6">
            <h1 class="font-black text-white leading-tight"
                style="font-size: clamp(2.5rem, 5vw, 4.5rem); text-shadow: 0 4px 20px rgba(0,0,0,0.15);">
                تسجيل الدخول
            </h1>
        </div>

        {{-- Student image --}}
        <div class="absolute bottom-0 left-1/2 -translate-x-1/2 w-full flex justify-center">
            <img src="{{ asset('images/student-hero.png') }}"
                 alt="طالب"
                 class="object-contain object-bottom select-none"
                 style="height: 85%; max-height: 560px;
                        filter: drop-shadow(-4px 0 20px rgba(0,100,140,0.4));" />
        </div>
    </div>

    {{-- ===== Left Panel – Form ===== --}}
    <div class="w-full md:w-[55%] flex items-center justify-center px-8 py-12
                bg-white dark:bg-[#0D1117] transition-colors duration-300">
        <div class="w-full max-w-md space-y-7">

            {{-- Header --}}
            <div>
                <div class="flex items-center gap-2 mb-3">
                    <i data-lucide="log-in" class="w-5 h-5 text-sahaba-dark dark:text-sky-400"></i>
                    <h2 class="text-xl font-bold text-slate-800 dark:text-white">تسجيل الدخول :</h2>
                </div>
                <p class="text-sm text-slate-500 dark:text-slate-400 leading-relaxed">
                    ادخل على حسابك بإدخال رقم الهاتف وكلمة المرور المسجل بهم من قبل
                </p>
            </div>

            @if(session('status'))
                <div class="p-3 bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 rounded-xl text-emerald-700 dark:text-emerald-400 text-sm flex items-center gap-2">
                    <i data-lucide="check-circle" class="w-4 h-4 flex-shrink-0"></i>
                    {{ session('status') }}
                </div>
            @endif

            <form wire:submit.prevent="login" class="space-y-8">

                {{-- Global Error Toast --}}
                @if ($errors->any())
                    <div class="absolute top-4 right-4 bg-white dark:bg-slate-800 shadow-xl rounded-lg border-t-4 border-rose-500 p-4 z-50 flex items-center gap-3 animate-bounce"
                         x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)">
                        <i data-lucide="alert-circle" class="w-5 h-5 text-rose-500"></i>
                        <span class="text-slate-800 dark:text-white text-sm font-medium">The given data was invalid.</span>
                        <button type="button" @click="show = false" class="text-slate-400 hover:text-slate-600 outline-none">
                            <i data-lucide="x" class="w-4 h-4"></i>
                        </button>
                    </div>
                @endif

                {{-- Phone / Email --}}
                <div class="relative">
                    <div class="flex items-center gap-2 mb-2 justify-end">
                        <label for="email" class="text-sm font-medium text-slate-700 dark:text-slate-300">
                            البريد الإلكتروني
                        </label>
                        <i data-lucide="mail" class="w-4 h-4 text-sahaba-dark dark:text-sky-400"></i>
                    </div>
                    <input wire:model.defer="email"
                           id="email" type="email" required autofocus autocomplete="email" dir="ltr"
                           class="w-full bg-transparent border-0 border-b-2 border-slate-300 dark:border-slate-600
                                  outline-none focus:ring-0 focus:border-sahaba-dark dark:focus:border-sky-400
                                  py-2 px-0 text-slate-900 dark:text-white transition-colors text-sm
                                  placeholder-slate-400 dark:placeholder-slate-600"
                           placeholder="example@email.com" />
                    @error('email')
                        <div class="bg-rose-500 text-white text-xs px-3 py-1.5 rounded mt-2 text-center w-full shadow-sm">- {{ str_replace('email', 'البريد الإلكتروني', $message) }} -</div>
                    @enderror
                </div>

                {{-- Password --}}
                <div class="relative" x-data="{ show: false }">
                    <div class="flex items-center gap-2 mb-2 justify-end">
                        <label for="password" class="text-sm font-medium text-slate-700 dark:text-slate-300">
                            كلمة السر
                        </label>
                        <i data-lucide="lock" class="w-4 h-4 text-sahaba-dark dark:text-sky-400"></i>
                    </div>
                    <div class="relative">
                        <input wire:model.defer="password"
                               id="password" :type="show ? 'text' : 'password'" required
                               class="w-full bg-transparent border-0 border-b-2 border-slate-300 dark:border-slate-600
                                      outline-none focus:ring-0 focus:border-sahaba-dark dark:focus:border-sky-400
                                      py-2 px-0 pl-7 text-slate-900 dark:text-white transition-colors text-sm
                                      placeholder-slate-400 dark:placeholder-slate-600"
                               placeholder="••••••••" />
                        <button type="button" @click="show = !show"
                                class="absolute left-0 bottom-2 text-slate-400 hover:text-slate-600 dark:text-slate-500 dark:hover:text-slate-300 transition-colors">
                            <i data-lucide="eye"     class="w-4 h-4" x-show="!show"></i>
                            <i data-lucide="eye-off" class="w-4 h-4" x-show="show" style="display:none;"></i>
                        </button>
                    </div>
                    @error('password')
                        <div class="bg-rose-500 text-white text-xs px-3 py-1.5 rounded mt-2 text-center w-full shadow-sm">- {{ str_replace('password', 'كلمة السر', $message) }} -</div>
                    @enderror
                </div>

                {{-- Remember + forgot --}}
                <div class="flex items-center justify-between">
                    <a href="{{ route('password.request') }}"
                       class="text-sm text-slate-500 dark:text-slate-400 hover:text-sahaba-dark dark:hover:text-sky-400 transition-colors">
                        نسيت كلمة السر؟
                    </a>
                    <div class="flex items-center gap-2">
                        <label for="remember" class="text-sm text-slate-600 dark:text-slate-400 cursor-pointer">تذكّرني</label>
                        <input wire:model.defer="remember" id="remember" type="checkbox"
                               class="w-4 h-4 rounded border-slate-300 dark:border-slate-600 text-sahaba-dark
                                      dark:bg-slate-800 focus:ring-sahaba-dark focus:ring-offset-0 cursor-pointer" />
                    </div>
                </div>

                {{-- Submit --}}
                <button type="submit"
                        class="w-full py-3 px-6 bg-sahaba-dark hover:bg-[#1f4a5a]
                               dark:bg-sky-600 dark:hover:bg-sky-700
                               text-white rounded-xl font-bold transition-all duration-200
                               flex justify-center items-center gap-2
                               shadow-lg shadow-sahaba-dark/20 hover:-translate-y-0.5
                               focus:outline-none focus:ring-2 focus:ring-sahaba-dark/40
                               dark:focus:ring-sky-500/40 focus:ring-offset-2 dark:focus:ring-offset-[#0D1117]">
                    <span wire:loading.remove wire:target="login">تسجيل الدخول</span>
                    <span wire:loading wire:target="login" class="flex items-center gap-2">
                        <svg class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                        </svg>
                        جاري الدخول...
                    </span>
                </button>
            </form>

            {{-- Sign up --}}
            <p class="text-center text-sm text-slate-500 dark:text-slate-400">
                لا يوجد لديك حساب؟
                <a href="{{ route('register') }}"
                   class="font-bold text-amber-500 hover:text-amber-600 dark:hover:text-amber-400 transition-colors">
                    أنشئ حسابك الآن!
                </a>
            </p>
        </div>
    </div>
</div>