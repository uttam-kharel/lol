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
    {{-- Page header --}}
    <div class="flex items-center justify-between mb-5">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-lg bg-primary flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-primary-content" viewBox="0 0 24 24" fill="currentColor">
                    <rect x="3" y="3" width="4" height="4" rx="0.5"/>
                    <rect x="10" y="3" width="4" height="4" rx="0.5"/>
                    <rect x="17" y="3" width="4" height="4" rx="0.5"/>
                    <rect x="3" y="10" width="4" height="4" rx="0.5"/>
                    <rect x="10" y="10" width="4" height="4" rx="0.5"/>
                    <rect x="17" y="10" width="4" height="4" rx="0.5"/>
                    <rect x="3" y="17" width="4" height="4" rx="0.5"/>
                    <rect x="10" y="17" width="4" height="4" rx="0.5"/>
                    <rect x="17" y="17" width="4" height="4" rx="0.5"/>
                </svg>
            </div>
            <h1 class="text-lg font-black text-base-content tracking-tight">Dashboard</h1>
        </div>
        <div class="dropdown dropdown-end">
            <div tabindex="0" role="button" class="btn btn-sm btn-ghost border border-base-300 gap-1.5 text-xs font-semibold">
                Today
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"/></svg>
            </div>
            <ul tabindex="0" class="dropdown-content menu bg-base-100 rounded-xl shadow-lg border border-base-200 w-40 p-1 mt-1 z-10">
                <li><a class="text-xs">Today</a></li>
                <li><a class="text-xs">This Week</a></li>
                <li><a class="text-xs">This Month</a></li>
            </ul>
        </div>
    </div>

    {{-- Two-column layout --}}
    <div class="grid grid-cols-1 lg:grid-cols-[1fr_360px] gap-5 pb-10">

        {{-- Left column --}}
        <div class="space-y-5">

            {{-- Test Performed card --}}
            <div class="card bg-base-100 border border-base-200 shadow-sm rounded-2xl">
                <div class="card-body p-5 md:p-6">
                    <div class="flex flex-wrap items-center justify-between gap-4 mb-2">
                        <h3 class="font-extrabold text-[15px] text-base-content/80 tracking-tight">Test Performed</h3>
                        <div class="flex gap-1 bg-base-200/50 p-1 rounded-[10px] border border-base-300/40">
                            <button class="btn btn-sm h-8 min-h-0 border-none bg-base-100 font-bold text-xs shadow-sm text-base-content px-4 rounded-lg">Test Performed</button>
                            <button class="btn btn-sm h-8 min-h-0 btn-ghost border-none hover:bg-base-200 font-bold text-xs text-base-content/60 px-4 rounded-lg">Bill Performed</button>
                        </div>
                    </div>

                    {{-- Chart container --}}
                    <div class="relative w-full h-[300px] mt-2">
                        <div id="test-performed-chart" class="absolute inset-0"></div>
                    </div>
                </div>
            </div>

            {{-- TAT card --}}
            <div class="card bg-base-100 border border-base-200 shadow-sm rounded-2xl min-h-[160px]">
                <div class="card-body p-5 md:p-6">
                    <div class="flex items-center justify-between">
                        <h3 class="font-extrabold text-[15px] text-base-content/80 tracking-tight">TAT</h3>
                        <button class="btn btn-ghost btn-sm btn-square text-base-content/40 border border-base-200 hover:border-base-300 rounded-lg shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 3h6v6M9 21H3v-6M21 3l-7 7M3 21l7-7"/></svg>
                        </button>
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
                                    All
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 opacity-50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m6 9 6 6 6-6"/></svg>
                                </div>
                            </div>
                        </div>
                        <div class="flex gap-1 bg-base-200/50 p-1 rounded-lg border border-base-300/40">
                            <button class="btn btn-xs h-7 min-h-0 border-none bg-base-100 font-bold text-xs shadow-sm text-base-content px-3 rounded-md">Test</button>
                            <button class="btn btn-xs h-7 min-h-0 btn-ghost border-none hover:bg-base-200 font-bold text-xs text-base-content/60 px-3 rounded-md">Profile</button>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3.5">
                        @foreach($testCount as $item)
                            <div class="border border-base-200 rounded-xl p-4 shadow-sm bg-base-100 hover:border-base-300 transition-colors">
                                <h4 class="text-[11px] font-bold uppercase tracking-wider text-base-content/60 mb-2">{{ $item['name'] }}</h4>
                                <div class="flex items-center gap-2.5 mb-2">
                                    <span class="text-[22px] font-black text-base-content leading-none">{{ $item['val'] }}</span>
                                    <span class="badge {{ str_contains($item['trend'], '-') ? 'badge-error' : 'badge-success' }} badge-sm {{ str_contains($item['trend'], '-') ? 'bg-error/10' : 'bg-success/10' }} {{ str_contains($item['trend'], '-') ? 'text-error' : 'text-success' }} font-bold gap-1 px-2 py-2.5 text-[10px]">
                                        @if(str_contains($item['trend'], '-'))
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M19 12l-7 7-7-7"/></svg>
                                        @else
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M12 19V5M5 12l7-7 7 7"/></svg>
                                        @endif
                                        {{ $item['trend'] }}
                                    </span>
                                </div>
                                <p class="text-[10px] font-semibold text-base-content/40">vs Last 24 hrs</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Analyzer Status Card --}}
            <div class="card bg-base-100 border border-base-200 shadow-sm rounded-2xl min-h-[160px]">
                <div class="card-body p-5 md:p-6">
                    <h3 class="font-extrabold text-[15px] text-base-content/80 tracking-tight">Analyzer Status</h3>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    // Chart data from PHP (safe to inline — server-rendered)
    const _dashboardChartData = {
        categories: {!! json_encode($chartData['categories']) !!},
        series: {!! json_encode($chartData['series']) !!}
    };

    // Holds the Chart.js instance so we can destroy it cleanly
    window._investigationChart = window._investigationChart || null;

    function destroyDashboardChart() {
        if (window._investigationChart) {
            window._investigationChart.destroy();
            window._investigationChart = null;
        }
    }

    function renderDashboardChart() {
        destroyDashboardChart();

        const wrapper = document.getElementById('test-performed-chart');
        if (!wrapper) return;

        // Clear the wrapper and create a fresh <canvas>
        wrapper.innerHTML = '';
        const canvas = document.createElement('canvas');
        canvas.id = 'test-performed-canvas';
        wrapper.appendChild(canvas);

        const colors = ['#a0bdfa', '#fad390', '#32d4b4'];

        const datasets = _dashboardChartData.series.map((s, i) => ({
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
            data: {
                labels: _dashboardChartData.categories,
                datasets: datasets
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: { duration: 700, easing: 'easeInOutQuart' },
                plugins: {
                    legend: {
                        position: 'bottom',
                        align: 'center',
                        labels: {
                            color: '#6b7280',
                            font: { size: 11, weight: '600', family: 'inherit' },
                            boxWidth: 10,
                            boxHeight: 10,
                            borderRadius: 3,
                            usePointStyle: true,
                            pointStyle: 'circle',
                            padding: 20
                        }
                    },
                    tooltip: {
                        backgroundColor: '#fff',
                        titleColor: '#374151',
                        bodyColor: '#6b7280',
                        borderColor: '#e5e7eb',
                        borderWidth: 1,
                        padding: 10,
                        callbacks: {
                            label: ctx => ` ${ctx.dataset.label}: ${ctx.parsed.y}`
                        }
                    },
                    datalabels: false
                },
                scales: {
                    x: {
                        grid: { display: false },
                        border: { display: false },
                        ticks: {
                            color: '#8a92a6',
                            font: { size: 12, weight: '600', family: 'inherit' }
                        }
                    },
                    y: {
                        min: 0,
                        grid: {
                            color: 'rgba(0,0,0,0.06)',
                            drawBorder: false
                        },
                        border: { display: false, dash: [4, 4] },
                        ticks: {
                            color: '#8a92a6',
                            font: { size: 11, weight: '600', family: 'inherit' },
                            maxTicksLimit: 8,
                            stepSize: 20
                        }
                    }
                }
            }
        });
    }

    function loadChartJs(callback) {
        // If Chart.js is already loaded, go straight to rendering
        if (window.Chart) {
            callback();
            return;
        }
        // Otherwise inject the CDN script once, then render
        const script = document.createElement('script');
        script.src = 'https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js';
        script.onload = callback;
        script.onerror = () => console.error('[Dashboard] Failed to load Chart.js');
        document.head.appendChild(script);
    }

    function initDashboardChart() {
        loadChartJs(renderDashboardChart);
    }

    // First full page load
    document.addEventListener('DOMContentLoaded', initDashboardChart);

    // Livewire SPA navigation
    document.addEventListener('livewire:navigate', destroyDashboardChart);
    document.addEventListener('livewire:navigated', initDashboardChart);
</script>
@endpush
