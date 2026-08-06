<div class="flex flex-col gap-4 animate-fade-in" wire:poll.60s>

    {{-- Header --}}
    <div class="shrink-0 bg-base-100/80 backdrop-blur-md rounded-2xl border border-base-200 shadow-[0_8px_30px_rgb(0,0,0,0.04)] p-4 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-secondary/10 via-transparent to-transparent pointer-events-none"></div>
        <div class="flex flex-wrap items-center justify-between gap-3 relative z-10">
            <div class="flex items-center gap-4">
                <x-ui.icon-chip tone="secondary" size="lg" bordered name="bar-chart" />
                <div>
                    <h1 class="text-base font-black text-base-content tracking-tight uppercase leading-none">Analytics</h1>
                    <p class="text-[10px] font-bold text-base-content/40 uppercase tracking-[0.2em] mt-1">ML algorithms across all patient reports</p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <span class="badge badge-secondary/10 text-secondary text-[9px] font-black uppercase tracking-widest h-6 px-3">Auto-refresh 60s</span>
            </div>
        </div>
    </div>

    {{-- Overview KPI cards --}}
    <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-6 gap-3">
        @php
            $kpis = [
                ['label' => 'Lab Orders', 'value' => $overview['orders'], 'icon' => 'M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', 'color' => 'primary'],
                ['label' => 'Patients', 'value' => $overview['patients'], 'icon' => 'M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-1.13a4 4 0 10-4-6.92', 'color' => 'info'],
                ['label' => 'Findings', 'value' => $overview['findings'], 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4', 'color' => 'secondary'],
                ['label' => 'Abnormal', 'value' => $overview['abnormal'], 'icon' => 'M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z', 'color' => 'warning'],
                ['label' => 'Critical', 'value' => $overview['critical'], 'icon' => 'M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z', 'color' => 'error'],
                ['label' => 'Avg TAT', 'value' => $overview['avg_tat_hours'] !== null ? number_format($overview['avg_tat_hours'], 1) . 'h' : '—', 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z', 'color' => 'success'],
            ];
        @endphp
        @foreach($kpis as $kpi)
            <div class="bg-base-100 rounded-2xl border border-base-200 p-4 flex items-center gap-3 hover:shadow-[0_8px_30px_rgb(0,0,0,0.06)] hover:-translate-y-0.5 transition-all">
                <x-ui.icon-chip :tone="$kpi['color']" size="md" :icon="$kpi['icon']" />
                <div class="min-w-0">
                    <div class="text-lg font-black text-base-content leading-none">{{ is_numeric($kpi['value']) ? number_format((float)$kpi['value']) : $kpi['value'] }}</div>
                    <div class="text-[9px] font-bold text-base-content/40 uppercase tracking-widest mt-1">{{ $kpi['label'] }}</div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-4">
        {{-- Workload trend --}}
        <div class="bg-base-100 rounded-2xl border border-base-200 p-5">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="card-title text-[15px] font-extrabold text-base-content/80 tracking-tight">Workload Trend</h3>
                    <p class="text-[10px] font-bold text-base-content/40 uppercase tracking-widest mt-0.5">Samples & findings per day</p>
                </div>
                <div class="join join-sm">
                    @foreach([7, 14, 30] as $d)
                        <button wire:click="changeTrendDays({{ $d }})"
                                class="join-item btn btn-sm {{ $trendDays === $d ? 'btn-primary' : 'btn-ghost' }} text-[10px] font-black">{{ $d }}d</button>
                    @endforeach
                </div>
            </div>
            <div class="relative w-full" style="height: 260px">
                <canvas id="trendChart" class="absolute inset-0 w-full h-full"></canvas>
            </div>
        </div>

        {{-- Abnormal rate by department --}}
        <div class="bg-base-100 rounded-2xl border border-base-200 p-5">
            <h3 class="card-title text-[15px] font-extrabold text-base-content/80 tracking-tight">Abnormal Rate by Department</h3>
            <p class="text-[10px] font-bold text-base-content/40 uppercase tracking-widest mt-0.5 mb-4">Quality signal per department</p>
            <div class="relative w-full" style="height: 260px">
                <canvas id="deptChart" class="absolute inset-0 w-full h-full"></canvas>
            </div>
        </div>

        {{-- TAT stage breakdown --}}
        <div class="bg-base-100 rounded-2xl border border-base-200 p-5">
            <h3 class="card-title text-[15px] font-extrabold text-base-content/80 tracking-tight">Turnaround Time by Stage</h3>
            <p class="text-[10px] font-bold text-base-content/40 uppercase tracking-widest mt-0.5 mb-4">
                Avg hours · SLA breach {{ $tat['sla_breach_rate'] }}% ({{ $tat['sla_hours'] }}h)
            </p>
            <div class="relative w-full" style="height: 260px">
                <canvas id="tatChart" class="absolute inset-0 w-full h-full"></canvas>
            </div>
        </div>

        {{-- Risk distribution --}}
        <div class="bg-base-100 rounded-2xl border border-base-200 p-5">
            <h3 class="card-title text-[15px] font-extrabold text-base-content/80 tracking-tight">Patient Risk Distribution</h3>
            <p class="text-[10px] font-bold text-base-content/40 uppercase tracking-widest mt-0.5 mb-4">ClinicalInsights risk engine · avg score {{ $riskDistribution['avg_score'] ?? '—' }}</p>
            <div class="relative w-full" style="height: 260px">
                <canvas id="riskChart" class="absolute inset-0 w-full h-full"></canvas>
            </div>
        </div>
    </div>

    {{-- Per-department TAT table --}}
    <div class="bg-base-100 rounded-2xl border border-base-200 overflow-hidden">
        <div class="px-5 py-4">
            <h3 class="card-title text-[15px] font-extrabold text-base-content/80 tracking-tight">Turnaround Time by Department</h3>
            <p class="text-[10px] font-bold text-base-content/40 uppercase tracking-widest mt-0.5">Average total hours (bill → result entry) per department</p>
        </div>
        <div class="overflow-x-auto">
            <table class="table table-sm w-full">
                <thead>
                    <tr class="text-base-content/50 text-[10px] uppercase tracking-widest font-bold">
                        <th class="px-5">Department</th>
                        <th class="px-5 text-right">Samples</th>
                        <th class="px-5 text-right">Avg TAT</th>
                        <th class="px-5 w-1/3">vs 24h SLA</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-base-100">
                    @forelse($tat['per_department'] as $dept)
                        @php
                            $slaHours = $tat['sla_hours'];
                            $avg = $dept['avg_total_hours'];
                            $within = $avg !== null && $avg <= $slaHours;
                            $pct = $avg !== null ? min(100, round($avg / $slaHours * 100)) : 0;
                        @endphp
                        <tr class="hover:bg-base-200/30 transition-colors">
                            <td class="px-5 text-xs font-black text-base-content">{{ $dept['name'] }}</td>
                            <td class="px-5 text-right text-xs font-bold text-base-content/60">{{ $dept['samples'] }}</td>
                            <td class="px-5 text-right">
                                <span class="text-xs font-black {{ $within ? 'text-success' : 'text-error' }}">{{ $avg !== null ? number_format($avg, 1) . 'h' : '—' }}</span>
                            </td>
                            <td class="px-5">
                                @if($avg !== null)
                                    <div class="w-full bg-base-200 rounded-full h-1.5 overflow-hidden">
                                        <div class="h-full rounded-full {{ $within ? 'bg-success' : 'bg-error' }}" style="width: {{ $pct }}%"></div>
                                    </div>
                                @else
                                    <span class="text-[10px] text-base-content/30 font-semibold">No data</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-5 py-10 text-center text-base-content/30 text-xs font-semibold">No completed samples with TAT data yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Outlier detection table --}}
    <div class="bg-base-100 rounded-2xl border border-base-200 overflow-hidden">
        <div class="px-5 py-4 flex items-center justify-between">
            <div>
                <h3 class="card-title text-[15px] font-extrabold text-base-content/80 tracking-tight">Statistical Outliers</h3>
                <p class="text-[10px] font-bold text-base-content/40 uppercase tracking-widest mt-0.5">IQR fence + modified z-score (MAD) · min {{ $outlierMin }} observations</p>
            </div>
            <div class="flex items-center gap-1 join join-sm">
                @foreach([5, 10, 20] as $m)
                    <button wire:click="$set('outlierMin', {{ $m }})"
                            class="join-item btn btn-sm {{ $outlierMin === $m ? 'btn-primary' : 'btn-ghost' }} text-[10px] font-black">≥{{ $m }}</button>
                @endforeach
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="table table-sm w-full">
                <thead>
                    <tr class="text-base-content/50 text-[10px] uppercase tracking-widest font-bold">
                        <th class="px-5">Patient</th>
                        <th class="px-5">Test</th>
                        <th class="px-5">Value</th>
                        <th class="px-5">Method</th>
                        <th class="px-5">Date</th>
                        <th class="px-5 text-center">Flag</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-base-100">
                    @forelse($outliers as $o)
                        <tr class="hover:bg-base-200/30 transition-colors">
                            <td class="px-5">
                                <div class="text-xs font-black text-base-content">{{ $o['patient'] }}</div>
                                <div class="text-[9px] font-bold text-base-content/40 uppercase tracking-wider">{{ $o['uhid'] }} · {{ $o['lab_no'] }}</div>
                            </td>
                            <td class="px-5">
                                <div class="text-xs font-bold text-base-content/70">{{ $o['test_name'] }}</div>
                                <div class="text-[9px] font-semibold text-base-content/40">{{ $o['parameter']?->name }}</div>
                            </td>
                            <td class="px-5">
                                <span class="text-sm font-black {{ abs($o['value']) > 3 ? 'text-error' : 'text-warning' }}">{{ $o['value'] }}</span>
                            </td>
                            <td class="px-5"><span class="badge badge-warning badge-outline badge-sm text-[9px] font-black uppercase">{{ $o['method'] }}</span></td>
                            <td class="px-5 text-xs text-base-content/50 font-semibold">{{ $o['date'] }}</td>
                            <td class="px-5 text-center">
                                <span class="inline-block px-2 py-0.5 rounded-md text-[9px] font-black uppercase tracking-wider {{ $o['flag'] === 'Normal' ? 'bg-success/10 text-success' : 'bg-error/10 text-error' }}">{{ $o['flag'] }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-12 text-center text-base-content/30 text-xs font-semibold">Not enough data yet — more results needed for outlier detection.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Livewire patches this element on every render, so charts get fresh data --}}
    @php $analyticsPayload = ['trend' => $trend, 'depts' => $abnormalRates, 'tat' => $tat, 'risk' => $riskDistribution]; @endphp
    <div id="analytics-chart-data" class="hidden"
         data-payload='@json($analyticsPayload)'></div>

    @assets
    <script>
        // Chart.js is bundled in resources/js/app.js (window.Chart).
        const initAnalyticsCharts = () => {
            const charts = {};
            const chartDefs = [
                {
                    id: 'trendChart', key: 'trend', factory: (data) => ({
                        type: 'line',
                        data: {
                            labels: data.trend.map(t => t.date.slice(5)),
                            datasets: [
                                { label: 'Samples', data: data.trend.map(t => t.samples), borderColor: '#3b6bda', backgroundColor: 'rgba(59,107,218,0.1)', fill: true, tension: 0.4, pointRadius: 2 },
                                { label: 'Findings', data: data.trend.map(t => t.findings), borderColor: '#4caf7d', backgroundColor: 'rgba(76,175,125,0.1)', fill: true, tension: 0.4, pointRadius: 2 },
                            ]
                        },
                        options: {
                            responsive: true, maintainAspectRatio: false,
                            plugins: { legend: { labels: { font: { size: 10, weight: 'bold' } } } },
                            scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
                        }
                    })
                },
                {
                    id: 'deptChart', key: 'depts', factory: (data) => ({
                        type: 'bar',
                        data: {
                            labels: data.depts.map(d => d.name),
                            datasets: [
                                { label: 'Abnormal %', data: data.depts.map(d => d.abnormal_rate), backgroundColor: 'rgba(245,158,11,0.75)', borderRadius: 6 },
                                { label: 'Critical %', data: data.depts.map(d => d.critical_rate), backgroundColor: 'rgba(220,38,38,0.75)', borderRadius: 6 },
                            ]
                        },
                        options: {
                            indexAxis: 'y', responsive: true, maintainAspectRatio: false,
                            plugins: { legend: { labels: { font: { size: 10, weight: 'bold' } } } },
                            scales: { x: { beginAtZero: true, ticks: { callback: v => v + '%' } } }
                        }
                    })
                },
                {
                    id: 'tatChart', key: 'tat', factory: (data) => {
                        const s = data.tat.stage_averages;
                        return {
                            type: 'bar',
                            data: {
                                labels: ['Bill→Collect', 'Collect→Entry', 'Entry→Verify', 'Verify→Dispatch'],
                                datasets: [{ label: 'Avg hours', data: [s.bill_to_collect, s.collect_to_entry, s.entry_to_verify, s.verify_to_dispatch], backgroundColor: ['#3b6bda', '#4caf7d', '#e8431a', '#9c27b0'], borderRadius: 6 }]
                            },
                            options: {
                                responsive: true, maintainAspectRatio: false,
                                plugins: { legend: { display: false } },
                                scales: { y: { beginAtZero: true, ticks: { callback: v => v + 'h' } } }
                            }
                        };
                    }
                },
                {
                    id: 'riskChart', key: 'risk', factory: (data) => {
                        const levels = data.risk.levels || {};
                        return {
                            type: 'doughnut',
                            data: {
                                labels: Object.keys(levels).filter(k => levels[k] > 0),
                                datasets: [{
                                    data: Object.values(levels).filter(v => v > 0),
                                    backgroundColor: ['#4caf7d', '#3b82f6', '#f59e0b', '#dc2626', '#9ca3af'],
                                    borderWidth: 2, borderColor: '#fff'
                                }]
                            },
                            options: {
                                responsive: true, maintainAspectRatio: false, cutout: '62%',
                                plugins: { legend: { position: 'bottom', labels: { font: { size: 10, weight: 'bold' }, padding: 14 } } }
                            }
                        };
                    }
                }
            ];

            let lastData = null;

            const readPayload = () => {
                const el = document.getElementById('analytics-chart-data');
                if (!el) return null;
                try { return JSON.parse(el.dataset.payload || '{}'); } catch (e) { return null; }
            };

            const build = () => {
                if (typeof Chart === 'undefined') return;
                const data = readPayload();
                if (!data) return;

                const signature = JSON.stringify(data);
                if (signature === lastData) return;
                lastData = signature;

                chartDefs.forEach(def => {
                    const el = document.getElementById(def.id);
                    if (!el || !data[def.key] || (Array.isArray(data[def.key]) && !data[def.key].length)) return;
                    if (charts[def.id]) { charts[def.id].destroy(); }
                    charts[def.id] = new Chart(el, def.factory(data));
                });
            };

            const scheduleBuild = () => setTimeout(build, 150);

            document.addEventListener('livewire:navigated', scheduleBuild);
            Livewire.hook('commit', ({ succeed }) => succeed(() => setTimeout(build, 60)));
            scheduleBuild();
        };

        if (window.Livewire) {
            initAnalyticsCharts();
        } else {
            document.addEventListener('livewire:init', initAnalyticsCharts);
        }
    </script>
    @endassets
</div>
