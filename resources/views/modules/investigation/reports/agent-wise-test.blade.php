<div class="flex flex-col gap-4">
    {{-- KPI strip --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
        <div class="bg-base-100 rounded-2xl border border-base-200 p-4">
            <div class="text-lg font-black text-base-content leading-none">{{ number_format($data['agents']->count()) }}</div>
            <div class="text-[9px] font-bold text-base-content/40 uppercase tracking-widest mt-1">Agents</div>
        </div>
        <div class="bg-base-100 rounded-2xl border border-base-200 p-4">
            <div class="text-lg font-black text-base-content leading-none">{{ number_format($data['grand_total']) }}</div>
            <div class="text-[9px] font-bold text-base-content/40 uppercase tracking-widest mt-1">Samples Collected</div>
        </div>
        <div class="bg-base-100 rounded-2xl border border-base-200 p-4">
            <div class="text-lg font-black text-primary leading-none">{{ $data['agents']->max(fn ($a) => $a['total']) }}</div>
            <div class="text-[9px] font-bold text-base-content/40 uppercase tracking-widest mt-1">Most by one agent</div>
        </div>
        <div class="bg-base-100 rounded-2xl border border-base-200 p-4">
            <div class="text-lg font-black text-success leading-none">Rs. {{ number_format($data['agents']->sum('revenue')) }}</div>
            <div class="text-[9px] font-bold text-base-content/40 uppercase tracking-widest mt-1">Billable Value</div>
        </div>
    </div>

    <div class="space-y-3">
        @forelse($data['agents'] as $agent)
            <div class="bg-base-100 rounded-2xl border border-base-200 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] overflow-hidden">
                <div class="px-4 py-3 bg-base-200/40 border-b border-base-200 flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg bg-primary/10 flex items-center justify-center text-primary font-black text-[11px]">
                            {{ strtoupper(substr($agent['user']?->name ?? '?', 0, 2)) }}
                        </div>
                        <div>
                            <div class="text-xs font-black text-base-content uppercase tracking-tight">{{ $agent['user']?->name ?? 'Unknown Agent' }}</div>
                            <div class="text-[9px] font-bold text-base-content/40 uppercase tracking-widest">{{ $agent['total'] }} samples · Rs. {{ number_format($agent['revenue']) }}</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="badge badge-primary/10 text-primary badge-sm text-[9px] font-black uppercase">{{ $agent['tests']->count() }} test types</span>
                    </div>
                </div>
                @if($agent['tests']->isNotEmpty())
                    <div class="overflow-x-auto">
                        <table class="table table-sm w-full">
                            <tbody class="divide-y divide-base-100">
                                @foreach($agent['tests'] as $t)
                                    <tr class="hover:bg-base-200/30 transition-colors">
                                        <td class="px-4 py-2 text-xs font-bold text-base-content/70">{{ $t['test']?->name }}</td>
                                        <td class="px-4 py-2 text-right">
                                            <span class="inline-flex items-center gap-2">
                                                <span class="text-xs font-black text-base-content">{{ $t['count'] }}</span>
                                                <span class="text-[9px] font-bold text-base-content/30">{{ $t['test']?->department?->name ?? '' }}</span>
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        @empty
            <div class="bg-base-100 rounded-2xl border border-base-200 py-20 text-center text-base-content/30 text-xs font-semibold">
                No collected samples recorded yet. Collect a sample to see it here.
            </div>
        @endforelse
    </div>
</div>
