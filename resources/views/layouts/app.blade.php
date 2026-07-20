<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    {!! SEO::generate() !!}
    
    <script>
        function applyTheme() {
            if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
                document.documentElement.classList.remove('light');
            } else {
                document.documentElement.classList.remove('dark');
                document.documentElement.classList.add('light');
            }
        }
        applyTheme();
        document.addEventListener('livewire:navigated', applyTheme);

        window.addEventListener('storage', function(e) {
            if (e.key === 'theme') {
                const isDark = e.newValue === 'dark';
                document.documentElement.classList.toggle('dark', isDark);
                document.documentElement.classList.toggle('light', !isDark);
            }
        });
    </script>

    <!-- Tailwind CSS v4 CDN -->
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    
    <!-- Custom CSS (Inlined for CDN) -->
    <style type="text/tailwindcss">
        @import "tailwindcss";
        {!! file_get_contents(public_path('css/app.css')) !!}
    </style>

    @livewireStyles
</head>
<body class="font-sans antialiased bg-slate-50 dark:bg-[#0A101A] text-slate-900 dark:text-white flex items-center justify-center min-h-screen">
    <div class="absolute top-4 right-4">
        <livewire:theme-toggle />
    </div>

    <div class="w-full max-w-md p-8 bg-white dark:bg-[#080C14] rounded-2xl shadow-xl border border-slate-200 dark:border-slate-800">
        <div class="flex justify-center mb-8">
            <x-ui.logo class="h-10 w-auto text-sky-600" />
        </div>
        {{ $slot }}
    </div>
    @livewireScripts
    
    <!-- Third Party JS -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="https://unpkg.com/@studio-freight/lenis@1.0.42/dist/lenis.min.js"></script>
    
    <!-- Custom JS -->
    <script src="{{ asset('js/app.js') }}"></script>
    <x-dev-livereload />
</body>
</html>