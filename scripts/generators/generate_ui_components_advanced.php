<?php

$uiPath = __DIR__ . '/resources/views/components/ui';

$components = [

    // --- AVATAR COMPONENT ---
    'avatar' => <<<'HTML'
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
HTML,

    // --- TABLE COMPONENT ---
    'table' => <<<'HTML'
<div class="w-full overflow-x-auto border border-border-base rounded-2xl bg-bg-surface shadow-sm">
    <table class="w-full text-sm text-left whitespace-nowrap">
        <thead class="text-xs text-text-muted uppercase bg-bg-base/50 border-b border-border-base">
            {{ $head }}
        </thead>
        <tbody class="divide-y divide-border-base">
            {{ $slot }}
        </tbody>
    </table>
</div>
HTML,

    // --- MODAL COMPONENT (Alpine.js) ---
    'modal' => <<<'HTML'
@props(['id', 'title' => ''])

<div x-data="{ open: false }" 
     @keydown.escape.window="open = false" 
     @open-modal.window="if ($event.detail === '{{ $id }}') open = true" 
     @close-modal.window="if ($event.detail === '{{ $id }}') open = false" 
     class="relative z-50" 
     aria-labelledby="modal-title" 
     role="dialog" 
     aria-modal="true" 
     style="display: none;" 
     x-show="open">
    
    <div x-show="open" x-transition.opacity class="fixed inset-0 bg-neutral-900/40 backdrop-blur-sm transition-opacity"></div>
    
    <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
        <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
            <div x-show="open" 
                 @click.away="open = false"
                 x-transition:enter="ease-out duration-300" 
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                 x-transition:leave="ease-in duration-200" 
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" 
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                 class="relative transform overflow-hidden rounded-2xl bg-bg-surface text-left shadow-modal transition-all sm:my-8 sm:w-full sm:max-w-lg border border-border-base">
                
                @if($title)
                <div class="px-6 py-4 border-b border-border-base flex justify-between items-center">
                    <h3 class="text-lg font-semibold text-text-base" id="modal-title">{{ $title }}</h3>
                    <button @click="open = false" class="text-text-muted hover:text-text-base transition-colors">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>
                @endif
                
                <div class="px-6 py-4 text-text-base">
                    {{ $slot }}
                </div>
                
                @if(isset($footer))
                <div class="px-6 py-4 bg-bg-base/50 border-t border-border-base sm:flex sm:flex-row-reverse sm:px-6">
                    {{ $footer }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
HTML,

    // --- COURSE CARD COMPONENT ---
    'course-card' => <<<'HTML'
@props(['title', 'image', 'category', 'price', 'rating' => 0, 'reviews' => 0])

<x-ui.card hover="true" class="flex flex-col h-full group">
    <div class="relative w-full h-48 overflow-hidden bg-neutral-100 dark:bg-neutral-800">
        @if($image)
            <img src="{{ $image }}" alt="{{ $title }}" class="object-cover w-full h-full transition-transform duration-500 group-hover:scale-105">
        @else
            <div class="flex items-center justify-center w-full h-full text-neutral-400">
                <i data-lucide="image" class="w-8 h-8"></i>
            </div>
        @endif
        <div class="absolute top-3 right-3">
            <x-ui.badge variant="neutral" class="bg-white/90 dark:bg-black/80 backdrop-blur-md">{{ $category }}</x-ui.badge>
        </div>
    </div>
    <div class="p-5 flex flex-col flex-grow">
        <h4 class="text-lg font-bold text-text-base mb-2 line-clamp-2">{{ $title }}</h4>
        <div class="flex items-center space-x-1 mb-4">
            <i data-lucide="star" class="w-4 h-4 text-warning-500 fill-warning-500"></i>
            <span class="text-sm font-medium text-text-base">{{ number_format($rating, 1) }}</span>
            <span class="text-sm text-text-muted">({{ $reviews }})</span>
        </div>
        <div class="mt-auto flex items-center justify-between">
            <span class="text-xl font-bold text-primary-600 dark:text-primary-400">${{ number_format($price, 2) }}</span>
            <x-ui.button variant="primary" size="sm">Enroll</x-ui.button>
        </div>
    </div>
</x-ui.card>
HTML,

];

foreach ($components as $name => $content) {
    file_put_contents("$uiPath/$name.blade.php", $content);
}

echo "Advanced UI Components generated successfully.\n";
