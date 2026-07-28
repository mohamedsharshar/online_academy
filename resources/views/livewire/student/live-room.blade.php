<div class="h-screen w-full bg-black flex flex-col relative" x-data="{
    api: null,
    init() {
        if (typeof JitsiMeetExternalAPI === 'undefined') {
            const script = document.createElement('script');
            script.src = 'https://meet.jit.si/external_api.js';
            script.onload = () => this.initJitsi();
            document.head.appendChild(script);
        } else {
            this.initJitsi();
        }
    },
    initJitsi() {
        const domain = 'meet.jit.si';
        const options = {
            roomName: 'LiveSession_{{ $session->uuid }}',
            width: '100%',
            height: '100%',
            parentNode: document.querySelector('#jitsi-container'),
            userInfo: {
                displayName: @js(Auth::user()->name)
            },
            configOverwrite: {
                prejoinPageEnabled: false,
                startWithAudioMuted: true,
                startWithVideoMuted: true,
            },
            interfaceConfigOverwrite: {
                SHOW_JITSI_WATERMARK: false,
                SHOW_BRAND_WATERMARK: false,
                SHOW_POWERED_BY: false,
                DEFAULT_BACKGROUND: '#000000',
                TOOLBAR_BUTTONS: [
                    'microphone', 'camera', 'closedcaptions', 'desktop', 'fullscreen',
                    'fodeviceselection', 'hangup', 'profile', 'chat', 'settings', 'raisehand',
                    'videoquality', 'filmstrip', 'shortcuts', 'tileview'
                ],
            }
        };
        
        this.api = new JitsiMeetExternalAPI(domain, options);
        
        this.api.addEventListener('videoConferenceLeft', () => {
            window.location.href = '{{ route('student.live-sessions') }}';
        });
    },
    destroy() {
        if (this.api) {
            this.api.dispose();
        }
    }
}">
    
    <!-- Top Bar -->
    <div class="absolute top-0 left-0 w-full h-16 bg-gradient-to-b from-black/80 to-transparent z-10 flex items-center justify-between px-6">
        <div class="flex items-center gap-4">
            <a href="{{ route('student.live-sessions') }}" class="w-10 h-10 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition-colors backdrop-blur-md">
                <i class="fa-solid fa-arrow-right"></i>
            </a>
            <h1 class="text-white font-bold text-lg drop-shadow-md">{{ $session->title }}</h1>
        </div>
        
        <div class="flex items-center gap-3">
            <div class="bg-red-500/90 text-white text-xs font-bold px-3 py-1.5 rounded-xl flex items-center gap-2">
                <span class="relative flex h-2 w-2">
                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-200 opacity-75"></span>
                  <span class="relative inline-flex rounded-full h-2 w-2 bg-white"></span>
                </span>
                مباشر
            </div>
        </div>
    </div>

    <!-- Jitsi Container -->
    <div id="jitsi-container" class="flex-1 w-full h-full"></div>

</div>
