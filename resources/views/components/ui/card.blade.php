@props(['hover' => false, 'glass' => false])

@php
    $baseClasses = 'rounded-2xl border overflow-hidden transition-all duration-300';
    $styleClasses = $glass ? 'glass-card' : 'bg-bg-surface border-border-base shadow-sm';
    $hoverClasses = $hover ? 'hover:shadow-md hover:border-primary-200 dark:hover:border-primary-900' : '';
@endphp

<div {{ $attributes->merge(['class' => "$baseClasses $styleClasses $hoverClasses"]) }}>
    {{ $slot }}
</div>