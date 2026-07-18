@props([
    'variant' => 'primary',
    'size' => 'md',
    'type' => 'button',
    'icon' => null,
])

@php
    $baseClasses = 'inline-flex items-center justify-center rounded-xl font-medium transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed';
    
    $variants = [
        'primary' => 'bg-primary-600 text-white hover:bg-primary-500 shadow-soft focus:ring-primary-500',
        'secondary' => 'bg-white dark:bg-bg-elevated text-text-base border border-border-base hover:bg-gray-50 dark:hover:bg-gray-800 shadow-sm focus:ring-gray-200',
        'danger' => 'bg-red-600 text-white hover:bg-red-500 shadow-soft focus:ring-red-500',
        'ghost' => 'text-text-base hover:bg-gray-100 dark:hover:bg-gray-800',
    ];

    $sizes = [
        'sm' => 'px-3 py-1.5 text-sm gap-1.5',
        'md' => 'px-4 py-2 text-sm gap-2',
        'lg' => 'px-6 py-3 text-base gap-2.5',
    ];

    $classes = $baseClasses . ' ' . $variants[$variant] . ' ' . $sizes[$size];
@endphp

<button {{ $attributes->merge(['type' => $type, 'class' => $classes]) }}>
    @if($icon)
        <span class="w-5 h-5 flex-shrink-0">
            {!! $icon !!}
        </span>
    @endif
    {{ $slot }}
</button>
