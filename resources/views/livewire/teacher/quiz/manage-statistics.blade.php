<div>
    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-6">إحصائيات الاختبار</h3>

    @if(!$stats)
        <div class="text-center py-12 bg-white dark:bg-[#080C14] rounded-2xl border border-gray-100 dark:border-gray-800 border-dashed">
            <div class="w-16 h-16 bg-gray-50 dark:bg-gray-800 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fa-solid fa-chart-pie text-2xl text-gray-400"></i>
            </div>
            <h4 class="text-lg font-medium text-gray-900 dark:text-white mb-2">لا توجد إحصائيات</h4>
            <p class="text-gray-500 dark:text-gray-400">تظهر الإحصائيات هنا بعد إتمام الطلاب للاختبار.</p>
        </div>
    @else
        <!-- Overview Stats -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
            <div class="bg-white dark:bg-[#080C14] rounded-2xl p-5 border border-gray-100 dark:border-gray-800 text-center">
                <div class="text-gray-500 dark:text-gray-400 text-sm mb-1">متوسط الدرجات</div>
                <div class="text-3xl font-bold text-primary">{{ $stats['average_score'] }}%</div>
            </div>
            <div class="bg-white dark:bg-[#080C14] rounded-2xl p-5 border border-gray-100 dark:border-gray-800 text-center">
                <div class="text-gray-500 dark:text-gray-400 text-sm mb-1">نسبة النجاح</div>
                <div class="text-3xl font-bold {{ $stats['pass_rate'] >= 50 ? 'text-green-500' : 'text-red-500' }}">{{ $stats['pass_rate'] }}%</div>
            </div>
            <div class="bg-white dark:bg-[#080C14] rounded-2xl p-5 border border-gray-100 dark:border-gray-800 text-center">
                <div class="text-gray-500 dark:text-gray-400 text-sm mb-1">أعلى درجة</div>
                <div class="text-3xl font-bold text-gray-900 dark:text-white">{{ $stats['highest_score'] }}%</div>
            </div>
            <div class="bg-white dark:bg-[#080C14] rounded-2xl p-5 border border-gray-100 dark:border-gray-800 text-center">
                <div class="text-gray-500 dark:text-gray-400 text-sm mb-1">متوسط الوقت</div>
                <div class="text-3xl font-bold text-gray-900 dark:text-white">{{ $stats['average_duration'] }} <span class="text-base font-normal text-gray-500">د</span></div>
            </div>
        </div>

        <!-- Pass/Fail Chart (Simple Bar) -->
        <div class="bg-white dark:bg-[#080C14] rounded-2xl p-6 border border-gray-100 dark:border-gray-800 mb-8">
            <h4 class="font-bold text-gray-900 dark:text-white mb-6">توزيع الطلاب (ناجح / راسب)</h4>
            
            <div class="flex items-center gap-4 mb-4">
                <div class="w-24 text-sm text-gray-500">ناجح ({{ $stats['passed_count'] }})</div>
                <div class="flex-1 h-6 bg-gray-100 dark:bg-gray-800 rounded-full overflow-hidden">
                    <div class="h-full bg-green-500 rounded-full" style="width: {{ $stats['total_attempts'] > 0 ? ($stats['passed_count'] / $stats['total_attempts'] * 100) : 0 }}%"></div>
                </div>
                <div class="w-12 text-left font-bold text-green-500">{{ $stats['total_attempts'] > 0 ? round($stats['passed_count'] / $stats['total_attempts'] * 100) : 0 }}%</div>
            </div>
            
            <div class="flex items-center gap-4">
                <div class="w-24 text-sm text-gray-500">راسب ({{ $stats['failed_count'] }})</div>
                <div class="flex-1 h-6 bg-gray-100 dark:bg-gray-800 rounded-full overflow-hidden">
                    <div class="h-full bg-red-500 rounded-full" style="width: {{ $stats['total_attempts'] > 0 ? ($stats['failed_count'] / $stats['total_attempts'] * 100) : 0 }}%"></div>
                </div>
                <div class="w-12 text-left font-bold text-red-500">{{ $stats['total_attempts'] > 0 ? round($stats['failed_count'] / $stats['total_attempts'] * 100) : 0 }}%</div>
            </div>
        </div>

        <!-- Question Stats -->
        <div class="bg-white dark:bg-[#080C14] rounded-2xl p-6 border border-gray-100 dark:border-gray-800">
            <h4 class="font-bold text-gray-900 dark:text-white mb-6">تحليل الأسئلة (نسبة الإجابات الصحيحة)</h4>
            
            <div class="space-y-6">
                @foreach($questionStats as $index => $qStat)
                    <div>
                        <div class="flex justify-between items-end mb-2">
                            <div class="text-sm font-medium text-gray-900 dark:text-white w-3/4 truncate" title="{{ $qStat->question }}">{{ $index + 1 }}. {{ $qStat->question }}</div>
                            <div class="text-sm font-bold {{ $qStat->correct_percentage >= 50 ? 'text-green-500' : 'text-red-500' }}">{{ $qStat->correct_percentage }}%</div>
                        </div>
                        <div class="h-2 bg-gray-100 dark:bg-gray-800 rounded-full overflow-hidden">
                            <div class="h-full rounded-full {{ $qStat->correct_percentage >= 50 ? 'bg-green-500' : 'bg-red-500' }}" style="width: {{ $qStat->correct_percentage }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
