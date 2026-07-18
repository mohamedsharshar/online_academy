<?php

$uiPath = __DIR__ . '/resources/views/components/ui';

if (!is_dir($uiPath)) {
    mkdir($uiPath, 0755, true);
}

$components = [

    // --- BUTTON COMPONENTS ---
    'button' => <<<'HTML'
@props([
    'variant' => 'primary', // primary, secondary, outline, ghost, danger, success, warning
    'size' => 'md', // sm, md, lg, icon
    'disabled' => false,
    'loading' => false,
    'type' => 'button'
])

@php
    $baseClasses = 'inline-flex items-center justify-center font-medium transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 dark:focus:ring-offset-bg-surface';
    
    $sizeClasses = match($size) {
        'sm' => 'px-3 py-1.5 text-sm rounded-lg',
        'md' => 'px-4 py-2 text-sm rounded-xl',
        'lg' => 'px-6 py-3 text-base rounded-xl',
        'icon' => 'p-2 rounded-xl',
        default => 'px-4 py-2 text-sm rounded-xl',
    };

    $variantClasses = match($variant) {
        'primary' => 'bg-primary-600 hover:bg-primary-700 text-white shadow-sm focus:ring-primary-500',
        'secondary' => 'bg-secondary-100 text-secondary-900 hover:bg-secondary-200 dark:bg-secondary-900 dark:text-secondary-100 dark:hover:bg-secondary-800 focus:ring-secondary-500',
        'outline' => 'border border-border-base bg-transparent hover:bg-neutral-50 dark:hover:bg-neutral-800 text-text-base focus:ring-neutral-500',
        'ghost' => 'bg-transparent hover:bg-neutral-100 dark:hover:bg-neutral-800 text-text-muted hover:text-text-base focus:ring-neutral-500',
        'danger' => 'bg-danger-600 hover:bg-danger-700 text-white shadow-sm focus:ring-danger-500',
        'success' => 'bg-success-600 hover:bg-success-700 text-white shadow-sm focus:ring-success-500',
        'warning' => 'bg-warning-500 hover:bg-warning-600 text-white shadow-sm focus:ring-warning-500',
        default => 'bg-primary-600 hover:bg-primary-700 text-white shadow-sm focus:ring-primary-500',
    };

    if ($disabled || $loading) {
        $variantClasses .= ' opacity-60 cursor-not-allowed';
    }
@endphp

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
HTML,

    // --- CARD COMPONENT ---
    'card' => <<<'HTML'
@props(['hover' => false, 'glass' => false])

@php
    $baseClasses = 'rounded-2xl border overflow-hidden transition-all duration-300';
    $styleClasses = $glass ? 'glass-card' : 'bg-bg-surface border-border-base shadow-sm';
    $hoverClasses = $hover ? 'hover:shadow-md hover:border-primary-200 dark:hover:border-primary-900' : '';
@endphp

<div {{ $attributes->merge(['class' => "$baseClasses $styleClasses $hoverClasses"]) }}>
    {{ $slot }}
</div>
HTML,

    // --- INPUT COMPONENT ---
    'input' => <<<'HTML'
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
HTML,

    // --- BADGE COMPONENT ---
    'badge' => <<<'HTML'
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
HTML,

    // --- TOAST COMPONENT (AlpineJS + Livewire Hook) ---
    'toast' => <<<'HTML'
<div
    x-data="{ show: false, message: '', type: 'success' }"
    x-on:notify.window="show = true; message = $event.detail.message; type = $event.detail.type; setTimeout(() => { show = false }, 3000)"
    x-show="show"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:translate-x-2"
    x-transition:enter-end="opacity-100 translate-y-0 sm:translate-x-0"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100 translate-y-0 sm:translate-x-0"
    x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:translate-x-2"
    class="fixed bottom-4 right-4 z-50 flex items-center w-full max-w-xs p-4 space-x-3 bg-bg-elevated border border-border-base rounded-xl shadow-floating dark:text-text-base"
    style="display: none;"
>
    <div class="inline-flex items-center justify-center flex-shrink-0 w-8 h-8 rounded-lg"
         :class="{
             'bg-success-100 text-success-500 dark:bg-success-800 dark:text-success-200': type === 'success',
             'bg-danger-100 text-danger-500 dark:bg-danger-800 dark:text-danger-200': type === 'error',
             'bg-warning-100 text-warning-500 dark:bg-warning-800 dark:text-warning-200': type === 'warning',
             'bg-info-100 text-info-500 dark:bg-info-800 dark:text-info-200': type === 'info'
         }"
    >
        <template x-if="type === 'success'">
            <i data-lucide="check-circle" class="w-5 h-5"></i>
        </template>
        <template x-if="type === 'error'">
            <i data-lucide="alert-circle" class="w-5 h-5"></i>
        </template>
        <template x-if="type === 'warning'">
            <i data-lucide="alert-triangle" class="w-5 h-5"></i>
        </template>
        <template x-if="type === 'info'">
            <i data-lucide="info" class="w-5 h-5"></i>
        </template>
    </div>
    <div class="ml-3 text-sm font-medium" x-text="message"></div>
    <button type="button" @click="show = false" class="ml-auto -mx-1.5 -my-1.5 bg-bg-elevated text-text-muted hover:text-text-base rounded-lg focus:ring-2 focus:ring-neutral-300 p-1.5 inline-flex h-8 w-8 dark:hover:text-white">
        <i data-lucide="x" class="w-4 h-4"></i>
    </button>
</div>
HTML,

    // --- EMPTY STATE COMPONENT ---
    'empty-state' => <<<'HTML'
@props(['icon' => 'folder-open', 'title', 'description', 'action' => null])

<div class="flex flex-col items-center justify-center p-12 text-center rounded-2xl border border-dashed border-border-base bg-bg-base/50">
    <div class="flex items-center justify-center w-16 h-16 rounded-full bg-primary-50 dark:bg-primary-900/20 text-primary-600 dark:text-primary-400 mb-4">
        <i data-lucide="{{ $icon }}" class="w-8 h-8"></i>
    </div>
    <h3 class="text-lg font-semibold text-text-base mb-1">{{ $title }}</h3>
    <p class="text-sm text-text-muted max-w-sm mx-auto">{{ $description }}</p>
    
    @if($action)
        <div class="mt-6">
            {{ $action }}
        </div>
    @endif
</div>
HTML,

    // --- SKELETON COMPONENT ---
    'skeleton' => <<<'HTML'
<div {{ $attributes->merge(['class' => 'animate-pulse bg-neutral-200 dark:bg-neutral-800 rounded-md']) }}></div>
HTML,

];

foreach ($components as $name => $content) {
    file_put_contents("$uiPath/$name.blade.php", $content);
}

echo "Core Design System Components generated inside resources/views/components/ui/ \n";
