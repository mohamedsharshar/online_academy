@props([
    'disabled' => false, 
    'error' => false, 
    'icon' => null
])

@php
    $baseClasses = 'w-full rounded-xl border bg-transparent px-3 py-2 text-sm transition-colors file:border-0 file:bg-transparent file:text-sm file:font-medium focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 dark:focus-visible:ring-offset-bg-surface';
    $errorClasses = $error ? 'border-danger-500 focus-visible:ring-danger-500' : 'border-border-base focus-visible:ring-primary-500 placeholder:text-text-muted';
    $iconClasses = $icon ? 'pl-10' : '';
@endphp

<div class="relative flex items-center">
    @if($icon)
        <div class="absolute left-3 text-text-muted">
            <i data-lucide="{{ $icon }}" class="w-4 h-4"></i>
        </div>
    @endif
    <input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => "$baseClasses $errorClasses $iconClasses"]) !!}>
</div>
@if($error)
    <p class="mt-1 text-xs text-danger-500">{{ $error }}</p>
@endif