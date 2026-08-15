<div class="space-y-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">الاختبارات</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">إدارة وإنشاء الاختبارات للدورات الخاصة بك</p>
        </div>
        <a href="{{ route('teacher.quizzes.create') }}" class="bg-primary hover:bg-primary/90 text-white px-5 py-2.5 rounded-2xl font-medium transition-colors shadow-sm shadow-primary/30 flex items-center gap-2">
            <i class="fa-solid fa-plus"></i>
            <span>إنشاء اختبار جديد</span>
        </a>
    </div>

    <!-- Filters -->
    <div class="bg-white dark:bg-[#080C14] rounded-3xl p-6 shadow-sm border border-gray-100 dark:border-gray-800">
        <div class="flex flex-col sm:flex-row gap-4">
            <div class="flex-1 relative">
                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                    <i class="fa-solid fa-search text-gray-400"></i>
                </div>
                <input wire:model.live="search" type="text" class="form-input block w-full rounded-2xl pr-10 border-gray-200 dark:border-gray-700 dark:bg-[#0A101A] dark:text-gray-300 focus:ring-primary focus:border-primary" placeholder="ابحث عن اختبار...">
            </div>
            <div class="w-full sm:w-48">
                <select wire:model.live="status" class="form-select block w-full rounded-2xl border-gray-200 dark:border-gray-700 dark:bg-[#0A101A] dark:text-gray-300 focus:ring-primary focus:border-primary">
                    <option value="all">جميع الحالات</option>
                    <option value="active">نشط</option>
                    <option value="draft">مسودة</option>
                    <option value="closed">مغلق</option>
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
                        <th scope="col" class="px-6 py-4 text-sm font-semibold text-gray-900 dark:text-white">عنوان الاختبار</th>
                        <th scope="col" class="px-6 py-4 text-sm font-semibold text-gray-900 dark:text-white">الدورة</th>
                        <th scope="col" class="px-6 py-4 text-sm font-semibold text-gray-900 dark:text-white">درجة النجاح</th>
                        <th scope="col" class="px-6 py-4 text-sm font-semibold text-gray-900 dark:text-white">الحالة</th>
                        <th scope="col" class="px-6 py-4 text-sm font-semibold text-gray-900 dark:text-white">الإجراءات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                    @forelse($quizzes as $quiz)
                        <tr class="hover:bg-gray-50 dark:hover:bg-[#0A101A]/50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="font-medium text-gray-900 dark:text-white">{{ $quiz->title }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-500 dark:text-gray-400">{{ $quiz->course->title ?? '-' }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <span class="text-gray-900 dark:text-gray-300">{{ $quiz->passing_score }}%</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($quiz->quiz_status === 'active')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400">
                                        نشط
                                    </span>
                                @elseif($quiz->quiz_status === 'draft')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400">
                                        مسودة
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-400">
                                        مغلق
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <button class="text-primary hover:text-primary/80 transition-colors ml-3" title="الأسئلة">
                                    <i class="fa-solid fa-list-check"></i>
                                </button>
                                <button class="text-blue-500 hover:text-blue-600 transition-colors ml-3" title="النتائج">
                                    <i class="fa-solid fa-chart-simple"></i>
                                </button>
                                <a href="{{ route('teacher.quizzes.edit', $quiz->id) }}" class="text-gray-400 hover:text-gray-500 transition-colors" title="تعديل">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-16 h-16 bg-gray-100 dark:bg-gray-800 rounded-full flex items-center justify-center mb-4">
                                        <i class="fa-solid fa-clipboard-question text-2xl text-gray-400"></i>
                                    </div>
                                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-1">لا توجد اختبارات</h3>
                                    <p class="text-gray-500 dark:text-gray-400">قم بإنشاء اختبارك الأول لتقييم طلابك.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($quizzes->hasPages())
            <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-800">
                {{ $quizzes->links() }}
            </div>
        @endif
    </div>
</div>