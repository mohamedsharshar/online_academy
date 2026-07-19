<div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8" dir="rtl">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-slate-900 dark:text-white">مكتبة الميديا والفيديوهات</h2>
        <x-ui.button variant="primary">
            إضافة فيديو جديد
        </x-ui.button>
    </div>

    <div class="bg-white dark:bg-[#080C14] overflow-hidden shadow-sm sm:rounded-xl border border-slate-200 dark:border-slate-800">
        <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-800">
            <thead class="bg-slate-50 dark:bg-[#0A101A]">
                <tr>
                    <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase">الفيديو</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase">المزود</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase">المدة</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase">الدرس المرتبط</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase">الحالة</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase">الإجراءات</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                @forelse($videos as $video)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="w-16 h-10 bg-slate-200 dark:bg-slate-800 rounded flex items-center justify-center text-slate-400">
                                <i data-lucide="play-circle" class="w-5 h-5"></i>
                            </div>
                            <div class="ml-3 mr-3">
                                <div class="text-sm font-medium text-slate-900 dark:text-white">{{ $video->title ?? 'فيديو بدون عنوان' }}</div>
                                <div class="text-xs text-slate-500">{{ $video->type }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">{{ $video->provider }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">{{ $video->duration ? gmdate("H:i:s", $video->duration) : '--:--' }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">{{ $video->lesson ? $video->lesson->title : 'مرفق بالكورس (مقدمة)' }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                            {{ $video->status }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <button class="text-sky-600 hover:text-sky-900 dark:text-sky-400 ml-3">إعدادات المشغل</button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-8 text-center text-slate-500">لا توجد فيديوهات مضافة بعد.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>