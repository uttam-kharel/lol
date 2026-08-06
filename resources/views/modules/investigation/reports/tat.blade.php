<div class="flex flex-col gap-4">
    @php $tat = $data['tat']; @endphp

    {{-- KPI strip --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
        <div class="bg-base-100 rounded-2xl border border-base-200 p-4">
            <div class="text-lg font-black text-base-content leading-none">{{ $tat['avg_total_hours'] !== null ? number_format($tat['avg_total_hours'], 1) . 'h' : '—' }}</div>
            <div class="text-[9px] font-bold text-base-content/40 uppercase tracking-widest mt-1">Avg Total TAT</div>
        </div>
        <div class="bg-base-100 rounded-2xl border border-base-200 p-4">
            <div class="text-lg font-black text-warning leading-none">{{ $tat['p95_total_hours'] !== null ? number_format($tat['p95_total_hours'], 1) . 'h' : '—' }}</div>
            <div class="text-[9px] font-bold text-base-content/40 uppercase tracking-widest mt-1">p95 Total TAT</div>
        </div>
        <div class="bg-base-100 rounded-2xl border border-base-200 p-4">
            <div class="text-lg font-black {{ $tat['sla_breach_rate'] > 20 ? 'text-error' : 'text-success' }} leading-none">{{ $tat['sla_breach_rate'] }}%</div>
            <div class="text-[9px] font-bold text-base-content/40 uppercase tracking-widest mt-1">SLA Breach ({{ $tat['sla_hours'] }}h)</div>
        </div>
        <div class="bg-base-100 rounded-2xl border border-base-200 p-4">
            <div class="text-lg font-black text-primary leading-none">
                @php
                    $fastest = $tat['stage_averages']['bill_to_collect'] ?? null;
                    $stageName = 'Bill → Collect';
                    foreach (['bill_to_collect' => 'Bill → Collect', 'collect_to_entry' => 'Collect → Entry', 'entry_to_verify' => 'Entry → Verify', 'verify_to_dispatch' => 'Verify → Dispatch'] as $key => $label) {
                        if (($tat['stage_averages'][$key] ?? null) !== null && ($fastest === null || $tat['stage_averages'][$key] < $fastest)) {
                            $fastest = $tat['stage_averages'][$key]; $stageName = $label;
                        }
                    }
                @endphp
                {{ $fastest !== null ? number_format($fastest, 1) . 'h' : '—' }}
            </div>
            <div class="text-[9px] font-bold text-base-content/40 uppercase tracking-widest mt-1">Fastest Stage · {{ $stageName }}</div>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-4">
        {{-- Stage averages chart --}}
        <div class="bg-base-100 rounded-2xl border border-base-200 p-5">
            <h3 class="card-title text-[15px] font-extrabold text-base-content/80 tracking-tight">Average Hours per Stage</h3>
            <p class="text-[10px] font-bold text-base-content/40 uppercase tracking-widest mt-0.5 mb-4">Where time is spent in the workflow</p>
            <div class="relative w-full" style="height: 240px">
                <canvas id="tatStagesChart" class="absolute inset-0 w-full h-full"></canvas>
            </div>
        </div>

        {{-- Per department TAT --}}
        <div class="bg-base-100 rounded-2xl border border-base-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-base-200">
                <h3 class="card-title text-[15px] font-extrabold text-base-content/80 tracking-tight">By Department</h3>
                <p class="text-[10px] font-bold text-base-content/40 uppercase tracking-widest mt-0.5">Average total hours per department</p>
            </div>
            <div class="overflow-x-auto">
                <table class="table table-sm w-full">
                    <tbody class="divide-y divide-base-100">
                        @forelse($tat['per_department'] as $dept)
                            <tr class="hover:bg-base-200/30 transition-colors">
                                <td class="px-5 py-2.5 text-xs font-black text-base-content">{{ $dept['name'] }}</td>
                                <td class="px-5 py-2.5 text-right text-[10px] font-bold text-base-content/40">{{ $dept['samples'] }} samples</td>
                                <td class="px-5 py-2.5 text-right">
                                    <span class="text-xs font-black {{ $dept['avg_total_hours'] !== null && $dept['avg_total_hours'] <= $tat['sla_hours'] ? 'text-success' : 'text-error' }}">
                                        {{ $dept['avg_total_hours'] !== null ? number_format($dept['avg_total_hours'], 1) . 'h' : '—' }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr><td class="px-5 py-10 text-center text-base-content/30 text-xs font-semibold">No TAT data yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        // Chart.js is bundled in resources/js/app.js (window.Chart).
        const initTatChart = () => {
            const build = () => {
                if (typeof Chart === 'undefined') return;
                const el = document.getElementById('tatStagesChart');
                if (!el || el.__done) return;
                const s = @json($tat['stage_averages']);
                el.__done = new Chart(el, {
                    type: 'bar',
                    data: {
                        labels: ['Bill→Collect', 'Collect→Entry', 'Entry→Verify', 'Verify→Dispatch'],
                        datasets: [{
                            label: 'Avg hours',
                            data: [s.bill_to_collect, s.collect_to_entry, s.entry_to_verify, s.verify_to_dispatch],
                            backgroundColor: ['#3b6bda', '#4caf7d', '#e8431a', '#9c27b0'],
                            borderRadius: 6
                        }]
                    },
                    options: {
                        responsive: true, maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: { y: { beginAtZero: true, ticks: { callback: v => v + 'h' } } }
                    }
                });
            };
            const scheduleBuild = () => setTimeout(build, 150);

            document.addEventListener('livewire:navigated', scheduleBuild);
            scheduleBuild();
        };

        if (window.Livewire) {
            initTatChart();
        } else {
            document.addEventListener('livewire:init', initTatChart);
        }
    </script>
    @endpush
</div>
