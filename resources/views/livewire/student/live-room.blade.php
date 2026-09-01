<div class="h-screen w-full bg-black flex flex-col relative" x-data="studentLiveRoom()">
    
    <!-- Top Bar -->
    <div class="absolute top-0 left-0 w-full h-16 bg-gradient-to-b from-black/80 to-transparent z-10 flex items-center justify-between px-6">
        <div class="flex items-center gap-4">
            <a href="{{ route('student.live-sessions') }}" class="w-10 h-10 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition-colors backdrop-blur-md">
                <i class="fa-solid fa-arrow-right"></i>
            </a>
            <h1 class="text-white font-bold text-lg drop-shadow-md">{{ $session->title }}</h1>
        </div>
        
        <div class="flex items-center gap-3">
            @if($session->status === 'live')
            <div class="bg-red-500/90 text-white text-xs font-bold px-3 py-1.5 rounded-xl flex items-center gap-2">
                <span class="relative flex h-2 w-2">
                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-200 opacity-75"></span>
                  <span class="relative inline-flex rounded-full h-2 w-2 bg-white"></span>
                </span>
                مباشر الآن
            </div>
            @elseif($session->status === 'upcoming')
            <div class="bg-amber-500/90 text-white text-xs font-bold px-3 py-1.5 rounded-xl">
                في الانتظار
            </div>
            @endif
        </div>
    </div>

    <!-- Video Container -->
    <div id="daily-container" class="flex-1 w-full h-full flex items-center justify-center bg-[#080C14]">
        @if($session->status === 'upcoming')
            <div class="text-center text-white">
                <div class="w-20 h-20 bg-gray-800 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fa-solid fa-hourglass-half text-3xl text-amber-500"></i>
                </div>
                <h2 class="text-xl font-bold mb-2">البث لم يبدأ بعد</h2>
                <p class="text-gray-400">يرجى الانتظار، سيبدأ المعلم البث قريباً.</p>
            </div>
        @elseif($session->status === 'ended' || $session->status === 'recorded')
            <div class="text-center text-white">
                <div class="w-20 h-20 bg-gray-800 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fa-solid fa-video-slash text-3xl text-gray-500"></i>
                </div>
                <h2 class="text-xl font-bold mb-2">انتهى البث</h2>
                @if($session->recording_status === 'ready')
                    <a href="#" class="mt-4 inline-block bg-primary text-white px-6 py-2 rounded-xl">مشاهدة التسجيل</a>
                @elseif($session->recording_status === 'processing')
                    <p class="text-gray-400">جاري تجهيز التسجيل. سيكون متاحاً قريباً.</p>
                @endif
            </div>
        @endif
    </div>

    <!-- Daily.co SDK Setup -->
    <script src="https://unpkg.com/@daily-co/daily-js"></script>
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('studentLiveRoom', () => ({
                callFrame: null,
                init() {
                    @if($session->status === 'live' && $session->meeting_provider === 'daily')
                        this.initDaily();
                    @endif
                },
                async initDaily() {
                    const container = document.getElementById('daily-container');
                    container.innerHTML = '';
                    
                    this.callFrame = window.DailyIframe.createFrame(container, {
                        iframeStyle: {
                            width: '100%',
                            height: '100%',
                            border: '0',
                        },
                        showLeaveButton: false, // Use our own back button
                    });
                    
                    try {
                        await this.callFrame.join({
                            url: '{{ $session->meeting_url }}',
                            token: '{{ $participantToken }}',
                        });
                    } catch (e) {
                        console.error('Error joining call', e);
                    }
                },
                destroy() {
                    if (this.callFrame) {
                        this.callFrame.destroy();
                    }
                }
            }));
        });
    </script>
</div>
