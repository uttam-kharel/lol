<div class="flex flex-col gap-4">
    {{-- Status distribution --}}
    <div class="bg-base-100 rounded-2xl border border-base-200 p-5">
        <h3 class="card-title text-[15px] font-extrabold text-base-content/80 tracking-tight">Samples by Workflow Stage</h3>
        <p class="text-[10px] font-bold text-base-content/40 uppercase tracking-widest mt-0.5 mb-4">{{ number_format($data['total']) }} total samples</p>
        <div class="grid grid-cols-2 md:grid-cols-5 gap-3">
            @php
                $statusColors = [
                    'Pending' => 'bg-warning/10 text-warning border-warning/20',
                    'Collected' => 'bg-info/10 text-info border-info/20',
                    'Finding Entered' => 'bg-primary/10 text-primary border-primary/20',
                    'Verified' => 'bg-success/10 text-success border-success/20',
                    'Dispatched' => 'bg-secondary/10 text-secondary border-secondary/20',
                    'Outsource' => 'bg-error/10 text-error border-error/20',
                ];
            @endphp
            @foreach($data['statuses'] as $st)
                @php $pct = $data['total'] ? round($st->c / $data['total'] * 100, 1) : 0; @endphp
                <div class="rounded-2xl border p-4 {{ $statusColors[$st->status] ?? 'bg-base-200/50 text-base-content/60 border-base-200' }}">
                    <div class="text-lg font-black leading-none">{{ number_format($st->c) }}</div>
                    <div class="text-[9px] font-bold uppercase tracking-widest mt-1.5">{{ $st->status }}</div>
                    <div class="mt-2 w-full bg-base-100/60 rounded-full h-1 overflow-hidden">
                        <div class="h-full bg-current rounded-full opacity-60" style="width: {{ max(2, $pct) }}%"></div>
                    </div>
                    <div class="text-[9px] font-bold opacity-60 mt-1">{{ $pct }}%</div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- By department --}}
    <div class="bg-base-100 rounded-2xl border border-base-200 overflow-hidden">
        <div class="px-5 py-4">
            <h3 class="card-title text-[15px] font-extrabold text-base-content/80 tracking-tight">Workflow by Department</h3>
            <p class="text-[10px] font-bold text-base-content/40 uppercase tracking-widest mt-0.5">Stage breakdown per department</p>
        </div>
        <div class="overflow-x-auto">
            <table class="table table-sm w-full">
                <thead>
                    <tr class="text-base-content/50 text-[10px] uppercase tracking-widest font-bold">
                        <th class="px-5">Department</th>
                        <th class="px-5 text-right">Total</th>
                        @foreach($data['statuses'] as $st)
                            <th class="px-5 text-right">{{ $st->status }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-base-100">
                    @forelse($data['byDept'] as $d)
                        <tr class="hover:bg-base-200/30 transition-colors">
                            <td class="px-5 text-xs font-black text-base-content">{{ $d['name'] }}</td>
                            <td class="px-5 text-right text-xs font-black text-base-content">{{ $d['total'] }}</td>
                            @foreach($data['statuses'] as $st)
                                <td class="px-5 text-right text-xs font-bold text-base-content/60">{{ $d['byStatus'][$st->status] ?? 0 }}</td>
                            @endforeach
                        </tr>
                    @empty
                        <tr><td colspan="{{ 2 + $data['statuses']->count() }}" class="px-5 py-12 text-center text-base-content/30 text-xs font-semibold">No samples yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
