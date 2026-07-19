@props([
    'variant' => 'info',
    'title' => null,
])

@php
    $baseClasses = 'rounded-xl border p-4 text-sm';
    
    $variants = [
        'info' => 'bg-sky-50 text-sky-800 border-sky-200',
        'success' => 'bg-green-50 text-green-800 border-green-200',
        'warning' => 'bg-yellow-50 text-yellow-800 border-yellow-200',
        'danger' => 'bg-red-50 text-red-800 border-red-200',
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
