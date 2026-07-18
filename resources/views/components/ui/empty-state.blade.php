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