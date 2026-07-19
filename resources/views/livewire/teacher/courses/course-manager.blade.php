<div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8" dir="rtl">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-slate-900 dark:text-white">إدارة الكورسات</h2>
        <x-ui.button href="#" variant="primary">
            إضافة كورس جديد
        </x-ui.button>
    </div>

    @if (session()->has('message'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ session('message') }}</span>
        </div>
    @endif

    <div class="mb-4">
        <x-ui.input wire:model.debounce.500ms="search" type="text" placeholder="ابحث عن كورس..." class="w-full md:w-1/3" />
    </div>

    <div class="bg-white dark:bg-[#080C14] overflow-hidden shadow-sm sm:rounded-xl border border-slate-200 dark:border-slate-800">
        <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-800">
            <thead class="bg-slate-50 dark:bg-[#0A101A]">
                <tr>
                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">الكورس</th>
                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">السعر</th>
                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">الحالة</th>
                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">الإجراءات</th>
                </tr>
            </thead>
            <tbody class="bg-white dark:bg-[#080C14] divide-y divide-slate-200 dark:divide-slate-800">
                @forelse($courses as $course)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-slate-900 dark:text-white">
                        <div class="flex items-center">
                            @if($course->thumbnail)
                                <img src="{{ Storage::url($course->thumbnail) }}" alt="" class="w-10 h-10 rounded-md object-cover ml-3">
                            @else
                                <div class="w-10 h-10 rounded-md bg-slate-200 dark:bg-slate-700 ml-3 flex items-center justify-center text-slate-500">
                                    <i data-lucide="image" class="w-5 h-5"></i>
                                </div>
                            @endif
                            <span>{{ $course->title }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500 dark:text-slate-400">
                        {{ $course->is_free ? 'مجاني' : $course->price . ' ج.م' }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500 dark:text-slate-400">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $course->status == 'published' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                            {{ $course->status == 'published' ? 'منشور' : 'مسودة' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <button class="text-sky-600 hover:text-sky-900 dark:text-sky-400 dark:hover:text-sky-300 ml-3">تعديل</button>
                        <button wire:click="delete({{ $course->id }})" wire:confirm="هل أنت متأكد من حذف هذا الكورس؟" class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300">حذف</button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-4 whitespace-nowrap text-sm text-slate-500 dark:text-slate-400 text-center">لا توجد كورسات بعد.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-6 py-3 border-t border-slate-200 dark:border-slate-800">
            {{ $courses->links() }}
        </div>
    </div>
</div>