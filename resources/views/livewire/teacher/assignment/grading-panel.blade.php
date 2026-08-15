<div class="space-y-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">الواجبات والتقييم</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">إدارة الواجبات ومراجعة تسليمات الطلاب</p>
        </div>
        <a href="{{ route('teacher.assignments.create') }}" class="bg-primary hover:bg-primary/90 text-white px-5 py-2.5 rounded-2xl font-medium transition-colors shadow-sm shadow-primary/30 flex items-center gap-2">
            <i class="fa-solid fa-plus"></i>
            <span>إنشاء واجب جديد</span>
        </a>
    </div>

    <!-- Filters -->
    <div class="bg-white dark:bg-[#080C14] rounded-3xl p-6 shadow-sm border border-gray-100 dark:border-gray-800">
        <div class="flex flex-col sm:flex-row gap-4">
            <div class="flex-1 relative">
                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                    <i class="fa-solid fa-search text-gray-400"></i>
                </div>
                <input wire:model.live="search" type="text" class="form-input block w-full rounded-2xl pr-10 border-gray-200 dark:border-gray-700 dark:bg-[#0A101A] dark:text-gray-300 focus:ring-primary focus:border-primary" placeholder="ابحث عن واجب...">
            </div>
            <div class="w-full sm:w-48">
                <select wire:model.live="status" class="form-select block w-full rounded-2xl border-gray-200 dark:border-gray-700 dark:bg-[#0A101A] dark:text-gray-300 focus:ring-primary focus:border-primary">
                    <option value="all">جميع الحالات</option>
                    <option value="active">نشط</option>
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
                        <th scope="col" class="px-6 py-4 text-sm font-semibold text-gray-900 dark:text-white">عنوان الواجب</th>
                        <th scope="col" class="px-6 py-4 text-sm font-semibold text-gray-900 dark:text-white">الدورة</th>
                        <th scope="col" class="px-6 py-4 text-sm font-semibold text-gray-900 dark:text-white">تاريخ الاستحقاق</th>
                        <th scope="col" class="px-6 py-4 text-sm font-semibold text-gray-900 dark:text-white">التسليمات</th>
                        <th scope="col" class="px-6 py-4 text-sm font-semibold text-gray-900 dark:text-white">الحالة</th>
                        <th scope="col" class="px-6 py-4 text-sm font-semibold text-gray-900 dark:text-white">الإجراءات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                    @forelse($assignments as $assignment)
                        <tr class="hover:bg-gray-50 dark:hover:bg-[#0A101A]/50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="font-medium text-gray-900 dark:text-white">{{ $assignment->title }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-500 dark:text-gray-400">{{ $assignment->course->title ?? '-' }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                {{ $assignment->due_date ? \Carbon\Carbon::parse($assignment->due_date)->format('Y-m-d') : 'غير محدد' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400">
                                    {{ $assignment->submissions->count() }} تسليم
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($assignment->status === 'active')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400">
                                        نشط
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-400">
                                        مغلق
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <a href="#" class="text-primary hover:text-primary/80 transition-colors ml-3" title="التقييم">
                                    <i class="fa-solid fa-clipboard-check"></i> تقييم
                                </a>
                                <a href="{{ route('teacher.assignments.edit', $assignment->id) }}" class="text-gray-400 hover:text-gray-500 transition-colors" title="تعديل">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-16 h-16 bg-gray-100 dark:bg-gray-800 rounded-full flex items-center justify-center mb-4">
                                        <i class="fa-solid fa-clipboard-list text-2xl text-gray-400"></i>
                                    </div>
                                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-1">لا توجد واجبات</h3>
                                    <p class="text-gray-500 dark:text-gray-400">لم يتم العثور على أي واجبات تطابق بحثك.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($assignments->hasPages())
            <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-800">
                {{ $assignments->links() }}
            </div>
        @endif
    </div>
</div>