<div class="h-screen w-full bg-black flex flex-col relative">
    <!-- Top Bar -->
    <div class="absolute top-0 left-0 w-full h-16 bg-gradient-to-b from-black/80 to-transparent z-10 flex items-center justify-between px-6">
        <div class="flex items-center gap-4">
            <a href="{{ route('student.live-sessions') }}" class="w-10 h-10 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition-colors backdrop-blur-md">
                <i class="fa-solid fa-arrow-right"></i>
            </a>
            <h1 class="text-white font-bold text-lg drop-shadow-md">تسجيل: {{ $session->title }}</h1>
        </div>
        
        <div class="flex items-center gap-3">
            <div class="bg-gray-500/90 text-white text-xs font-bold px-3 py-1.5 rounded-xl flex items-center gap-2">
                <i class="fa-solid fa-video"></i>
                مسجلة
            </div>
        </div>
    </div>

    <!-- Video Player Container -->
    <div class="flex-1 w-full h-full flex items-center justify-center bg-[#080C14]">
        <video 
            id="recording-player"
            class="w-full h-full object-contain"
            controls
            autoplay
            crossorigin="anonymous"
            src="{{ $recordingUrl }}"
        >
            متصفحك لا يدعم تشغيل الفيديو.
        </video>
    </div>
</div>
