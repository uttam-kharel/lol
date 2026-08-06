<div class="flex flex-col gap-4">
    {{-- Filter pills --}}
    <div class="bg-base-100 rounded-2xl border border-base-200 p-4 flex flex-wrap items-center justify-between gap-3">
        <div>
            <div class="text-xs font-black text-base-content uppercase tracking-tight">{{ $data['label'] }}</div>
            <div class="text-[10px] font-bold text-base-content/40 uppercase tracking-widest mt-0.5">{{ number_format($data['samples']->count()) }} sample(s) shown</div>
        </div>
        <div class="flex flex-wrap gap-1.5">
            @foreach($data['counts'] as $c)
                <a href="?filter={{ $c['key'] }}"
                   class="text-[10px] font-black uppercase tracking-wider px-3 py-1.5 rounded-lg border transition-all
                          {{ $data['filter'] === $c['key'] ? 'bg-primary text-primary-content border-primary shadow-sm' : 'border-base-200 hover:border-primary/40 hover:bg-primary/5 text-base-content/60' }}">
                    {{ ucfirst($c['key']) }}
                    <span class="ml-1 opacity-70">{{ $c['count'] }}</span>
                </a>
            @endforeach
        </div>
    </div>

    <div class="bg-base-100 rounded-2xl border border-base-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="table table-sm w-full">
                <thead>
                    <tr class="text-base-content/50 text-[10px] uppercase tracking-widest font-bold">
                        <th class="px-5">Patient</th>
                        <th class="px-5">Lab No</th>
                        <th class="px-5">Test</th>
                        <th class="px-5">Department</th>
                        <th class="px-5">Status</th>
                        <th class="px-5">Remarks</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-base-100">
                    @forelse($data['samples'] as $s)
                        <tr class="hover:bg-base-200/30 transition-colors">
                            <td class="px-5">
                                <div class="text-xs font-black text-base-content">{{ $s->labOrder->patient->name ?? '—' }}</div>
                                <div class="text-[9px] font-bold text-base-content/40 uppercase tracking-wider">{{ $s->labOrder->patient->uhid ?? '' }}</div>
                            </td>
                            <td class="px-5 text-xs font-bold text-base-content/60">{{ $s->labOrder->lab_no ?? '—' }}</td>
                            <td class="px-5 text-xs font-bold text-base-content/70">{{ $s->test?->name }}</td>
                            <td class="px-5 text-xs font-bold text-base-content/50">{{ $s->test?->department?->name ?? '—' }}</td>
                            <td class="px-5">
                                <x-feedback.status :status="$s->status" />
                            </td>
                            <td class="px-5 text-[10px] text-base-content/50 font-semibold">{{ $s->remarks ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-14 text-center text-base-content/30 text-xs font-semibold">No samples in this stage — nice, you're all caught up!</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
