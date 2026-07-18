@props(['title' => null, 'description' => null, 'footer' => null])

<div {{ $attributes->merge(['class' => 'bg-bg-surface border border-border-base rounded-2xl shadow-soft overflow-hidden']) }}>
    @if($title || $description)
        <div class="px-6 py-5 border-b border-border-base">
            @if($title)
                <h3 class="text-lg font-semibold text-text-base">{{ $title }}</h3>
            @endif
            @if($description)
                <p class="mt-1 text-sm text-text-muted">{{ $description }}</p>
            @endif
        </div>
    @endif

    <div class="px-6 py-5">
        {{ $slot }}
    </div>

    @if($footer)
        <div class="px-6 py-4 bg-gray-50 dark:bg-black/20 border-t border-border-base flex items-center justify-between">
            {{ $footer }}
        </div>
    @endif
</div>
