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