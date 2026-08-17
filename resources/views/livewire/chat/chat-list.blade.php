<div class="h-full flex flex-col bg-white dark:bg-[#121D28] rounded-xl shadow-sm border border-slate-200 dark:border-slate-700/50 overflow-hidden">
    <!-- Header -->
    <div class="px-6 py-5 border-b border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/50">
        <h2 class="text-lg font-bold text-slate-900 dark:text-white">Messages</h2>
        <div class="mt-4 relative">
            <input type="text" wire:model.live="search" placeholder="Search conversations..." class="w-full bg-white dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700/50 rounded-xl px-4 py-2 text-sm focus:ring-2 focus:ring-primary pl-10 transition">
            <svg class="w-5 h-5 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
        </div>
    </div>

    @if(auth()->user()->hasRole('student') && count($this->filteredCourses) > 0)
    <div class="px-6 py-4 bg-white dark:bg-[#121D28] border-b border-slate-200 dark:border-slate-700/50 shrink-0">
        <h3 class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-3">كورساتي</h3>
        <div class="flex gap-4 overflow-x-auto pb-2 form-scrollbar">
            @foreach($this->filteredCourses as $course)
            <button wire:click="startNewConversation({{ $course->teacher_id }}, {{ $course->id }})" class="flex flex-col items-center flex-shrink-0 gap-2 focus:outline-none cursor-pointer group w-20" title="{{ $course->title }} ({{ $course->teacher->name ?? 'مدرس' }})">
                <div class="w-12 h-12 rounded-xl bg-primary/10 flex items-center justify-center text-primary font-bold shadow-sm border border-primary/20 group-hover:bg-primary/20 transition-colors text-lg overflow-hidden">
                    @if($course->cover_image)
                        <img src="{{ Storage::url($course->cover_image) }}" alt="{{ $course->title }}" class="w-full h-full object-cover">
                    @else
                        <i class="fa-solid fa-book-open text-xl"></i>
                    @endif
                </div>
                <span class="text-[10px] font-bold text-slate-600 dark:text-slate-300 w-full text-center truncate">
                    {{ $course->title }}
                </span>
            </button>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Conversation List -->
    <div class="flex-1 overflow-y-auto">
        @forelse($this->filteredConversations as $conv)
            @php
                $otherUser = auth()->user()->hasRole('teacher') ? $conv->student->user : $conv->teacher->user;
                $isActive = $activeConversationId === $conv->id;
            @endphp
            <button 
                wire:click="selectConversation({{ $conv->id }})"
                class="w-full text-left p-4 border-b border-slate-100 dark:border-slate-700/30 hover:bg-slate-50 dark:hover:bg-slate-800/50 transition flex items-center gap-4 {{ $isActive ? 'bg-primary/5 dark:bg-primary/20' : '' }}"
            >
                <div class="relative">
                    <div class="w-12 h-12 rounded-full bg-primary/10 flex items-center justify-center text-primary font-bold text-lg">
                        {{ mb_substr($otherUser->name ?? 'U', 0, 1, 'UTF-8') }}
                    </div>
                    <!-- Online indicator dot (Optional real-time presence) -->
                    <div class="absolute bottom-0 right-0 w-3 h-3 bg-emerald-500 border-2 border-white dark:border-[#121D28] rounded-full"></div>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center justify-between mb-1">
                        <h4 class="font-bold text-slate-900 dark:text-white truncate">
                            {{ $otherUser->name ?? 'Unknown User' }}
                        </h4>
                        @if($conv->last_message_at)
                            <span class="text-xs text-slate-500 whitespace-nowrap ml-2">
                                {{ $conv->last_message_at->diffForHumans(null, true, true) }}
                            </span>
                        @endif
                    </div>
                    <p class="text-sm text-slate-500 dark:text-slate-400 truncate">
                        {{ $conv->course ? $conv->course->title : 'General Chat' }}
                    </p>
                </div>
            </button>
        @empty
            <div class="p-8 text-center text-slate-500">
                <p>No conversations found.</p>
            </div>
        @endforelse
    </div>
</div>
