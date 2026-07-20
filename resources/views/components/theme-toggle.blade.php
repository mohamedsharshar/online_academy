@props(['type' => 'admin'])

<div x-data="{ 
        isDark: localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches),
        toggleTheme() {
            this.isDark = !this.isDark;
            localStorage.setItem('theme', this.isDark ? 'dark' : 'light');
            if (this.isDark) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        }
    }"
    @storage.window="if ($event.key === 'theme') { 
        this.isDark = $event.newValue === 'dark'; 
        if (this.isDark) {
            document.documentElement.classList.add('dark');
            document.documentElement.classList.remove('light');
        } else {
            document.documentElement.classList.remove('dark');
            document.documentElement.classList.add('light');
        }
    }">
    
    @if($type === 'admin')
        {{-- Admin / Default Toggle Style --}}
        <button @click="toggleTheme()" 
                class="p-2 text-slate-400 hover:text-slate-500 dark:hover:text-slate-300 rounded-lg focus:outline-none transition-colors relative"
                aria-label="Toggle Theme">
            <span x-show="!isDark">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>
            </span>
            <span x-show="isDark" style="display: none;">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5"><circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/></svg>
            </span>
        </button>
    @else
        {{-- Marketing Pill Style (Like sahaba-edu.com) --}}
        <button @click="toggleTheme()"
                class="relative flex items-center gap-1 p-1 rounded-full border border-slate-200 dark:border-slate-700 bg-slate-100 dark:bg-slate-800 hover:border-sky-400 transition-all duration-200 focus:outline-none"
                aria-label="Toggle Theme">
            {{-- Sun icon --}}
            <span class="flex items-center justify-center w-6 h-6 rounded-full transition-all duration-200"
                  :class="!isDark ? 'bg-white text-amber-500 shadow-sm' : 'text-slate-400'">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-3.5 h-3.5"><circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/></svg>
            </span>
            {{-- Moon icon --}}
            <span class="flex items-center justify-center w-6 h-6 rounded-full transition-all duration-200"
                  :class="isDark ? 'bg-slate-600 text-sky-300 shadow-sm' : 'text-slate-400'">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-3.5 h-3.5"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>
            </span>
        </button>
    @endif
</div>
