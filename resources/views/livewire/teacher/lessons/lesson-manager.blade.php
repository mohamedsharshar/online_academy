<div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8" dir="rtl">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-slate-900 dark:text-white">إدارة الدروس والأقسام</h2>
        <div class="flex gap-2">
            <x-ui.button variant="secondary">إضافة قسم</x-ui.button>
            <x-ui.button variant="primary">إضافة درس</x-ui.button>
        </div>
    </div>

    @if (session()->has('message'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
            <span class="block sm:inline">{{ session('message') }}</span>
        </div>
    @endif

    <div class="space-y-6">
        @foreach($sections as $section)
        <div class="bg-white dark:bg-[#080C14] border border-slate-200 dark:border-slate-800 rounded-xl overflow-hidden shadow-sm">
            <div class="bg-slate-50 dark:bg-[#0A101A] px-6 py-4 border-b border-slate-200 dark:border-slate-800 flex justify-between items-center">
                <h3 class="text-lg font-bold text-sahaba-dark dark:text-white">{{ $section->title }}</h3>
                <div class="flex gap-2">
                    <button class="text-sky-600 hover:text-sky-800 text-sm">تعديل القسم</button>
                </div>
            </div>
            
            <ul class="divide-y divide-slate-100 dark:divide-slate-800" wire:sortable="updateLessonOrder" wire:sortable-group="sections">
                @forelse($section->lessons as $lesson)
                <li wire:sortable.item="{{ $lesson->id }}" class="px-6 py-4 flex justify-between items-center hover:bg-slate-50 dark:hover:bg-[#0A101A] transition-colors bg-white dark:bg-[#080C14]">
                    <div class="flex items-center gap-3">
                        <div wire:sortable.handle class="cursor-move text-slate-400 hover:text-slate-600">
                            <i data-lucide="grip-vertical" class="w-5 h-5"></i>
                        </div>
                        <div class="flex flex-col">
                            <span class="font-medium text-slate-900 dark:text-slate-100">{{ $lesson->title }}</span>
                            <span class="text-xs text-slate-500 flex items-center gap-1 mt-1">
                                <i data-lucide="file-video" class="w-3 h-3"></i> {{ $lesson->lesson_type }}
                            </span>
                        </div>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="px-2 py-1 text-xs rounded-full {{ $lesson->status == 'published' ? 'bg-green-100 text-green-800' : 'bg-slate-100 text-slate-800' }}">
                            {{ $lesson->status }}
                        </span>
                        <div class="flex gap-2">
                            <button class="text-sky-600 hover:text-sky-900"><i data-lucide="edit" class="w-4 h-4"></i></button>
                            <button class="text-red-600 hover:text-red-900"><i data-lucide="trash" class="w-4 h-4"></i></button>
                        </div>
                    </div>
                </li>
                @empty
                <li class="px-6 py-8 text-center text-slate-500">لا توجد دروس في هذا القسم.</li>
                @endforelse
            </ul>
        </div>
        @endforeach
    </div>
</div>