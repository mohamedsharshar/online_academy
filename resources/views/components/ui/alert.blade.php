@props([
    'variant' => 'info',
    'title' => null,
])

@php
    $baseClasses = 'rounded-xl border p-4 text-sm';
    
    $variants = [
        'info' => 'bg-blue-50 text-blue-800 border-blue-200 dark:bg-blue-950/50 dark:text-blue-200 dark:border-blue-900',
        'success' => 'bg-green-50 text-green-800 border-green-200 dark:bg-green-950/50 dark:text-green-200 dark:border-green-900',
        'warning' => 'bg-yellow-50 text-yellow-800 border-yellow-200 dark:bg-yellow-950/50 dark:text-yellow-200 dark:border-yellow-900',
        'danger' => 'bg-red-50 text-red-800 border-red-200 dark:bg-red-950/50 dark:text-red-200 dark:border-red-900',
    ];

    $classes = $baseClasses . ' ' . $variants[$variant];
@endphp

<div {{ $attributes->merge(['class' => $classes]) }} role="alert">
    <div class="flex">
        <div class="ml-3">
            @if($title)
                <h3 class="text-sm font-medium">{{ $title }}</h3>
            @endif
            <div class="{{ $title ? 'mt-2 text-sm' : '' }}">
                {{ $slot }}
            </div>
        </div>
    </div>
</div>
