<div>
    <div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">المرفقات: {{ $courseTitle ?? 'الكورس' }}</h1>
            <p class="text-gray-500 dark:text-gray-400 mt-1">إدارة الملفات والمستندات المرفقة مع الكورس</p>
        </div>
        <button class="bg-primary text-white px-6 py-2.5 rounded-3xl font-medium hover:bg-primary/90 transition-colors flex items-center gap-2">
            <i class="fa-solid fa-cloud-arrow-up"></i>
            <span>رفع ملف جديد</span>
        </button>
    </div>

    @if (session()->has('message'))
        <div class="bg-green-100 dark:bg-green-900/30 border border-green-400 dark:border-green-800 text-green-700 dark:text-green-400 px-4 py-3 rounded-2xl mb-6 flex items-center gap-2">
            <i class="fa-solid fa-check-circle"></i>
            {{ session('message') }}
        </div>
    @endif

    <div class="bg-white dark:bg-[#080C14] rounded-3xl overflow-hidden shadow-sm border border-gray-100 dark:border-gray-800">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-100 dark:divide-gray-800">
                <thead class="bg-gray-50 dark:bg-[#0A101A]">
                    <tr>
                        <th class="px-6 py-4 text-right text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider whitespace-nowrap">الملف</th>
                        <th class="px-6 py-4 text-right text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider whitespace-nowrap">النوع</th>
                        <th class="px-6 py-4 text-right text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider whitespace-nowrap">الحجم</th>
                        <th class="px-6 py-4 text-right text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider whitespace-nowrap">الدرس المرتبط</th>
                        <th class="px-6 py-4 text-right text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider whitespace-nowrap">حالة التنزيل</th>
                        <th class="px-6 py-4 text-right text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider whitespace-nowrap">الإجراءات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    @forelse($attachments as $file)
                    <tr class="hover:bg-gray-50/50 dark:hover:bg-[#0A101A]/50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-primary/10 flex items-center justify-center text-primary shrink-0">
                                    <i class="fa-solid fa-file-pdf"></i>
                                </div>
                                <div class="max-w-[200px]">
                                    <div class="text-sm font-semibold text-gray-900 dark:text-white truncate" title="{{ $file->title }}">{{ $file->title }}</div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400 truncate mt-1" title="{{ $file->original_name }}">{{ $file->original_name }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 dark:text-gray-300 font-medium uppercase">{{ $file->extension }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 dark:text-gray-300">{{ round($file->file_size / 1024, 2) }} KB</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 dark:text-gray-300">{{ $file->lesson ? $file->lesson->title : 'عام (للكورس كامل)' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($file->is_downloadable)
                                <span class="px-3 py-1 inline-flex text-xs font-medium rounded-full bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400">مسموح التنزيل</span>
                            @else
                                <span class="px-3 py-1 inline-flex text-xs font-medium rounded-full bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400">قراءة فقط</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex items-center gap-2">
                                <button class="text-gray-400 hover:text-primary transition-colors p-2 bg-gray-50 dark:bg-[#0A101A] rounded-xl hover:bg-primary/10">
                                    <i class="fa-solid fa-pen"></i>
                                </button>
                                <button class="text-gray-400 hover:text-red-500 transition-colors p-2 bg-gray-50 dark:bg-[#0A101A] rounded-xl hover:bg-red-50 dark:hover:bg-red-900/10">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                            <div class="flex flex-col items-center justify-center">
                                <i class="fa-solid fa-file-circle-xmark mb-3 text-3xl text-gray-300 dark:text-gray-600"></i>
                                <p>لا توجد ملفات مرفقة لهذا الكورس.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>