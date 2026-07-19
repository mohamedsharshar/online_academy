<div class="min-h-[calc(100vh-80px)] bg-white dark:bg-[#080C14] flex flex-col md:flex-row" dir="rtl">
    
    <!-- Right Side (Image & Title) -->
    <div class="hidden md:flex w-1/2 relative bg-sky-50 dark:bg-slate-900 items-center justify-center overflow-hidden">
        <!-- Decorative Clouds -->
        <div class="absolute top-20 right-10 w-32 h-12 bg-white/80 dark:bg-slate-800/80 rounded-full blur-md"></div>
        <div class="absolute bottom-40 left-10 w-48 h-16 bg-white/80 dark:bg-slate-800/80 rounded-full blur-md"></div>
        
        <div class="relative z-10 text-center">
            <h1 class="text-5xl md:text-7xl font-black text-white drop-shadow-lg" style="-webkit-text-stroke: 2px #2A6074; text-stroke: 2px #2A6074;">تسجيل الدخول</h1>
            <div class="mt-8 relative">
                <!-- Placeholder for the student image -->
                <img src="https://placehold.co/400x500/B8E1E9/2A6074?text=Student+Image" alt="Student" class="mx-auto rounded-3xl shadow-2xl object-cover h-[500px]" />
            </div>
        </div>
    </div>

    <!-- Left Side (Form) -->
    <div class="w-full md:w-1/2 flex items-center justify-center p-8 lg:p-24">
        <div class="w-full max-w-md space-y-8">
            <div class="text-center md:text-right flex items-center gap-2 mb-8">
                <i data-lucide="log-in" class="w-6 h-6 text-sahaba-dark dark:text-sahaba-light"></i>
                <h2 class="text-2xl font-bold text-sahaba-dark dark:text-white">تسجيل الدخول :</h2>
            </div>
            
            <p class="text-sm text-slate-500 dark:text-slate-400 text-center md:text-right mb-8">
                ادخل على حسابك بإدخال البريد الإلكتروني وكلمة المرور المسجل بهم من قبل
            </p>

            <form wire:submit.prevent="login" class="space-y-6">
                <!-- Email Input -->
                <div class="relative">
                    <div class="flex items-center gap-2 mb-2 justify-end">
                        <label for="email" class="text-sm font-medium text-sahaba-dark dark:text-slate-300">البريد الإلكتروني</label>
                        <i data-lucide="mail" class="w-4 h-4 text-sahaba-dark dark:text-sahaba-light"></i>
                    </div>
                    <input wire:model.defer="email" id="email" type="email" required autofocus 
                           class="w-full bg-transparent border-0 border-b-2 border-slate-200 dark:border-slate-700 focus:ring-0 focus:border-sahaba-dark dark:focus:border-sahaba-light px-0 py-2 text-slate-900 dark:text-white transition-colors" dir="ltr" />
                    @error('email') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Password Input -->
                <div class="relative mt-8">
                    <div class="flex items-center gap-2 mb-2 justify-end">
                        <label for="password" class="text-sm font-medium text-sahaba-dark dark:text-slate-300">كلمة السر</label>
                        <i data-lucide="lock" class="w-4 h-4 text-sahaba-dark dark:text-sahaba-light"></i>
                    </div>
                    <input wire:model.defer="password" id="password" type="password" required 
                           class="w-full bg-transparent border-0 border-b-2 border-slate-200 dark:border-slate-700 focus:ring-0 focus:border-sahaba-dark dark:focus:border-sahaba-light px-0 py-2 text-slate-900 dark:text-white transition-colors" dir="ltr" />
                    @error('password') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div class="flex items-center justify-between mt-4">
                    <a href="{{ route('password.request') }}" class="text-sm text-slate-500 hover:text-sahaba-dark dark:text-slate-400 dark:hover:text-white transition-colors">نسيت كلمة السر؟</a>
                    <div class="flex items-center gap-2">
                        <label for="remember" class="text-sm text-slate-600 dark:text-slate-400">تذكرني</label>
                        <input wire:model.defer="remember" id="remember" type="checkbox" class="rounded border-slate-300 text-sahaba-dark shadow-sm focus:ring-sahaba-dark">
                    </div>
                </div>

                <div class="pt-6">
                    <button type="submit" class="w-full py-3 px-4 bg-sahaba-dark hover:bg-[#1f4a5a] text-white rounded-xl font-bold transition-colors flex justify-center items-center gap-2 shadow-lg shadow-sahaba-dark/30">
                        <span wire:loading.remove wire:target="login">تسجيل الدخول</span>
                        <span wire:loading wire:target="login">جاري الدخول...</span>
                        <i data-lucide="arrow-left" class="w-5 h-5 rtl:hidden" wire:loading.remove wire:target="login"></i>
                        <i data-lucide="arrow-right" class="w-5 h-5 hidden rtl:block" wire:loading.remove wire:target="login"></i>
                    </button>
                </div>
            </form>
            
            <div class="mt-8 text-center text-sm text-slate-600 dark:text-slate-400">
                لا يوجد لديك حساب؟ 
                <a href="{{ route('register') }}" class="font-bold text-amber-500 hover:text-amber-600 transition-colors">أنشئ حسابك الآن !</a>
            </div>
        </div>
    </div>
</div>