<x-teacher-layout>
    <div class="space-y-6">
        
        <!-- Welcome Message -->
        <div class="bg-gradient-to-l from-primary/10 to-primary/5 dark:from-primary/20 dark:to-transparent p-6 rounded-3xl border border-primary/20 flex flex-col md:flex-row items-center justify-between gap-6">
            <div>
                <h1 class="text-2xl font-black text-slate-800 dark:text-white mb-2">مرحباً بك في لوحة تحكم المعلم، أ. {{ explode(' ', auth()->user()->name)[0] }}! 🌟</h1>
                <p class="text-slate-600 dark:text-slate-400 font-bold">هنا يمكنك إدارة كورساتك، متابعة أرباحك، والتواصل مع طلابك بكل سهولة.</p>
            </div>
            <div class="flex gap-3">
                <button class="bg-primary hover:bg-primaryHover text-white px-6 py-2.5 rounded-xl font-bold shadow-lg shadow-primary/30 transition-all flex items-center gap-2">
                    <i class="fa-solid fa-plus"></i> كورس جديد
                </button>
                <button class="bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:text-primary dark:hover:text-primary px-6 py-2.5 rounded-xl font-bold shadow-sm border border-slate-200 dark:border-slate-700 transition-all flex items-center gap-2">
                    <i class="fa-solid fa-video"></i> بث مباشر
                </button>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            
            <!-- Stat 1 -->
            <div class="bg-white dark:bg-darkSurface p-6 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-sm relative overflow-hidden group">
                <div class="absolute top-0 right-0 w-24 h-24 bg-primary/5 rounded-bl-full -z-10 group-hover:scale-110 transition-transform"></div>
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <p class="text-slate-500 dark:text-slate-400 text-sm font-bold mb-1">إجمالي الأرباح</p>
                        <h3 class="text-3xl font-black text-slate-800 dark:text-white">0 <span class="text-sm text-slate-500">ج.م</span></h3>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-primary/10 text-primary flex items-center justify-center text-xl">
                        <i class="fa-solid fa-wallet"></i>
                    </div>
                </div>
                <div class="flex items-center gap-2 text-sm">
                    <span class="text-emerald-500 font-bold flex items-center gap-1"><i class="fa-solid fa-arrow-trend-up"></i> 0%</span>
                    <span class="text-slate-400">هذا الشهر</span>
                </div>
            </div>

            <!-- Stat 2 -->
            <div class="bg-white dark:bg-darkSurface p-6 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-sm relative overflow-hidden group">
                <div class="absolute top-0 right-0 w-24 h-24 bg-indigo-500/5 rounded-bl-full -z-10 group-hover:scale-110 transition-transform"></div>
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <p class="text-slate-500 dark:text-slate-400 text-sm font-bold mb-1">إجمالي الطلاب</p>
                        <h3 class="text-3xl font-black text-slate-800 dark:text-white">{{ auth()->user()->teacher?->students_count ?? 0 }}</h3>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-indigo-500/10 text-indigo-500 flex items-center justify-center text-xl">
                        <i class="fa-solid fa-users"></i>
                    </div>
                </div>
                <div class="flex items-center gap-2 text-sm">
                    <span class="text-emerald-500 font-bold flex items-center gap-1"><i class="fa-solid fa-arrow-trend-up"></i> 0</span>
                    <span class="text-slate-400">طالب جديد</span>
                </div>
            </div>

            <!-- Stat 3 -->
            <div class="bg-white dark:bg-darkSurface p-6 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-sm relative overflow-hidden group">
                <div class="absolute top-0 right-0 w-24 h-24 bg-amber-500/5 rounded-bl-full -z-10 group-hover:scale-110 transition-transform"></div>
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <p class="text-slate-500 dark:text-slate-400 text-sm font-bold mb-1">الكورسات النشطة</p>
                        <h3 class="text-3xl font-black text-slate-800 dark:text-white">{{ auth()->user()->teacher?->courses_count ?? 0 }}</h3>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-amber-500/10 text-amber-500 flex items-center justify-center text-xl">
                        <i class="fa-solid fa-layer-group"></i>
                    </div>
                </div>
                <div class="flex items-center gap-2 text-sm">
                    <a href="#" class="text-primary hover:underline font-bold">عرض الكورسات</a>
                </div>
            </div>

            <!-- Stat 4 -->
            <div class="bg-white dark:bg-darkSurface p-6 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-sm relative overflow-hidden group">
                <div class="absolute top-0 right-0 w-24 h-24 bg-rose-500/5 rounded-bl-full -z-10 group-hover:scale-110 transition-transform"></div>
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <p class="text-slate-500 dark:text-slate-400 text-sm font-bold mb-1">التقييم العام</p>
                        <h3 class="text-3xl font-black text-slate-800 dark:text-white">{{ number_format(auth()->user()->teacher?->rating ?? 5.0, 1) }}</h3>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-rose-500/10 text-rose-500 flex items-center justify-center text-xl">
                        <i class="fa-solid fa-star"></i>
                    </div>
                </div>
                <div class="flex items-center gap-1 text-sm text-amber-400">
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star-half-stroke"></i>
                </div>
            </div>

        </div>

        <!-- Recent Enrollments & Quick Messages -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <!-- Recent Enrollments -->
            <div class="lg:col-span-2 bg-white dark:bg-darkSurface rounded-3xl border border-slate-100 dark:border-slate-800 shadow-sm overflow-hidden flex flex-col">
                <div class="p-6 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
                    <h3 class="text-lg font-bold text-slate-800 dark:text-white">أحدث الاشتراكات</h3>
                    <a href="#" class="text-sm font-bold text-primary hover:underline">عرض الكل</a>
                </div>
                
                <div class="p-6 flex-1 flex flex-col items-center justify-center text-center">
                    <div class="w-24 h-24 bg-slate-50 dark:bg-slate-800 rounded-full flex items-center justify-center mb-4">
                        <i class="fa-solid fa-user-graduate text-4xl text-slate-300 dark:text-slate-600"></i>
                    </div>
                    <h4 class="font-bold text-slate-700 dark:text-slate-300 mb-2">لا توجد اشتراكات جديدة</h4>
                    <p class="text-sm text-slate-500 max-w-sm">بمجرد اشتراك الطلاب في كورساتك، ستظهر بياناتهم هنا لمتابعتهم والتواصل معهم.</p>
                </div>
            </div>

            <!-- Quick Messages -->
            <div class="bg-white dark:bg-darkSurface rounded-3xl border border-slate-100 dark:border-slate-800 shadow-sm overflow-hidden flex flex-col">
                <div class="p-6 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
                    <h3 class="text-lg font-bold text-slate-800 dark:text-white">رسائل الطلاب</h3>
                    <span class="bg-rose-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full">0 جديد</span>
                </div>
                
                <div class="p-6 flex-1 flex flex-col items-center justify-center text-center">
                    <div class="w-20 h-20 bg-slate-50 dark:bg-slate-800 rounded-full flex items-center justify-center mb-4">
                        <i class="fa-regular fa-comments text-3xl text-slate-300 dark:text-slate-600"></i>
                    </div>
                    <h4 class="font-bold text-slate-700 dark:text-slate-300 mb-2">صندوق الوارد فارغ</h4>
                    <a href="{{ route('chat.index') }}" class="text-primary hover:underline text-sm font-bold mt-2">الذهاب للرسائل</a>
                </div>
            </div>
        </div>

    </div>
</x-teacher-layout>
