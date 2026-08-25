<!DOCTYPE html>
<html lang="ar" dir="rtl" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'منصة مسارات') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <!-- Google Fonts: Almarai -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Almarai:wght@400;700;800&display=swap" rel="stylesheet">

    @include('partials.theme-sync')

    <!-- Marketing assets -->
    @vite(['resources/css/marketing.css', 'resources/js/app.js'])


    @stack('styles')
</head>
<body class="bg-lightBg dark:bg-darkBg text-textColor dark:text-white min-h-screen relative overflow-x-hidden font-sans">
    <!-- Global Background Pattern -->
    <div class="bg-pattern"></div>

    <x-marketing.navbar />

    <main>
        {{ $slot ?? '' }}
        @yield('content')
    </main>

    <x-marketing.footer />

    @stack('scripts')


    <x-dev-livereload />
</body>
</html>
