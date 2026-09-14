<div
    x-data="{
        deleteModal: false,
        courseId: null,
        courseTitle: '',
        openDeleteModal(id, title) {
            this.courseId   = id;
            this.courseTitle = title;
            this.deleteModal = true;
        },
        closeDeleteModal() {
            this.deleteModal = false;
            this.courseId   = null;
            this.courseTitle = '';
        }
    }"
>

    {{-- ═══════════════════════════════════════════════
         DELETE CONFIRMATION MODAL
    ════════════════════════════════════════════════ --}}
    <div
        x-show="deleteModal"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-center justify-center p-4"
        style="display: none;"
        @keydown.escape.window="closeDeleteModal()"
    >
        {{-- Backdrop --}}
        <div
            class="absolute inset-0 bg-black/60 backdrop-blur-sm"
            @click="closeDeleteModal()"
        ></div>

        {{-- Modal Panel --}}
        <div
            x-show="deleteModal"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95 translate-y-2"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
            x-transition:leave-end="opacity-0 scale-95 translate-y-2"
            class="relative w-full max-w-md bg-white dark:bg-[#080C14] rounded-3xl shadow-2xl border border-gray-100 dark:border-gray-800 overflow-hidden z-10"
        >
            {{-- Red Top Bar --}}
            <div class="h-1.5 w-full bg-gradient-to-r from-red-500 to-rose-500"></div>

            <div class="p-7">
                {{-- Icon --}}
                <div class="flex items-start gap-5">
                    <div class="shrink-0 w-14 h-14 rounded-2xl bg-red-50 dark:bg-red-500/10 flex items-center justify-center">
                        <i class="fa-solid fa-trash-can text-2xl text-red-500"></i>
                    </div>

                    <div class="flex-1">
                        <h3 class="text-lg font-black text-gray-900 dark:text-white mb-1">
                            تأكيد حذف الكورس
                        </h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400 leading-relaxed">
                            أنت على وشك حذف الكورس:
                        </p>
                        <p class="text-sm font-bold text-gray-800 dark:text-gray-200 mt-1 bg-gray-50 dark:bg-gray-800/60 px-3 py-2 rounded-xl border border-gray-100 dark:border-gray-700 line-clamp-2" x-text="courseTitle"></p>
                        <p class="text-sm text-red-500 font-bold mt-3 flex items-center gap-1.5">
                            <i class="fa-solid fa-triangle-exclamation"></i>
                            هذا الإجراء لا يمكن التراجع عنه!
                        </p>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="flex items-center gap-3 mt-7 pt-5 border-t border-gray-100 dark:border-gray-800">
                    {{-- Cancel --}}
                    <button
                        type="button"
                        @click="closeDeleteModal()"
                        class="flex-1 bg-gray-100 dark:bg-gray-800 hover:bg-gray-200 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-300 font-bold py-3 px-5 rounded-2xl transition-all text-sm"
                    >
                        إلغاء
                    </button>

                    {{-- Confirm Delete --}}
                    <button
                        type="button"
                        @click="$wire.delete(courseId); closeDeleteModal();"
                        class="flex-1 bg-red-500 hover:bg-red-600 active:scale-95 text-white font-bold py-3 px-5 rounded-2xl transition-all text-sm flex items-center justify-center gap-2 shadow-lg shadow-red-500/30"
                        wire:loading.attr="disabled"
                        wire:target="delete"
                    >
                        <span wire:loading.remove wire:target="delete">
                            <i class="fa-solid fa-trash-can"></i>
                            نعم، احذف الكورس
                        </span>
                        <span wire:loading wire:target="delete" class="flex items-center gap-2">
                            <svg class="animate-spin h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            جاري الحذف...
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════
         PAGE HEADER
    ════════════════════════════════════════════════ --}}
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

    {{-- ═══════════════════════════════════════════════
         FILTERS BAR
    ════════════════════════════════════════════════ --}}
    <div class="bg-white dark:bg-[#080C14] rounded-3xl p-4 shadow-sm mb-6 flex flex-col md:flex-row gap-4 justify-between items-center border border-gray-100 dark:border-gray-800">
        <div class="w-full md:w-96 relative">
            <input
                type="text"
                wire:model.live.debounce.300ms="search"
                placeholder="ابحث عن كورس..."
                class="w-full bg-gray-50 dark:bg-[#0A101A] border-none rounded-2xl pr-12 py-3 text-sm focus:ring-2 focus:ring-primary dark:text-white"
            >
            <i class="fa-solid fa-search absolute right-4 top-3.5 text-gray-400"></i>
        </div>

        <div class="flex gap-2 w-full md:w-auto overflow-x-auto pb-2 md:pb-0">
            <button wire:click="$set('statusFilter', '')"          class="px-5 py-2 rounded-2xl text-sm font-medium whitespace-nowrap transition-colors {{ $statusFilter === ''          ? 'bg-primary text-white' : 'bg-gray-50 dark:bg-[#0A101A] text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }}">الكل</button>
            <button wire:click="$set('statusFilter', 'published')" class="px-5 py-2 rounded-2xl text-sm font-medium whitespace-nowrap transition-colors {{ $statusFilter === 'published' ? 'bg-primary text-white' : 'bg-gray-50 dark:bg-[#0A101A] text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }}">منشور</button>
            <button wire:click="$set('statusFilter', 'draft')"     class="px-5 py-2 rounded-2xl text-sm font-medium whitespace-nowrap transition-colors {{ $statusFilter === 'draft'     ? 'bg-primary text-white' : 'bg-gray-50 dark:bg-[#0A101A] text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }}">مسودة</button>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════
         SUCCESS / ERROR FLASH
    ════════════════════════════════════════════════ --}}
    @if(session()->has('message'))
        <div class="mb-6 bg-emerald-50 dark:bg-emerald-500/10 border border-emerald-100 dark:border-emerald-500/20 text-emerald-700 dark:text-emerald-400 px-4 py-3 rounded-2xl flex items-center gap-2 font-bold">
            <i class="fa-solid fa-circle-check"></i>
            {{ session('message') }}
        </div>
    @endif

    {{-- ═══════════════════════════════════════════════
         COURSE GRID
    ════════════════════════════════════════════════ --}}
    @if($courses->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($courses as $course)
                <div class="bg-white dark:bg-[#080C14] rounded-3xl shadow-sm border border-gray-100 dark:border-gray-800 group hover:shadow-md transition-shadow relative">

                    {{-- Thumbnail --}}
                    <div class="relative h-48 rounded-t-3xl overflow-hidden">
                        @if($course->display_image_url)
                            <img src="{{ $course->display_image_url }}" alt="{{ $course->title }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full bg-gray-100 dark:bg-[#0A101A] flex items-center justify-center rounded-t-3xl">
                                <i class="fa-solid fa-book-open text-4xl text-gray-300 dark:text-gray-700"></i>
                            </div>
                        @endif

                        {{-- Status Badge --}}
                        <div class="absolute top-4 right-4">
                            @php
                                $rawStatus = $course->getRawOriginal('status');
                            @endphp
                            @if($rawStatus === 'published')
                                <span class="bg-emerald-500 text-white text-xs font-bold px-3 py-1 rounded-full shadow-sm flex items-center gap-1">
                                    <i class="fa-solid fa-circle-check text-[10px]"></i> منشور
                                </span>
                            @elseif($rawStatus === 'hidden')
                                <span class="bg-rose-500 text-white text-xs font-bold px-3 py-1 rounded-full shadow-sm flex items-center gap-1">
                                    <i class="fa-solid fa-eye-slash text-[10px]"></i> مخفي
                                </span>
                            @elseif($rawStatus === 'archived')
                                <span class="bg-slate-500 text-white text-xs font-bold px-3 py-1 rounded-full shadow-sm flex items-center gap-1">
                                    <i class="fa-solid fa-box-archive text-[10px]"></i> مؤرشف
                                </span>
                            @else
                                <span class="bg-amber-500 text-white text-xs font-bold px-3 py-1 rounded-full shadow-sm flex items-center gap-1">
                                    <i class="fa-solid fa-file-pen text-[10px]"></i> مسودة
                                </span>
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
                                <span>{{ $course->enrollments_count ?? 0 }} طالب</span>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <i class="fa-solid fa-money-bill"></i>
                                <span class="font-semibold text-gray-900 dark:text-white flex items-center gap-1">
                                    @if($course->is_free)
                                        مجاني
                                    @elseif($course->has_discount)
                                        <span>{{ number_format((float)$course->final_price, 0) }} ج.م</span>
                                        <span class="text-[10px] bg-rose-500/10 text-rose-500 font-bold px-1.5 py-0.5 rounded">خصم {{ rtrim(rtrim(number_format($course->discount, 2), '0'), '.') }}%</span>
                                    @else
                                        {{ number_format((float)$course->price, 0) }} ج.م
                                    @endif
                                </span>
                            </div>
                        </div>

                        {{-- Actions --}}
                        <div class="mt-6 flex flex-wrap gap-2">
                            <a href="{{ route('teacher.courses.curriculum', $course->id) }}"
                               class="flex-1 bg-gray-50 dark:bg-[#0A101A] hover:bg-gray-100 dark:hover:bg-gray-800 text-gray-700 dark:text-gray-300 px-4 py-2 rounded-2xl text-center text-sm font-medium transition-colors">
                                <i class="fa-solid fa-list-check ml-1"></i> المنهج
                            </a>

                            <div class="relative" x-data="{ open: false }">
                                <button
                                    @click="open = !open"
                                    @click.away="open = false"
                                    class="bg-gray-50 dark:bg-[#0A101A] hover:bg-gray-100 dark:hover:bg-gray-800 text-gray-700 dark:text-gray-300 px-4 py-2 rounded-2xl text-center text-sm font-medium transition-colors h-full"
                                >
                                    <i class="fa-solid fa-ellipsis-vertical"></i>
                                </button>

                                <div
                                    x-show="open"
                                    x-transition:enter="transition ease-out duration-100"
                                    x-transition:enter-start="opacity-0 scale-95"
                                    x-transition:enter-end="opacity-100 scale-100"
                                    x-transition:leave="transition ease-in duration-75"
                                    x-transition:leave-start="opacity-100 scale-100"
                                    x-transition:leave-end="opacity-0 scale-95"
                                    class="absolute left-0 mt-2 w-52 bg-white dark:bg-[#080C14] rounded-2xl shadow-xl border border-gray-100 dark:border-gray-800 z-20 overflow-hidden"
                                    style="display: none;"
                                >
                                    <a href="{{ route('teacher.courses.edit', $course->id) }}"
                                       class="flex items-center gap-3 px-4 py-3 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-[#0A101A] transition-colors">
                                        <i class="fa-solid fa-pen w-4 text-primary"></i> تعديل الكورس
                                    </a>
                                    <a href="{{ route('teacher.courses.attachments', $course->id) }}"
                                       class="flex items-center gap-3 px-4 py-3 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-[#0A101A] transition-colors">
                                        <i class="fa-solid fa-file-lines w-4 text-blue-500"></i> المرفقات
                                    </a>
                                    <a href="{{ route('teacher.courses.media', $course->id) }}"
                                       class="flex items-center gap-3 px-4 py-3 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-[#0A101A] transition-colors">
                                        <i class="fa-solid fa-video w-4 text-purple-500"></i> الفيديوهات
                                    </a>

                                    <div class="border-t border-gray-100 dark:border-gray-800 mx-3"></div>

                                    {{-- Delete — opens custom modal instead of browser confirm --}}
                                    <button
                                        type="button"
                                        @click="open = false; openDeleteModal({{ $course->id }}, '{{ addslashes($course->title) }}')"
                                        class="w-full flex items-center gap-3 px-4 py-3 text-sm text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-500/10 transition-colors"
                                    >
                                        <i class="fa-solid fa-trash-can w-4"></i> حذف الكورس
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