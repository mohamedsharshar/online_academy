<div
    x-data="{ show: false, message: '', type: 'success' }"
    x-init="
        @if(session()->has('success'))
            setTimeout(() => { $dispatch('notify', { message: '{{ session('success') }}', type: 'success' }) }, 100);
        @endif
        @if(session()->has('error'))
            setTimeout(() => { $dispatch('notify', { message: '{{ session('error') }}', type: 'error' }) }, 100);
        @endif
    "
    x-on:notify.window="let data = $event.detail.message ? $event.detail : $event.detail[0]; show = true; message = data.message; type = data.type; setTimeout(() => { show = false }, 4000)"
    x-show="show"
    x-transition:enter="transition ease-out duration-300 transform"
    x-transition:enter-start="opacity-0 translate-y-8 sm:translate-y-0 sm:-translate-x-8"
    x-transition:enter-end="opacity-100 translate-y-0 sm:translate-x-0"
    x-transition:leave="transition ease-in duration-200 transform"
    x-transition:leave-start="opacity-100 translate-y-0 sm:translate-x-0"
    x-transition:leave-end="opacity-0 translate-y-8 sm:translate-y-0 sm:-translate-x-8"
    class="fixed bottom-6 left-6 z-[99999] flex items-center w-full max-w-sm p-4 space-x-4 bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700 rounded-2xl shadow-2xl"
    style="display: none;"
    dir="rtl"
>
    <!-- Icon -->
    <div class="flex-shrink-0 w-12 h-12 rounded-xl flex items-center justify-center text-xl ml-4"
         :class="{
             'bg-green-100 text-green-500 dark:bg-green-500/20': type === 'success',
             'bg-red-100 text-red-500 dark:bg-red-500/20': type === 'error',
             'bg-orange-100 text-orange-500 dark:bg-orange-500/20': type === 'warning',
             'bg-blue-100 text-blue-500 dark:bg-blue-500/20': type === 'info'
         }"
    >
        <template x-if="type === 'success'">
            <i class="fa-solid fa-circle-check"></i>
        </template>
        <template x-if="type === 'error'">
            <i class="fa-solid fa-circle-xmark"></i>
        </template>
        <template x-if="type === 'warning'">
            <i class="fa-solid fa-triangle-exclamation"></i>
        </template>
        <template x-if="type === 'info'">
            <i class="fa-solid fa-circle-info"></i>
        </template>
    </div>
    
    <!-- Message -->
    <div class="flex-1">
        <p class="text-sm font-bold text-slate-800 dark:text-white leading-relaxed" x-text="message"></p>
    </div>
    
    <!-- Close Button -->
    <button type="button" @click="show = false" class="flex-shrink-0 text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 transition-colors p-2 rounded-lg hover:bg-slate-50 dark:hover:bg-slate-700 mr-2">
        <i class="fa-solid fa-xmark text-lg"></i>
    </button>
</div>