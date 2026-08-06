<div class="grid grid-cols-1 xl:grid-cols-2 gap-4">
    {{-- Flag distribution --}}
    <div class="bg-base-100 rounded-2xl border border-base-200 p-5">
        <h3 class="card-title text-[15px] font-extrabold text-base-content/80 tracking-tight">Result Flag Distribution</h3>
        <p class="text-[10px] font-bold text-base-content/40 uppercase tracking-widest mt-0.5 mb-4">Normal vs abnormal vs critical results</p>
        <div class="space-y-2.5">
            @php
                $total = $data['flagDist']->sum('c');
                $flagColors = [
                    'Critical' => 'bg-error', 'Critical High' => 'bg-error', 'Critical Low' => 'bg-error',
                    'High' => 'bg-warning', 'Low' => 'bg-warning',
                    'Normal' => 'bg-success',
                ];
            @endphp
            @foreach($data['flagDist'] as $f)
                @php $pct = $total ? round($f->c / $total * 100, 1) : 0; @endphp
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-[11px] font-black text-base-content/70 uppercase tracking-wide">{{ $f->flag }}</span>
                        <span class="text-[10px] font-bold text-base-content/40">{{ number_format($f->c) }} · {{ $pct }}%</span>
                    </div>
                    <div class="w-full bg-base-200 rounded-full h-2 overflow-hidden">
                        <div class="h-full rounded-full {{ $flagColors[$f->flag] ?? 'bg-base-300' }}" style="width: {{ $pct }}%"></div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Analyzer dictionary --}}
    <div class="bg-base-100 rounded-2xl border border-base-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-base-200">
            <h3 class="card-title text-[15px] font-extrabold text-base-content/80 tracking-tight">Registered Analyzers</h3>
            <p class="text-[10px] font-bold text-base-content/40 uppercase tracking-widest mt-0.5">Instruments in the setup dictionary</p>
        </div>
        <div class="overflow-x-auto">
            <table class="table table-sm w-full">
                <tbody class="divide-y divide-base-100">
                    @forelse($data['analyzers'] as $a)
                        <tr class="hover:bg-base-200/30 transition-colors">
                            <td class="px-5 py-2.5">
                                <div class="text-xs font-black text-base-content">{{ $a->name }}</div>
                                <div class="text-[9px] font-bold text-base-content/40 uppercase tracking-wider">{{ $a->code ?? '' }}</div>
                            </td>
                            <td class="px-5 py-2.5 text-right">
                                <span class="badge {{ ($a->active ?? true) ? 'badge-success' : 'badge-ghost' }} badge-sm text-[9px] font-black uppercase">{{ ($a->active ?? true) ? 'Active' : 'Inactive' }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr><td class="px-5 py-10 text-center text-base-content/30 text-xs font-semibold">No analyzers configured in setup yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- QC per test --}}
<div class="bg-base-100 rounded-2xl border border-base-200 overflow-hidden">
    <div class="px-5 py-4">
        <h3 class="card-title text-[15px] font-extrabold text-base-content/80 tracking-tight">Quality Signal per Test</h3>
        <p class="text-[10px] font-bold text-base-content/40 uppercase tracking-widest mt-0.5">Abnormal & critical rate — a proxy QC indicator per test</p>
    </div>
    <div class="overflow-x-auto">
        <table class="table table-sm w-full">
            <thead>
                <tr class="text-base-content/50 text-[10px] uppercase tracking-widest font-bold">
                    <th class="px-5">Test</th>
                    <th class="px-5">Department</th>
                    <th class="px-5 text-right">Results</th>
                    <th class="px-5 text-right">Abnormal %</th>
                    <th class="px-5 text-right">Critical %</th>
                    <th class="px-5 w-1/4">Spread</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-base-100">
                @forelse($data['testQc'] as $t)
                    <tr class="hover:bg-base-200/30 transition-colors">
                        <td class="px-5 text-xs font-black text-base-content">{{ $t['test']->name }}</td>
                        <td class="px-5 text-xs font-bold text-base-content/50">{{ $t['test']->department?->name ?? '—' }}</td>
                        <td class="px-5 text-right text-xs font-bold text-base-content/60">{{ number_format($t['total']) }}</td>
                        <td class="px-5 text-right">
                            <span class="text-xs font-black {{ $t['abnormal_rate'] > 20 ? 'text-warning' : 'text-success' }}">{{ $t['abnormal_rate'] }}%</span>
                        </td>
                        <td class="px-5 text-right">
                            <span class="text-xs font-black {{ $t['critical_rate'] > 0 ? 'text-error' : 'text-base-content/40' }}">{{ $t['critical_rate'] }}%</span>
                        </td>
                        <td class="px-5">
                            <div class="flex items-center gap-1.5">
                                <div class="flex-1 bg-success/15 rounded-full h-1.5 overflow-hidden">
                                    <div class="h-full bg-success rounded-full" style="width: {{ max(2, 100 - $t['abnormal_rate'] - $t['critical_rate']) }}%"></div>
                                </div>
                                <div class="flex-1 bg-warning/15 rounded-full h-1.5 overflow-hidden">
                                    <div class="h-full bg-warning rounded-full" style="width: {{ $t['abnormal_rate'] }}%"></div>
                                </div>
                                <div class="flex-1 bg-error/15 rounded-full h-1.5 overflow-hidden">
                                    <div class="h-full bg-error rounded-full" style="width: {{ $t['critical_rate'] }}%"></div>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-5 py-12 text-center text-base-content/30 text-xs font-semibold">No results entered yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
