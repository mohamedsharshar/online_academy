@props([
    'variant' => 'primary', // primary, secondary, outline, ghost, danger, success, warning
    'size' => 'md', // sm, md, lg, icon
    'disabled' => false,
    'loading' => false,
    'type' => 'button'
])

@php
    $baseClasses = 'inline-flex items-center justify-center font-medium transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2:ring-offset-bg-surface';
    
    $sizeClasses = match($size) {
        'sm' => 'px-3 py-1.5 text-sm rounded-lg',
        'md' => 'px-4 py-2 text-sm rounded-xl',
        'lg' => 'px-6 py-3 text-base rounded-xl',
        'icon' => 'p-2 rounded-xl',
        default => 'px-4 py-2 text-sm rounded-xl',
    };

    $variantClasses = match($variant) {
        'primary' => 'bg-sahaba-light text-sahaba-dark hover:bg-sahaba-dark hover:text-white dark:bg-sahaba-dark dark:text-white dark:hover:bg-sahaba-light dark:hover:text-sahaba-dark shadow-sm',
        'secondary' => 'bg-secondary-100 text-secondary-900 hover:bg-secondary-200:bg-secondary-800 focus:ring-secondary-500',
        'outline' => 'border border-border-base bg-transparent hover:bg-neutral-50:bg-neutral-800 text-text-base focus:ring-neutral-500',
        'ghost' => 'bg-transparent hover:bg-neutral-100:bg-neutral-800 text-text-muted hover:text-text-base focus:ring-neutral-500',
        'danger' => 'bg-danger-600 hover:bg-danger-700 text-white shadow-sm focus:ring-danger-500',
        'success' => 'bg-success-600 hover:bg-success-700 text-white shadow-sm focus:ring-success-500',
        'warning' => 'bg-warning-500 hover:bg-warning-600 text-white shadow-sm focus:ring-warning-500',
        default => 'bg-primary-600 hover:bg-primary-700 text-white shadow-sm focus:ring-primary-500',
    };

    if ($disabled || $loading) {
        $variantClasses .= ' opacity-60 cursor-not-allowed';
    }
@endphp

@if($attributes->has('href'))
    <a 
        {{ $attributes->merge(['class' => "$baseClasses $sizeClasses $variantClasses"]) }}
    >
        @if($loading)
            <i data-lucide="loader-2" class="w-4 h-4 mr-2 animate-spin"></i>
        @endif
        {{ $slot }}
    </a>
@else
    <button 
        type="{{ $type }}" 
        {{ $disabled || $loading ? 'disabled' : '' }} 
        {{ $attributes->merge(['class' => "$baseClasses $sizeClasses $variantClasses"]) }}
    >
        @if($loading)
            <i data-lucide="loader-2" class="w-4 h-4 mr-2 animate-spin"></i>
        @endif
        {{ $slot }}
    </button>
@endif