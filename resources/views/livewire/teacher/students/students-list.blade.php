<div class="space-y-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">طلابي</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">متابعة الطلاب المسجلين في دوراتك وتقدمهم</p>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white dark:bg-[#080C14] rounded-3xl p-6 shadow-sm border border-gray-100 dark:border-gray-800">
        <div class="flex flex-col sm:flex-row gap-4">
            <div class="flex-1 relative">
                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                    <i class="fa-solid fa-search text-gray-400"></i>
                </div>
                <input wire:model.live="search" type="text" class="form-input block w-full rounded-2xl pr-10 border-gray-200 dark:border-gray-700 dark:bg-[#0A101A] dark:text-gray-300 focus:ring-primary focus:border-primary" placeholder="ابحث بالاسم أو البريد الإلكتروني...">
            </div>
            <div class="w-full sm:w-64">
                <select wire:model.live="courseFilter" class="form-select block w-full rounded-2xl border-gray-200 dark:border-gray-700 dark:bg-[#0A101A] dark:text-gray-300 focus:ring-primary focus:border-primary">
                    <option value="all">جميع الدورات</option>
                    @foreach($teacherCourses as $course)
                        <option value="{{ $course->id }}">{{ $course->title }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="bg-white dark:bg-[#080C14] rounded-3xl shadow-sm border border-gray-100 dark:border-gray-800 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-800 text-right">
                <thead class="bg-gray-50 dark:bg-[#0A101A]">
                    <tr>
                        <th scope="col" class="px-6 py-4 text-sm font-semibold text-gray-900 dark:text-white">الطالب</th>
                        <th scope="col" class="px-6 py-4 text-sm font-semibold text-gray-900 dark:text-white">الدورة</th>
                        <th scope="col" class="px-6 py-4 text-sm font-semibold text-gray-900 dark:text-white">التقدم</th>
                        <th scope="col" class="px-6 py-4 text-sm font-semibold text-gray-900 dark:text-white">تاريخ التسجيل</th>
                        <th scope="col" class="px-6 py-4 text-sm font-semibold text-gray-900 dark:text-white">الحالة</th>
                        <th scope="col" class="px-6 py-4 text-sm font-semibold text-gray-900 dark:text-white">تواصل</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                    @forelse($enrollments as $enrollment)
                        <tr class="hover:bg-gray-50 dark:hover:bg-[#0A101A]/50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10 bg-primary/10 rounded-full flex items-center justify-center text-primary font-bold">
                                        {{ mb_substr($enrollment->student->user->name ?? 'ط', 0, 1) }}
                                    </div>
                                    <div class="mr-4">
                                        <div class="text-sm font-medium text-gray-900 dark:text-white">
                                            {{ $enrollment->student->user->name ?? 'طالب' }}
                                        </div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">
                                            {{ $enrollment->student->user->email ?? '' }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900 dark:text-white">{{ $enrollment->course->title ?? '-' }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-2">
                                    <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2 w-24">
                                        <div class="bg-primary h-2 rounded-full" style="width: {{ $enrollment->progress ?? 0 }}%"></div>
                                    </div>
                                    <span class="text-xs text-gray-500 dark:text-gray-400">{{ $enrollment->progress ?? 0 }}%</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                {{ $enrollment->started_at ? \Carbon\Carbon::parse($enrollment->started_at)->format('Y-m-d') : 'غير محدد' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($enrollment->status === 'active')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400">
                                        نشط
                                    </span>
                                @elseif($enrollment->status === 'completed')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400">
                                        مكتمل
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-400">
                                        {{ $enrollment->status ?? 'غير معروف' }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <button class="text-gray-400 hover:text-primary transition-colors" title="إرسال رسالة">
                                    <i class="fa-regular fa-envelope text-lg"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-16 h-16 bg-gray-100 dark:bg-gray-800 rounded-full flex items-center justify-center mb-4">
                                        <i class="fa-solid fa-users-slash text-2xl text-gray-400"></i>
                                    </div>
                                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-1">لا يوجد طلاب</h3>
                                    <p class="text-gray-500 dark:text-gray-400">لم يتم العثور على أي طلاب يطابقون بحثك.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($enrollments->hasPages())
            <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-800">
                {{ $enrollments->links() }}
            </div>
        @endif
    </div>
</div>
