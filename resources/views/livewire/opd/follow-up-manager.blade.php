<div class="animate-fade-in flex flex-col gap-4">

    {{-- ── Header ─────────────────────────────────────────────────────────── --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-lg font-bold text-base-content tracking-tight">Doctor Follow-ups</h2>
            <p class="text-[11px] text-base-content/50 font-medium">Auto-scheduled from completed consultations &amp; lab findings.</p>
        </div>
        <input type="text" wire:model.live="search" placeholder="Search patient..."
               class="input input-sm input-bordered rounded-xl text-xs font-semibold w-56" />
    </div>

    {{-- ── Tabs ───────────────────────────────────────────────────────────── --}}
    <div class="flex flex-wrap gap-1.5">
        @foreach(['pending' => 'Pending', 'overdue' => 'Overdue', 'completed' => 'Completed', 'all' => 'All'] as $key => $label)
            <button wire:click="setTab('{{ $key }}')"
                    class="px-3.5 py-1.5 rounded-xl text-[11px] font-semibold transition-all border
                           {{ $tab === $key ? 'bg-primary text-primary-content border-primary shadow-sm' : 'bg-base-100 border-base-200 text-base-content/50 hover:text-base-content' }}">
                {{ $label }}
                @if($key !== 'all')
                    <span class="ml-1 badge badge-xs {{ $key === 'overdue' ? 'badge-error' : 'badge-ghost' }} font-bold">{{ $counts[$key] }}</span>
                @endif
            </button>
        @endforeach
    </div>

    {{-- ── List ───────────────────────────────────────────────────────────── --}}
    @if($followUps->isEmpty())
        <x-layout.card>
            <div class="py-12 text-center">
                <div class="w-14 h-14 rounded-2xl bg-base-200 flex items-center justify-center mx-auto mb-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-base-content/20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                </div>
                <p class="text-sm font-semibold text-base-content/40">No follow-ups here</p>
                <p class="text-xs text-base-content/30 mt-1">Follow-ups appear automatically when a consultation completes.</p>
            </div>
        </x-layout.card>
    @else
        <x-table.table compact :hoverable="true">
            <x-slot:head>
                <x-table.cell header>Patient</x-table.cell>
                <x-table.cell header>Doctor</x-table.cell>
                <x-table.cell header>Due Date</x-table.cell>
                <x-table.cell header>Reason</x-table.cell>
                <x-table.cell header>Status</x-table.cell>
                <x-table.cell header align="right">Actions</x-table.cell>
            </x-slot:head>
            @foreach($followUps as $fu)
                @php
                    $overdue = $fu->status === 'Pending' && $fu->due_date->isPast();
                    $daysOver = $fu->daysOverdue();
                @endphp
                <x-table.row :class="$overdue ? 'bg-error/5' : ''">
                    <x-table.cell>
                        <div class="text-xs font-semibold">{{ $fu->patient->name }}</div>
                        <div class="text-[10px] text-base-content/40">{{ $fu->patient->uhid }}</div>
                    </x-table.cell>
                    <x-table.cell class="text-xs font-medium">{{ $fu->doctor->name }}</x-table.cell>
                    <x-table.cell class="whitespace-nowrap">
                        <span class="text-xs font-semibold {{ $overdue ? 'text-error' : '' }}">{{ $fu->due_date->format('d M Y') }}</span>
                        @if($overdue)
                            <span class="badge badge-error badge-xs text-[9px] font-bold ml-1">{{ $daysOver }}d late</span>
                        @elseif($fu->status === 'Pending' && $fu->due_date->isToday())
                            <span class="badge badge-warning badge-xs text-[9px] font-bold ml-1">TODAY</span>
                        @endif
                    </x-table.cell>
                    <x-table.cell class="text-[11px] text-base-content/60 max-w-[220px] truncate">{{ $fu->reason }}</x-table.cell>
                    <x-table.cell>
                        <span class="badge badge-sm text-[10px] font-bold
                            {{ $fu->status === 'Completed' ? 'badge-success' : ($overdue ? 'badge-error' : 'badge-info') }}">{{ $fu->status }}</span>
                    </x-table.cell>
                    <x-table.cell align="right">
                        <div class="flex items-center justify-end gap-1">
                            @if($fu->status === 'Pending')
                                <button wire:click="markCompleted({{ $fu->id }})" class="btn btn-xs btn-ghost text-success font-semibold">Complete</button>
                                <button wire:click="cancel({{ $fu->id }})" class="btn btn-xs btn-ghost text-error font-semibold">Cancel</button>
                            @endif
                        </div>
                    </x-table.cell>
                </x-table.row>
            @endforeach
        </x-table.table>
    @endif
</div>
