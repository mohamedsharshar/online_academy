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