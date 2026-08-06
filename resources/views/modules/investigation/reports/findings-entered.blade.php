<div class="flex flex-col gap-4">
    {{-- Search + stage filter --}}
    <div class="bg-base-100 rounded-2xl border border-base-200 p-4 flex flex-wrap items-center justify-between gap-3">
        <form method="GET" class="relative group max-w-md flex-1 min-w-[220px]">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-base-content/30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            <input type="hidden" name="status" value="{{ $data['status'] }}" />
            <input type="text" name="q" value="{{ $data['q'] }}" placeholder="Search lab no, bill no, patient, UHID..." class="input input-bordered h-10 pl-10 rounded-xl w-full text-sm font-semibold focus:ring-4 focus:ring-primary/10 focus:border-primary/40 transition-all" />
        </form>
        <div class="flex flex-wrap gap-1.5">
            @php
                $stageColors = [
                    'Finding Entered' => 'badge-primary',
                    'Verified' => 'badge-success',
                    'Dispatched' => 'badge-secondary',
                ];
            @endphp
            @foreach($data['counts'] as $key => $count)
                <a href="?status={{ urlencode($key) }}&q={{ urlencode($data['q']) }}"
                   class="text-[10px] font-black uppercase tracking-wider px-3 py-1.5 rounded-lg border transition-all
                          {{ $data['status'] === $key ? 'bg-primary text-primary-content border-primary shadow-sm' : 'border-base-200 hover:border-primary/40 hover:bg-primary/5 text-base-content/60' }}">
                    {{ $key === 'all' ? 'All' : $key }}
                    <span class="ml-1 opacity-70">{{ $count }}</span>
                </a>
            @endforeach
        </div>
    </div>

    {{-- Reports ready list --}}
    <div class="space-y-3">
        @forelse($data['rows'] as $row)
            <div class="bg-base-100 rounded-2xl border border-base-200 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] overflow-hidden">
                <div class="px-4 py-3 bg-base-200/40 border-b border-base-200 flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg bg-success/10 flex items-center justify-center text-success font-black text-[11px]">
                            {{ strtoupper(substr($row['patient']?->name ?? '?', 0, 2)) }}
                        </div>
                        <div>
                            <div class="text-xs font-black text-base-content uppercase tracking-tight">{{ $row['patient']?->name ?? 'Unknown' }}</div>
                            <div class="text-[9px] font-bold text-base-content/40 uppercase tracking-widest">
                                {{ $row['labNo'] }} · {{ $row['billNo'] }} · {{ $row['billDate'] }}
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="badge {{ $stageColors[$row['stage']] ?? 'badge-ghost' }} badge-sm text-[9px] font-black uppercase">{{ $row['stage'] }}</span>
                        <a href="{{ route('investigation.report.pdf', $row['order']) }}" target="_blank"
                           class="btn btn-sm btn-primary rounded-lg text-[10px] font-black uppercase tracking-wider gap-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><path d="M14 2v6h6"/></svg>
                            View PDF
                        </a>
                    </div>
                </div>

                <div class="px-4 py-3 grid grid-cols-2 md:grid-cols-4 gap-3">
                    <div>
                        <div class="text-[9px] font-bold text-base-content/40 uppercase tracking-widest">Samples / Findings</div>
                        <div class="text-xs font-black text-base-content mt-0.5">{{ $row['samples'] }} / {{ $row['findings'] }}</div>
                    </div>
                    <div>
                        <div class="text-[9px] font-bold text-base-content/40 uppercase tracking-widest">Collected By</div>
                        <div class="text-xs font-bold text-base-content/70 mt-0.5 truncate">{{ $row['collectedBy'] ?: '—' }}</div>
                    </div>
                    <div>
                        <div class="text-[9px] font-bold text-base-content/40 uppercase tracking-widest">Entered By · At</div>
                        <div class="text-xs font-bold text-base-content/70 mt-0.5 truncate">{{ $row['enteredBy'] ?: '—' }}</div>
                        <div class="text-[9px] font-bold text-base-content/30 mt-0.5">{{ $row['enteredAt']?->format('Y-m-d H:i') }}</div>
                    </div>
                    <div>
                        <div class="text-[9px] font-bold text-base-content/40 uppercase tracking-widest">Verified / Dispatched</div>
                        <div class="text-xs font-bold text-base-content/70 mt-0.5 truncate">{{ $row['verifiedBy'] ?: '—' }}</div>
                        <div class="text-[9px] font-bold text-base-content/30 mt-0.5">
                            @if($row['dispatchedAt'])
                                Dispatched {{ $row['dispatchedAt']->format('Y-m-d H:i') }}
                            @elseif($row['verifiedAt'])
                                Verified {{ $row['verifiedAt']->format('Y-m-d H:i') }}
                            @else
                                Not yet verified
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-base-100 rounded-2xl border border-base-200 py-20 text-center text-base-content/30 text-xs font-semibold">
                No reports ready. Enter findings for a patient in Pathology → Findings Entry and the report will appear here.
            </div>
        @endforelse
    </div>
</div>
