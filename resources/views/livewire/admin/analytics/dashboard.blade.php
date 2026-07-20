<div>
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Analytics Dashboard</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400">Overview of platform performance and metrics.</p>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Students -->
        <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-indigo-100 dark:bg-indigo-900/50 text-indigo-600 dark:text-indigo-400">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Total Students</p>
                    <p class="text-2xl font-bold text-slate-800 dark:text-white">{{ number_format($stats['total_students']) }}</p>
                </div>
            </div>
        </div>

        <!-- Total Teachers -->
        <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-cyan-100 dark:bg-cyan-900/50 text-cyan-600 dark:text-cyan-400">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Total Teachers</p>
                    <p class="text-2xl font-bold text-slate-800 dark:text-white">{{ number_format($stats['total_teachers']) }}</p>
                </div>
            </div>
        </div>

        <!-- Total Revenue -->
        <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-emerald-100 dark:bg-emerald-900/50 text-emerald-600 dark:text-emerald-400">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Total Revenue</p>
                    <p class="text-2xl font-bold text-slate-800 dark:text-white">${{ number_format($stats['total_revenue'], 2) }}</p>
                </div>
            </div>
        </div>

        <!-- Monthly Sales -->
        <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-amber-100 dark:bg-amber-900/50 text-amber-600 dark:text-amber-400">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Sales This Month</p>
                    <p class="text-2xl font-bold text-slate-800 dark:text-white">${{ number_format($stats['monthly_sales'], 2) }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Revenue Chart -->
        <div class="col-span-1 lg:col-span-2 bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 p-6">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-semibold text-slate-800 dark:text-white">Revenue Overview</h2>
                <select wire:model.live="period" class="rounded-lg border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700 text-sm">
                    <option value="monthly">Monthly</option>
                    <option value="daily">Daily (Last 30 Days)</option>
                </select>
            </div>
            
            <div class="relative h-72 w-full" x-data="{
                init() {
                    let chart = new Chart(this.$refs.canvas, {
                        type: 'line',
                        data: {
                            labels: @js($revenueChart['labels']),
                            datasets: [{
                                label: 'Revenue ($)',
                                data: @js($revenueChart['data']),
                                borderColor: '#4f46e5',
                                backgroundColor: 'rgba(79, 70, 229, 0.1)',
                                fill: true,
                                tension: 0.4
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                        }
                    });

                    Livewire.on('chart-updated', () => {
                        chart.data.labels = @js($revenueChart['labels']);
                        chart.data.datasets[0].data = @js($revenueChart['data']);
                        chart.update();
                    });
                }
            }">
                <canvas x-ref="canvas"></canvas>
            </div>
        </div>

        <!-- Completion Stats -->
        <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 p-6">
            <h2 class="text-lg font-semibold text-slate-800 dark:text-white mb-4">Course Completion</h2>
            
            <div class="relative h-64 w-full flex justify-center" x-data="{
                init() {
                    new Chart(this.$refs.pie, {
                        type: 'doughnut',
                        data: {
                            labels: @js($courseCompletion['labels']),
                            datasets: [{
                                data: @js($courseCompletion['data']),
                                backgroundColor: ['#10b981', '#f59e0b'],
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                        }
                    });
                }
            }">
                <canvas x-ref="pie"></canvas>
            </div>
            
            <div class="mt-4 text-center">
                <p class="text-sm text-slate-500 dark:text-slate-400">Overall Completion Rate</p>
                <p class="text-3xl font-bold text-emerald-600">{{ $stats['course_completion_rate'] }}%</p>
            </div>
        </div>
    </div>
    
    <!-- Alpine requires Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</div>
