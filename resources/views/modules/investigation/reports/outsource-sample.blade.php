<div class="flex flex-col gap-4">
    <div class="bg-base-100 rounded-2xl border border-base-200 p-4 flex items-center justify-between">
        <div>
            <div class="text-sm font-black text-base-content uppercase tracking-tight">Outsourced Samples</div>
            <div class="text-[10px] font-bold text-base-content/40 uppercase tracking-widest mt-0.5">{{ number_format($data['count']) }} samples sent to external laboratories</div>
        </div>
        <span class="badge badge-warning/10 text-warning badge-sm text-[9px] font-black uppercase">External</span>
    </div>

    <div class="bg-base-100 rounded-2xl border border-base-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="table table-sm w-full">
                <thead>
                    <tr class="text-base-content/50 text-[10px] uppercase tracking-widest font-bold">
                        <th class="px-5">Patient</th>
                        <th class="px-5">Lab No</th>
                        <th class="px-5">Test</th>
                        <th class="px-5">Status</th>
                        <th class="px-5">Remarks</th>
                        <th class="px-5">Created</th>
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
                            <td class="px-5">
                                <x-feedback.status :status="$s->status" />
                            </td>
                            <td class="px-5 text-[10px] text-base-content/50 font-semibold">{{ $s->remarks ?? '—' }}</td>
                            <td class="px-5 text-[10px] text-base-content/40 font-semibold whitespace-nowrap">{{ $s->created_at?->format('Y-m-d H:i') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-14 text-center text-base-content/30 text-xs font-semibold">No outsourced samples yet. Mark a sample's status or remarks with "Outsource" to track it here.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
