<div class="grid grid-cols-2 md:grid-cols-4 gap-4" dir="rtl">
    <div class="bg-white dark:bg-[#080C14] rounded-xl border border-slate-200 dark:border-slate-800 p-5 shadow-sm text-center">
        <div class="inline-flex w-12 h-12 rounded-full bg-orange-100 dark:bg-orange-900/30 items-center justify-center text-orange-600 dark:text-orange-400 mb-3">
            <i data-lucide="flame" class="w-6 h-6"></i>
        </div>
        <h4 class="text-2xl font-bold text-slate-900 dark:text-white">{{ $streak }} أيام</h4>
        <p class="text-sm text-slate-500">سلسلة التعلم</p>
    </div>
    <div class="bg-white dark:bg-[#080C14] rounded-xl border border-slate-200 dark:border-slate-800 p-5 shadow-sm text-center">
        <div class="inline-flex w-12 h-12 rounded-full bg-indigo-100 dark:bg-indigo-900/30 items-center justify-center text-indigo-600 dark:text-indigo-400 mb-3">
            <i data-lucide="clock" class="w-6 h-6"></i>
        </div>
        <h4 class="text-2xl font-bold text-slate-900 dark:text-white">{{ $hoursStudied }} ساعة</h4>
        <p class="text-sm text-slate-500">إجمالي وقت التعلم</p>
    </div>
</div>