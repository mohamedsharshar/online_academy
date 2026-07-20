<!DOCTYPE html>
<html lang="ar" dir="rtl" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'منصة مسارات') }}</title>
    
    <!-- Google Fonts: Almarai -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Almarai:wght@400;700;800&display=swap" rel="stylesheet">
    
    <!-- Prevent FOUC: Apply dark mode before render -->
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
    </script>

    <!-- Marketing CSS (Tailwind v4 via Vite) -->
    @vite(['resources/css/marketing.css'])

    @stack('styles')
</head>
<body class="bg-lightBg dark:bg-darkBg text-textColor dark:text-white min-h-screen relative overflow-x-hidden font-sans">
    <!-- Global Background Pattern -->
    <div class="bg-pattern"></div>

    <x-marketing.navbar />

    <main>
        {{ $slot }}
    </main>

    <x-marketing.footer />

    <!-- Theme Toggle Logic -->
    <script>
        function toggleTheme() {
            const htmlElement = document.documentElement;
            htmlElement.classList.toggle('dark');
            htmlElement.classList.toggle('light');
            localStorage.setItem('theme', htmlElement.classList.contains('dark') ? 'dark' : 'light');
        }

        // Synchronize dark mode across multiple open tabs
        window.addEventListener('storage', function(e) {
            if (e.key === 'theme') {
                const isDark = e.newValue === 'dark';
                document.documentElement.classList.toggle('dark', isDark);
                document.documentElement.classList.toggle('light', !isDark);
            }
        });
    </script>
    
    @stack('scripts')

    <x-dev-livereload />
</body>
</html>
