@props(['src' => null, 'initials' => '', 'size' => 'md'])

@php
    $sizeClasses = match($size) {
        'sm' => 'w-8 h-8 text-xs',
        'md' => 'w-10 h-10 text-sm',
        'lg' => 'w-12 h-12 text-base',
        'xl' => 'w-16 h-16 text-xl',
        default => 'w-10 h-10 text-sm',
    };
@endphp

<div {{ $attributes->merge(['class' => "relative inline-flex items-center justify-center overflow-hidden rounded-full bg-primary-100 dark:bg-primary-900/50 $sizeClasses"]) }}>
    @if($src)
        <img src="{{ $src }}" alt="Avatar" class="object-cover w-full h-full">
    @else
        <span class="font-medium text-primary-600 dark:text-primary-400">{{ strtoupper($initials) }}</span>
    @endif
</div>