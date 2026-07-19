<div class="min-h-[calc(100vh-80px)] bg-white dark:bg-[#080C14] flex flex-col md:flex-row" dir="rtl">
    
    <!-- Right Side (Image & Title) -->
    <div class="hidden md:flex w-1/2 relative bg-sky-50 dark:bg-slate-900 items-center justify-center overflow-hidden">
        <div class="relative z-10 text-center">
            <h1 class="text-5xl md:text-7xl font-black text-white drop-shadow-lg" style="-webkit-text-stroke: 2px #2A6074; text-stroke: 2px #2A6074;">إنشاء حساب</h1>
            <div class="mt-8 relative">
                <!-- Placeholder for the student image -->
                <img src="https://placehold.co/400x500/B8E1E9/2A6074?text=Student+Image" alt="Student" class="mx-auto rounded-3xl shadow-2xl object-cover h-[500px]" />
            </div>
        </div>
    </div>

    <!-- Left Side (Form) -->
    <div class="w-full md:w-1/2 flex items-center justify-center p-8 lg:p-12 overflow-y-auto">
        <div class="w-full max-w-lg space-y-6">
            <div class="text-center md:text-right flex items-center gap-2 mb-4">
                <i data-lucide="user-plus" class="w-6 h-6 text-sahaba-dark dark:text-sahaba-light"></i>
                <h2 class="text-2xl font-bold text-sahaba-dark dark:text-white">أنشئ حسابك الآن :</h2>
            </div>
            
            <p class="text-sm text-slate-500 dark:text-slate-400 text-center md:text-right mb-6">
                ادخل بياناتك بشكل صحيح للحصول على افضل تجربة داخل الموقع
            </p>

            <form wire:submit.prevent="register" class="space-y-5">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- First Name -->
                    <div class="relative">
                        <div class="flex items-center gap-2 mb-1 justify-end">
                            <label for="name" class="text-sm font-medium text-sahaba-dark dark:text-slate-300">الاسم الأول</label>
                            <i data-lucide="user" class="w-4 h-4 text-sahaba-dark dark:text-sahaba-light"></i>
                        </div>
                        <input wire:model.defer="name" id="name" type="text" required autofocus 
                               class="w-full bg-transparent border-0 border-b-2 border-slate-200 dark:border-slate-700 focus:ring-0 focus:border-sahaba-dark dark:focus:border-sahaba-light px-0 py-2 text-slate-900 dark:text-white transition-colors text-right" />
                        @error('name') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <!-- Last Name (Merged into name for now, or just leave as placeholder) -->
                    <div class="relative">
                        <div class="flex items-center gap-2 mb-1 justify-end">
                            <label for="lastName" class="text-sm font-medium text-sahaba-dark dark:text-slate-300">الاسم الأخير</label>
                            <i data-lucide="user" class="w-4 h-4 text-sahaba-dark dark:text-sahaba-light"></i>
                        </div>
                        <input id="lastName" type="text" 
                               class="w-full bg-transparent border-0 border-b-2 border-slate-200 dark:border-slate-700 focus:ring-0 focus:border-sahaba-dark dark:focus:border-sahaba-light px-0 py-2 text-slate-900 dark:text-white transition-colors text-right" />
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Phone -->
                    <div class="relative">
                        <div class="flex items-center gap-2 mb-1 justify-end">
                            <label for="phone" class="text-sm font-medium text-sahaba-dark dark:text-slate-300">رقم الهاتف</label>
                            <i data-lucide="phone" class="w-4 h-4 text-sahaba-dark dark:text-sahaba-light"></i>
                        </div>
                        <input id="phone" type="tel" 
                               class="w-full bg-transparent border-0 border-b-2 border-slate-200 dark:border-slate-700 focus:ring-0 focus:border-sahaba-dark dark:focus:border-sahaba-light px-0 py-2 text-slate-900 dark:text-white transition-colors text-right" dir="ltr" />
                    </div>

                    <!-- Parent Phone -->
                    <div class="relative">
                        <div class="flex items-center gap-2 mb-1 justify-end">
                            <label for="parentPhone" class="text-sm font-medium text-sahaba-dark dark:text-slate-300">رقم هاتف ولي الأمر</label>
                            <i data-lucide="phone" class="w-4 h-4 text-sahaba-dark dark:text-sahaba-light"></i>
                        </div>
                        <input id="parentPhone" type="tel" 
                               class="w-full bg-transparent border-0 border-b-2 border-slate-200 dark:border-slate-700 focus:ring-0 focus:border-sahaba-dark dark:focus:border-sahaba-light px-0 py-2 text-slate-900 dark:text-white transition-colors text-right" dir="ltr" />
                    </div>
                </div>

                <!-- Selects -->
                <div class="space-y-4 pt-2">
                    <select class="w-full bg-transparent border border-slate-200 dark:border-slate-700 rounded-lg focus:ring-sahaba-dark focus:border-sahaba-dark px-3 py-2 text-slate-900 dark:text-white">
                        <option value="">اختر المحافظة</option>
                    </select>
                    
                    <select class="w-full bg-transparent border border-slate-200 dark:border-slate-700 rounded-lg focus:ring-sahaba-dark focus:border-sahaba-dark px-3 py-2 text-slate-900 dark:text-white">
                        <option value="">اختر الصف الدراسي</option>
                    </select>
                </div>

                <!-- Email Input -->
                <div class="relative mt-4">
                    <div class="flex items-center gap-2 mb-1 justify-end">
                        <label for="email" class="text-sm font-medium text-sahaba-dark dark:text-slate-300">البريد الإلكتروني</label>
                        <i data-lucide="mail" class="w-4 h-4 text-sahaba-dark dark:text-sahaba-light"></i>
                    </div>
                    <input wire:model.defer="email" id="email" type="email" required 
                           class="w-full bg-transparent border-0 border-b-2 border-slate-200 dark:border-slate-700 focus:ring-0 focus:border-sahaba-dark dark:focus:border-sahaba-light px-0 py-2 text-slate-900 dark:text-white transition-colors" dir="ltr" />
                    @error('email') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Passwords -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                    <div class="relative">
                        <div class="flex items-center gap-2 mb-1 justify-end">
                            <label for="password" class="text-sm font-medium text-sahaba-dark dark:text-slate-300">كلمة السر</label>
                            <i data-lucide="lock" class="w-4 h-4 text-sahaba-dark dark:text-sahaba-light"></i>
                        </div>
                        <input wire:model.defer="password" id="password" type="password" required 
                               class="w-full bg-transparent border-0 border-b-2 border-slate-200 dark:border-slate-700 focus:ring-0 focus:border-sahaba-dark dark:focus:border-sahaba-light px-0 py-2 text-slate-900 dark:text-white transition-colors" dir="ltr" />
                        @error('password') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="relative">
                        <div class="flex items-center gap-2 mb-1 justify-end">
                            <label for="password_confirmation" class="text-sm font-medium text-sahaba-dark dark:text-slate-300">تأكيد كلمة السر</label>
                            <i data-lucide="lock" class="w-4 h-4 text-sahaba-dark dark:text-sahaba-light"></i>
                        </div>
                        <input wire:model.defer="password_confirmation" id="password_confirmation" type="password" required 
                               class="w-full bg-transparent border-0 border-b-2 border-slate-200 dark:border-slate-700 focus:ring-0 focus:border-sahaba-dark dark:focus:border-sahaba-light px-0 py-2 text-slate-900 dark:text-white transition-colors" dir="ltr" />
                    </div>
                </div>

                <div class="pt-6">
                    <button type="submit" class="w-full py-3 px-4 bg-amber-500 hover:bg-amber-600 text-white rounded-xl font-bold transition-colors flex justify-center items-center gap-2 shadow-lg shadow-amber-500/30">
                        <span wire:loading.remove wire:target="register">أنشئ الحساب !</span>
                        <span wire:loading wire:target="register">جاري الإنشاء...</span>
                    </button>
                </div>
            </form>
            
            <div class="mt-8 text-center text-sm text-slate-600 dark:text-slate-400 border-t border-slate-200 dark:border-slate-800 pt-6">
                يوجد لديك حساب بالفعل؟ 
                <a href="{{ route('login') }}" class="font-bold text-sahaba-dark dark:text-sahaba-light hover:text-sky-600 transition-colors">ادخل إلى حسابك الآن !</a>
            </div>
        </div>
    </div>
</div>