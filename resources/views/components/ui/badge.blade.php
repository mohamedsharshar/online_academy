@props(['variant' => 'neutral'])

@php
    $baseClasses = 'inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2';
    
    $variantClasses = match($variant) {
        'primary' => 'border-transparent bg-primary-100 text-primary-800',
        'secondary' => 'border-transparent bg-secondary-100 text-secondary-800',
        'danger' => 'border-transparent bg-danger-100 text-danger-800',
        'success' => 'border-transparent bg-success-100 text-success-800',
        'warning' => 'border-transparent bg-warning-100 text-warning-800',
        'outline' => 'text-text-base border-border-base',
        default => 'border-transparent bg-neutral-100 text-neutral-800',
    };
@endphp

<div {{ $attributes->merge(['class' => "$baseClasses $variantClasses"]) }}>
    {{ $slot }}
</div>