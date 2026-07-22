<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    {!! SEO::generate() !!}

    @include('partials.theme-sync')

    <!-- Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @livewireStyles
</head>
<body class="font-sans antialiased bg-slate-50 dark:bg-darkBg text-slate-900 dark:text-white flex items-center justify-center min-h-screen">
    <div class="absolute top-4 right-4">
        <livewire:theme-toggle />
    </div>

    <div class="w-full max-w-md p-8 bg-white dark:bg-darkCard rounded-2xl shadow-xl border border-slate-200 dark:border-slate-800">
        <div class="flex justify-center mb-8">
            <x-ui.logo class="h-10 w-auto text-sky-600" />
        </div>
        {{ $slot }}
    </div>
    @livewireScripts
    <x-dev-livereload />
</body>
</html>
