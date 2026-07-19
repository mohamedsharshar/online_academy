<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-slate-800 dark:text-white">لوحة التحكم</h1>
        <div class="text-sm text-slate-500 dark:text-slate-400">
            مرحباً بك في لوحة الإدارة
        </div>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        {{-- Card 1 --}}
        <div class="bg-white dark:bg-[#0D1117] rounded-2xl p-6 shadow-sm border border-slate-100 dark:border-slate-800">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-indigo-50 dark:bg-indigo-900/20 flex items-center justify-center text-indigo-500">
                    <i data-lucide="users" class="w-6 h-6"></i>
                </div>
                <div>
                    <div class="text-sm text-slate-500 dark:text-slate-400">إجمالي الطلاب</div>
                    <div class="text-2xl font-bold text-slate-800 dark:text-white mt-1">1,250</div>
                </div>
            </div>
        </div>

        {{-- Card 2 --}}
        <div class="bg-white dark:bg-[#0D1117] rounded-2xl p-6 shadow-sm border border-slate-100 dark:border-slate-800">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-emerald-50 dark:bg-emerald-900/20 flex items-center justify-center text-emerald-500">
                    <i data-lucide="book-open" class="w-6 h-6"></i>
                </div>
                <div>
                    <div class="text-sm text-slate-500 dark:text-slate-400">الدورات النشطة</div>
                    <div class="text-2xl font-bold text-slate-800 dark:text-white mt-1">45</div>
                </div>
            </div>
        </div>

        {{-- Card 3 --}}
        <div class="bg-white dark:bg-[#0D1117] rounded-2xl p-6 shadow-sm border border-slate-100 dark:border-slate-800">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-amber-50 dark:bg-amber-900/20 flex items-center justify-center text-amber-500">
                    <i data-lucide="graduation-cap" class="w-6 h-6"></i>
                </div>
                <div>
                    <div class="text-sm text-slate-500 dark:text-slate-400">المعلمين</div>
                    <div class="text-2xl font-bold text-slate-800 dark:text-white mt-1">24</div>
                </div>
            </div>
        </div>

        {{-- Card 4 --}}
        <div class="bg-white dark:bg-[#0D1117] rounded-2xl p-6 shadow-sm border border-slate-100 dark:border-slate-800">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-rose-50 dark:bg-rose-900/20 flex items-center justify-center text-rose-500">
                    <i data-lucide="credit-card" class="w-6 h-6"></i>
                </div>
                <div>
                    <div class="text-sm text-slate-500 dark:text-slate-400">الإيرادات هذا الشهر</div>
                    <div class="text-2xl font-bold text-slate-800 dark:text-white mt-1">EGP 45K</div>
                </div>
            </div>
        </div>
    </div>
</div>
