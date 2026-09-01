<div x-data="{ 
    deleteModal: false, 
    sessionToDelete: null,
    openDeleteModal(id) {
        this.sessionToDelete = id;
        this.deleteModal = true;
    },
    closeDeleteModal() {
        this.deleteModal = false;
        this.sessionToDelete = null;
    }
}">
    <div class="p-6">
        <!-- Header -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">حصص البث المباشر</h1>
                <p class="text-gray-500 dark:text-gray-400 mt-1">قم بإدارة ومتابعة حصص البث المباشر مع طلابك</p>
            </div>
            <a href="{{ route('teacher.live-sessions.create') }}" class="bg-primary text-white px-6 py-2.5 rounded-3xl font-medium hover:bg-primary/90 transition-colors flex items-center gap-2">
                <i class="fa-solid fa-plus"></i>
                <span>جدولة بث مباشر</span>
            </a>
        </div>

        <!-- Filters -->
        <div class="bg-white dark:bg-[#080C14] rounded-3xl p-4 shadow-sm border border-gray-100 dark:border-gray-800 mb-8 flex flex-col md:flex-row gap-4 justify-between items-center">
            <div class="flex gap-2 w-full md:w-auto overflow-x-auto pb-2 md:pb-0">
                <button wire:click="$set('statusFilter', '')" class="whitespace-nowrap px-6 py-2 rounded-2xl text-sm font-medium transition-colors {{ $statusFilter === '' ? 'bg-primary text-white' : 'bg-gray-50 dark:bg-[#0A101A] text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }}">الكل</button>
                <button wire:click="$set('statusFilter', 'upcoming')" class="whitespace-nowrap px-6 py-2 rounded-2xl text-sm font-medium transition-colors {{ $statusFilter === 'upcoming' ? 'bg-primary text-white' : 'bg-gray-50 dark:bg-[#0A101A] text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }}">قادم</button>
                <button wire:click="$set('statusFilter', 'live')" class="whitespace-nowrap px-6 py-2 rounded-2xl text-sm font-medium transition-colors {{ $statusFilter === 'live' ? 'bg-primary text-white' : 'bg-gray-50 dark:bg-[#0A101A] text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }}">مباشر الآن</button>
                <button wire:click="$set('statusFilter', 'recorded')" class="whitespace-nowrap px-6 py-2 rounded-2xl text-sm font-medium transition-colors {{ $statusFilter === 'recorded' ? 'bg-primary text-white' : 'bg-gray-50 dark:bg-[#0A101A] text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }}">مسجل</button>
            </div>
            <div class="relative w-full md:w-64">
                <i class="fa-solid fa-search absolute right-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input wire:model.live="search" type="text" placeholder="ابحث عن بث..." class="w-full bg-gray-50 dark:bg-[#0A101A] border-none rounded-2xl pr-10 focus:ring-2 focus:ring-primary h-10 text-sm dark:text-white">
            </div>
        </div>

        @if(session()->has('message'))
            <div class="mb-4 bg-green-50 dark:bg-green-900/20 text-green-600 dark:text-green-400 p-4 rounded-2xl">
                {{ session('message') }}
            </div>
        @endif

        <!-- Grid -->
        @if($sessions->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($sessions as $session)
                    <div class="bg-white dark:bg-[#080C14] rounded-3xl shadow-sm border border-gray-100 dark:border-gray-800 group hover:shadow-md transition-shadow relative p-5">
                        <div class="flex justify-between items-start mb-4">
                            <div class="bg-primary/10 text-primary w-12 h-12 rounded-2xl flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-video text-xl"></i>
                            </div>
                            <div>
                                @if($session->status === 'live')
                                    <span class="bg-red-500 text-white text-xs font-bold px-3 py-1 rounded-full shadow-sm animate-pulse flex items-center gap-1.5"><div class="w-1.5 h-1.5 bg-white rounded-full"></div> مباشر الآن</span>
                                @elseif($session->status === 'upcoming')
                                    <span class="bg-amber-500 text-white text-xs font-bold px-3 py-1 rounded-full shadow-sm">قادم</span>
                                @else
                                    <span class="bg-gray-500 text-white text-xs font-bold px-3 py-1 rounded-full shadow-sm">مسجل</span>
                                @endif
                            </div>
                        </div>
                        
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2 line-clamp-1">
                            {{ $session->title }}
                        </h3>
                        
                        <div class="space-y-2 mt-4 text-sm text-gray-500 dark:text-gray-400">
                            <div class="flex items-center gap-2">
                                <i class="fa-solid fa-calendar text-gray-400 w-4"></i>
                                <span>{{ $session->starts_at ? $session->starts_at->translatedFormat('d F Y') : 'غير محدد' }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <i class="fa-solid fa-clock text-gray-400 w-4"></i>
                                <span>{{ $session->starts_at ? $session->starts_at->format('h:i A') : 'غير محدد' }}</span>
                            </div>
                            @if($session->course)
                                <div class="flex items-center gap-2">
                                    <i class="fa-solid fa-book text-gray-400 w-4"></i>
                                    <span>{{ $session->course->title }}</span>
                                </div>
                            @endif
                        </div>
                        
                        <div class="mt-6 flex gap-2">
                            @if($session->status === 'live' || $session->status === 'upcoming')
                                <a href="{{ route('teacher.live-sessions.control', $session->id) }}" class="flex-1 bg-primary text-white hover:bg-primary/90 px-4 py-2.5 rounded-2xl text-center text-sm font-medium transition-colors">
                                    <i class="fa-solid fa-play ml-1"></i> إدارة البث
                                </a>
                            @else
                                <a href="{{ $session->recorded_url ?? '#' }}" target="_blank" class="flex-1 bg-gray-50 dark:bg-[#0A101A] hover:bg-gray-100 dark:hover:bg-gray-800 text-gray-700 dark:text-gray-300 px-4 py-2.5 rounded-2xl text-center text-sm font-medium transition-colors">
                                    <i class="fa-solid fa-eye ml-1"></i> مشاهدة التسجيل
                                </a>
                            @endif
                            <a href="{{ route('teacher.live-sessions.edit', $session->id) }}" class="bg-gray-50 text-gray-700 hover:bg-gray-100 dark:bg-[#0A101A] dark:text-gray-300 dark:hover:bg-gray-800 px-4 py-2.5 rounded-2xl text-center transition-colors">
                                <i class="fa-solid fa-pen"></i>
                            </a>
                            <button @click="openDeleteModal({{ $session->id }})" type="button" class="bg-red-50 text-red-600 hover:bg-red-100 dark:bg-red-900/10 dark:hover:bg-red-900/20 px-4 py-2.5 rounded-2xl text-center transition-colors">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <div class="mt-8">
                {{ $sessions->links() }}
            </div>
        @else
            <!-- Empty State -->
            <div class="bg-white dark:bg-[#080C14] rounded-3xl p-12 text-center shadow-sm border border-gray-100 dark:border-gray-800">
                <div class="w-24 h-24 bg-gray-50 dark:bg-[#0A101A] rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fa-solid fa-video-slash text-4xl text-gray-300 dark:text-gray-700"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">لا توجد حصص بث مباشر</h3>
                <p class="text-gray-500 dark:text-gray-400 mb-6 max-w-md mx-auto">لم تقم بجدولة أي حصص بث مباشر بعد، ابدأ الآن للتواصل مع طلابك بشكل مباشر.</p>
                <a href="{{ route('teacher.live-sessions.create') }}" class="inline-flex items-center gap-2 bg-primary text-white px-6 py-3 rounded-2xl font-medium hover:bg-primary/90 transition-colors">
                    <i class="fa-solid fa-plus"></i>
                    <span>جدولة بث مباشر</span>
                </a>
            </div>
        @endif
    <!-- Delete Confirmation Modal -->
    <div x-cloak x-show="deleteModal" class="relative z-50" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div x-show="deleteModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-gray-500/75 dark:bg-gray-900/80 backdrop-blur-sm transition-opacity"></div>

        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div x-show="deleteModal" @click.away="closeDeleteModal()" @keydown.escape.window="closeDeleteModal()" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="relative transform overflow-hidden rounded-3xl bg-white dark:bg-[#080C14] text-right shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg border border-gray-100 dark:border-gray-800">
                    <div class="bg-white dark:bg-[#080C14] px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start gap-4">
                            <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-100 dark:bg-red-900/20 sm:mx-0 sm:h-10 sm:w-10">
                                <i class="fa-solid fa-triangle-exclamation text-red-600 dark:text-red-500"></i>
                            </div>
                            <div class="mt-3 text-center sm:mt-0 sm:text-right">
                                <h3 class="text-base font-semibold leading-6 text-gray-900 dark:text-white" id="modal-title">تأكيد حذف البث المباشر</h3>
                                <div class="mt-2">
                                    <p class="text-sm text-gray-500 dark:text-gray-400">هل أنت متأكد من رغبتك في حذف هذا البث المباشر؟ لا يمكن التراجع عن هذا الإجراء، وسيتم إزالة البث وتفاصيله بشكل دائم من المنصة.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 dark:bg-[#0A101A] px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6 border-t border-gray-100 dark:border-gray-800">
                        <button type="button" @click="$wire.delete(sessionToDelete); closeDeleteModal()" class="inline-flex w-full justify-center rounded-xl bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500 sm:ml-3 sm:w-auto transition-colors">نعم، احذف البث</button>
                        <button type="button" @click="closeDeleteModal()" class="mt-3 inline-flex w-full justify-center rounded-xl bg-white dark:bg-[#131E32] px-3 py-2 text-sm font-semibold text-gray-900 dark:text-gray-300 shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-700 hover:bg-gray-50 dark:hover:bg-slate-800 sm:mt-0 sm:w-auto transition-colors">إلغاء</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
