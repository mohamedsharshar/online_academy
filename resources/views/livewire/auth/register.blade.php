<div class="w-full min-h-[calc(100vh-64px)] flex" dir="rtl">

    {{-- ===== Right Panel – Image & Title ===== --}}
    <div class="hidden md:flex md:w-[45%] relative overflow-hidden"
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
        <div class="absolute top-12 right-0 left-0 text-center z-10 px-6">
            <h1 class="font-black text-white leading-tight"
                style="font-size: clamp(2.2rem, 4.5vw, 4rem); text-shadow: 0 4px 20px rgba(0,0,0,0.15);">
                إنشاء حساب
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
    <div class="w-full md:w-[55%] flex items-center justify-center px-8 py-10
                bg-white dark:bg-[#0D1117] transition-colors duration-300 overflow-y-auto">
        <div class="w-full max-w-lg space-y-6">

            {{-- Header --}}
            <div>
                <div class="flex items-center gap-2 mb-3">
                    <i data-lucide="user-plus" class="w-5 h-5 text-sahaba-dark dark:text-sky-400"></i>
                    <h2 class="text-xl font-bold text-slate-800 dark:text-white">أنشئ حسابك الآن :</h2>
                </div>
                <p class="text-sm text-slate-500 dark:text-slate-400 leading-relaxed">
                    ادخل بياناتك بشكل صحيح للحصول على أفضل تجربة داخل الموقع
                </p>
            </div>

            <form wire:submit.prevent="register" class="space-y-6">

                {{-- Name row --}}
                <div class="grid grid-cols-2 gap-6">
                    <div class="relative">
                        <div class="flex items-center gap-2 mb-2 justify-end">
                            <label for="name" class="text-sm font-medium text-slate-700 dark:text-slate-300">الاسم الأول</label>
                            <i data-lucide="user" class="w-4 h-4 text-sahaba-dark dark:text-sky-400"></i>
                        </div>
                        <input wire:model.defer="name" id="name" type="text" required autofocus
                               class="w-full bg-transparent border-0 border-b-2 border-slate-300 dark:border-slate-600
                                      outline-none focus:ring-0 focus:border-sahaba-dark dark:focus:border-sky-400
                                      py-2 px-0 text-slate-900 dark:text-white transition-colors text-sm text-right" />
                        @error('name')
                            <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="relative">
                        <div class="flex items-center gap-2 mb-2 justify-end">
                            <label for="lastName" class="text-sm font-medium text-slate-700 dark:text-slate-300">الاسم الأخير</label>
                            <i data-lucide="user" class="w-4 h-4 text-sahaba-dark dark:text-sky-400"></i>
                        </div>
                        <input id="lastName" type="text"
                               class="w-full bg-transparent border-0 border-b-2 border-slate-300 dark:border-slate-600
                                      outline-none focus:ring-0 focus:border-sahaba-dark dark:focus:border-sky-400
                                      py-2 px-0 text-slate-900 dark:text-white transition-colors text-sm text-right" />
                    </div>
                </div>

                {{-- Phone row --}}
                <div class="grid grid-cols-2 gap-6">
                    <div class="relative">
                        <div class="flex items-center gap-2 mb-2 justify-end">
                            <label for="phone" class="text-sm font-medium text-slate-700 dark:text-slate-300">رقم الهاتف</label>
                            <i data-lucide="smartphone" class="w-4 h-4 text-sahaba-dark dark:text-sky-400"></i>
                        </div>
                        <input id="phone" type="tel" dir="ltr"
                               class="w-full bg-transparent border-0 border-b-2 border-slate-300 dark:border-slate-600
                                      outline-none focus:ring-0 focus:border-sahaba-dark dark:focus:border-sky-400
                                      py-2 px-0 text-slate-900 dark:text-white transition-colors text-sm text-right" />
                    </div>
                    <div class="relative">
                        <div class="flex items-center gap-2 mb-2 justify-end">
                            <label for="parentPhone" class="text-sm font-medium text-slate-700 dark:text-slate-300">رقم هاتف ولي الأمر</label>
                            <i data-lucide="phone" class="w-4 h-4 text-sahaba-dark dark:text-sky-400"></i>
                        </div>
                        <input id="parentPhone" type="tel" dir="ltr"
                               class="w-full bg-transparent border-0 border-b-2 border-slate-300 dark:border-slate-600
                                      outline-none focus:ring-0 focus:border-sahaba-dark dark:focus:border-sky-400
                                      py-2 px-0 text-slate-900 dark:text-white transition-colors text-sm text-right" />
                    </div>
                </div>

                {{-- Selects --}}
                <div class="space-y-4">
                    <div class="relative">
                        <select class="w-full bg-transparent border-0 border-b-2 border-slate-300 dark:border-slate-600
                                       focus:ring-0 focus:border-sahaba-dark dark:focus:border-sky-400
                                       py-2 px-0 text-slate-600 dark:text-slate-400 transition-colors text-sm
                                       appearance-none cursor-pointer">
                            <option value="" class="dark:bg-[#0D1117]">المحافظة</option>
                        </select>
                        <i data-lucide="chevron-down" class="absolute left-0 bottom-2.5 w-4 h-4 text-slate-400 pointer-events-none"></i>
                    </div>
                    <div class="relative">
                        <select class="w-full bg-transparent border-0 border-b-2 border-slate-300 dark:border-slate-600
                                       focus:ring-0 focus:border-sahaba-dark dark:focus:border-sky-400
                                       py-2 px-0 text-slate-600 dark:text-slate-400 transition-colors text-sm
                                       appearance-none cursor-pointer">
                            <option value="" class="dark:bg-[#0D1117]">الصف الثالث الثانوي</option>
                        </select>
                        <i data-lucide="chevron-down" class="absolute left-0 bottom-2.5 w-4 h-4 text-slate-400 pointer-events-none"></i>
                    </div>
                    <div class="relative">
                        <select class="w-full bg-transparent border-0 border-b-2 border-slate-300 dark:border-slate-600
                                       focus:ring-0 focus:border-sahaba-dark dark:focus:border-sky-400
                                       py-2 px-0 text-slate-600 dark:text-slate-400 transition-colors text-sm
                                       appearance-none cursor-pointer">
                            <option value="" class="dark:bg-[#0D1117]">أدبي</option>
                            <option value="science" class="dark:bg-[#0D1117]">علمي</option>
                        </select>
                        <i data-lucide="chevron-down" class="absolute left-0 bottom-2.5 w-4 h-4 text-slate-400 pointer-events-none"></i>
                    </div>
                </div>

                {{-- Email --}}
                <div class="relative">
                    <div class="flex items-center gap-2 mb-2 justify-end">
                        <label for="email" class="text-sm font-medium text-slate-700 dark:text-slate-300">البريد الإلكتروني</label>
                        <i data-lucide="mail" class="w-4 h-4 text-sahaba-dark dark:text-sky-400"></i>
                    </div>
                    <input wire:model.defer="email" id="email" type="email" required dir="ltr"
                           class="w-full bg-transparent border-0 border-b-2 border-slate-300 dark:border-slate-600
                                  outline-none focus:ring-0 focus:border-sahaba-dark dark:focus:border-sky-400
                                  py-2 px-0 text-slate-900 dark:text-white transition-colors text-sm"
                           placeholder="example@email.com" />
                    @error('email')
                        <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Password row --}}
                <div class="grid grid-cols-2 gap-6">
                    <div class="relative" x-data="{ show: false }">
                        <div class="flex items-center gap-2 mb-2 justify-end">
                            <label for="password" class="text-sm font-medium text-slate-700 dark:text-slate-300">كلمة السر</label>
                            <i data-lucide="lock" class="w-4 h-4 text-sahaba-dark dark:text-sky-400"></i>
                        </div>
                        <div class="relative">
                            <input wire:model.defer="password" id="password"
                                   :type="show ? 'text' : 'password'" required placeholder="••••••••"
                                   class="w-full bg-transparent border-0 border-b-2 border-slate-300 dark:border-slate-600
                                          outline-none focus:ring-0 focus:border-sahaba-dark dark:focus:border-sky-400
                                          py-2 px-0 pl-6 text-slate-900 dark:text-white transition-colors text-sm" />
                            <button type="button" @click="show = !show"
                                    class="absolute left-0 bottom-2 text-slate-400 hover:text-slate-600 dark:text-slate-500 dark:hover:text-slate-300 transition-colors">
                                <i data-lucide="eye"     class="w-4 h-4" x-show="!show"></i>
                                <i data-lucide="eye-off" class="w-4 h-4" x-show="show" style="display:none;"></i>
                            </button>
                        </div>
                        @error('password')
                            <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="relative" x-data="{ show: false }">
                        <div class="flex items-center gap-2 mb-2 justify-end">
                            <label for="password_confirmation" class="text-sm font-medium text-slate-700 dark:text-slate-300">تأكيد كلمة السر</label>
                            <i data-lucide="lock" class="w-4 h-4 text-sahaba-dark dark:text-sky-400"></i>
                        </div>
                        <div class="relative">
                            <input wire:model.defer="password_confirmation" id="password_confirmation"
                                   :type="show ? 'text' : 'password'" required placeholder="••••••••"
                                   class="w-full bg-transparent border-0 border-b-2 border-slate-300 dark:border-slate-600
                                          outline-none focus:ring-0 focus:border-sahaba-dark dark:focus:border-sky-400
                                          py-2 px-0 pl-6 text-slate-900 dark:text-white transition-colors text-sm" />
                            <button type="button" @click="show = !show"
                                    class="absolute left-0 bottom-2 text-slate-400 hover:text-slate-600 dark:text-slate-500 dark:hover:text-slate-300 transition-colors">
                                <i data-lucide="eye"     class="w-4 h-4" x-show="!show"></i>
                                <i data-lucide="eye-off" class="w-4 h-4" x-show="show" style="display:none;"></i>
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Submit --}}
                <button type="submit"
                        class="w-full py-3 px-6 bg-amber-500 hover:bg-amber-600
                               text-white rounded-xl font-bold transition-all duration-200
                               flex justify-center items-center gap-2
                               shadow-lg shadow-amber-500/25 hover:-translate-y-0.5
                               focus:outline-none focus:ring-2 focus:ring-amber-500/40 focus:ring-offset-2
                               dark:focus:ring-offset-[#0D1117]">
                    <span wire:loading.remove wire:target="register">أنشئ الحساب!</span>
                    <span wire:loading wire:target="register" class="flex items-center gap-2">
                        <svg class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                        </svg>
                        جاري الإنشاء...
                    </span>
                </button>
            </form>

            {{-- Useful links (like the reference) --}}
            <div class="border-t border-slate-100 dark:border-slate-800 pt-5">
                <p class="text-sm text-slate-500 dark:text-slate-500 font-medium mb-3 text-right">
                    <i data-lucide="info" class="w-3.5 h-3.5 inline-block ml-1 text-sky-500"></i>
                    شروط مفيدة
                </p>
                <div class="flex flex-wrap gap-x-6 gap-y-2 justify-end text-xs">
                    <a href="#" class="flex items-center gap-1 text-slate-500 hover:text-red-500 transition-colors">
                        <span class="w-2 h-2 rounded-full bg-red-500 inline-block"></span>
                        طريقة اشتراك في الكورسات
                    </a>
                    <a href="#" class="flex items-center gap-1 text-slate-500 hover:text-red-500 transition-colors">
                        <span class="w-2 h-2 rounded-full bg-red-500 inline-block"></span>
                        طريقة تضمين الفاتورة
                    </a>
                    <a href="#" class="flex items-center gap-1 text-slate-500 hover:text-red-500 transition-colors">
                        <span class="w-2 h-2 rounded-full bg-red-500 inline-block"></span>
                        طريقة إنشاء حساب
                    </a>
                </div>
            </div>

            {{-- Login link --}}
            <p class="text-center text-sm text-slate-500 dark:text-slate-400">
                يوجد لديك حساب بالفعل؟
                <a href="{{ route('login') }}"
                   class="font-bold text-sahaba-dark dark:text-sky-400 hover:text-sky-600 dark:hover:text-sky-300 transition-colors">
                    ادخل إلى حسابك الآن!
                </a>
            </p>
        </div>
    </div>
</div>