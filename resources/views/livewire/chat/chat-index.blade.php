<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 h-[calc(100vh-100px)]">
    <div class="flex h-full gap-6">
        <!-- Sidebar: Chat List -->
        <div class="w-1/3 min-w-[300px] h-full">
            <livewire:chat.chat-list />
        </div>

        <!-- Main Content: Chat Window -->
        <div class="flex-1 h-full">
            @if($activeConversation)
                <livewire:chat.chat-window :conversation="$activeConversation" :key="$activeConversation->id" />
            @else
                <div class="h-full flex flex-col items-center justify-center bg-white dark:bg-[#121D28] rounded-xl shadow-sm border border-slate-200 dark:border-slate-700/50">
                    <div class="w-20 h-20 bg-slate-100 dark:bg-slate-700/50 rounded-full flex items-center justify-center mb-4 text-slate-400">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 dark:text-white">Your Messages</h3>
                    <p class="text-slate-500 mt-2 text-center max-w-sm">Select a conversation from the sidebar or start a new one with your teacher.</p>
                </div>
            @endif
        </div>
    </div>
</div>
