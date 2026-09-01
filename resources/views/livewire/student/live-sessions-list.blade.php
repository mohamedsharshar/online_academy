<div class="max-w-[1200px] mx-auto space-y-8 pb-10 relative">
    <!-- Loading Overlay -->
    <div wire:loading class="absolute inset-0 z-50 bg-gray-50/50 dark:bg-[#080C14]/50 backdrop-blur-sm rounded-3xl flex items-center justify-center">
        <div class="w-12 h-12 border-4 border-primary border-t-transparent rounded-full animate-spin"></div>
    </div>

    <!-- Header & Filters -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-black dark:text-white mb-2 flex items-center gap-3">حصص البث المباشر <i class="fa-solid fa-video text-primary"></i></h1>
            <p class="text-slate-500 dark:text-slate-400 font-medium">انضم إلى الحصص المباشرة وتفاعل مع معلميك</p>
        </div>

        <div class="flex flex-wrap items-center gap-2 bg-white dark:bg-[#131E32] p-1.5 rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm">
            <a href="#" wire:click.prevent="$set('filter', 'all')" class="px-5 py-2 rounded-xl text-sm font-bold transition-all {{ $filter === 'all' ? 'bg-primary text-white shadow-md shadow-primary/20' : 'text-slate-600 dark:text-slate-400 hover:bg-gray-50 dark:hover:bg-slate-800' }}">الكل</a>
            <a href="#" wire:click.prevent="$set('filter', 'live')" class="px-5 py-2 rounded-xl text-sm font-bold transition-all flex items-center gap-2 {{ $filter === 'live' ? 'bg-red-50 text-red-600 dark:bg-red-500/10 dark:text-red-500 shadow-sm' : 'text-slate-600 dark:text-slate-400 hover:bg-gray-50 dark:hover:bg-slate-800' }}">
                @if($filter === 'live')
                    <span class="relative flex h-2 w-2">
                      <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                      <span class="relative inline-flex rounded-full h-2 w-2 bg-red-500"></span>
                    </span>
                @else
                    <i class="fa-solid fa-circle text-[8px] text-red-500"></i>
                @endif
                مباشر الآن
            </a>
            <a href="#" wire:click.prevent="$set('filter', 'upcoming')" class="px-5 py-2 rounded-xl text-sm font-bold transition-all {{ $filter === 'upcoming' ? 'bg-primary text-white shadow-md shadow-primary/20' : 'text-slate-600 dark:text-slate-400 hover:bg-gray-50 dark:hover:bg-slate-800' }}">حصص قادمة</a>
            <a href="#" wire:click.prevent="$set('filter', 'recorded')" class="px-5 py-2 rounded-xl text-sm font-bold transition-all {{ $filter === 'recorded' ? 'bg-primary text-white shadow-md shadow-primary/20' : 'text-slate-600 dark:text-slate-400 hover:bg-gray-50 dark:hover:bg-slate-800' }}">حصص مسجلة</a>
        </div>
    </div>

    <!-- Sessions Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($sessions as $session)
            <div wire:key="session-{{ $session->id }}" class="bg-white dark:bg-[#131E32] rounded-3xl border border-gray-100 dark:border-slate-800 shadow-sm overflow-hidden flex flex-col hover:-translate-y-1 transition-transform group">
                <!-- Thumbnail & Status -->
                <div class="h-48 bg-slate-200 dark:bg-slate-700 relative overflow-hidden shrink-0">
                    <img src="{{ $session->thumbnail ? asset('storage/'.$session->thumbnail) : 'https://placehold.co/600x400/1e293b/ffffff?text=Live+Session' }}" alt="{{ $session->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">

                    <!-- Top Tags -->
                    <div class="absolute top-4 right-4 flex gap-2">
                        @if($session->dynamic_status === 'live')
                            <div class="bg-red-500/90 backdrop-blur-md text-white text-xs font-bold px-3 py-1.5 rounded-xl shadow-lg flex items-center gap-2">
                                <span class="relative flex h-2 w-2">
                                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-200 opacity-75"></span>
                                  <span class="relative inline-flex rounded-full h-2 w-2 bg-white"></span>
                                </span>
                                مباشر
                            </div>
                        @elseif($session->dynamic_status === 'upcoming')
                            <div class="bg-blue-500/90 backdrop-blur-md text-white text-xs font-bold px-3 py-1.5 rounded-xl shadow-lg flex items-center gap-1.5">
                                <i class="fa-solid fa-clock"></i> قادمة
                            </div>
                        @elseif($session->dynamic_status === 'recorded')
                            <div class="bg-slate-800/90 backdrop-blur-md text-white text-xs font-bold px-3 py-1.5 rounded-xl shadow-lg flex items-center gap-1.5">
                                <i class="fa-solid fa-play-circle"></i> مسجلة
                            </div>
                        @endif
                        
                        <div class="bg-black/50 backdrop-blur-md text-white text-xs font-bold px-3 py-1.5 rounded-xl shadow-lg flex items-center gap-1.5">
                            <i class="fa-solid fa-users"></i> {{ $session->viewers_count }}
                        </div>
                    </div>
                </div>

                <!-- Info -->
                <div class="p-6 flex-1 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-2 mb-3">
                            @if($session->course)
                                <span class="text-xs font-bold text-primary bg-primary/10 px-3 py-1 rounded-lg truncate">{{ $session->course->title }}</span>
                            @endif
                            @if($session->subject)
                                <span class="text-xs font-bold text-emerald-600 bg-emerald-50 dark:bg-emerald-500/10 dark:text-emerald-400 px-3 py-1 rounded-lg truncate">{{ $session->subject->name }}</span>
                            @endif
                        </div>
                        <h3 class="text-lg font-black dark:text-white mb-2 line-clamp-2">{{ $session->title }}</h3>
                        
                        <!-- Teacher Info -->
                        <div class="flex items-center gap-3 mt-4">
                            <img src="{{ $session->teacher->user->avatar ? asset('storage/'.$session->teacher->user->avatar) : 'https://ui-avatars.com/api/?name='.urlencode($session->teacher->user->name).'&background=random' }}" alt="{{ $session->teacher->user->name }}" class="w-10 h-10 rounded-full object-cover border border-gray-100 dark:border-slate-700">
                            <div>
                                <p class="text-sm font-bold dark:text-white">{{ $session->teacher->user->name }}</p>
                                <p class="text-xs text-slate-500 dark:text-slate-400">{{ $session->teacher->specialization ?? 'مدرس' }}</p>
                            </div>
                        </div>
                        
                        <!-- Time Info -->
                        <div class="flex items-center gap-2 mt-4 text-sm font-medium text-slate-600 dark:text-slate-400 bg-slate-50 dark:bg-slate-800/50 p-3 rounded-xl border border-slate-100 dark:border-slate-800/50">
                            <i class="fa-regular fa-calendar text-primary"></i>
                            <span>{{ $session->starts_at->translatedFormat('l, d F - h:i A') }}</span>
                        </div>
                    </div>

                    <div class="mt-6">
                        @if($session->dynamic_status === 'live')
                            <a href="{{ in_array($session->meeting_provider, ['jitsi', 'daily']) ? route('student.live-sessions.room', $session->uuid) : ($session->meeting_url ?? '#') }}" class="block w-full text-center bg-red-500 text-white hover:bg-red-600 font-bold py-3 rounded-xl shadow-md shadow-red-500/20 hover:-translate-y-0.5 transition-all">
                                الانضمام للبث
                            </a>
                        @elseif($session->dynamic_status === 'upcoming')
                            <button wire:click="remindMe({{ $session->id }})" class="w-full text-center bg-primary/10 text-primary hover:bg-primary/20 dark:bg-primary/20 dark:hover:bg-primary/30 font-bold py-3 rounded-xl transition-all flex items-center justify-center gap-2">
                                <i class="fa-regular fa-bell"></i> تذكير بموعد الحصة
                            </button>
                        @elseif($session->dynamic_status === 'recorded')
                            @php
                                $recordingReady = $session->recordings->where('status', 'ready')->first();
                            @endphp
                            @if($recordingReady || $session->recorded_url)
                                <a href="{{ $recordingReady ? route('student.live-sessions.recording', $session->uuid) : ($session->recorded_url ?? '#') }}" target="_blank" class="block w-full text-center bg-slate-100 hover:bg-slate-200 text-slate-700 dark:bg-slate-800 dark:hover:bg-slate-700 dark:text-slate-300 font-bold py-3 rounded-xl transition-all">
                                    <i class="fa-solid fa-play ml-2"></i> مشاهدة التسجيل
                                </a>
                            @else
                                <button disabled class="block w-full text-center bg-slate-100 text-slate-400 dark:bg-slate-800/50 dark:text-slate-500 font-bold py-3 rounded-xl cursor-not-allowed">
                                    <i class="fa-solid fa-hourglass-half ml-2"></i> جاري تجهيز التسجيل
                                </button>
                            @endif
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white dark:bg-[#131E32] rounded-3xl border border-gray-100 dark:border-slate-800 shadow-sm p-12 text-center flex flex-col items-center justify-center">
                <div class="w-20 h-20 bg-slate-50 dark:bg-slate-800 text-slate-400 rounded-full flex items-center justify-center text-4xl mb-4">
                    <i class="fa-solid fa-video-slash"></i>
                </div>
                <h3 class="text-xl font-black dark:text-white mb-2">لا توجد حصص حالياً</h3>
                <p class="text-slate-500 font-medium mb-6 max-w-sm">
                    @if($filter === 'live')
                        لا توجد حصص بث مباشر تعمل في الوقت الحالي.
                    @elseif($filter === 'upcoming')
                        لا توجد حصص مجدولة في الوقت القريب.
                    @elseif($filter === 'recorded')
                        لم يتم تسجيل أي حصص سابقة بعد.
                    @else
                        لا توجد أي حصص متاحة لعرضها في الوقت الحالي.
                    @endif
                </p>
                @if($filter !== 'all')
                    <button wire:click="$set('filter', 'all')" class="text-primary font-bold hover:underline">عرض كل الحصص</button>
                @endif
            </div>
        @endforelse
    </div>
</div>
