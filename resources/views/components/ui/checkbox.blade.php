@props([
    'disabled' => false,
    'error' => false,
])

@php
    $baseClasses = 'h-4 w-4 rounded border-border-base text-primary-600 focus:ring-primary-500 transition-colors bg-white dark:bg-bg-elevated cursor-pointer disabled:cursor-not-allowed disabled:opacity-50';
    $classes = $baseClasses;
@endphp

<input type="checkbox" {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => $classes]) !!}>
