<x-app-layout>
    <x-slot name="title">{{ __('Dashboard') }}</x-slot>

    <!-- ApexCharts JS -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

    <!-- Stat Cards -->
    <div class="grid grid-4 mb-6">
        <div class="card">
            <div style="background:rgba(99,102,241,0.1); width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center; margin-bottom: 1rem;">
                <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="var(--primary)"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
            </div>
            <div style="color: var(--text-muted); font-size: 0.8rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">{{ __('Total Projects') }}</div>
            <div style="font-size: 2rem; font-weight: 700; margin: 0.25rem 0;">{{ $totalProjects }}</div>
            <div style="font-size: 0.75rem; color: #71717a;">{{ $activeProjects }} {{ __('active') }}</div>
        </div>

        <div class="card">
            <div style="background:rgba(34,197,94,0.1); width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center; margin-bottom: 1rem;">
                <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="#4ade80"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div style="color: var(--text-muted); font-size: 0.8rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">{{ __('Total Earnings') }}</div>
            <div style="font-size: 2rem; font-weight: 700; margin: 0.25rem 0; color: #4ade80;">${{ number_format($totalEarnings, 2) }}</div>
            <div style="font-size: 0.75rem; color: #166534;">{{ __('Paid') }}</div>
        </div>

        <div class="card">
            <div style="background:rgba(234,179,8,0.1); width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center; margin-bottom: 1rem;">
                <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="#fbbf24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </div>
            <div style="color: var(--text-muted); font-size: 0.8rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">{{ __('Pending Invoices') }}</div>
            <div style="font-size: 2rem; font-weight: 700; margin: 0.25rem 0; color: #fbbf24;">{{ $pendingInvoices }}</div>
            <div style="font-size: 0.75rem; color: #854d0e;">{{ __('Due') }}</div>
        </div>

        <div class="card">
            <div style="background:rgba(239,68,68,0.1); width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center; margin-bottom: 1rem;">
                <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="#f87171"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            </div>
            <div style="color: var(--text-muted); font-size: 0.8rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">{{ __('Total Expenses') }}</div>
            <div style="font-size: 2rem; font-weight: 700; margin: 0.25rem 0; color: #f87171;">${{ number_format($totalExpenses, 2) }}</div>
            <div style="font-size: 0.75rem; color: #991b1b;">{{ __('Total') }}</div>
        </div>
    </div>

    <!-- Analytics Chart -->
    <div class="card mb-6">
        <h3 style="font-size: 1.1rem; font-weight: 600; margin-bottom: 1.5rem;">{{ __('Revenue Overview (Last 6 Months)') }}</h3>
        <div id="revenue-chart"></div>
    </div>

    <div style="display: grid; grid-template-columns: 3fr 2fr; gap: 2rem;">
        <!-- Recent Projects -->
        <div class="card">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.5rem;">
                <h3 style="font-size: 1.1rem; font-weight: 600;">{{ __('Recent Projects') }}</h3>
                <a href="{{ route('projects.index') }}" class="btn btn-secondary" style="font-size: 0.75rem; padding: 0.4rem 0.8rem;">{{ __('View All') }}</a>
            </div>
            @forelse($recentProjects as $project)
                <div style="padding: 1rem 0; {{ !$loop->last ? 'border-bottom: 1px solid var(--border);' : '' }} display: flex; align-items: center; justify-content: space-between;">
                    <div>
                        <a href="{{ route('projects.show', $project) }}" style="color: var(--text-main); font-size: 0.95rem; font-weight: 500; text-decoration: none; display: block; margin-bottom: 0.25rem;">
                            {{ $project->title }}
                        </a>
                        <div style="font-size: 0.8rem; color: var(--text-muted);">{{ $project->client->name ?? '—' }}</div>
                    </div>
                    <span class="badge">{{ ucfirst(str_replace('_', ' ', $project->status)) }}</span>
                </div>
            @empty
                <p style="color: var(--text-muted); font-size: 0.9rem; padding: 1rem 0;">{{ __('No projects yet.') }}</p>
            @endforelse
        </div>

        <!-- Recent Expenses -->
        <div class="card">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.5rem;">
                <h3 style="font-size: 1.1rem; font-weight: 600;">{{ __('Recent Expenses') }}</h3>
                <a href="{{ route('expenses.index') }}" class="btn btn-secondary" style="font-size: 0.75rem; padding: 0.4rem 0.8rem;">{{ __('View All') }}</a>
            </div>
            @forelse($recentExpenses as $expense)
                <div style="padding: 1rem 0; {{ !$loop->last ? 'border-bottom: 1px solid var(--border);' : '' }} display: flex; align-items: center; justify-content: space-between;">
                    <div>
                        <p style="color: var(--text-main); font-size: 0.9rem; font-weight: 500;">{{ $expense->category }}</p>
                        <p style="font-size: 0.8rem; color: var(--text-muted); margin-top: 0.2rem;">{{ $expense->date->format('M d, Y') }}</p>
                    </div>
                    <span style="color: #f87171; font-weight: 600; font-size: 0.95rem;">${{ number_format($expense->amount, 2) }}</span>
                </div>
            @empty
                <p style="color: var(--text-muted); font-size: 0.9rem; padding: 1rem 0;">{{ __('No expenses yet.') }}</p>
            @endforelse
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const revenueData = @json($monthlyRevenue);
            
            const options = {
                series: [{
                    name: 'Revenue',
                    data: revenueData.map(item => item.amount)
                }],
                chart: {
                    type: 'area',
                    height: 350,
                    toolbar: { show: false },
                    backgroundColor: 'transparent',
                    foreColor: '#71717a'
                },
                colors: ['#6366f1'],
                stroke: { curve: 'smooth', width: 2 },
                fill: {
                    type: 'gradient',
                    gradient: {
                        shadeIntensity: 1,
                        opacityFrom: 0.4,
                        opacityTo: 0.1,
                        stops: [0, 90, 100]
                    }
                },
                grid: {
                    borderColor: 'rgba(255,255,255,0.05)',
                    strokeDashArray: 3,
                    padding: { left: 20, right: 20 }
                },
                xaxis: {
                    categories: revenueData.map(item => item.month),
                    axisBorder: { show: false },
                    axisTicks: { show: false }
                },
                yaxis: {
                    labels: {
                        formatter: function (value) { return "$" + value; }
                    }
                },
                tooltip: { theme: 'dark' }
            };

            const chart = new ApexCharts(document.querySelector("#revenue-chart"), options);
            chart.render();
        });
    </script>
</x-app-layout>
