<div class="flex flex-col gap-4">
    {{-- KPI strip --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
        <div class="bg-base-100 rounded-2xl border border-base-200 p-4">
            <div class="text-lg font-black text-base-content leading-none">{{ number_format($data['patients']) }}</div>
            <div class="text-[9px] font-bold text-base-content/40 uppercase tracking-widest mt-1">Patients Analysed</div>
        </div>
        <div class="bg-base-100 rounded-2xl border border-base-200 p-4">
            <div class="text-lg font-black text-error leading-none">{{ ($data['risk']['levels']['Critical'] ?? 0) + ($data['risk']['levels']['High'] ?? 0) }}</div>
            <div class="text-[9px] font-bold text-base-content/40 uppercase tracking-widest mt-1">High / Critical Risk</div>
        </div>
        <div class="bg-base-100 rounded-2xl border border-base-200 p-4">
            <div class="text-lg font-black text-success leading-none">{{ $data['risk']['levels']['Low'] ?? 0 }}</div>
            <div class="text-[9px] font-bold text-base-content/40 uppercase tracking-widest mt-1">Low Risk</div>
        </div>
        <div class="bg-base-100 rounded-2xl border border-base-200 p-4">
            <div class="text-lg font-black text-warning leading-none">{{ $data['risk']['avg_score'] ?? '—' }}</div>
            <div class="text-[9px] font-bold text-base-content/40 uppercase tracking-widest mt-1">Avg Risk Score</div>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-4">
        {{-- Risk distribution --}}
        <div class="bg-base-100 rounded-2xl border border-base-200 p-5">
            <h3 class="card-title text-[15px] font-extrabold text-base-content/80 tracking-tight">Risk Distribution</h3>
            <p class="text-[10px] font-bold text-base-content/40 uppercase tracking-widest mt-0.5 mb-4">ClinicalInsights risk engine</p>
            <div class="space-y-2.5">
                @php
                    $total = array_sum($data['risk']['levels']);
                    $riskColors = ['Low' => 'bg-success', 'Moderate' => 'bg-info', 'High' => 'bg-warning', 'Critical' => 'bg-error', 'No Data' => 'bg-base-300'];
                @endphp
                @foreach($data['risk']['levels'] as $level => $count)
                    @php $pct = $total ? round($count / $total * 100, 1) : 0; @endphp
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-[11px] font-black text-base-content/70 uppercase tracking-wide">{{ $level }}</span>
                            <span class="text-[10px] font-bold text-base-content/40">{{ number_format($count) }} · {{ $pct }}%</span>
                        </div>
                        <div class="w-full bg-base-200 rounded-full h-2 overflow-hidden">
                            <div class="h-full rounded-full {{ $riskColors[$level] ?? 'bg-base-300' }}" style="width: {{ max(1, $pct) }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Gender split --}}
        <div class="bg-base-100 rounded-2xl border border-base-200 p-5">
            <h3 class="card-title text-[15px] font-extrabold text-base-content/80 tracking-tight">Patients by Gender</h3>
            <p class="text-[10px] font-bold text-base-content/40 uppercase tracking-widest mt-0.5 mb-4">Population composition</p>
            <div class="space-y-2.5">
                @php
                    $genderTotal = $data['gender']->sum('c');
                    $genderColors = ['Male' => 'bg-info', 'Female' => 'bg-secondary', 'Other' => 'bg-base-300'];
                @endphp
                @foreach($data['gender'] as $g)
                    @php $pct = $genderTotal ? round($g->c / $genderTotal * 100, 1) : 0; @endphp
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-[11px] font-black text-base-content/70 uppercase tracking-wide">{{ $g->gender }}</span>
                            <span class="text-[10px] font-bold text-base-content/40">{{ number_format($g->c) }} · {{ $pct }}%</span>
                        </div>
                        <div class="w-full bg-base-200 rounded-full h-2 overflow-hidden">
                            <div class="h-full rounded-full {{ $genderColors[$g->gender] ?? 'bg-base-300' }}" style="width: {{ max(1, $pct) }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Abnormal rate by dept --}}
    <div class="bg-base-100 rounded-2xl border border-base-200 overflow-hidden">
        <div class="px-5 py-4">
            <h3 class="card-title text-[15px] font-extrabold text-base-content/80 tracking-tight">Abnormal Rate by Department</h3>
            <p class="text-[10px] font-bold text-base-content/40 uppercase tracking-widest mt-0.5">Where the abnormal results concentrate</p>
        </div>
        <div class="overflow-x-auto">
            <table class="table table-sm w-full">
                <thead>
                    <tr class="text-base-content/50 text-[10px] uppercase tracking-widest font-bold">
                        <th class="px-5">Department</th>
                        <th class="px-5 text-right">Results</th>
                        <th class="px-5 text-right">Abnormal %</th>
                        <th class="px-5 text-right">Critical %</th>
                        <th class="px-5 w-1/4">Abnormal Spread</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-base-100">
                    @forelse($data['abnormal'] as $a)
                        <tr class="hover:bg-base-200/30 transition-colors">
                            <td class="px-5 text-xs font-black text-base-content">{{ $a['name'] }}</td>
                            <td class="px-5 text-right text-xs font-bold text-base-content/60">{{ number_format($a['total']) }}</td>
                            <td class="px-5 text-right text-xs font-black {{ $a['abnormal_rate'] > 20 ? 'text-error' : 'text-warning' }}">{{ $a['abnormal_rate'] }}%</td>
                            <td class="px-5 text-right text-xs font-black text-error">{{ $a['critical_rate'] }}%</td>
                            <td class="px-5">
                                <div class="w-full bg-base-200 rounded-full h-1.5 overflow-hidden">
                                    <div class="h-full bg-error rounded-full" style="width: {{ min(100, $a['abnormal_rate']) }}%"></div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-12 text-center text-base-content/30 text-xs font-semibold">No results yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
