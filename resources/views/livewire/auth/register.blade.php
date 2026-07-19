<div class="min-h-[calc(100vh-64px)] flex" dir="rtl">

    {{-- ===== Right Panel – Image & Title ===== --}}
    <div class="hidden md:flex md:w-[45%] relative overflow-hidden"
         style="background: linear-gradient(160deg, #4CC9D4 0%, #29A9B8 40%, #1A8FA0 100%);">

        {{-- Clouds SVG --}}
        <svg class="absolute top-4 left-4 opacity-90" width="130" height="65" viewBox="0 0 130 65" fill="none">
            <ellipse cx="65" cy="44" rx="60" ry="23" fill="white" fill-opacity="0.85"/>
            <ellipse cx="38" cy="34" rx="32" ry="18" fill="white" fill-opacity="0.85"/>
            <ellipse cx="95" cy="32" rx="35" ry="20" fill="white" fill-opacity="0.85"/>
        </svg>
        <svg class="absolute bottom-28 right-2 opacity-80" width="110" height="55" viewBox="0 0 110 55" fill="none">
            <ellipse cx="55" cy="37" rx="50" ry="20" fill="white" fill-opacity="0.80"/>
            <ellipse cx="30" cy="28" rx="27" ry="15" fill="white" fill-opacity="0.80"/>
            <ellipse cx="80" cy="26" rx="29" ry="16" fill="white" fill-opacity="0.80"/>
        </svg>
        <svg class="absolute top-2/5 right-0 left-auto opacity-50" width="80" height="40" viewBox="0 0 80 40" fill="none">
            <ellipse cx="40" cy="28" rx="36" ry="14" fill="white" fill-opacity="0.75"/>
            <ellipse cx="22" cy="20" rx="20" ry="11" fill="white" fill-opacity="0.75"/>
            <ellipse cx="60" cy="19" rx="22" ry="12" fill="white" fill-opacity="0.75"/>
        </svg>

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
                 class="object-contain object-bottom"
                 style="height: 68%; max-height: 450px; filter: drop-shadow(0 8px 32px rgba(0,0,0,0.18));" />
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
                                      focus:ring-0 focus:border-sahaba-dark dark:focus:border-sky-400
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
                                      focus:ring-0 focus:border-sahaba-dark dark:focus:border-sky-400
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
                                      focus:ring-0 focus:border-sahaba-dark dark:focus:border-sky-400
                                      py-2 px-0 text-slate-900 dark:text-white transition-colors text-sm text-right" />
                    </div>
                    <div class="relative">
                        <div class="flex items-center gap-2 mb-2 justify-end">
                            <label for="parentPhone" class="text-sm font-medium text-slate-700 dark:text-slate-300">رقم هاتف ولي الأمر</label>
                            <i data-lucide="phone" class="w-4 h-4 text-sahaba-dark dark:text-sky-400"></i>
                        </div>
                        <input id="parentPhone" type="tel" dir="ltr"
                               class="w-full bg-transparent border-0 border-b-2 border-slate-300 dark:border-slate-600
                                      focus:ring-0 focus:border-sahaba-dark dark:focus:border-sky-400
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
                                  focus:ring-0 focus:border-sahaba-dark dark:focus:border-sky-400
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
                                          focus:ring-0 focus:border-sahaba-dark dark:focus:border-sky-400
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
                                          focus:ring-0 focus:border-sahaba-dark dark:focus:border-sky-400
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