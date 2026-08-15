<div>
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6 p-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">إدارة الشهادات</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">عرض الشهادات الممنوحة لطلابك ومتابعة نجاحهم</p>
        </div>
    </div>

    <!-- Filters -->
    <div class="px-6 mb-6">
        <div class="bg-white dark:bg-[#080C14] rounded-3xl p-6 shadow-sm border border-gray-100 dark:border-gray-800">
            <div class="flex flex-col sm:flex-row gap-4">
                <div class="flex-1 relative">
                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                        <i class="fa-solid fa-search text-gray-400"></i>
                    </div>
                    <input wire:model.live="search" type="text" class="w-full bg-gray-50 dark:bg-[#0A101A] border border-gray-200 dark:border-gray-700 rounded-xl pr-10 pl-4 py-2.5 focus:ring-2 focus:ring-primary focus:border-primary dark:text-white transition-all" placeholder="ابحث باسم الطالب، البريد، أو رقم الشهادة...">
                </div>
                <div class="w-full sm:w-64">
                    <select wire:model.live="course_id" class="w-full bg-gray-50 dark:bg-[#0A101A] border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-primary focus:border-primary dark:text-white transition-all">
                        <option value="all">جميع الكورسات</option>
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}">{{ $course->title }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- Content -->
    <div class="px-6 pb-6">
        <div class="bg-white dark:bg-[#080C14] rounded-3xl shadow-sm border border-gray-100 dark:border-gray-800 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-right">
                    <thead class="bg-gray-50 dark:bg-[#0A101A] text-gray-500 dark:text-gray-400 text-sm">
                        <tr>
                            <th class="px-6 py-4 font-medium">الطالب</th>
                            <th class="px-6 py-4 font-medium">الكورس</th>
                            <th class="px-6 py-4 font-medium">رقم الشهادة</th>
                            <th class="px-6 py-4 font-medium">تاريخ الإصدار</th>
                            <th class="px-6 py-4 font-medium">النتيجة / التقدير</th>
                            <th class="px-6 py-4 font-medium">إجراءات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @forelse($certificates as $certificate)
                            <tr class="hover:bg-gray-50/50 dark:hover:bg-[#0A101A]/50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center text-primary font-bold">
                                            {{ substr($certificate->student->user->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <p class="font-medium text-gray-900 dark:text-white">{{ $certificate->student->user->name }}</p>
                                            <p class="text-xs text-gray-500 dark:text-gray-400">{{ $certificate->student->user->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-700 dark:text-gray-300">
                                    {{ $certificate->course->title }}
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-300">
                                        {{ $certificate->certificate_number }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-700 dark:text-gray-300 text-left" dir="ltr">
                                    {{ \Carbon\Carbon::parse($certificate->issue_date)->format('Y-m-d') }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2">
                                        <span class="font-bold text-gray-900 dark:text-white">{{ $certificate->score }}%</span>
                                        <span class="text-sm text-gray-500">({{ $certificate->grade }})</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <a href="#" class="text-primary hover:text-primary/80 transition-colors bg-primary/10 px-3 py-1.5 rounded-lg text-sm inline-flex items-center gap-1">
                                        <i class="fa-solid fa-eye"></i> معاينة
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <div class="w-16 h-16 bg-gray-100 dark:bg-gray-800 rounded-full flex items-center justify-center mb-4">
                                            <i class="fa-solid fa-certificate text-2xl text-gray-400"></i>
                                        </div>
                                        <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-1">لا توجد شهادات</h3>
                                        <p class="text-gray-500 dark:text-gray-400">لم يكمل أي طالب متطلبات الحصول على شهادة بعد.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($certificates->hasPages())
                <div class="p-6 border-t border-gray-100 dark:border-gray-800">
                    {{ $certificates->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
