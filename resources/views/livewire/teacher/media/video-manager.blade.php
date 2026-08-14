<div>
    <div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">إدارة الفيديوهات: {{ $courseTitle ?? 'الكورس' }}</h1>
            <p class="text-gray-500 dark:text-gray-400 mt-1">قم بإدارة مقاطع الفيديو الخاصة بالكورس</p>
        </div>
        <button class="bg-primary text-white px-6 py-2.5 rounded-3xl font-medium hover:bg-primary/90 transition-colors flex items-center gap-2">
            <i class="fa-solid fa-video"></i>
            <span>إضافة فيديو جديد</span>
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
                        <th class="px-6 py-4 text-right text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider whitespace-nowrap">الفيديو</th>
                        <th class="px-6 py-4 text-right text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider whitespace-nowrap">المزود</th>
                        <th class="px-6 py-4 text-right text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider whitespace-nowrap">المدة</th>
                        <th class="px-6 py-4 text-right text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider whitespace-nowrap">الدرس المرتبط</th>
                        <th class="px-6 py-4 text-right text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider whitespace-nowrap">الحالة</th>
                        <th class="px-6 py-4 text-right text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider whitespace-nowrap">الإجراءات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    @forelse($videos as $video)
                    <tr class="hover:bg-gray-50/50 dark:hover:bg-[#0A101A]/50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center gap-3">
                                <div class="w-16 h-10 rounded-lg bg-gray-100 dark:bg-[#0A101A] flex items-center justify-center text-primary shrink-0 relative overflow-hidden group cursor-pointer border border-gray-200 dark:border-gray-700">
                                    <i class="fa-solid fa-play text-sm"></i>
                                </div>
                                <div class="max-w-[200px]">
                                    <div class="text-sm font-semibold text-gray-900 dark:text-white truncate" title="{{ $video->title ?? 'فيديو بدون عنوان' }}">
                                        {{ $video->title ?? 'فيديو بدون عنوان' }}
                                    </div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400 mt-1 uppercase">{{ $video->type }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 dark:text-gray-300 font-medium">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-gray-100 dark:bg-gray-800 text-xs">
                                @if($video->provider === 'youtube')
                                    <i class="fa-brands fa-youtube text-red-500"></i> YouTube
                                @elseif($video->provider === 'vimeo')
                                    <i class="fa-brands fa-vimeo text-blue-500"></i> Vimeo
                                @else
                                    <i class="fa-solid fa-video text-gray-500"></i> {{ ucfirst($video->provider) }}
                                @endif
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 dark:text-gray-300">
                            {{ $video->duration ? gmdate("H:i:s", $video->duration) : '--:--' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 dark:text-gray-300">
                            {{ $video->lesson ? $video->lesson->title : 'غير مرتبط بدرس' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($video->status === 'ready' || $video->status === 'published')
                                <span class="px-3 py-1 inline-flex text-xs font-medium rounded-full bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400">جاهز</span>
                            @elseif($video->status === 'processing')
                                <span class="px-3 py-1 inline-flex text-xs font-medium rounded-full bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400">قيد المعالجة <i class="fa-solid fa-spinner fa-spin ml-1"></i></span>
                            @else
                                <span class="px-3 py-1 inline-flex text-xs font-medium rounded-full bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-400">{{ $video->status }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex items-center gap-2">
                                <button class="text-gray-400 hover:text-primary transition-colors p-2 bg-gray-50 dark:bg-[#0A101A] rounded-xl hover:bg-primary/10" title="تعديل">
                                    <i class="fa-solid fa-pen"></i>
                                </button>
                                <button class="text-gray-400 hover:text-red-500 transition-colors p-2 bg-gray-50 dark:bg-[#0A101A] rounded-xl hover:bg-red-50 dark:hover:bg-red-900/10" title="حذف">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                            <div class="flex flex-col items-center justify-center">
                                <i class="fa-solid fa-film mb-3 text-3xl text-gray-300 dark:text-gray-600"></i>
                                <p>لا توجد فيديوهات مضافة لهذا الكورس.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>