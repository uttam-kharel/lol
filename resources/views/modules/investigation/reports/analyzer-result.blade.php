<div class="flex flex-col gap-4">
    <div class="bg-base-100 rounded-2xl border border-base-200 p-4 flex items-center justify-between">
        <div>
            <div class="text-sm font-black text-base-content uppercase tracking-tight">Latest Entered Results</div>
            <div class="text-[10px] font-bold text-base-content/40 uppercase tracking-widest mt-0.5">{{ number_format($data['total']) }} most recent results across all analyzers</div>
        </div>
        <span class="badge badge-secondary/10 text-secondary badge-sm text-[9px] font-black uppercase">Raw feed</span>
    </div>

    <div class="bg-base-100 rounded-2xl border border-base-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="table table-sm w-full">
                <thead>
                    <tr class="text-base-content/50 text-[10px] uppercase tracking-widest font-bold">
                        <th class="px-5">Patient</th>
                        <th class="px-5">Lab No</th>
                        <th class="px-5">Test</th>
                        <th class="px-5">Parameter</th>
                        <th class="px-5 text-right">Result</th>
                        <th class="px-5 text-center">Flag</th>
                        <th class="px-5">Workflow</th>
                        <th class="px-5">Entered</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-base-100">
                    @forelse($data['findings'] as $f)
                        <tr class="hover:bg-base-200/30 transition-colors">
                            <td class="px-5">
                                <div class="text-xs font-black text-base-content">{{ $f->sample->labOrder->patient->name ?? '—' }}</div>
                                <div class="text-[9px] font-bold text-base-content/40 uppercase tracking-wider">{{ $f->sample->labOrder->patient->uhid ?? '' }}</div>
                            </td>
                            <td class="px-5 text-xs font-bold text-base-content/60">{{ $f->sample->labOrder->lab_no ?? '—' }}</td>
                            <td class="px-5 text-xs font-bold text-base-content/70">{{ $f->parameter?->test?->name ?? '—' }}</td>
                            <td class="px-5 text-xs text-base-content/50 font-semibold">{{ $f->parameter?->name }}</td>
                            <td class="px-5 text-right text-sm font-black text-base-content">{{ $f->result_value }}</td>
                            <td class="px-5 text-center">
                                @php
                                    $fc = match($f->flag) {
                                        'High', 'Critical High' => 'bg-error/10 text-error',
                                        'Low', 'Critical Low' => 'bg-warning/10 text-warning',
                                        'Critical' => 'bg-error/15 text-error',
                                        default => 'bg-success/10 text-success',
                                    };
                                @endphp
                                <span class="inline-block px-2 py-0.5 rounded-md text-[9px] font-black uppercase tracking-wider {{ $fc }}">{{ $f->flag ?? 'Normal' }}</span>
                            </td>
                            <td class="px-5">
                                @php
                                    $sc = match($f->sample->status) {
                                        'Collected' => 'badge-info',
                                        'Finding Entered' => 'badge-primary',
                                        'Verified' => 'badge-success',
                                        'Dispatched' => 'badge-secondary',
                                        'Outsource' => 'badge-error',
                                        default => 'badge-warning',
                                    };
                                @endphp
                                <span class="badge {{ $sc }} badge-sm text-[9px] font-black uppercase">{{ $f->sample->status }}</span>
                            </td>
                            <td class="px-5 text-[10px] text-base-content/40 font-semibold whitespace-nowrap">{{ $f->entered_at?->format('Y-m-d H:i') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="px-5 py-14 text-center text-base-content/30 text-xs font-semibold">No results entered yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
