<div>
    <div class="max-w-[800px] mx-auto pt-10 pb-16">
        <!-- Breadcrumbs -->
        <nav class="flex items-center gap-2 text-sm font-medium text-slate-500 mb-8 px-2">
            <a href="{{ route('student.dashboard') }}" class="hover:text-primary transition-colors">الرئيسية</a>
            <i class="fa-solid fa-chevron-left text-[10px]"></i>
            <span class="text-slate-800 dark:text-slate-200 font-bold">شحن كود السنتر</span>
        </nav>

        <div class="bg-white dark:bg-[#131E32] rounded-[32px] p-8 md:p-12 shadow-2xl shadow-slate-200/50 dark:shadow-none border border-slate-100 dark:border-slate-800 relative overflow-hidden">
            <!-- Decorative Elements -->
            <div class="absolute top-0 right-0 w-64 h-64 bg-primary/5 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2 pointer-events-none"></div>
            <div class="absolute bottom-0 left-0 w-64 h-64 bg-blue-500/5 rounded-full blur-3xl translate-y-1/2 -translate-x-1/2 pointer-events-none"></div>

            <div class="relative z-10 max-w-[500px] mx-auto text-center">
                <div class="w-20 h-20 bg-gradient-to-br from-primary/20 to-blue-500/20 text-primary rounded-full flex items-center justify-center text-3xl mx-auto mb-6">
                    <i class="fa-solid fa-barcode"></i>
                </div>
                
                <h1 class="text-3xl font-black text-slate-800 dark:text-white mb-4">شحن كود السنتر</h1>
                <p class="text-slate-500 dark:text-slate-400 font-medium mb-10 leading-relaxed">
                    اكتب الكود المكون من 11 رقم على كارت السنتر الخاص بك هنا لإضافة الرصيد إلى محفظتك.
                </p>

                <form wire:submit.prevent="charge">
                    <div class="mb-6 relative">
                        <div class="absolute inset-y-0 right-0 pr-5 flex items-center pointer-events-none text-slate-400">
                            <i class="fa-solid fa-qrcode"></i>
                        </div>
                        <input type="text" wire:model="code" 
                               class="w-full bg-slate-50 dark:bg-slate-900 border-2 {{ $errors->has('code') ? 'border-red-400 focus:border-red-500' : 'border-slate-200 dark:border-slate-700 focus:border-primary' }} rounded-2xl py-4 pr-12 pl-4 text-center text-xl font-bold tracking-[0.2em] text-slate-700 dark:text-slate-200 placeholder-slate-300 dark:placeholder-slate-600 focus:outline-none focus:ring-0 transition-colors"
                               placeholder="XXXX-XXXX-XXX" 
                               maxlength="11" 
                               autocomplete="off">
                        @error('code')
                            <p class="text-red-500 font-bold text-sm mt-2 flex items-center justify-center gap-1">
                                <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <button type="submit" 
                            class="w-full py-4 bg-primary hover:bg-primary-dark text-white font-bold rounded-2xl shadow-xl shadow-primary/30 transition-all hover:-translate-y-1 relative overflow-hidden group">
                        <span wire:loading.remove wire:target="charge" class="relative z-10 flex items-center justify-center gap-2">
                            شحن الكود <i class="fa-solid fa-bolt text-yellow-300"></i>
                        </span>
                        <span wire:loading wire:target="charge" class="relative z-10 flex items-center justify-center gap-2">
                            جاري الشحن... <i class="fa-solid fa-spinner fa-spin"></i>
                        </span>
                        <div class="absolute inset-0 bg-white/20 translate-y-full group-hover:translate-y-0 transition-transform duration-300 ease-out"></div>
                    </button>
                </form>

                <div class="mt-8 pt-8 border-t border-slate-100 dark:border-slate-800 text-sm font-medium text-slate-400">
                    <i class="fa-solid fa-shield-halved mr-1"></i> عملية الشحن آمنة وسيتم تحديث رصيدك فوراً.
                </div>
            </div>
        </div>
    </div>
</div>
