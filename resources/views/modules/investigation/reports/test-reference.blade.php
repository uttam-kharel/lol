<div class="flex flex-col gap-4">
    <div class="bg-base-100 rounded-2xl border border-base-200 p-4 flex items-center justify-between">
        <div>
            <div class="text-sm font-black text-base-content uppercase tracking-tight">Reference Ranges</div>
            <div class="text-[10px] font-bold text-base-content/40 uppercase tracking-widest mt-0.5">{{ number_format($data['params']->count()) }} parameters with reference ranges</div>
        </div>
        <span class="badge badge-secondary/10 text-secondary badge-sm text-[9px] font-black uppercase">Catalogue</span>
    </div>

    <div class="bg-base-100 rounded-2xl border border-base-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="table table-sm w-full">
                <thead>
                    <tr class="text-base-content/50 text-[10px] uppercase tracking-widest font-bold">
                        <th class="px-5">Parameter</th>
                        <th class="px-5">Test</th>
                        <th class="px-5">Department</th>
                        <th class="px-5">Unit</th>
                        <th class="px-5">Reference Range</th>
                        <th class="px-5">Critical Limits</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-base-100">
                    @forelse($data['params'] as $param)
                        @php
                            $primary = $param->referenceRanges->first();
                            $others = $param->referenceRanges->count() - 1;
                        @endphp
                        <tr class="hover:bg-base-200/30 transition-colors">
                            <td class="px-5">
                                <div class="text-xs font-black text-base-content">{{ $param->name }}</div>
                                @if($others > 0)
                                    <div class="text-[9px] font-bold text-primary uppercase tracking-wider">+{{ $others }} more range(s)</div>
                                @endif
                            </td>
                            <td class="px-5 text-xs font-bold text-base-content/70">{{ $param->test?->name ?? '—' }}</td>
                            <td class="px-5 text-xs font-bold text-base-content/50">{{ $param->test?->department?->name ?? '—' }}</td>
                            <td class="px-5 text-[10px] text-base-content/40 font-bold uppercase">{{ $param->unit ?? '—' }}</td>
                            <td class="px-5 text-xs font-black text-base-content">{{ $primary?->display_range ?? $param->reference_range ?? '—' }}</td>
                            <td class="px-5 text-[10px] text-base-content/50 font-semibold">
                                @if($primary?->critical_low !== null || $primary?->critical_high !== null)
                                    <span class="text-error font-black">
                                        {{ $primary->critical_low !== null ? '< ' . $primary->critical_low : '' }}
                                        {{ $primary->critical_high !== null ? '> ' . $primary->critical_high : '' }}
                                    </span>
                                @else
                                    —
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-14 text-center text-base-content/30 text-xs font-semibold">No test parameters configured yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
