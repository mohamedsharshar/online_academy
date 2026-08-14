<div class="space-y-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">الأرباح والإيرادات</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">تتبع أرباحك ومبيعات الدورات</p>
        </div>
        <div class="w-full sm:w-48">
            <select wire:model.live="dateRange" class="form-select block w-full rounded-2xl border-gray-200 dark:border-gray-700 dark:bg-[#0A101A] dark:text-gray-300 focus:ring-primary focus:border-primary">
                <option value="all">كل الأوقات</option>
                <option value="this_month">هذا الشهر</option>
                <option value="last_month">الشهر الماضي</option>
                <option value="last_3_months">آخر 3 أشهر</option>
            </select>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white dark:bg-[#080C14] rounded-3xl p-6 shadow-sm border border-gray-100 dark:border-gray-800">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">إجمالي الأرباح</p>
                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ number_format($totalRevenue, 2) }} ر.س</h3>
                </div>
                <div class="w-12 h-12 bg-primary/10 text-primary rounded-2xl flex items-center justify-center text-xl">
                    <i class="fa-solid fa-wallet"></i>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-[#080C14] rounded-3xl p-6 shadow-sm border border-gray-100 dark:border-gray-800">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">أرباح هذا الشهر</p>
                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ number_format($thisMonthRevenue, 2) }} ر.س</h3>
                </div>
                <div class="w-12 h-12 bg-green-100 text-green-600 dark:bg-green-900/30 dark:text-green-400 rounded-2xl flex items-center justify-center text-xl">
                    <i class="fa-solid fa-money-bill-trend-up"></i>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-[#080C14] rounded-3xl p-6 shadow-sm border border-gray-100 dark:border-gray-800">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">متوسط ربح الدورة</p>
                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ number_format($avgPerCourse, 2) }} ر.س</h3>
                </div>
                <div class="w-12 h-12 bg-blue-100 text-blue-600 dark:bg-blue-900/30 dark:text-blue-400 rounded-2xl flex items-center justify-center text-xl">
                    <i class="fa-solid fa-chart-pie"></i>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-[#080C14] rounded-3xl p-6 shadow-sm border border-gray-100 dark:border-gray-800">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">دورات محققة لأرباح</p>
                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ $activeCoursesEarning }}</h3>
                </div>
                <div class="w-12 h-12 bg-purple-100 text-purple-600 dark:bg-purple-900/30 dark:text-purple-400 rounded-2xl flex items-center justify-center text-xl">
                    <i class="fa-solid fa-book-open"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Revenue by Course Table -->
    <div class="bg-white dark:bg-[#080C14] rounded-3xl shadow-sm border border-gray-100 dark:border-gray-800 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100 dark:border-gray-800 flex justify-between items-center">
            <h3 class="text-lg font-bold text-gray-900 dark:text-white">الأرباح حسب الدورة</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-800 text-right">
                <thead class="bg-gray-50 dark:bg-[#0A101A]">
                    <tr>
                        <th scope="col" class="px-6 py-4 text-sm font-semibold text-gray-900 dark:text-white">الدورة</th>
                        <th scope="col" class="px-6 py-4 text-sm font-semibold text-gray-900 dark:text-white">المبيعات</th>
                        <th scope="col" class="px-6 py-4 text-sm font-semibold text-gray-900 dark:text-white">إجمالي الأرباح</th>
                        <th scope="col" class="px-6 py-4 text-sm font-semibold text-gray-900 dark:text-white">النسبة</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                    @forelse($revenuePerCourse as $courseData)
                        <tr class="hover:bg-gray-50 dark:hover:bg-[#0A101A]/50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="font-medium text-gray-900 dark:text-white">{{ $courseData['title'] }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                {{ $courseData['sales'] }} مبيعة
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap font-bold text-gray-900 dark:text-white">
                                {{ number_format($courseData['revenue'], 2) }} ر.س
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-2">
                                    @php
                                        $percentage = $totalRevenue > 0 ? ($courseData['revenue'] / $totalRevenue) * 100 : 0;
                                    @endphp
                                    <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2 max-w-[100px]">
                                        <div class="bg-primary h-2 rounded-full" style="width: {{ $percentage }}%"></div>
                                    </div>
                                    <span class="text-xs text-gray-500 dark:text-gray-400 w-8">{{ number_format($percentage, 0) }}%</span>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-16 h-16 bg-gray-100 dark:bg-gray-800 rounded-full flex items-center justify-center mb-4">
                                        <i class="fa-solid fa-chart-line text-2xl text-gray-400"></i>
                                    </div>
                                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-1">لا توجد بيانات أرباح</h3>
                                    <p class="text-gray-500 dark:text-gray-400">لم يتم العثور على أرباح في الفترة المحددة.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
