<div class="flex flex-col gap-4">
    {{-- Date range filter --}}
    <div class="bg-base-100 rounded-2xl border border-base-200 p-4 flex flex-wrap items-center justify-between gap-3">
        <div>
            <div class="text-xs font-black text-base-content uppercase tracking-tight">Test Volume</div>
            <div class="text-[10px] font-bold text-base-content/40 uppercase tracking-widest mt-0.5">{{ number_format($data['total']) }} samples in the last {{ $data['days'] }} days</div>
        </div>
        <form method="GET" class="join join-sm">
            <select name="days" onchange="this.form.submit()" class="select select-sm select-bordered join-item text-[11px] font-bold">
                @foreach([7, 14, 30, 90, 180] as $d)
                    <option value="{{ $d }}" {{ $data['days'] == $d ? 'selected' : '' }}>Last {{ $d }} days</option>
                @endforeach
            </select>
        </form>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-4">
        {{-- Daily trend chart --}}
        <div class="xl:col-span-2 bg-base-100 rounded-2xl border border-base-200 p-5">
            <h3 class="card-title text-[15px] font-extrabold text-base-content/80 tracking-tight">Daily Volume</h3>
            <p class="text-[10px] font-bold text-base-content/40 uppercase tracking-widest mt-0.5 mb-4">Samples registered per day</p>
            <div class="relative w-full" style="height: 240px">
                <canvas id="volumeChart" class="absolute inset-0 w-full h-full"></canvas>
            </div>
        </div>

        {{-- Per test ranking --}}
        <div class="bg-base-100 rounded-2xl border border-base-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-base-200">
                <h3 class="card-title text-[15px] font-extrabold text-base-content/80 tracking-tight">Top Tests</h3>
                <p class="text-[10px] font-bold text-base-content/40 uppercase tracking-widest mt-0.5">Most requested in period</p>
            </div>
            <div class="overflow-x-auto">
                <table class="table table-sm w-full">
                    <tbody class="divide-y divide-base-100">
                        @forelse($data['rows']->take(12) as $r)
                            <tr class="hover:bg-base-200/30 transition-colors">
                                <td class="px-5 py-2.5 text-xs font-black text-base-content">{{ $r['test']?->name }}</td>
                                <td class="px-5 py-2.5 text-right">
                                    <span class="text-xs font-black text-primary">{{ $r['count'] }}</span>
                                    <span class="text-[9px] font-bold text-base-content/30 ml-1">Rs. {{ number_format($r['revenue']) }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr><td class="px-5 py-10 text-center text-base-content/30 text-xs font-semibold">No samples in this period.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Full table --}}
    <div class="bg-base-100 rounded-2xl border border-base-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="table table-sm w-full">
                <thead>
                    <tr class="text-base-content/50 text-[10px] uppercase tracking-widest font-bold">
                        <th class="px-5">Test</th>
                        <th class="px-5">Department</th>
                        <th class="px-5 text-right">Count</th>
                        <th class="px-5 text-right">Revenue</th>
                        <th class="px-5 w-1/4">Share</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-base-100">
                    @forelse($data['rows'] as $r)
                        @php $share = $data['total'] ? round($r['count'] / $data['total'] * 100, 1) : 0; @endphp
                        <tr class="hover:bg-base-200/30 transition-colors">
                            <td class="px-5 text-xs font-black text-base-content">{{ $r['test']?->name }}</td>
                            <td class="px-5 text-xs font-bold text-base-content/50">{{ $r['dept'] }}</td>
                            <td class="px-5 text-right text-xs font-black text-base-content">{{ number_format($r['count']) }}</td>
                            <td class="px-5 text-right text-xs font-black text-success">Rs. {{ number_format($r['revenue']) }}</td>
                            <td class="px-5">
                                <div class="flex items-center gap-2">
                                    <div class="flex-1 bg-base-200 rounded-full h-1.5 overflow-hidden">
                                        <div class="h-full bg-primary rounded-full" style="width: {{ max(2, $share) }}%"></div>
                                    </div>
                                    <span class="text-[9px] font-black text-base-content/40 w-10 text-right">{{ $share }}%</span>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-12 text-center text-base-content/30 text-xs font-semibold">No samples in this period.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @push('scripts')
    <script>
        // Chart.js is bundled in resources/js/app.js (window.Chart).
        const initVolumeChart = () => {
            const build = () => {
                if (typeof Chart === 'undefined') return;
                const el = document.getElementById('volumeChart');
                if (!el || el.__done) return;
                const data = @json($data['daily']);
                el.__done = new Chart(el, {
                    type: 'bar',
                    data: {
                        labels: data.map(d => d.date.slice(5)),
                        datasets: [{ label: 'Samples', data: data.map(d => d.samples), backgroundColor: 'rgba(59,107,218,0.75)', borderRadius: 4 }]
                    },
                    options: {
                        responsive: true, maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
                    }
                });
            };
            const scheduleBuild = () => setTimeout(build, 150);

            document.addEventListener('livewire:navigated', scheduleBuild);
            scheduleBuild();
        };

        if (window.Livewire) {
            initVolumeChart();
        } else {
            document.addEventListener('livewire:init', initVolumeChart);
        }
    </script>
    @endpush
</div>
