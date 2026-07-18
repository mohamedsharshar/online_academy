@props([
    'disabled' => false,
    'error' => false,
])

@php
    $baseClasses = 'block w-full rounded-xl border bg-white dark:bg-bg-elevated px-4 py-2 text-text-base placeholder:text-text-muted transition-colors focus:outline-none focus:ring-2 sm:text-sm';
    
    $stateClasses = $error 
        ? 'border-red-300 focus:border-red-500 focus:ring-red-500/20'
        : 'border-border-base focus:border-primary-500 focus:ring-primary-500/20';
        
    $classes = $baseClasses . ' ' . $stateClasses;
@endphp

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => $classes]) !!}>
