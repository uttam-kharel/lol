<div class="flex flex-col gap-4">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
        <div class="bg-base-100 rounded-2xl border border-base-200 p-4">
            <div class="text-lg font-black text-base-content leading-none">{{ number_format($data['depts']->count()) }}</div>
            <div class="text-[9px] font-bold text-base-content/40 uppercase tracking-widest mt-1">Departments</div>
        </div>
        <div class="bg-base-100 rounded-2xl border border-base-200 p-4">
            <div class="text-lg font-black text-base-content leading-none">{{ number_format($data['total_samples']) }}</div>
            <div class="text-[9px] font-bold text-base-content/40 uppercase tracking-widest mt-1">Samples Billed</div>
        </div>
        <div class="bg-base-100 rounded-2xl border border-base-200 p-4">
            <div class="text-lg font-black text-success leading-none">Rs. {{ number_format($data['total_revenue']) }}</div>
            <div class="text-[9px] font-bold text-base-content/40 uppercase tracking-widest mt-1">Total Revenue</div>
        </div>
        <div class="bg-base-100 rounded-2xl border border-base-200 p-4">
            <div class="text-lg font-black text-primary leading-none">{{ number_format($data['depts']->max(fn ($d) => $d['samples'] ?? 0)) }}</div>
            <div class="text-[9px] font-bold text-base-content/40 uppercase tracking-widest mt-1">Top Dept Volume</div>
        </div>
    </div>

    <div class="bg-base-100 rounded-2xl border border-base-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="table table-sm w-full">
                <thead>
                    <tr class="text-base-content/50 text-[10px] uppercase tracking-widest font-bold">
                        <th class="px-5">Department</th>
                        <th class="px-5 text-right">Tests</th>
                        <th class="px-5 text-right">Samples</th>
                        <th class="px-5 text-right">Revenue</th>
                        <th class="px-5 w-1/4">Share</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-base-100">
                    @forelse($data['depts'] as $d)
                        @php $share = $data['total_samples'] ? round($d['samples'] / $data['total_samples'] * 100, 1) : 0; @endphp
                        <tr class="hover:bg-base-200/30 transition-colors">
                            <td class="px-5 text-xs font-black text-base-content">{{ $d['name'] }}</td>
                            <td class="px-5 text-right text-xs font-bold text-base-content/60">{{ $d['tests'] }}</td>
                            <td class="px-5 text-right text-xs font-black text-base-content">{{ number_format($d['samples']) }}</td>
                            <td class="px-5 text-right text-xs font-black text-success">Rs. {{ number_format($d['revenue']) }}</td>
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
                        <tr><td colspan="5" class="px-5 py-14 text-center text-base-content/30 text-xs font-semibold">No departments with samples yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
