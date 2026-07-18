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