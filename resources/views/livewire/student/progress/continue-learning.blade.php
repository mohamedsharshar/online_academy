<div class="bg-white dark:bg-[#080C14] rounded-xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm flex items-center justify-between" dir="rtl">
    <div class="flex items-center gap-4">
        <div class="w-14 h-14 rounded-full bg-sky-100 dark:bg-sky-900/30 flex items-center justify-center text-sky-600 dark:text-sky-400">
            <i data-lucide="play" class="w-6 h-6 ml-1"></i>
        </div>
        <div>
            <p class="text-sm text-slate-500 dark:text-slate-400 font-medium">متابعة التعلم</p>
            <h3 class="text-lg font-bold text-slate-900 dark:text-white">{{ $nextLesson ? $nextLesson->title : 'الكورس مكتمل' }}</h3>
            @if($nextLesson)
            <p class="text-xs text-slate-400 mt-1">كورس: {{ $enrollment->course->title }}</p>
            @endif
        </div>
    </div>
    
    @if($nextLesson)
    <x-ui.button variant="primary" class="gap-2">
        استئناف الدرس
        <i data-lucide="arrow-left" class="w-4 h-4"></i>
    </x-ui.button>
    @else
    <x-ui.button variant="secondary" class="gap-2">
        تحميل الشهادة
        <i data-lucide="award" class="w-4 h-4"></i>
    </x-ui.button>
    @endif
</div>