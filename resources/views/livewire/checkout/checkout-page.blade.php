<div>
    <div class="py-12 bg-slate-50 dark:bg-darkBg min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <h1 class="text-3xl font-black text-textColor dark:text-white mb-8">إتمام الدفع</h1>
            
            @if(session()->has('error'))
                <div class="mb-6 bg-rose-50 border border-rose-200 text-rose-600 px-4 py-3 rounded-xl font-bold flex items-center gap-3 shadow-sm">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    {{ session('error') }}
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                
                <!-- Cart Summary -->
                <div class="bg-white dark:bg-darkSurface p-6 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-sm h-fit">
                    <h2 class="text-xl font-bold text-textColor dark:text-white mb-6 border-b border-slate-100 dark:border-slate-800 pb-4">مراجعة الطلب</h2>
                    
                    <div class="space-y-4 mb-6">
                        @foreach($cartItems as $item)
                        <div class="flex gap-4 items-center">
                            @if($item->course->cover)
                                <img src="{{ asset('storage/' . $item->course->cover) }}" class="w-20 h-14 rounded-lg object-cover bg-slate-100">
                            @else
                                <div class="w-20 h-14 rounded-lg bg-slate-100 dark:bg-slate-800 flex items-center justify-center">
                                    <svg class="w-6 h-6 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                </div>
                            @endif
                            <div class="flex-1">
                                <h4 class="font-bold text-textColor dark:text-white text-sm line-clamp-1">{{ $item->course->title }}</h4>
                                <p class="text-xs text-slate-500 font-bold mt-1">{{ number_format($item->price, 0) }} ج.م</p>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <div class="pt-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between">
                        <span class="font-bold text-slate-600 dark:text-slate-400">الإجمالي:</span>
                        <span class="text-2xl font-black text-textColor dark:text-white">{{ number_format($cart->total_amount, 0) }} <span class="text-sm">ج.م</span></span>
                    </div>
                </div>

                <!-- Payment Methods -->
                <div class="space-y-6">
                    <div class="bg-white dark:bg-darkSurface p-6 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-sm">
                        <h2 class="text-xl font-bold text-textColor dark:text-white mb-6 border-b border-slate-100 dark:border-slate-800 pb-4">طريقة الدفع</h2>
                        
                        <div class="space-y-4">
                            <!-- Wallet Option -->
                            <label class="block cursor-pointer">
                                <div class="p-4 rounded-xl border-2 transition-all {{ $paymentMethod === 'wallet' ? 'border-primary bg-primary/5' : 'border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-darkBg' }}">
                                    <div class="flex items-center gap-4">
                                        <input type="radio" wire:model.live="paymentMethod" value="wallet" class="w-5 h-5 text-primary bg-white border-slate-300 focus:ring-primary focus:ring-2">
                                        <div class="flex-1">
                                            <div class="font-bold text-textColor dark:text-white flex items-center gap-2">
                                                <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                                                المحفظة الإلكترونية
                                            </div>
                                            <p class="text-xs text-slate-500 mt-1 font-bold">رصيدك الحالي: {{ number_format(Auth::user()->wallet->balance ?? 0, 0) }} ج.م</p>
                                        </div>
                                    </div>
                                </div>
                            </label>

                            <!-- Fawry Option -->
                            <label class="block cursor-pointer">
                                <div class="p-4 rounded-xl border-2 transition-all {{ $paymentMethod === 'fawry' ? 'border-yellow-400 bg-yellow-50 dark:bg-yellow-900/10' : 'border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-darkBg' }}">
                                    <div class="flex items-center gap-4">
                                        <input type="radio" wire:model.live="paymentMethod" value="fawry" class="w-5 h-5 text-yellow-500 bg-white border-slate-300 focus:ring-yellow-500 focus:ring-2">
                                        <div class="flex-1">
                                            <div class="font-bold text-textColor dark:text-white flex items-center gap-2">
                                                <img src="https://fawry.com/wp-content/uploads/2021/11/Fawry-logo.png" alt="Fawry" class="h-5 object-contain grayscale-0 {{ $paymentMethod === 'fawry' ? '' : 'grayscale opacity-60' }}">
                                                دفع فوري
                                            </div>
                                            <p class="text-xs text-slate-500 mt-1 font-bold">ادفع نقداً عبر أي ماكينة فوري أو محفظة فوري باي.</p>
                                        </div>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>

                    <button wire:click="pay" wire:loading.attr="disabled" class="w-full bg-primary hover:bg-primaryHover text-white font-bold py-4 rounded-xl transition-all shadow-lg flex justify-center items-center gap-2">
                        <div wire:loading wire:target="pay">
                            <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </div>
                        <svg wire:loading.remove wire:target="pay" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        تأكيد الدفع ({{ number_format($cart->total_amount, 0) }} ج.م)
                    </button>
                    
                    <p class="text-center text-xs font-bold text-slate-400 mt-4">
                        بالضغط على تأكيد الدفع، أنت توافق على شروط وأحكام منصة مسارات.
                    </p>
                </div>
            </div>

        </div>
    </div>
</div>
