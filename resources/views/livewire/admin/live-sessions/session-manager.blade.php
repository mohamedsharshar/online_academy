<div>
    <div class="p-6">
        <!-- Header -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">إدارة البث المباشر</h1>
                <p class="text-gray-500 dark:text-gray-400 mt-1">مراقبة وإدارة جميع حصص البث المباشر في المنصة</p>
            </div>
        </div>

        <!-- Filters -->
        <div class="bg-white dark:bg-[#080C14] rounded-3xl p-4 shadow-sm border border-gray-100 dark:border-gray-800 mb-8 flex flex-col md:flex-row gap-4 justify-between items-center">
            <div class="flex gap-2 w-full md:w-auto overflow-x-auto pb-2 md:pb-0">
                <button wire:click="$set('statusFilter', '')" class="whitespace-nowrap px-6 py-2 rounded-2xl text-sm font-medium transition-colors {{ $statusFilter === '' ? 'bg-primary text-white' : 'bg-gray-50 dark:bg-[#0A101A] text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }}">الكل</button>
                <button wire:click="$set('statusFilter', 'live')" class="whitespace-nowrap px-6 py-2 rounded-2xl text-sm font-medium transition-colors {{ $statusFilter === 'live' ? 'bg-primary text-white' : 'bg-gray-50 dark:bg-[#0A101A] text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }}">مباشر الآن</button>
                <button wire:click="$set('statusFilter', 'upcoming')" class="whitespace-nowrap px-6 py-2 rounded-2xl text-sm font-medium transition-colors {{ $statusFilter === 'upcoming' ? 'bg-primary text-white' : 'bg-gray-50 dark:bg-[#0A101A] text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }}">قادم</button>
                <button wire:click="$set('statusFilter', 'recorded')" class="whitespace-nowrap px-6 py-2 rounded-2xl text-sm font-medium transition-colors {{ $statusFilter === 'recorded' ? 'bg-primary text-white' : 'bg-gray-50 dark:bg-[#0A101A] text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }}">مسجل</button>
            </div>
            <div class="relative w-full md:w-64">
                <i class="fa-solid fa-search absolute right-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input wire:model.live="search" type="text" placeholder="ابحث عن بث أو معلم..." class="w-full bg-gray-50 dark:bg-[#0A101A] border-none rounded-2xl pr-10 focus:ring-2 focus:ring-primary h-10 text-sm dark:text-white">
            </div>
        </div>

        @if(session()->has('message'))
            <div class="mb-4 bg-green-50 dark:bg-green-900/20 text-green-600 dark:text-green-400 p-4 rounded-2xl">
                {{ session('message') }}
            </div>
        @endif

        <div class="bg-white dark:bg-[#080C14] rounded-3xl shadow-sm border border-gray-100 dark:border-gray-800 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-right">
                    <thead class="bg-gray-50 dark:bg-[#0A101A] text-gray-500 dark:text-gray-400 font-medium border-b border-gray-100 dark:border-gray-800">
                        <tr>
                            <th class="px-6 py-4">العنوان</th>
                            <th class="px-6 py-4">المعلم</th>
                            <th class="px-6 py-4">تاريخ البث</th>
                            <th class="px-6 py-4">الحالة</th>
                            <th class="px-6 py-4">التسجيل</th>
                            <th class="px-6 py-4">إجراءات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800 text-gray-700 dark:text-gray-300">
                        @forelse($sessions as $session)
                            <tr class="hover:bg-gray-50/50 dark:hover:bg-[#0A101A]/50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="font-bold text-gray-900 dark:text-white">{{ $session->title }}</div>
                                    <div class="text-xs text-gray-500">{{ $session->course->title ?? 'بدون دورة' }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2">
                                        <div class="w-8 h-8 rounded-full bg-gray-200 overflow-hidden shrink-0">
                                            <img src="{{ $session->teacher->user->avatar ? asset('storage/'.$session->teacher->user->avatar) : 'https://ui-avatars.com/api/?name='.urlencode($session->teacher->user->name) }}" class="w-full h-full object-cover">
                                        </div>
                                        <span class="font-medium">{{ $session->teacher->user->name }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div>{{ $session->starts_at->format('Y-m-d') }}</div>
                                    <div class="text-xs text-gray-500">{{ $session->starts_at->format('H:i A') }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    @if($session->status === 'live')
                                        <span class="bg-red-500 text-white text-xs font-bold px-2 py-1 rounded-lg">مباشر الآن</span>
                                    @elseif($session->status === 'upcoming')
                                        <span class="bg-amber-500 text-white text-xs font-bold px-2 py-1 rounded-lg">قادم</span>
                                    @elseif($session->status === 'recorded' || $session->status === 'ended')
                                        <span class="bg-gray-500 text-white text-xs font-bold px-2 py-1 rounded-lg">منتهي</span>
                                    @else
                                        <span class="bg-slate-500 text-white text-xs font-bold px-2 py-1 rounded-lg">{{ $session->status }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    @php
                                        $recording = $session->recordings->first();
                                    @endphp
                                    @if($recording)
                                        @if($recording->status === 'ready')
                                            <a href="{{ $recording->playback_url }}" target="_blank" class="text-primary hover:underline text-xs font-bold">
                                                <i class="fa-solid fa-play"></i> مشاهدة
                                            </a>
                                        @else
                                            <span class="text-xs text-gray-500">{{ $recording->status }}</span>
                                        @endif
                                    @else
                                        <span class="text-xs text-gray-500">لا يوجد</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2">
                                        @if($session->status === 'upcoming')
                                            <button wire:click="cancelSession({{ $session->id }})" wire:confirm="هل أنت متأكد من إلغاء البث؟" class="text-red-500 hover:bg-red-50 dark:hover:bg-red-500/10 p-2 rounded-lg transition-colors" title="إلغاء البث">
                                                <i class="fa-solid fa-ban"></i>
                                            </button>
                                        @endif
                                        @if($recording)
                                            <button wire:click="deleteRecording({{ $recording->id }})" wire:confirm="هل أنت متأكد من حذف التسجيل؟" class="text-red-500 hover:bg-red-50 dark:hover:bg-red-500/10 p-2 rounded-lg transition-colors" title="حذف التسجيل">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                    لا توجد حصص بث مباشر لعرضها.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($sessions->hasPages())
                <div class="p-4 border-t border-gray-100 dark:border-gray-800">
                    {{ $sessions->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
