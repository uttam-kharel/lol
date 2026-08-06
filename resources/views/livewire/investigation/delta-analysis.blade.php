<div class="flex flex-col h-full gap-3 relative animate-fade-in">

    {{-- Header --}}
    <div class="shrink-0 bg-base-100/80 backdrop-blur-md rounded-2xl border border-base-200 shadow-[0_8px_30px_rgb(0,0,0,0.04)] p-4 relative overflow-hidden z-20">
        <div class="absolute inset-0 bg-gradient-to-br from-warning/10 via-transparent to-transparent pointer-events-none"></div>
        <div class="flex flex-wrap items-center justify-between gap-3 z-10 relative">
            <div class="flex items-center gap-4">
                <x-ui.icon-chip tone="warning" size="lg" bordered name="trending-down" />
                <div>
                    <h1 class="text-base font-black text-base-content tracking-tight uppercase leading-none">Delta Analysis</h1>
                    <p class="text-[10px] font-bold text-base-content/40 uppercase tracking-[0.2em] mt-1">Compare patient results over time · AI-ready history</p>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <span class="badge badge-warning/10 text-warning text-[9px] font-black uppercase tracking-widest h-6 px-3">Threshold ±20%</span>
            </div>
        </div>
    </div>

    @if(!$selectedPatientId)
        {{-- All patients --}}
        <div class="shrink-0 bg-base-100 rounded-2xl border border-base-200 shadow-sm p-5">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                <div>
                    <label class="block text-[10px] font-bold text-base-content/50 uppercase tracking-widest">All Patients</label>
                    <span class="text-[10px] font-semibold text-base-content/30 mt-0.5 block">
                        {{ $patients->count() }} shown{{ strlen($search) >= 2 ? ' · filtered' : ' · pick anyone to see their delta history' }}
                    </span>
                </div>
                <div class="relative group w-full max-w-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-base-content/30 group-focus-within:text-primary transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <input type="text" wire:model.live.debounce.300ms="search" placeholder="Filter by UHID, name or phone..." class="input input-bordered h-10 pl-10 rounded-xl w-full text-sm font-semibold focus:ring-4 focus:ring-primary/10 focus:border-primary/40 transition-all" />
                </div>
            </div>

            <div class="overflow-x-auto rounded-xl border border-base-200">
                <table class="table table-sm w-full">
                    <thead>
                        <tr class="bg-base-200/40 text-base-content/50 text-[10px] uppercase tracking-widest font-bold">
                            <th class="px-4 py-3">Patient</th>
                            <th class="px-4 py-3">Age / Gender</th>
                            <th class="px-4 py-3">Phone</th>
                            <th class="px-4 py-3 text-center">Visits</th>
                            <th class="px-4 py-3 text-center">Findings</th>
                            <th class="px-4 py-3">Last Result</th>
                            <th class="px-4 py-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-base-100">
                        @forelse($patients as $patient)
                            <tr class="hover:bg-base-200/30 transition-colors">
                                <td class="px-4 py-2.5">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-lg bg-primary/10 flex items-center justify-center text-primary font-black text-[11px] shrink-0">{{ strtoupper(mb_substr($patient->name, 0, 2)) }}</div>
                                        <div class="min-w-0">
                                            <div class="text-xs font-black text-base-content uppercase tracking-tight truncate">{{ $patient->name }}</div>
                                            <div class="text-[10px] font-bold text-base-content/40 uppercase tracking-widest mt-0.5">{{ $patient->uhid }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-2.5 text-xs font-semibold text-base-content/60 whitespace-nowrap">{{ $patient->age ?? '—' }} · {{ $patient->gender ?? '—' }}</td>
                                <td class="px-4 py-2.5 text-xs font-semibold text-base-content/60 whitespace-nowrap">{{ $patient->phone ?? '—' }}</td>
                                <td class="px-4 py-2.5 text-center">
                                    <span class="badge {{ $patient->lab_orders_count > 0 ? 'badge-primary badge-outline' : 'badge-ghost' }} badge-sm text-[9px] font-black uppercase tracking-wider">
                                        {{ $patient->lab_orders_count }} visit{{ $patient->lab_orders_count === 1 ? '' : 's' }}
                                    </span>
                                </td>
                                <td class="px-4 py-2.5 text-center">
                                    <span class="badge {{ $patient->findings_count > 0 ? 'badge-secondary badge-outline' : 'badge-ghost' }} badge-sm text-[9px] font-black uppercase tracking-wider">
                                        {{ $patient->findings_count }} result{{ $patient->findings_count === 1 ? '' : 's' }}
                                    </span>
                                </td>
                                <td class="px-4 py-2.5">
                                    @if($patient->latest_result !== null)
                                        <div class="text-xs font-black text-base-content truncate max-w-[120px]">{{ $patient->latest_result }} <span class="text-base-content/40 font-semibold">{{ $patient->latest_parameter }}</span></div>
                                        <div class="text-[9px] font-bold text-base-content/40 uppercase tracking-widest mt-0.5">{{ $patient->latest_result_date }}</div>
                                    @else
                                        <span class="text-[10px] font-semibold text-base-content/25">No results yet</span>
                                    @endif
                                </td>
                                <td class="px-4 py-2.5 text-right">
                                    <button wire:click="selectPatient({{ $patient->id }})"
                                            class="btn btn-sm btn-primary rounded-lg text-[10px] font-bold uppercase tracking-widest gap-1.5 shadow-sm hover:shadow-md hover:-translate-y-px transition-all">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"/><path d="M18 17V9"/><path d="M13 17V5"/><path d="M8 17v-3"/></svg>
                                        See Delta
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-16 text-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 mx-auto mb-3 opacity-30 text-base-content/40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                                    <div class="text-xs font-bold text-base-content/30 uppercase tracking-widest">No patients match "{{ $search }}"</div>
                                    <div class="text-[10px] font-semibold text-base-content/25 mt-1">Try a UHID, name, or phone number</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @else
        {{-- Selected patient --}}
        <div class="shrink-0 bg-base-100 rounded-2xl border border-base-200 shadow-sm p-4 flex items-center justify-between relative overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-br from-primary/5 via-transparent to-transparent pointer-events-none"></div>
            @php $patient = \App\Models\Patient::find($selectedPatientId); @endphp
            <div class="flex items-center gap-3 z-10 relative">
                <div class="w-10 h-10 rounded-xl bg-primary/10 flex items-center justify-center text-primary font-black text-[12px]">{{ strtoupper(mb_substr($patient?->name ?? '?', 0, 2)) }}</div>
                <div>
                    <div class="text-sm font-black text-base-content uppercase tracking-tight">{{ $patient?->name }}</div>
                    <div class="text-[10px] font-bold text-base-content/40 uppercase tracking-widest mt-0.5">{{ $patient?->uhid }} · {{ $patient?->age }} · {{ $patient?->gender }} · {{ $patient?->phone ?? '—' }}</div>
                </div>
            </div>
            <div class="flex items-center gap-3 z-10 relative">
                @if($riskAssessment)
                    @php
                        $riskColor = match($riskAssessment['level']) {
                            'Critical' => 'badge-error',
                            'High' => 'badge-warning',
                            'Moderate' => 'badge-info',
                            default => 'badge-success',
                        };
                    @endphp
                    <span class="badge {{ $riskColor }} badge-sm text-[9px] font-black uppercase tracking-widest">Risk: {{ $riskAssessment['level'] }} · {{ $riskAssessment['score'] }}/100</span>
                    @if($riskAssessment['critical'] > 0)<span class="badge badge-error badge-outline badge-sm text-[9px] font-black">{{ $riskAssessment['critical'] }} critical</span>@endif
                @endif
                <button wire:click="resetPatient" class="btn btn-sm btn-ghost rounded-lg text-[10px] font-bold uppercase tracking-widest">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 mr-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M19 12H5m7-7-7 7 7 7"/></svg>
                    Back to All Patients
                </button>
            </div>
        </div>

        {{-- Analytics charts — line · pie · bar --}}
        @if($groupedFindings->isNotEmpty())
        @php
            $deltaTrend = [];
            $deltaBars = [];
            $deltaFlags = [];
            $flagCounts = [];
            foreach ($groupedFindings as $g) {
                $points = $g['history']
                    ->map(fn ($h) => [
                        // Normalise to day only — bill_date is Y-m-d, entered_at is Y-m-d H:i
                        'date'  => substr(($h['bill_date'] ?? $h['entered_at']) ?? '', 0, 10),
                        'value' => is_numeric($h['result_value']) ? (float) $h['result_value'] : null,
                    ])
                    ->filter(fn ($p) => $p['date'] !== '' && $p['value'] !== null)
                    ->reverse()->values()->all();

                if (count($points) >= 2) {
                    $deltaTrend[] = ['label' => $g['parameter']?->name ?? $g['testName'], 'unit' => $g['unit'] ?? '', 'points' => $points];
                }

                $latest = $g['history']->first();
                if ($latest && $latest['deviation'] !== null) {
                    $deltaBars[] = [
                        'label'       => $g['parameter']?->name ?? $g['testName'],
                        'deviation'   => $latest['deviation'],
                        'significant' => $latest['is_significant'],
                    ];
                }

                foreach ($g['history'] as $h) {
                    $flag = $h['flag'] ?: 'Normal';
                    $flagCounts[$flag] = ($flagCounts[$flag] ?? 0) + 1;
                }
            }
            $deltaFlags = collect($flagCounts)->map(fn ($c, $flag) => ['flag' => $flag, 'count' => $c])->values()->all();
        @endphp

        <div class="shrink-0 grid grid-cols-1 lg:grid-cols-3 gap-3">
            {{-- Line: result trends --}}
            <div class="lg:col-span-2 bg-base-100 rounded-2xl border border-base-200 shadow-sm p-4">
                <div class="flex items-center justify-between mb-3">
                    <div>
                        <div class="text-[11px] font-black text-base-content uppercase tracking-tight">Result Trends</div>
                        <div class="text-[9px] font-bold text-base-content/40 uppercase tracking-widest mt-0.5">Value over time per parameter</div>
                    </div>
                    <span class="badge badge-info/10 text-info badge-sm text-[9px] font-black uppercase">Line</span>
                </div>
                @if(count($deltaTrend) > 0)
                    {{-- Fixed-height wrapper: keeps Chart.js (maintainAspectRatio:false) from
                         resizing the canvas to the padded container and growing forever --}}
                    <div class="relative w-full" style="height: 230px">
                        <canvas id="deltaTrendChart" class="absolute inset-0 w-full h-full"></canvas>
                    </div>
                @else
                    <div class="flex items-center justify-center h-[230px] text-[10px] font-bold text-base-content/30 uppercase tracking-widest">Insufficient history for trend</div>
                @endif
            </div>

            {{-- Doughnut: flag distribution --}}
            <div class="bg-base-100 rounded-2xl border border-base-200 shadow-sm p-4">
                <div class="flex items-center justify-between mb-3">
                    <div>
                        <div class="text-[11px] font-black text-base-content uppercase tracking-tight">Flag Distribution</div>
                        <div class="text-[9px] font-bold text-base-content/40 uppercase tracking-widest mt-0.5">All results by clinical flag</div>
                    </div>
                    <span class="badge badge-success/10 text-success badge-sm text-[9px] font-black uppercase">Pie</span>
                </div>
                <div class="relative w-full" style="height: 230px">
                    <canvas id="deltaFlagChart" class="absolute inset-0 w-full h-full"></canvas>
                </div>
            </div>

            {{-- Bar: % deviation vs previous --}}
            <div class="lg:col-span-3 bg-base-100 rounded-2xl border border-base-200 shadow-sm p-4">
                <div class="flex items-center justify-between mb-3">
                    <div>
                        <div class="text-[11px] font-black text-base-content uppercase tracking-tight">Delta Deviation by Parameter</div>
                        <div class="text-[9px] font-bold text-base-content/40 uppercase tracking-widest mt-0.5">Latest change vs previous result · red = significant (≥±20%)</div>
                    </div>
                    <span class="badge badge-warning/10 text-warning badge-sm text-[9px] font-black uppercase">Bar</span>
                </div>
                @if(count($deltaBars) > 0)
                    <div class="relative w-full" style="height: {{ max(150, count($deltaBars) * 34) }}px">
                        <canvas id="deltaDeviationChart" class="absolute inset-0 w-full h-full"></canvas>
                    </div>
                @else
                    <div class="flex items-center justify-center h-[150px] text-[10px] font-bold text-base-content/30 uppercase tracking-widest">No previous result to compare</div>
                @endif
            </div>
        </div>

        {{-- Livewire patches this element on every render, so charts get fresh data --}}
        @php $deltaPayload = ['trend' => $deltaTrend, 'bars' => $deltaBars, 'flags' => $deltaFlags]; @endphp
        <div id="delta-chart-data" class="hidden" data-payload='@json($deltaPayload)'></div>
        @endif

        {{-- Grouped findings --}}
        <div class="flex-1 min-h-0 overflow-y-auto no-scrollbar space-y-3 pb-2">
            @forelse($groupedFindings as $group)
                <div class="bg-base-100 rounded-2xl border border-base-200 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] overflow-hidden">
                    <div class="px-4 py-2.5 bg-base-200/40 border-b border-base-200 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <span class="text-[11px] font-black text-base-content uppercase tracking-tight">{{ $group['testName'] }}</span>
                            <span class="w-1 h-1 rounded-full bg-base-300"></span>
                            <span class="text-[11px] font-bold text-base-content/50">{{ $group['parameter']?->name }}</span>

                            {{-- History sparkline --}}
                            @php
                                $sparkValues = collect($group['history'])->map(fn($h) => is_numeric($h['result_value']) ? (float)$h['result_value'] : null)->filter(fn($v) => $v !== null)->reverse()->values()->all();
                            @endphp
                            @if(count($sparkValues) >= 2)
                                <span class="relative inline-block shrink-0" style="width: 110px; height: 32px;">
                                    <canvas class="sparkline absolute inset-0 w-full h-full" data-values="{{ json_encode($sparkValues) }}"></canvas>
                                </span>
                            @endif
                        </div>
                        <span class="flex items-center gap-2">
                            @if(($group['analytics']['trend_direction'] ?? '—') !== '—')
                                <span class="badge badge-ghost badge-sm text-[8px] font-black uppercase tracking-widest {{ $group['analytics']['trend_direction'] === 'Rising' ? 'text-error' : ($group['analytics']['trend_direction'] === 'Falling' ? 'text-warning' : 'text-success') }}">
                                    Trend: {{ $group['analytics']['trend_direction'] }}
                                </span>
                            @endif
                            <span class="text-[10px] font-bold text-base-content/40 uppercase tracking-widest">{{ $group['unit'] }}</span>
                        </span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="table table-sm w-full">
                            <thead>
                                <tr class="text-base-content/50 text-[10px] uppercase tracking-widest font-bold">
                                    <th class="px-4">Lab No</th>
                                    <th class="px-4">Date</th>
                                    <th class="px-4">Result</th>
                                    <th class="px-4">Ref. Range</th>
                                    <th class="px-4 text-center">Flag</th>
                                    <th class="px-4 text-right">Δ vs Previous</th>
                                    <th class="px-4 text-center">Z-Score</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-base-100">
                                @foreach($group['history'] as $row)
                                    <tr class="hover:bg-base-200/30 transition-colors">
                                        <td class="px-4 text-xs font-bold text-base-content/70">{{ $row['lab_no'] }}</td>
                                        <td class="px-4 text-xs text-base-content/50 font-semibold whitespace-nowrap">{{ $row['bill_date'] ?? $row['entered_at'] }}</td>
                                        <td class="px-4 text-xs font-black text-base-content">{{ $row['result_value'] }}</td>
                                        <td class="px-4 text-xs text-base-content/50 font-semibold">{{ $row['display_range'] ?? '—' }}</td>
                                        <td class="px-4 text-center">
                                            @php
                                                $flagColor = match($row['flag']) {
                                                    'High', 'Critical High' => 'bg-error/10 text-error',
                                                    'Low', 'Critical Low' => 'bg-warning/10 text-warning',
                                                    default => 'bg-success/10 text-success',
                                                };
                                            @endphp
                                            <span class="inline-block px-2 py-0.5 rounded-md text-[9px] font-black uppercase tracking-wider {{ $flagColor }}">{{ $row['flag'] }}</span>
                                        </td>
                                        <td class="px-4 text-right">
                                            @if($row['deviation'] !== null)
                                                <span class="text-xs font-black {{ $row['is_significant'] ? 'text-error' : 'text-base-content/40' }}">
                                                    {{ $row['deviation'] > 0 ? '+' : '' }}{{ $row['deviation'] }}%
                                                    @if($row['is_significant']) <span class="badge badge-error badge-xs ml-1 align-middle">Δ</span> @endif
                                                </span>
                                            @else
                                                <span class="text-xs text-base-content/25">—</span>
                                            @endif
                                        </td>
                                        <td class="px-4 text-center">
                                            @php $z = $group['analytics']['latest_z'] ?? null; @endphp
                                            <span class="text-xs font-bold {{ $z !== null && abs($z) >= 2 ? 'text-error' : 'text-base-content/50' }}">
                                                {{ $z ?? '—' }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @empty
                <div class="flex flex-col items-center justify-center py-24 text-base-content/30">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-14 h-14 mb-3 opacity-40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 3v18h18"/><path d="M18 17V9"/><path d="M13 17V5"/><path d="M8 17v-3"/></svg>
                    <span class="text-xs font-bold uppercase tracking-widest">No historical results found for this patient</span>
                </div>
            @endforelse
        </div>
    @endif

    @assets
    <script>
        // Chart.js is bundled in resources/js/app.js (window.Chart) — no CDN
        // dependency, so graphs render on first paint without a page reload.
        const deltaRender = () => {
            let lastSignature = null;

            const buildDeltaCharts = () => {
                const el = document.getElementById('delta-chart-data');
                if (!el) return;
                let data;
                try { data = JSON.parse(el.dataset.payload || '{}'); } catch (e) { return; }
                const palette = ['#3b6bda', '#4caf7d', '#e8431a', '#9c27b0', '#f59e0b', '#0ea5e9', '#64748b'];

                // --- Line: result trends over time ---
                const trendEl = document.getElementById('deltaTrendChart');
                if (trendEl && (data.trend || []).length) {
                    if (trendEl.__c) { trendEl.__c.destroy(); }
                    const dates = [...new Set(data.trend.flatMap(s => s.points.map(p => p.date)))].sort();
                    trendEl.__c = new Chart(trendEl, {
                        type: 'line',
                        data: {
                            labels: dates,
                            datasets: data.trend.map((s, i) => ({
                                label: s.label + (s.unit ? ' (' + s.unit + ')' : ''),
                                data: dates.map(d => { const p = s.points.find(p => p.date === d); return p ? p.value : null; }),
                                borderColor: palette[i % palette.length],
                                backgroundColor: palette[i % palette.length] + '18',
                                fill: true, tension: 0.35, pointRadius: 3, pointHoverRadius: 5, borderWidth: 2, spanGaps: true,
                            }))
                        },
                        options: {
                            responsive: true, maintainAspectRatio: false,
                            plugins: {
                                legend: { position: 'bottom', labels: { boxWidth: 10, boxHeight: 10, usePointStyle: true, pointStyle: 'circle', font: { size: 10 }, padding: 14 } },
                                tooltip: { callbacks: { label: ctx => ` ${ctx.dataset.label}: ${ctx.parsed.y}` } }
                            },
                            scales: {
                                x: { grid: { display: false }, ticks: { font: { size: 10 } } },
                                y: { grid: { color: 'rgba(0,0,0,0.05)' }, ticks: { font: { size: 10 } } }
                            }
                        }
                    });
                }

                // --- Doughnut: flag distribution ---
                const flagEl = document.getElementById('deltaFlagChart');
                if (flagEl && (data.flags || []).length) {
                    if (flagEl.__c) { flagEl.__c.destroy(); }
                    const flagColors = {
                        'Normal': '#4caf7d', 'High': '#e8431a', 'Low': '#f59e0b',
                        'Critical': '#b91c1c', 'Critical High': '#b91c1c', 'Critical Low': '#b45309',
                    };
                    flagEl.__c = new Chart(flagEl, {
                        type: 'doughnut',
                        data: {
                            labels: data.flags.map(f => `${f.flag} (${f.count})`),
                            datasets: [{
                                data: data.flags.map(f => f.count),
                                backgroundColor: data.flags.map(f => flagColors[f.flag] || '#94a3b8'),
                                borderWidth: 2, borderColor: '#fff',
                            }]
                        },
                        options: {
                            responsive: true, maintainAspectRatio: false, cutout: '62%',
                            plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, boxHeight: 10, usePointStyle: true, pointStyle: 'circle', font: { size: 10 }, padding: 12 } } }
                        }
                    });
                }

                // --- Bar: % deviation vs previous ---
                const barEl = document.getElementById('deltaDeviationChart');
                if (barEl && (data.bars || []).length) {
                    if (barEl.__c) { barEl.__c.destroy(); }
                    barEl.__c = new Chart(barEl, {
                        type: 'bar',
                        data: {
                            labels: data.bars.map(b => b.label),
                            datasets: [{
                                label: 'Δ vs previous (%)',
                                data: data.bars.map(b => b.deviation),
                                backgroundColor: data.bars.map(b => b.significant ? 'rgba(232,67,26,0.85)' : 'rgba(59,107,218,0.65)'),
                                borderRadius: 4, barPercentage: 0.7,
                            }]
                        },
                        options: {
                            indexAxis: 'y', responsive: true, maintainAspectRatio: false,
                            plugins: {
                                legend: { display: false },
                                tooltip: { callbacks: { label: ctx => ` ${ctx.parsed.x}% vs previous` } }
                            },
                            scales: {
                                x: { grid: { color: 'rgba(0,0,0,0.05)' }, ticks: { callback: v => v + '%', font: { size: 10 } } },
                                y: { grid: { display: false }, ticks: { font: { size: 10 } } }
                            }
                        }
                    });
                }
            };

            const render = () => {
                if (typeof Chart === 'undefined') return;

                // Rebuild only when the underlying data actually changed, otherwise
                // every Livewire commit would destroy/recreate the charts (flicker +
                // ResizeObserver churn).
                const dataEl = document.getElementById('delta-chart-data');
                const signature = (dataEl ? dataEl.dataset.payload || '' : '')
                    + '#' + Array.from(document.querySelectorAll('canvas.sparkline')).map(el => el.dataset.values || '').join('|');
                if (signature === lastSignature) return;
                lastSignature = signature;

                buildDeltaCharts();
                document.querySelectorAll('canvas.sparkline').forEach((el) => {
                    try {
                        const values = JSON.parse(el.dataset.values || '[]');
                        if (!values.length) return;
                        // Destroy any stale instance so re-renders get fresh data
                        if (el.__spark) { el.__spark.destroy(); el.__spark = null; }
                        const up = values[values.length - 1] >= values[0];
                        el.__spark = new Chart(el, {
                            type: 'line',
                            data: {
                                labels: values.map((_, i) => i),
                                datasets: [{
                                    data: values,
                                    borderColor: up ? '#4caf7d' : '#e8431a',
                                    backgroundColor: up ? 'rgba(76,175,125,0.08)' : 'rgba(232,67,26,0.08)',
                                    fill: true, tension: 0.4, pointRadius: 0, borderWidth: 1.5,
                                }]
                            },
                            options: {
                                responsive: true, maintainAspectRatio: false,
                                plugins: { legend: { display: false }, tooltip: { enabled: false } },
                                scales: { x: { display: false }, y: { display: false } }
                            }
                        });
                    } catch (e) { /* non-numeric series — skip */ }
                });
            };

            return render;
        };

        const initDeltaCharts = () => {
            const render = deltaRender();
            const scheduleRender = () => setTimeout(render, 150);

            document.addEventListener('livewire:navigated', scheduleRender);
            Livewire.hook('commit', ({ succeed }) => succeed(() => setTimeout(render, 60)));
            scheduleRender();
        };

        if (window.Livewire) {
            initDeltaCharts();
        } else {
            document.addEventListener('livewire:init', initDeltaCharts);
        }
    </script>
    @endassets
</div>
