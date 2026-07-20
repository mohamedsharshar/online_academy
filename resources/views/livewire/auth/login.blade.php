<div class="max-w-md w-full mx-auto" dir="rtl">
    {{-- Global Error Toast --}}
    @if ($errors->any())
        <div class="mb-6 bg-rose-50 dark:bg-rose-900/20 border border-rose-200 dark:border-rose-800 text-rose-600 dark:text-rose-400 p-4 rounded-xl flex items-start gap-3">
            <svg class="w-5 h-5 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <div class="text-sm font-medium">
                تأكد من البيانات المدخلة وحاول مرة أخرى.
            </div>
        </div>
    @endif

    <div class="text-right mb-10">
        <h2 class="text-2xl font-black mb-2 text-textColor dark:text-white lg:hidden">تسجيل الدخول</h2>
        <p class="text-slate-500 dark:text-slate-400 font-medium">أدخل بيانات الدخول للوصول إلى حسابك.</p>
    </div>

    <form wire:submit="login" class="space-y-5">
        
        <!-- Email Input -->
        <div>
            <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">البريد الإلكتروني</label>
            <div class="relative">
                <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none text-slate-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                </div>
                <input wire:model="email" type="email" placeholder="example@email.com" class="w-full bg-white dark:bg-darkSurface border border-slate-200 dark:border-slate-700 rounded-xl py-3 pr-12 pl-4 text-textColor dark:text-white focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all shadow-sm" required dir="ltr">
            </div>
            @error('email') <span class="bg-rose-500 text-white text-xs px-3 py-1.5 rounded mt-2 block w-full text-center shadow-sm font-medium">{{ $message }}</span> @enderror
        </div>

        <!-- Password Input -->
        <div x-data="{ show: false }">
            <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">كلمة السر</label>
            <div class="relative">
                <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none text-slate-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                </div>
                <input wire:model="password" :type="show ? 'text' : 'password'" placeholder="••••••••" class="w-full bg-white dark:bg-darkSurface border border-slate-200 dark:border-slate-700 rounded-xl py-3 pr-12 pl-12 text-textColor dark:text-white focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all shadow-sm" required>
                <button type="button" @click="show = !show" class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400 hover:text-primary transition-colors">
                    <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                    <svg x-show="show" style="display:none;" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path></svg>
                </button>
            </div>
            @error('password') <span class="bg-rose-500 text-white text-xs px-3 py-1.5 rounded mt-2 block w-full text-center shadow-sm font-medium">{{ $message }}</span> @enderror
        </div>

        <!-- Remember Me & Forgot Password -->
        <div class="flex items-center justify-between text-sm pt-2">
            <label class="flex items-center gap-2 cursor-pointer group">
                <input wire:model="remember" type="checkbox" class="w-4 h-4 rounded border-slate-300 text-primary focus:ring-primary dark:border-slate-600 dark:bg-darkSurface">
                <span class="text-slate-500 dark:text-slate-400 group-hover:text-primary transition-colors font-medium">تذكرني</span>
            </label>
            <a href="{{ route('password.request') }}" class="text-slate-400 hover:text-primary dark:text-slate-500 dark:hover:text-primary transition-colors font-bold" wire:navigate>نسيت كلمة السر؟</a>
        </div>

        <!-- Login Button -->
        <button type="submit" class="w-full bg-secondaryBtn hover:bg-secondaryBtn/90 text-white font-bold py-3.5 rounded-xl transition-all shadow-lg mt-6 text-lg relative flex items-center justify-center">
            <span wire:loading.remove wire:target="login">تسجيل الدخول</span>
            <span wire:loading wire:target="login" class="flex items-center gap-2">
                <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                جاري الدخول...
            </span>
        </button>
    </form>

    <div class="mt-8 text-center text-sm font-medium text-slate-500 dark:text-slate-400">
        لا يوجد لديك حساب؟ 
        <a href="{{ route('register') }}" wire:navigate class="text-accentOrange font-bold hover:underline">أنشئ حسابك الآن!</a>
    </div>
</div>