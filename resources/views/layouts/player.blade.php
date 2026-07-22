<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="rtl" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>مشغل الكورس - مسارات</title>

    <!-- FontAwesome Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <!-- Google Fonts: Almarai -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Almarai:wght@300;400;700;800&display=swap" rel="stylesheet">

    @include('partials.theme-sync')

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Almarai', sans-serif; }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        .dark ::-webkit-scrollbar-thumb { background: #334155; }
    </style>

    @livewireStyles
</head>
<body class="bg-gray-50 dark:bg-darkBg text-slate-800 dark:text-slate-200 overflow-hidden h-screen flex flex-col"
      x-data="{
          isDark: document.documentElement.classList.contains('dark'),
          toggleTheme() {
              window.toggleTheme();
              this.isDark = document.documentElement.classList.contains('dark');
          }
      }"
      @theme-changed.window="isDark = $event.detail.isDark">
    {{ $slot }}
    @livewireScripts
</body>
</html>
