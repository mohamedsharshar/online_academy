<div class="flex flex-col h-full bg-white dark:bg-[#121D28] rounded-xl shadow-sm border border-slate-200 dark:border-slate-700/50 overflow-hidden"
    x-data="{
        isRecording: false,
        isPaused: false,
        isCancelled: false,
        mediaRecorder: null,
        audioChunks: [],
        recordingTime: 0,
        recordingInterval: null,
        
        formatTime(seconds) {
            const m = Math.floor(seconds / 60).toString().padStart(2, '0');
            const s = (seconds % 60).toString().padStart(2, '0');
            return `${m}:${s}`;
        },
        
        startRecording() {
            navigator.mediaDevices.getUserMedia({ audio: true })
                .then(stream => {
                    this.isRecording = true;
                    this.isPaused = false;
                    this.isCancelled = false;
                    this.recordingTime = 0;
                    this.audioChunks = [];
                    
                    this.recordingInterval = setInterval(() => {
                        if (!this.isPaused) this.recordingTime++;
                    }, 1000);

                    this.mediaRecorder = new MediaRecorder(stream);
                    
                    this.mediaRecorder.addEventListener('dataavailable', event => {
                        if (event.data.size > 0) {
                            this.audioChunks.push(event.data);
                        }
                    });

                    this.mediaRecorder.addEventListener('stop', () => {
                        clearInterval(this.recordingInterval);
                        // Stop tracks after recorder stops
                        stream.getTracks().forEach(track => track.stop());

                        if (this.audioChunks.length === 0 || this.isCancelled) return;
                        
                        // Default to webm if mimeType is empty (some browsers don't set it)
                        const mimeType = this.mediaRecorder.mimeType || 'audio/webm';
                        const audioBlob = new Blob(this.audioChunks, { type: mimeType });
                        this.audioChunks = [];
                        
                        if (audioBlob.size > 0) {
                            const ext = mimeType.includes('mp4') ? 'mp4' : (mimeType.includes('ogg') ? 'ogg' : 'webm');
                            const audioFile = new File([audioBlob], 'voice_message.' + ext, { type: mimeType });
                            
                            $wire.upload('audio', audioFile, (uploadedFilename) => {
                                $wire.sendMessage();
                            }, (error) => {
                                console.error('Error uploading audio:', error);
                            });
                        }
                    });
                    
                    this.mediaRecorder.start();
                })
                .catch(err => {
                    console.error('Microphone access error:', err);
                    alert('تعذر الوصول إلى الميكروفون. يرجى السماح للمتصفح باستخدام الميكروفون.');
                });
        },
        
        stopRecording() {
            this.isRecording = false;
            this.isPaused = false;
            clearInterval(this.recordingInterval);
            if(this.mediaRecorder && this.mediaRecorder.state !== 'inactive') {
                this.mediaRecorder.stop();
            }
        },
        
        pauseRecording() {
            if(this.mediaRecorder && this.mediaRecorder.state === 'recording') {
                this.mediaRecorder.pause();
                this.isPaused = true;
            }
        },
        
        resumeRecording() {
            if(this.mediaRecorder && this.mediaRecorder.state === 'paused') {
                this.mediaRecorder.resume();
                this.isPaused = false;
            }
        },

        cancelRecording() {
            this.isCancelled = true;
            this.isRecording = false;
            this.isPaused = false;
            clearInterval(this.recordingInterval);
            if(this.mediaRecorder && this.mediaRecorder.state !== 'inactive') {
                this.mediaRecorder.stop();
            }
        },
        
        scrollToBottom() {
            const container = this.$refs.messagesContainer;
            if(container) {
                container.scrollTop = container.scrollHeight;
            }
        }
    }"
    x-init="
        scrollToBottom();
        Livewire.on('message-sent', () => { setTimeout(() => scrollToBottom(), 100) });
        Livewire.on('message-received', () => { setTimeout(() => scrollToBottom(), 100) });
    "
>
    <!-- Chat Header -->
    <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-700/50 bg-slate-50 dark:bg-[#0d161e] flex items-center justify-between shadow-sm z-10">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center text-primary font-bold shadow-sm border border-primary/20">
                {{ auth()->user()->hasRole('student') ? mb_substr($conversation->teacher->user->name ?? 'T', 0, 1, 'UTF-8') : mb_substr($conversation->student->user->name ?? 'S', 0, 1, 'UTF-8') }}
            </div>
            <div>
                <h3 class="font-bold text-slate-900 dark:text-white">
                    {{ auth()->user()->hasRole('student') ? ($conversation->teacher->user->name ?? 'Teacher') : ($conversation->student->user->name ?? 'Student') }}
                </h3>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                    {{ $conversation->course ? $conversation->course->title : 'General' }}
                </p>
            </div>
        </div>
    </div>

    <!-- Messages Area -->
    <div class="flex-1 overflow-y-auto p-4 sm:p-6 space-y-4 bg-[#f8f9fa] dark:bg-transparent" x-ref="messagesContainer">
        @forelse($messages as $msg)
            @php
                $senderType = auth()->user()->hasRole('student') ? 'student' : 'teacher';
                $isMine = $msg->sender_id === auth()->id() && $msg->sender_type === $senderType;
            @endphp
            <div class="flex {{ $isMine ? 'justify-end' : 'justify-start' }} group/message relative">
                
                @if($isMine)
                <div class="opacity-0 group-hover/message:opacity-100 transition flex items-center px-2">
                    <button wire:click="deleteMessage({{ $msg->id }})" class="text-slate-400 hover:text-red-500 transition tooltip-trigger" title="حذف الرسالة">
                        <i class="fa-solid fa-trash-can text-sm"></i>
                    </button>
                </div>
                @endif
                
                <div class="max-w-[85%] sm:max-w-[75%] rounded-2xl px-4 py-3 shadow-sm {{ $isMine ? 'bg-primary text-white rounded-br-none' : 'bg-white dark:bg-slate-700/80 border border-slate-100 dark:border-slate-600/50 text-slate-800 dark:text-slate-100 rounded-bl-none' }}">
                    
                    @if($msg->type === 'image' && $msg->attachment_path)
                        <img src="{{ asset('storage/' . $msg->attachment_path) }}" alt="attachment" class="rounded-lg mb-2 max-w-full h-auto object-cover cursor-pointer hover:opacity-90 transition" onclick="window.open(this.src, '_blank')">
                    @elseif($msg->type === 'audio' && $msg->attachment_path)
                        <div class="flex items-center gap-2 mb-2 bg-black/10 dark:bg-black/20 p-2 rounded-xl">
                            <div class="w-8 h-8 flex-shrink-0 flex items-center justify-center rounded-full bg-white text-primary">
                                <i class="fa-solid fa-microphone"></i>
                            </div>
                            <audio controls class="max-w-[200px] h-8 outline-none" src="{{ asset('storage/' . $msg->attachment_path) }}"></audio>
                        </div>
                    @elseif($msg->type === 'file' && $msg->attachment_path)
                        <a href="{{ asset('storage/' . $msg->attachment_path) }}" target="_blank" class="flex items-center gap-3 p-3 bg-black/5 dark:bg-black/20 rounded-xl mb-2 hover:bg-black/10 transition">
                            <div class="w-10 h-10 flex-shrink-0 flex items-center justify-center rounded-lg bg-white/20 text-current">
                                <i class="fa-solid fa-file-lines text-xl"></i>
                            </div>
                            <div class="flex flex-col min-w-0">
                                <span class="text-sm font-semibold truncate" dir="ltr">{{ $msg->body && $msg->body !== '' ? $msg->body : basename($msg->attachment_path) }}</span>
                                <span class="text-xs opacity-80 mt-0.5 underline">تحميل الملف</span>
                            </div>
                        </a>
                    @endif

                    @if($msg->body && $msg->body !== 'Voice message' && $msg->type !== 'file')
                        <p class="text-sm whitespace-pre-wrap leading-relaxed">{{ $msg->body }}</p>
                    @endif
                    
                    <div class="text-[10px] mt-1.5 flex items-center justify-end gap-1 opacity-70">
                        {{ $msg->created_at->format('g:i A') }}
                    </div>
                </div>
            </div>
        @empty
            <div class="flex flex-col items-center justify-center h-full text-slate-400">
                <svg class="w-12 h-12 mb-3 opacity-20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                <p>No messages yet. Start the conversation!</p>
            </div>
        @endforelse
    </div>

    <!-- Input Area -->
    <div class="p-3 sm:p-4 bg-white dark:bg-[#0d161e] border-t border-slate-200 dark:border-slate-700/50 z-10">
        <form wire:submit.prevent="sendMessage" class="flex items-end gap-2">
            
            <div class="relative group" x-show="!isRecording">
                <label for="chat-attachment" class="flex items-center justify-center w-10 h-10 rounded-full text-slate-500 hover:text-primary hover:bg-primary/10 cursor-pointer transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                </label>
                <input type="file" id="chat-attachment" wire:model="attachment" class="hidden">
            </div>

            <div class="flex-1 relative">
                @if($attachment)
                    <div class="absolute bottom-full left-0 mb-2 bg-white dark:bg-[#121D28] text-primary px-3 py-2 rounded-xl text-sm flex items-center justify-between w-full border border-primary/20 shadow-lg">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-paperclip"></i>
                            <span class="truncate max-w-[200px]" dir="ltr">{{ $attachment->getClientOriginalName() }}</span>
                        </div>
                        <button type="button" wire:click="$set('attachment', null)" class="text-red-500 hover:text-red-700 bg-red-50 dark:bg-red-500/10 rounded-full w-6 h-6 flex items-center justify-center">&times;</button>
                    </div>
                @endif

                <div x-show="isRecording" style="display: none;" class="w-full bg-red-50 dark:bg-red-500/10 border border-red-200 dark:border-red-500/30 rounded-2xl px-4 py-3 flex items-center justify-between text-red-600 transition-colors" :class="isPaused ? 'bg-amber-50 dark:bg-amber-500/10 border-amber-200 dark:border-amber-500/30 text-amber-600' : ''">
                    <span class="text-sm font-medium" x-text="isPaused ? 'متوقف مؤقتاً...' : 'جاري التسجيل...'">جاري التسجيل...</span>
                    <div class="flex items-center gap-2" dir="ltr">
                        <div class="w-2.5 h-2.5 rounded-full" :class="isPaused ? 'bg-amber-500' : 'bg-red-600 animate-pulse'"></div>
                        <span class="text-sm font-bold font-mono" x-text="formatTime(recordingTime)">00:00</span>
                    </div>
                </div>

                <textarea 
                    x-show="!isRecording"
                    wire:model="body" 
                    placeholder="Type your message..." 
                    class="w-full bg-slate-100 dark:bg-[#121D28] border-none rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-primary focus:bg-white dark:focus:bg-[#1c2c3e] resize-none overflow-hidden transition-colors" 
                    rows="1"
                    x-data="{ resize() { $el.style.height = 'auto'; $el.style.height = ($el.scrollHeight) + 'px'; } }"
                    x-on:input="resize()"
                    x-init="resize()"
                    wire:keydown.enter.prevent="sendMessage"
                ></textarea>
            </div>

            <!-- Cancel Button -->
            <button 
                type="button" 
                x-show="isRecording"
                @click="cancelRecording"
                class="flex items-center justify-center w-10 h-10 rounded-full text-slate-500 hover:text-red-500 hover:bg-red-50 dark:hover:bg-red-500/10 transition shrink-0"
                style="display: none;"
                title="إلغاء التسجيل"
            >
                <i class="fa-solid fa-trash-can text-lg"></i>
            </button>

            <!-- Pause / Resume Button -->
            <button 
                type="button" 
                x-show="isRecording"
                @click="isPaused ? resumeRecording() : pauseRecording()"
                class="flex items-center justify-center w-10 h-10 rounded-full text-slate-500 hover:text-amber-500 hover:bg-amber-50 dark:hover:bg-amber-500/10 transition shrink-0"
                style="display: none;"
                :title="isPaused ? 'استئناف' : 'إيقاف مؤقت'"
            >
                <i class="fa-solid text-lg" :class="isPaused ? 'fa-play' : 'fa-pause'"></i>
            </button>

            <!-- Start Recording Button -->
            <button 
                type="button" 
                x-show="!isRecording"
                @click="startRecording"
                class="flex items-center justify-center w-10 h-10 rounded-full text-slate-500 hover:text-primary hover:bg-primary/10 transition shrink-0"
                title="تسجيل صوتي"
            >
                <i class="fa-solid fa-microphone text-lg"></i>
            </button>
            
            <!-- Finish and Send Recording Button -->
            <button 
                type="button" 
                x-show="isRecording"
                @click="stopRecording"
                class="flex items-center justify-center w-10 h-10 rounded-full bg-primary text-white hover:bg-primary/90 transition shrink-0 shadow-md shadow-primary/30 dark:shadow-none"
                style="display: none;"
                title="إرسال التسجيل"
            >
                <i class="fa-solid fa-paper-plane"></i>
            </button>

            <!-- Regular Text Submit Button -->
            <button 
                type="submit" 
                x-show="!isRecording" 
                class="flex items-center justify-center w-10 h-10 rounded-full bg-primary text-white hover:bg-primary/90 transition shrink-0 shadow-md shadow-primary/30 dark:shadow-none"
                title="إرسال"
            >
                <svg class="w-4 h-4 translate-x-[-1px] translate-y-[1px] -rotate-90" fill="currentColor" viewBox="0 0 24 24"><path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"></path></svg>
            </button>

        </form>
    </div>
</div>
