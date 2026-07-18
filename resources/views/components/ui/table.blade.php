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