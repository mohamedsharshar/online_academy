<div>
    <div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">إدارة الكورسات</h1>
            <p class="text-gray-500 dark:text-gray-400 mt-1">قم بإدارة الكورسات الخاصة بك وتتبع أدائها</p>
        </div>
        <a href="{{ route('teacher.courses.create') }}" class="bg-primary text-white px-6 py-2.5 rounded-3xl font-medium hover:bg-primary/90 transition-colors flex items-center gap-2">
            <i class="fa-solid fa-plus"></i>
            <span>إضافة كورس جديد</span>
        </a>
    </div>

    <!-- Filters -->
    <div class="bg-white dark:bg-[#080C14] rounded-3xl p-4 shadow-sm mb-6 flex flex-col md:flex-row gap-4 justify-between items-center border border-gray-100 dark:border-gray-800">
        <div class="w-full md:w-96 relative">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="ابحث عن كورس..." class="w-full bg-gray-50 dark:bg-[#0A101A] border-none rounded-2xl pr-12 py-3 text-sm focus:ring-2 focus:ring-primary dark:text-white">
            <i class="fa-solid fa-search absolute right-4 top-3.5 text-gray-400"></i>
        </div>
        
        <div class="flex gap-2 w-full md:w-auto overflow-x-auto pb-2 md:pb-0">
            <button wire:click="$set('statusFilter', '')" class="px-5 py-2 rounded-2xl text-sm font-medium whitespace-nowrap transition-colors {{ $statusFilter === '' ? 'bg-primary text-white' : 'bg-gray-50 dark:bg-[#0A101A] text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }}">الكل</button>
            <button wire:click="$set('statusFilter', 'published')" class="px-5 py-2 rounded-2xl text-sm font-medium whitespace-nowrap transition-colors {{ $statusFilter === 'published' ? 'bg-primary text-white' : 'bg-gray-50 dark:bg-[#0A101A] text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }}">منشور</button>
            <button wire:click="$set('statusFilter', 'draft')" class="px-5 py-2 rounded-2xl text-sm font-medium whitespace-nowrap transition-colors {{ $statusFilter === 'draft' ? 'bg-primary text-white' : 'bg-gray-50 dark:bg-[#0A101A] text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }}">مسودة</button>
        </div>
    </div>

    @if (session()->has('message'))
        <div class="bg-green-100 dark:bg-green-900/30 border border-green-400 dark:border-green-800 text-green-700 dark:text-green-400 px-4 py-3 rounded-2xl mb-6 flex items-center gap-2">
            <i class="fa-solid fa-check-circle"></i>
            {{ session('message') }}
        </div>
    @endif

    <!-- Course Grid -->
    @if($courses->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($courses as $course)
                <div class="bg-white dark:bg-[#080C14] rounded-3xl shadow-sm border border-gray-100 dark:border-gray-800 group hover:shadow-md transition-shadow relative">
                    <div class="relative h-48 rounded-t-3xl overflow-hidden">
                        @if($course->thumbnail)
                            <img src="{{ Storage::url($course->thumbnail) }}" alt="{{ $course->title }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full bg-gray-100 dark:bg-[#0A101A] flex items-center justify-center rounded-t-3xl">
                                <i class="fa-solid fa-book-open text-4xl text-gray-300 dark:text-gray-700"></i>
                            </div>
                        @endif
                        
                        <div class="absolute top-4 right-4">
                            @if($course->status === 'published')
                                <span class="bg-green-500 text-white text-xs font-bold px-3 py-1 rounded-full shadow-sm">منشور</span>
                            @else
                                <span class="bg-amber-500 text-white text-xs font-bold px-3 py-1 rounded-full shadow-sm">مسودة</span>
                            @endif
                        </div>
                    </div>
                    
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2 line-clamp-2">
                            {{ $course->title }}
                        </h3>
                        
                        <div class="flex items-center justify-between mt-4 text-sm text-gray-500 dark:text-gray-400">
                            <div class="flex items-center gap-1.5">
                                <i class="fa-solid fa-users"></i>
                                <span>{{ $course->enrollments()->count() ?? 0 }} طالب</span>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <i class="fa-solid fa-money-bill"></i>
                                <span class="font-semibold text-gray-900 dark:text-white">
                                    {{ $course->is_free ? 'مجاني' : ($course->price . ' ر.س') }}
                                </span>
                            </div>
                        </div>
                        
                        <div class="mt-6 flex flex-wrap gap-2">
                            <a href="{{ route('teacher.courses.curriculum', $course->id) }}" class="flex-1 bg-gray-50 dark:bg-[#0A101A] hover:bg-gray-100 dark:hover:bg-gray-800 text-gray-700 dark:text-gray-300 px-4 py-2 rounded-2xl text-center text-sm font-medium transition-colors">
                                <i class="fa-solid fa-list-check ml-1"></i> المنهج
                            </a>
                            <div class="relative" x-data="{ open: false }">
                                <button @click="open = !open" @click.away="open = false" class="bg-gray-50 dark:bg-[#0A101A] hover:bg-gray-100 dark:hover:bg-gray-800 text-gray-700 dark:text-gray-300 px-4 py-2 rounded-2xl text-center text-sm font-medium transition-colors h-full">
                                    <i class="fa-solid fa-ellipsis-vertical"></i>
                                </button>
                                <div x-show="open" x-transition class="absolute left-0 mt-2 w-48 bg-white dark:bg-[#080C14] rounded-2xl shadow-lg border border-gray-100 dark:border-gray-800 z-10 overflow-hidden" style="display: none;">
                                    <a href="{{ route('teacher.courses.edit', $course->id) }}" class="block px-4 py-3 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-[#0A101A]">
                                        <i class="fa-solid fa-pen ml-2 w-4"></i> تعديل الكورس
                                    </a>
                                    <a href="{{ route('teacher.courses.attachments', $course->id) }}" class="block px-4 py-3 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-[#0A101A]">
                                        <i class="fa-solid fa-file-lines ml-2 w-4"></i> المرفقات
                                    </a>
                                    <a href="{{ route('teacher.courses.media', $course->id) }}" class="block px-4 py-3 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-[#0A101A]">
                                        <i class="fa-solid fa-video ml-2 w-4"></i> الفيديوهات
                                    </a>
                                    <div class="border-t border-gray-100 dark:border-gray-800"></div>
                                    <button wire:click="delete({{ $course->id }})" wire:confirm="هل أنت متأكد من حذف هذا الكورس؟" class="w-full text-right block px-4 py-3 text-sm text-red-600 hover:bg-red-50 dark:hover:bg-red-900/10">
                                        <i class="fa-solid fa-trash ml-2 w-4"></i> حذف الكورس
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        
        <div class="mt-8">
            {{ $courses->links() }}
        </div>
    @else
        <div class="bg-white dark:bg-[#080C14] rounded-3xl p-12 text-center border border-gray-100 dark:border-gray-800">
            <div class="w-24 h-24 bg-gray-50 dark:bg-[#0A101A] rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fa-solid fa-folder-open text-4xl text-gray-400"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">لا توجد كورسات</h3>
            <p class="text-gray-500 dark:text-gray-400 mb-6 max-w-md mx-auto">لم تقم بإضافة أي كورسات بعد، ابدأ بإنشاء أول كورس لك الآن.</p>
            <a href="{{ route('teacher.courses.create') }}" class="inline-flex items-center gap-2 bg-primary text-white px-6 py-3 rounded-2xl font-medium hover:bg-primary/90 transition-colors">
                <i class="fa-solid fa-plus"></i>
                <span>إنشاء كورس</span>
            </a>
        </div>
    @endif
</div>