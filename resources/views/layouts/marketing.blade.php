<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <x-seo />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body x-data="{ darkMode: localStorage.getItem('darkMode') === 'true', }" 
      x-init="$watch('darkMode', val => localStorage.setItem('darkMode', val))" 
      :class="{ 'dark': darkMode }" 
      class="font-sans antialiased text-slate-900 dark:text-white bg-white dark:bg-[#080C14] selection:bg-sky-500 selection:text-white flex flex-col min-h-screen transition-colors duration-300">
    <x-marketing.navbar />

    <main class="flex-grow">
        {{ $slot }}
    </main>

    <x-marketing.footer />

    
    
    @livewireScripts
</body>
</html>
