@props(['variant' => 'neutral'])

@php
    $baseClasses = 'inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2';
    
    $variantClasses = match($variant) {
        'primary' => 'border-transparent bg-primary-100 text-primary-800 dark:bg-primary-900 dark:text-primary-100',
        'secondary' => 'border-transparent bg-secondary-100 text-secondary-800 dark:bg-secondary-900 dark:text-secondary-100',
        'danger' => 'border-transparent bg-danger-100 text-danger-800 dark:bg-danger-900 dark:text-danger-100',
        'success' => 'border-transparent bg-success-100 text-success-800 dark:bg-success-900 dark:text-success-100',
        'warning' => 'border-transparent bg-warning-100 text-warning-800 dark:bg-warning-900 dark:text-warning-100',
        'outline' => 'text-text-base border-border-base',
        default => 'border-transparent bg-neutral-100 text-neutral-800 dark:bg-neutral-800 dark:text-neutral-100',
    };
@endphp

<div {{ $attributes->merge(['class' => "$baseClasses $variantClasses"]) }}>
    {{ $slot }}
</div>