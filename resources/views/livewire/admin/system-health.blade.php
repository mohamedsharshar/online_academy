<div>
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white flex items-center gap-2">
                <svg class="w-6 h-6 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                Security & System Health
            </h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Real-time monitoring of infrastructure and security audit logs.</p>
        </div>
        <div class="mt-4 sm:mt-0">
            <button wire:click="refreshMetrics" class="inline-flex items-center px-4 py-2 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg text-sm font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors shadow-sm">
                <svg wire:loading.class="animate-spin" class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                Refresh Metrics
            </button>
        </div>
    </div>

    <!-- Health Metrics Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
        @foreach($healthMetrics as $key => $metric)
            @php
                $colors = [
                    'ok' => 'bg-emerald-50 border-emerald-200 text-emerald-700 dark:bg-emerald-900/20 dark:border-emerald-800 dark:text-emerald-400',
                    'warning' => 'bg-amber-50 border-amber-200 text-amber-700 dark:bg-amber-900/20 dark:border-amber-800 dark:text-amber-400',
                    'critical' => 'bg-rose-50 border-rose-200 text-rose-700 dark:bg-rose-900/20 dark:border-rose-800 dark:text-rose-400',
                ];
                $color = $colors[$metric['status']] ?? $colors['warning'];
                $icon = $metric['status'] === 'ok' ? 'M5 13l4 4L19 7' : 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z';
            @endphp
            <div class="rounded-xl border p-4 flex flex-col {{ $color }}">
                <div class="flex justify-between items-start mb-2">
                    <h3 class="font-bold capitalize text-sm">{{ $key }}</h3>
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $icon }}"></path></svg>
                </div>
                <p class="text-xs font-medium opacity-80 mb-1">Status: <span class="uppercase font-bold">{{ $metric['status'] }}</span></p>
                <p class="text-xs opacity-90">{{ $metric['message'] }}</p>
                @if(isset($metric['latency']))
                    <p class="text-xs opacity-70 mt-auto pt-2">{{ $metric['latency'] }} latency</p>
                @endif
            </div>
        @endforeach
    </div>

    <!-- Security Logs Table -->
    <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden">
        <div class="p-4 sm:p-5 border-b border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/50">
            <h2 class="text-lg font-semibold text-slate-800 dark:text-white">Recent Security Audit Logs</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600 dark:text-slate-400">
                <thead class="bg-slate-50 dark:bg-slate-900/50 text-slate-700 dark:text-slate-300 border-b border-slate-200 dark:border-slate-700">
                    <tr>
                        <th class="px-6 py-4 font-medium">Timestamp</th>
                        <th class="px-6 py-4 font-medium">User</th>
                        <th class="px-6 py-4 font-medium">Action</th>
                        <th class="px-6 py-4 font-medium">IP Address</th>
                        <th class="px-6 py-4 font-medium">Client Info</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                    @forelse($recentLogs as $log)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap text-xs font-mono text-slate-500">{{ $log->created_at->format('Y-m-d H:i:s') }}</td>
                            <td class="px-6 py-4 font-medium text-slate-900 dark:text-white">
                                {{ $log->user->name ?? 'System / Guest' }}
                            </td>
                            <td class="px-6 py-4 font-medium {{ str_contains(strtolower($log->action), 'failed') ? 'text-rose-600 dark:text-rose-400' : 'text-slate-700 dark:text-slate-300' }}">
                                {{ $log->action }}
                            </td>
                            <td class="px-6 py-4 font-mono text-xs">{{ $log->ip ?? 'N/A' }}</td>
                            <td class="px-6 py-4 text-xs">
                                <div class="flex items-center gap-2">
                                    <span class="px-2 py-0.5 rounded bg-slate-100 dark:bg-slate-700">{{ $log->device ?? 'Unknown' }}</span>
                                    <span class="px-2 py-0.5 rounded bg-slate-100 dark:bg-slate-700">{{ $log->browser ?? 'Unknown' }}</span>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-slate-500 dark:text-slate-400">
                                No recent activity logs found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
