@extends('layouts.module')

@section('module-title', 'Investigation')
@section('module-icon')
    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M19.428 15.428a2 2 0 0 0-1.022-.547l-2.387-.477a6 6 0 0 0-3.86.517l-.318.158a6 6 0 0 1-3.86.517L6.05 15.21a2 2 0 0 0-1.806.547M8 4h8l-1 1v5.172a2 2 0 0 0 .586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 0 0 9 10.172V5L8 4z"/>
    </svg>
@endsection

@php $moduleName = 'Investigation'; @endphp

@section('breadcrumbs')
    <x-navigation.breadcrumb-item :href="route('module.show', ['module' => 'investigation'])">Investigation</x-navigation.breadcrumb-item>
    <x-navigation.breadcrumb-item>Dashboard</x-navigation.breadcrumb-item>
@endsection

@section('module-content')
    @php
        $periods = ['today' => 'Today', 'week' => 'This Week', 'month' => 'This Month', 'all' => 'All Time'];
    @endphp

    {{-- Page header --}}
    <div class="flex items-center justify-between mb-5">
        <div class="flex items-center gap-3">
            <x-ui.icon-chip tone="primary" size="sm" name="grid" />
            <h1 class="text-lg font-black text-base-content tracking-tight">Dashboard</h1>
        </div>
        <div class="dropdown dropdown-end">
            <div tabindex="0" role="button" class="btn btn-sm btn-ghost border border-base-300 gap-1.5 text-xs font-semibold">
                {{ $periods[$period] ?? 'Today' }}
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"/></svg>
            </div>
            <ul tabindex="0" class="dropdown-content menu bg-base-100 rounded-xl shadow-lg border border-base-200 w-40 p-1 mt-1 z-10">
                @foreach($periods as $key => $label)
                    <li>
                        <a href="{{ route('module.show', ['module' => 'investigation', 'period' => $key]) }}"
                           class="text-xs {{ $period === $key ? 'bg-primary/10 text-primary font-bold' : '' }}">
                            {{ $label }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    {{-- Two-column layout --}}
    <div class="grid grid-cols-1 lg:grid-cols-[1fr_360px] gap-5 pb-10">

        {{-- Left column --}}
        <div class="space-y-5">

            {{-- Test Performed / Bill Performed card --}}
            <div class="card bg-base-100 border border-base-200 shadow-sm rounded-2xl">
                <div class="card-body p-5 md:p-6">
                    <div class="flex flex-wrap items-center justify-between gap-4 mb-2">
                        <h3 class="font-extrabold text-[15px] text-base-content/80 tracking-tight" id="chart-card-title">Test Performed</h3>
                        <div class="flex gap-1 bg-base-200/50 p-1 rounded-[10px] border border-base-300/40">
                            <button data-chart="test" class="chart-toggle btn btn-sm h-8 min-h-0 border-none bg-base-100 font-bold text-xs shadow-sm text-base-content px-4 rounded-lg">Test Performed</button>
                            <button data-chart="bill" class="chart-toggle btn btn-sm h-8 min-h-0 btn-ghost border-none hover:bg-base-200 font-bold text-xs text-base-content/60 px-4 rounded-lg">Bill Performed</button>
                        </div>
                    </div>

                    {{-- Chart container --}}
                    <div class="relative w-full h-[300px] mt-2">
                        <div id="test-performed-chart" class="absolute inset-0"></div>
                    </div>
                </div>
            </div>

            {{-- TAT card --}}
            <div class="card bg-base-100 border border-base-200 shadow-sm rounded-2xl">
                <div class="card-body p-5 md:p-6">
                    <div class="flex items-center justify-between mb-1">
                        <h3 class="font-extrabold text-[15px] text-base-content/80 tracking-tight">TAT</h3>
                        <x-ui.button variant="ghost" size="xs" icon-only title="Refresh" onclick="window.location.reload()">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12a9 9 0 1 1-2.64-6.36M21 3v6h-6"/></svg>
                        </x-ui.button>
                    </div>
                    <div class="grid grid-cols-3 gap-3 mt-3">
                        <div class="border border-base-200 rounded-xl p-4 text-center">
                            <p class="text-[22px] font-black text-base-content leading-none tabular-nums">{{ $tatHours ?? '—' }}</p>
                            <p class="text-[10px] font-bold text-base-content/50 uppercase tracking-wider mt-1.5">Avg Hours</p>
                        </div>
                        <div class="border border-base-200 rounded-xl p-4 text-center">
                            <p class="text-[22px] font-black text-success leading-none tabular-nums">{{ collect($analyzerStatus)->firstWhere('name', 'Verified')['val'] ?? 0 }}</p>
                            <p class="text-[10px] font-bold text-base-content/50 uppercase tracking-wider mt-1.5">Verified</p>
                        </div>
                        <div class="border border-base-200 rounded-xl p-4 text-center">
                            <p class="text-[22px] font-black text-warning leading-none tabular-nums">{{ collect($analyzerStatus)->firstWhere('name', 'In Progress')['val'] ?? 0 }}</p>
                            <p class="text-[10px] font-bold text-base-content/50 uppercase tracking-wider mt-1.5">In Progress</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right column --}}
        <div class="space-y-5">
            {{-- Test Count Card --}}
            <div class="card bg-base-100 border border-base-200 shadow-sm h-fit rounded-2xl">
                <div class="card-body p-5 md:p-6">
                    <div class="flex items-center justify-between mb-5">
                        <div class="flex items-center gap-2.5">
                            <h3 class="font-extrabold text-[15px] text-base-content/80 tracking-tight">Test Count</h3>
                            <div class="dropdown dropdown-bottom">
                                <div tabindex="0" role="button" class="btn btn-xs h-7 min-h-0 btn-ghost border border-base-300 gap-1.5 font-bold text-xs text-base-content/60 rounded-md px-2.5">
                                    {{ $periods[$period] ?? 'All' }}
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 opacity-50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m6 9 6 6 6-6"/></svg>
                                </div>
                                <ul tabindex="0" class="dropdown-content menu bg-base-100 rounded-xl shadow-lg border border-base-200 w-40 p-1 mt-1 z-10">
                                    @foreach($periods as $key => $label)
                                        <li><a href="{{ route('module.show', ['module' => 'investigation', 'period' => $key]) }}" class="text-xs">{{ $label }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                        <div class="flex gap-1 bg-base-200/50 p-1 rounded-lg border border-base-300/40">
                            <button class="btn btn-xs h-7 min-h-0 border-none bg-base-100 font-bold text-xs shadow-sm text-base-content px-3 rounded-md">Test</button>
                            <button class="btn btn-xs h-7 min-h-0 btn-ghost border-none hover:bg-base-200 font-bold text-xs text-base-content/60 px-3 rounded-md" disabled>Profile</button>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3.5" id="test-count-grid">
                        @foreach($testCount as $item)
                            <div class="border border-base-200 rounded-xl p-4 shadow-sm bg-base-100 hover:border-base-300 transition-colors">
                                <h4 class="text-[11px] font-bold uppercase tracking-wider text-base-content/60 mb-2">{{ $item['name'] }}</h4>
                                <div class="flex items-center gap-2.5 mb-2">
                                    <span class="text-[22px] font-black text-base-content leading-none">{{ $item['val'] }}</span>
                                    <span class="text-[10px] font-bold text-base-content/40 uppercase tracking-wider">profiles</span>
                                </div>
                                <p class="text-[10px] font-semibold text-base-content/40">live in the catalog</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Analyzer Status Card --}}
            <div class="card bg-base-100 border border-base-200 shadow-sm rounded-2xl">
                <div class="card-body p-5 md:p-6">
                    <h3 class="font-extrabold text-[15px] text-base-content/80 tracking-tight mb-4">Analyzer Status</h3>
                    <div class="space-y-3">
                        @foreach($analyzerStatus as $a)
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <div class="w-2 h-2 rounded-full bg-{{ $a['tone'] }}"></div>
                                    <span class="text-xs font-bold text-base-content/70">{{ $a['name'] }}</span>
                                </div>
                                <span class="text-xs font-black tabular-nums">{{ $a['val'] }}</span>
                            </div>
                        @endforeach
                    </div>
                    <x-ui.button variant="outline" size="xs" block class="mt-5" href="{{ route('module.show', ['module' => 'investigation', 'submodule' => 'pathology']) }}">
                        Open Pathology Queue
                    </x-ui.button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    // Chart data from PHP (safe to inline — server-rendered)
    const _dashboardChartData = {
        test: {
            categories: {!! json_encode($chartData['categories']) !!},
            series: {!! json_encode($chartData['series']) !!}
        },
        bill: {
            categories: {!! json_encode($billChart['categories']) !!},
            series: {!! json_encode($billChart['series']) !!}
        }
    };

    window._investigationChart = window._investigationChart || null;

    function destroyDashboardChart() {
        if (window._investigationChart) {
            window._investigationChart.destroy();
            window._investigationChart = null;
        }
    }

    function renderDashboardChart(chartKey) {
        destroyDashboardChart();

        const wrapper = document.getElementById('test-performed-chart');
        if (!wrapper) return;

        wrapper.innerHTML = '';
        const canvas = document.createElement('canvas');
        canvas.id = 'test-performed-canvas';
        wrapper.appendChild(canvas);

        const data = _dashboardChartData[chartKey] || _dashboardChartData.test;
        const colors = ['#a0bdfa', '#fad390', '#32d4b4'];

        const datasets = data.series.map((s, i) => ({
            label: s.name,
            data: s.data,
            backgroundColor: colors[i] ?? colors[0],
            borderRadius: 4,
            borderSkipped: false,
            barPercentage: 0.65,
            categoryPercentage: 0.55,
        }));

        window._investigationChart = new Chart(canvas, {
            type: 'bar',
            data: { labels: data.categories, datasets },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: { duration: 500, easing: 'easeInOutQuart' },
                plugins: {
                    legend: {
                        position: 'bottom', align: 'center',
                        labels: { color: '#6b7280', font: { size: 11, weight: '600', family: 'inherit' }, boxWidth: 10, boxHeight: 10, borderRadius: 3, usePointStyle: true, pointStyle: 'circle', padding: 20 }
                    },
                    tooltip: {
                        backgroundColor: '#fff', titleColor: '#374151', bodyColor: '#6b7280', borderColor: '#e5e7eb', borderWidth: 1, padding: 10,
                        callbacks: { label: ctx => ` ${ctx.dataset.label}: ${ctx.parsed.y}` }
                    }
                },
                scales: {
                    x: { grid: { display: false }, border: { display: false }, ticks: { color: '#8a92a6', font: { size: 12, weight: '600', family: 'inherit' } } },
                    y: { min: 0, grid: { color: 'rgba(0,0,0,0.06)', drawBorder: false }, border: { display: false, dash: [4, 4] }, ticks: { color: '#8a92a6', font: { size: 11, weight: '600', family: 'inherit' }, maxTicksLimit: 8, stepSize: 20 } }
                }
            }
        });
    }

    function loadChartJs(callback) {
        if (window.Chart) { callback(); return; }
        const script = document.createElement('script');
        script.src = 'https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js';
        script.onload = callback;
        script.onerror = () => console.error('[Dashboard] Failed to load Chart.js');
        document.head.appendChild(script);
    }

    function initDashboardChart() {
        loadChartJs(() => renderDashboardChart('test'));
        wireChartToggles();
    }

    // Test Performed / Bill Performed toggle — swaps the dataset live.
    function wireChartToggles() {
        document.querySelectorAll('.chart-toggle').forEach(btn => {
            btn.addEventListener('click', () => {
                const key = btn.dataset.chart;
                document.querySelectorAll('.chart-toggle').forEach(b => {
                    const on = b === btn;
                    b.classList.toggle('bg-base-100', on);
                    b.classList.toggle('shadow-sm', on);
                    b.classList.toggle('text-base-content', on);
                    b.classList.toggle('btn-ghost', !on);
                    b.classList.toggle('text-base-content/60', !on);
                });
                const title = document.getElementById('chart-card-title');
                if (title) title.textContent = key === 'bill' ? 'Bill Performed' : 'Test Performed';
                renderDashboardChart(key);
            });
        });
    }

    document.addEventListener('DOMContentLoaded', initDashboardChart);
    document.addEventListener('livewire:navigate', destroyDashboardChart);
    document.addEventListener('livewire:navigated', initDashboardChart);
</script>
@endpush
