@props([
    'size' => 'md',
    'color' => 'primary',
])

@php
    $baseClasses = 'animate-spin inline-block rounded-full border-[3px] border-current border-t-transparent text-primary-600 dark:text-primary-500';
    
    $sizes = [
        'sm' => 'w-4 h-4',
        'md' => 'w-6 h-6',
        'lg' => 'w-8 h-8',
    ];

    $classes = $baseClasses . ' ' . $sizes[$size];
@endphp

<div {{ $attributes->merge(['class' => $classes]) }} role="status" aria-label="loading">
    <span class="sr-only">Loading...</span>
</div>
