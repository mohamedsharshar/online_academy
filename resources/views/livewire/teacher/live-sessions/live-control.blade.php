<div class="h-screen w-full bg-[#080C14] flex flex-col relative text-white" x-data="liveControl()">
    
    <!-- Top Control Bar -->
    <div class="flex items-center justify-between px-6 py-4 bg-[#0A101A] border-b border-gray-800 shrink-0">
        <div class="flex items-center gap-4">
            <a href="{{ route('teacher.live-sessions') }}" class="w-10 h-10 rounded-xl bg-gray-800 hover:bg-gray-700 flex items-center justify-center transition-colors">
                <i class="fa-solid fa-arrow-right"></i>
            </a>
            <div>
                <h1 class="font-bold text-lg">{{ $session->title }}</h1>
                <p class="text-sm text-gray-400">{{ $session->course->title ?? 'بدون دورة' }}</p>
            </div>
        </div>
        
        <div class="flex items-center gap-4">
            @if($session->status === 'upcoming')
                <button wire:click="startSession" wire:confirm="هل أنت مستعد لبدء البث؟" class="bg-primary hover:bg-primary/90 text-white px-6 py-2 rounded-xl font-medium transition-colors flex items-center gap-2">
                    <i class="fa-solid fa-play"></i> بدء البث المباشر
                </button>
            @elseif($session->status === 'live')
                <div class="bg-red-500/10 text-red-500 px-4 py-2 rounded-xl text-sm font-bold flex items-center gap-2 border border-red-500/20">
                    <span class="relative flex h-2 w-2">
                      <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                      <span class="relative inline-flex rounded-full h-2 w-2 bg-red-500"></span>
                    </span>
                    البث يعمل الآن
                </div>
                <button wire:click="endSession" wire:confirm="هل أنت متأكد من إنهاء البث؟ سيتم حفظ التسجيل تلقائياً." class="bg-red-600 hover:bg-red-700 text-white px-6 py-2 rounded-xl font-medium transition-colors flex items-center gap-2">
                    <i class="fa-solid fa-stop"></i> إنهاء البث
                </button>
            @endif
        </div>
    </div>

    <!-- Video Container -->
    <div class="flex-1 w-full flex items-center justify-center bg-black relative" id="daily-container">
        @if($session->status === 'upcoming')
            <div class="text-center">
                <div class="w-20 h-20 bg-gray-800 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fa-solid fa-video text-3xl text-gray-400"></i>
                </div>
                <h2 class="text-xl font-bold mb-2">في انتظار بدء البث</h2>
                <p class="text-gray-400">اضغط على زر "بدء البث المباشر" بالأعلى عندما تكون مستعداً.</p>
            </div>
        @endif
    </div>

    <!-- Daily.co SDK Setup -->
    <script src="https://unpkg.com/@daily-co/daily-js"></script>
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('liveControl', () => ({
                callFrame: null,
                init() {
                    Livewire.on('session-started', () => {
                        this.initDaily();
                    });
                    
                    // If already live on page load, init immediately
                    @if($session->status === 'live')
                        this.initDaily();
                    @endif
                },
                async initDaily() {
                    const container = document.getElementById('daily-container');
                    container.innerHTML = ''; // clear waiting state
                    
                    this.callFrame = window.DailyIframe.createFrame(container, {
                        iframeStyle: {
                            width: '100%',
                            height: '100%',
                            border: '0',
                        },
                        showLeaveButton: true,
                    });
                    
                    try {
                        await this.callFrame.join({
                            url: '{{ $session->meeting_url }}',
                            token: '{{ $ownerToken }}',
                        });
                        
                        // Start recording automatically when owner joins
                        this.callFrame.startRecording();
                    } catch (e) {
                        console.error('Error joining call', e);
                    }
                    
                    this.callFrame.on('left-meeting', () => {
                        @this.endSession();
                    });
                }
            }));
        });
    </script>
</div>
