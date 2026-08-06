<div class="flex flex-col gap-4">
    @if(!$data['selected'])
        {{-- All patients --}}
        <div class="bg-base-100 rounded-2xl border border-base-200 shadow-sm p-5">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                <div>
                    <label class="block text-[10px] font-bold text-base-content/50 uppercase tracking-widest">All Patients</label>
                    <span class="text-[10px] font-semibold text-base-content/30 mt-0.5 block">
                        {{ $data['patients']->count() }} shown{{ strlen($data['q']) >= 2 ? ' · filtered' : ' · pick anyone to see their test history' }}
                    </span>
                </div>
                <form method="GET" class="relative group w-full max-w-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-base-content/30 group-focus-within:text-primary transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <input type="text" name="q" value="{{ $data['q'] }}" placeholder="Filter by UHID, name or phone..." class="input input-bordered h-10 pl-10 rounded-xl w-full text-sm font-semibold focus:ring-4 focus:ring-primary/10 focus:border-primary/40 transition-all" />
                </form>
            </div>

            <div class="overflow-x-auto rounded-xl border border-base-200">
                <table class="table table-sm w-full">
                    <thead>
                        <tr class="bg-base-200/40 text-base-content/50 text-[10px] uppercase tracking-widest font-bold">
                            <th class="px-4 py-3">Patient</th>
                            <th class="px-4 py-3">Age / Gender</th>
                            <th class="px-4 py-3">Phone</th>
                            <th class="px-4 py-3 text-center">Visits</th>
                            <th class="px-4 py-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-base-100">
                        @forelse($data['patients'] as $patient)
                            <tr class="hover:bg-base-200/30 transition-colors">
                                <td class="px-4 py-2.5">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-lg bg-primary/10 flex items-center justify-center text-primary font-black text-[11px] shrink-0">{{ strtoupper(mb_substr($patient->name, 0, 2)) }}</div>
                                        <div class="min-w-0">
                                            <div class="text-xs font-black text-base-content uppercase tracking-tight truncate">{{ $patient->name }}</div>
                                            <div class="text-[10px] font-bold text-base-content/40 uppercase tracking-widest mt-0.5">{{ $patient->uhid }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-2.5 text-xs font-semibold text-base-content/60 whitespace-nowrap">{{ $patient->age ?? '—' }} · {{ $patient->gender ?? '—' }}</td>
                                <td class="px-4 py-2.5 text-xs font-semibold text-base-content/60 whitespace-nowrap">{{ $patient->phone ?? '—' }}</td>
                                <td class="px-4 py-2.5 text-center">
                                    <span class="badge {{ $patient->lab_orders_count > 0 ? 'badge-primary badge-outline' : 'badge-ghost' }} badge-sm text-[9px] font-black uppercase tracking-wider">
                                        {{ $patient->lab_orders_count }} visit{{ $patient->lab_orders_count === 1 ? '' : 's' }}
                                    </span>
                                </td>
                                <td class="px-4 py-2.5 text-right">
                                    <a href="?patient={{ $patient->id }}&q={{ urlencode($data['q']) }}"
                                       class="btn btn-sm btn-primary rounded-lg text-[10px] font-bold uppercase tracking-widest gap-1.5 shadow-sm hover:shadow-md hover:-translate-y-px transition-all">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/></svg>
                                        View Details
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-16 text-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 mx-auto mb-3 opacity-30 text-base-content/40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                                    <div class="text-xs font-bold text-base-content/30 uppercase tracking-widest">
                                        @if(strlen($data['q']) >= 2)
                                            No patients match "{{ $data['q'] }}"
                                        @else
                                            No patients registered yet
                                        @endif
                                    </div>
                                    <div class="text-[10px] font-semibold text-base-content/25 mt-1">
                                        @if(strlen($data['q']) >= 2)
                                            Try a UHID, name, or phone number
                                        @else
                                            Register a patient to see their test history here
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @else
        {{-- Selected patient --}}
        <div class="bg-base-100 rounded-2xl border border-base-200 shadow-sm p-4 flex items-center justify-between gap-3 relative overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-br from-primary/5 via-transparent to-transparent pointer-events-none"></div>
            @php $patient = $data['selected']; @endphp
            <div class="flex items-center gap-3 z-10 relative min-w-0">
                <div class="w-10 h-10 rounded-xl bg-primary/10 flex items-center justify-center text-primary font-black text-[12px] shrink-0">{{ strtoupper(mb_substr($patient->name, 0, 2)) }}</div>
                <div class="min-w-0">
                    <div class="text-sm font-black text-base-content uppercase tracking-tight truncate">{{ $patient->name }}</div>
                    <div class="text-[10px] font-bold text-base-content/40 uppercase tracking-widest mt-0.5 truncate">{{ $patient->uhid }} · {{ $patient->age ?? '—' }} · {{ $patient->gender ?? '—' }} · {{ $patient->phone ?? '—' }}</div>
                </div>
            </div>
            <a href="?q={{ urlencode($data['q']) }}" class="btn btn-sm btn-ghost rounded-lg text-[10px] font-bold uppercase tracking-widest shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 mr-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M19 12H5m7-7-7 7 7 7"/></svg>
                Back to All Patients
            </a>
        </div>

        {{-- Orders --}}
        @if($data['orders']->isNotEmpty())
            <div class="space-y-3">
                @foreach($data['orders'] as $order)
                    <div class="bg-base-100 rounded-2xl border border-base-200 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] overflow-hidden">
                        <div class="px-4 py-2.5 bg-base-200/40 border-b border-base-200 flex items-center justify-between gap-2">
                            <div class="flex items-center gap-2 min-w-0">
                                <span class="text-[11px] font-black text-base-content uppercase tracking-tight">{{ $order->lab_no }}</span>
                                <span class="w-1 h-1 rounded-full bg-base-300 shrink-0"></span>
                                <span class="text-[11px] font-bold text-base-content/50">{{ $order->bill_date?->format('Y-m-d') }}</span>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                @php
                                    $orderStage = 'Pending';
                                    if ($order->samples->isNotEmpty()) {
                                        if ($order->samples->contains(fn ($s) => $s->status === 'Dispatched')) {
                                            $orderStage = 'Dispatched';
                                        } elseif ($order->samples->every(fn ($s) => in_array($s->status, ['Verified', 'Dispatched']))) {
                                            $orderStage = 'Verified';
                                        } elseif ($order->samples->contains(fn ($s) => $s->findings->isNotEmpty() || $s->status === 'Finding Entered')) {
                                            $orderStage = 'Finding Entered';
                                        } elseif ($order->samples->every(fn ($s) => $s->status === 'Collected')) {
                                            $orderStage = 'Sample Collected';
                                        }
                                    }
                                @endphp
                                <x-feedback.status :status="$orderStage" size="xs" />
                                <span class="text-[10px] font-bold text-base-content/40 uppercase tracking-widest">{{ $order->samples->count() }} sample(s)</span>
                            </div>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="table table-sm w-full">
                                <thead>
                                    <tr class="text-base-content/50 text-[10px] uppercase tracking-widest font-bold">
                                        <th class="px-4">Test</th>
                                        <th class="px-4">Parameter</th>
                                        <th class="px-4 text-right">Result</th>
                                        <th class="px-4">Ref Range</th>
                                        <th class="px-4 text-center">Flag</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-base-100">
                                    @foreach($order->samples as $sample)
                                        @php $sampleFindings = $sample->findings ?? collect(); @endphp
                                        @if($sampleFindings->isEmpty())
                                            <tr class="hover:bg-base-200/30">
                                                <td class="px-4 text-xs font-bold text-base-content/70">{{ $sample->test?->name }}</td>
                                                <td colspan="4" class="px-4 text-[10px] text-base-content/30 italic">No findings entered</td>
                                            </tr>
                                        @else
                                            @foreach($sampleFindings as $f)
                                                <tr class="hover:bg-base-200/30 transition-colors">
                                                    <td class="px-4 text-xs font-bold text-base-content/70">{{ $sample->test?->name }}</td>
                                                    <td class="px-4 text-xs font-semibold text-base-content/50">{{ $f->parameter?->name }}</td>
                                                    <td class="px-4 text-right text-xs font-black text-base-content">{{ $f->result_value }}</td>
                                                    <td class="px-4 text-xs text-base-content/50 font-semibold">{{ $f->display_range ?? $f->referenceRange?->display_range ?? '—' }}</td>
                                                    <td class="px-4 text-center">
                                                        <span class="inline-block px-2 py-0.5 rounded-md text-[9px] font-black uppercase tracking-wider {{ $f->flag === 'Normal' || !$f->flag ? 'bg-success/10 text-success' : 'bg-error/10 text-error' }}">{{ $f->flag ?? 'Normal' }}</span>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @endif
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-base-100 rounded-2xl border border-base-200 py-16 text-center text-base-content/30 text-xs font-semibold">No lab orders for this patient yet.</div>
        @endif
    @endif
</div>
