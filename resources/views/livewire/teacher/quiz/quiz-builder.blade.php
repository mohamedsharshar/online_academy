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

    <!-- Flash Message -->
    @if (session()->has('message'))
        <div class="mb-6 p-4 rounded-2xl bg-green-50 dark:bg-green-900/30 border border-green-200 dark:border-green-800 flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-green-100 dark:bg-green-800 text-green-500 dark:text-green-400 flex items-center justify-center shrink-0">
                <i class="fa-solid fa-check"></i>
            </div>
            <p class="text-green-800 dark:text-green-400 font-medium">{{ session('message') }}</p>
        </div>
    @endif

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
                                <a href="{{ route('teacher.quizzes.manage', ['quiz' => $quiz->id, 'activeTab' => 'questions']) }}" class="text-primary hover:text-primary/80 transition-colors ml-3" title="الإدارة والأسئلة">
                                    <i class="fa-solid fa-list-check"></i>
                                </a>
                                <a href="{{ route('teacher.quizzes.manage', ['quiz' => $quiz->id, 'activeTab' => 'statistics']) }}" class="text-blue-500 hover:text-blue-600 transition-colors ml-3" title="النتائج والإحصائيات">
                                    <i class="fa-solid fa-chart-simple"></i>
                                </a>
                                <a href="{{ route('teacher.quizzes.edit', $quiz->id) }}" class="text-gray-400 hover:text-gray-500 transition-colors ml-3" title="تعديل">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <button wire:click="confirmDelete({{ $quiz->id }})" class="text-red-400 hover:text-red-500 transition-colors" title="حذف">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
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

    <!-- Delete Modal -->
    @if($showDeleteModal)
    <div class="relative z-[60]" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-gray-900/75 backdrop-blur-sm transition-opacity" aria-hidden="true"></div>

        <div class="fixed inset-0 z-10 overflow-y-auto">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                <!-- Modal Panel -->
                <div class="relative inline-block align-bottom bg-white dark:bg-[#080C14] rounded-3xl text-right overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full border border-gray-100 dark:border-gray-800">
                    <div class="p-6 text-center">
                        <div class="w-16 h-16 rounded-full bg-red-100 text-red-600 dark:bg-red-900/30 dark:text-red-500 flex items-center justify-center mx-auto mb-4 text-2xl">
                            <i class="fa-solid fa-triangle-exclamation"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">تأكيد الحذف</h3>
                        <p class="text-gray-500 dark:text-gray-400 mb-6">هل أنت متأكد من رغبتك في حذف هذا الاختبار؟ سيؤدي ذلك إلى حذف جميع الأسئلة المرتبطة به. هذا الإجراء لا يمكن التراجع عنه.</p>
                        
                        <div class="flex justify-center gap-3">
                            <button wire:click="cancelDelete" class="px-5 py-2.5 rounded-xl font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors">
                                إلغاء
                            </button>
                            <button wire:click="deleteQuiz" class="bg-red-500 hover:bg-red-600 text-white px-6 py-2.5 rounded-xl font-medium transition-colors">
                                نعم، احذف الاختبار
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>