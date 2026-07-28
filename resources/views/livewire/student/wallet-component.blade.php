<div class="max-w-[1200px] mx-auto space-y-8 pb-10">

    <!-- Header Section -->
    <div>
        <h3 class="text-2xl font-black dark:text-white mb-2 flex items-center gap-2">المحفظة المالية <i class="fa-solid fa-wallet text-primary"></i></h3>
        <p class="text-sm text-slate-500 dark:text-slate-400 font-medium">إدارة رصيدك وعمليات الدفع بسهولة وأمان.</p>
    </div>

    <!-- Top Cards (Balance & Recharge) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- Current Balance Card -->
        <div class="bg-gradient-to-br from-primary to-primaryDark text-white p-8 rounded-3xl shadow-xl relative overflow-hidden flex flex-col justify-between min-h-[220px]">
            <!-- Decorative Elements -->
            <div class="absolute top-0 right-0 p-4 opacity-10">
                <i class="fa-solid fa-wallet text-9xl -mr-6 -mt-6 transform -rotate-12"></i>
            </div>
            <div class="absolute -bottom-10 -left-10 w-40 h-40 bg-white/10 rounded-full blur-2xl"></div>
            
            <div class="relative z-10">
                <p class="text-primary-100 font-bold mb-1 text-lg">الرصيد المتاح</p>
                <div class="flex items-baseline gap-2">
                    <h2 class="text-5xl font-black">{{ number_format($wallet->balance, 2) }}</h2>
                    <span class="text-xl font-bold opacity-80">جنيه</span>
                </div>
            </div>

            <div class="relative z-10 flex justify-between items-end mt-8">
                <div>
                    <p class="text-sm opacity-80 font-medium">رقم الحساب</p>
                    <p class="font-mono text-lg font-bold tracking-widest mt-1">
                        {{ auth()->user()->id }}-{{ str_pad($wallet->id, 6, '0', STR_PAD_LEFT) }}
                    </p>
                </div>
                <div class="bg-white/20 backdrop-blur-sm rounded-xl px-4 py-2 flex items-center gap-2 border border-white/10 shadow-sm">
                    <div class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></div>
                    <span class="text-sm font-bold">{{ $wallet->status === 'active' ? 'نشط' : 'غير نشط' }}</span>
                </div>
            </div>
        </div>

        <!-- Recharge Card -->
        <div class="bg-white dark:bg-darkCard rounded-3xl border border-gray-100 dark:border-slate-800 p-8 shadow-sm flex flex-col justify-between min-h-[220px]">
            <div>
                <h4 class="text-xl font-bold dark:text-white mb-2">إضافة رصيد (شحن)</h4>
                <p class="text-sm text-slate-500 dark:text-slate-400 font-medium mb-6">اختر مبلغ الشحن أو أدخل مبلغاً مخصصاً لشحن محفظتك عبر فوري.</p>
                
                <!-- Quick Amount Chips -->
                <div class="flex flex-wrap gap-3 mb-6">
                    @foreach($predefinedAmounts as $amt)
                    <button wire:click="setAmount({{ $amt }})" type="button" class="px-5 py-2 rounded-xl border-2 transition-all font-bold text-sm {{ $amount == $amt ? 'border-primary bg-primary/10 text-primary' : 'border-gray-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:border-primary/50 hover:bg-gray-50 dark:hover:bg-slate-800/50' }}">
                        {{ $amt }} جنيه
                    </button>
                    @endforeach
                </div>
            </div>

            <!-- Custom Amount & Action -->
            <form wire:submit.prevent="prepareFawryPayment" class="flex flex-col sm:flex-row gap-4">
                <div class="relative flex-1">
                    <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none text-slate-400">
                        <i class="fa-solid fa-coins"></i>
                    </div>
                    <input type="number" wire:model.live="amount" min="10" placeholder="أدخل المبلغ (مثال: 150)" class="w-full bg-gray-50 dark:bg-slate-800 border @error('amount') border-red-500 @else border-gray-200 dark:border-slate-700 @enderror text-slate-800 dark:text-white text-sm rounded-xl focus:ring-primary focus:border-primary block p-3.5 pr-10 transition-colors font-bold" required>
                    @error('amount') <span class="absolute -bottom-5 right-2 text-xs text-red-500 font-bold">{{ $message }}</span> @enderror
                </div>
                
                <button type="submit" class="bg-[#FCAF17] hover:bg-[#e09a12] text-black px-6 py-3.5 rounded-xl font-black transition-all shadow-md flex items-center justify-center gap-2 min-w-[160px]" wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="prepareFawryPayment">
                        شحن بفوري <i class="fa-solid fa-bolt text-sm"></i>
                    </span>
                    <span wire:loading wire:target="prepareFawryPayment" class="flex items-center gap-2">
                        <i class="fa-solid fa-circle-notch fa-spin"></i> جاري...
                    </span>
                </button>
            </form>
        </div>

    </div>

    <!-- Transactions History -->
    <div class="mt-8">
        <h3 class="text-xl font-black dark:text-white mb-6 flex items-center gap-2">
            <i class="fa-solid fa-clock-rotate-left text-primary"></i>
            سجل العمليات السابقة
        </h3>
        
        <div class="bg-white dark:bg-darkCard rounded-3xl border border-gray-100 dark:border-slate-800 overflow-hidden shadow-sm">
            @if($transactions->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full text-right text-sm text-slate-600 dark:text-slate-400">
                        <thead class="text-xs text-slate-500 dark:text-slate-300 uppercase bg-gray-50 dark:bg-slate-800/50 border-b border-gray-200 dark:border-slate-700">
                            <tr>
                                <th scope="col" class="px-6 py-4 font-bold">العملية / التفاصيل</th>
                                <th scope="col" class="px-6 py-4 font-bold">المبلغ</th>
                                <th scope="col" class="px-6 py-4 font-bold">التاريخ والوقت</th>
                                <th scope="col" class="px-6 py-4 font-bold">رقم المرجع (Fawry/System)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-slate-700/50">
                            @foreach($transactions as $transaction)
                                <tr class="hover:bg-gray-50/50 dark:hover:bg-slate-800/30 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center gap-3">
                                            @if($transaction->type === 'deposit')
                                                <div class="w-10 h-10 rounded-full bg-green-100 dark:bg-green-900/30 flex items-center justify-center text-green-600 dark:text-green-400">
                                                    <i class="fa-solid fa-arrow-down"></i>
                                                </div>
                                            @else
                                                <div class="w-10 h-10 rounded-full bg-red-100 dark:bg-red-900/30 flex items-center justify-center text-red-600 dark:text-red-400">
                                                    <i class="fa-solid fa-arrow-up"></i>
                                                </div>
                                            @endif
                                            <div>
                                                <p class="font-bold text-slate-800 dark:text-white text-base">
                                                    {{ $transaction->type === 'deposit' ? 'إيداع رصيد' : 'خصم من الرصيد' }}
                                                </p>
                                                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                                                    المصدر: <span class="font-semibold">{{ ucfirst($transaction->source) }}</span>
                                                </p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="font-black text-lg {{ $transaction->type === 'deposit' ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' }}">
                                            {{ $transaction->type === 'deposit' ? '+' : '-' }}{{ number_format($transaction->amount, 2) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <p class="font-bold text-slate-700 dark:text-slate-300">{{ $transaction->created_at->translatedFormat('d M Y') }}</p>
                                        <p class="text-xs text-slate-500">{{ $transaction->created_at->format('h:i A') }}</p>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="bg-gray-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 font-mono text-xs px-2.5 py-1 rounded-md font-bold">
                                            {{ $transaction->transaction_number }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <!-- Pagination -->
                @if($transactions->hasPages())
                    <div class="p-4 border-t border-gray-200 dark:border-slate-700">
                        {{ $transactions->links() }}
                    </div>
                @endif
            @else
                <!-- Empty State -->
                <div class="flex flex-col items-center justify-center py-16 px-4 text-center">
                    <div class="w-20 h-20 rounded-full bg-slate-50 dark:bg-slate-800/50 flex items-center justify-center mb-4 border border-slate-100 dark:border-slate-700 shadow-inner">
                        <i class="fa-solid fa-receipt text-3xl text-slate-300 dark:text-slate-500"></i>
                    </div>
                    <h4 class="text-lg font-bold dark:text-white mb-2">لا توجد عمليات سابقة</h4>
                    <p class="text-slate-500 text-sm max-w-sm">لم تقم بأي عمليات إيداع أو خصم حتى الآن. ستظهر جميع حركاتك المالية هنا فور حدوثها.</p>
                </div>
            @endif
        </div>
    </div>

</div>
