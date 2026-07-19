<div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8" dir="rtl">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-slate-900 dark:text-white">إدارة المرفقات والملفات</h2>
        <x-ui.button variant="primary">
            رفع ملف جديد
        </x-ui.button>
    </div>

    <div class="bg-white dark:bg-[#080C14] overflow-hidden shadow-sm sm:rounded-xl border border-slate-200 dark:border-slate-800">
        <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-800">
            <thead class="bg-slate-50 dark:bg-[#0A101A]">
                <tr>
                    <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase">الملف</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase">النوع</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase">الحجم</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase">الدرس المرتبط</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase">إمكانية التحميل</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase">الإجراءات</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                @forelse($attachments as $file)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-slate-100 dark:bg-slate-800 rounded flex items-center justify-center text-slate-400">
                                <i data-lucide="file-text" class="w-5 h-5"></i>
                            </div>
                            <div class="ml-3 mr-3">
                                <div class="text-sm font-medium text-slate-900 dark:text-white">{{ $file->title }}</div>
                                <div class="text-xs text-slate-500 truncate w-48">{{ $file->original_name }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500 uppercase">{{ $file->extension }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">{{ round($file->file_size / 1024, 2) }} KB</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">{{ $file->lesson ? $file->lesson->title : 'مرفق بالكورس' }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($file->is_downloadable)
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">مسموح</span>
                        @else
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">ممنوع</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <button class="text-sky-600 hover:text-sky-900 dark:text-sky-400 ml-3">معاينة</button>
                        <button class="text-rose-600 hover:text-rose-900 dark:text-rose-400">حذف</button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-8 text-center text-slate-500">لا توجد ملفات مرفقة بعد.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>