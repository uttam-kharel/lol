<div class="flex-1 flex flex-col min-h-0 relative">
    <x-table.table compact :hoverable="false" stickyHeader wrapperClass="flex-1 overflow-y-auto !overflow-x-hidden no-scrollbar rounded-none border-x-0 border-t-0" class="w-full table-fixed text-xs font-medium text-base-content align-top divide-y divide-base-200/60">
        <x-slot:head>
            <x-table.cell header class="pl-5 whitespace-nowrap w-[13%]">Bill Date / Time</x-table.cell>
            <x-table.cell header class="whitespace-nowrap w-[9%]">UHID</x-table.cell>
            <x-table.cell header class="whitespace-nowrap w-[10%]">Bill No.</x-table.cell>
            <x-table.cell header class="whitespace-nowrap px-0 w-[12%]">
                <div class="flex items-center gap-1.5 group cursor-pointer hover:bg-base-200/80 hover:text-base-content transition-colors px-4 py-3 rounded-lg -ml-4 truncate">Lab ID <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-primary shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="6 9 12 15 18 9"></polyline></svg></div>
            </x-table.cell>
            <x-table.cell header class="w-[16%]">Patient Details</x-table.cell>
            <x-table.cell header class="px-0 w-[10%]">
                <div class="flex items-center gap-1.5 group cursor-pointer hover:bg-base-200/80 hover:text-base-content transition-colors px-4 py-3 rounded-lg -ml-4 truncate">Referred By <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-base-content/30 group-hover:text-primary transition-colors shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="6 9 12 15 18 9"></polyline></svg></div>
            </x-table.cell>
            <x-table.cell header class="w-[16%]">Investigations</x-table.cell>
            <x-table.cell header align="center" class="w-[9%]">Status</x-table.cell>
            <x-table.cell header align="center" class="pr-5 w-[5%]">Actions</x-table.cell>
        </x-slot:head>

    @forelse($patients as $patient)
    <x-table.row class="group/row hover:bg-primary/10 cursor-pointer transition-colors duration-200">
        <x-table.cell class="pl-5 text-base-content/70">
            <span class="block truncate" title="{{ $patient['billDate'] }}">{{ $patient['billDate'] }}</span>
        </x-table.cell>
        <x-table.cell class="font-bold text-base-content/80 truncate">{{ $patient['uhid'] }}</x-table.cell>
        <x-table.cell class="font-bold text-base-content/60 truncate">{{ $patient['billNo'] }}</x-table.cell>
        <x-table.cell class="font-bold">
            <div class="flex items-center gap-1.5 min-w-0">
                <template x-if="activeTab === 'Patient List'">
                    <span class="text-base-content/80 font-bold truncate">
                        {{ $patient['labNo'] }}
                    </span>
                </template>
                <template x-if="activeTab !== 'Patient List'">
                    <button
                        @click="
                            const tabMap = {
                                'Sample Collection': 'sample-collection',
                                'Findings Entry':    'findings-entry',
                                'Verification':      'verification',
                                'Dispatch':          'dispatch',
                            };
                            Livewire.dispatch('open-lab-modal', {
                                labNo: '{{ $patient['labNo'] }}',
                                tab: tabMap[activeTab] || 'sample-collection'
                            });
                        "
                        class="text-primary hover:underline font-bold transition-colors hover:text-primary/80 truncate"
                        title="Click to open Lab detail">
                        {{ $patient['labNo'] }}
                    </button>
                </template>
                <button class="text-base-content/40 hover:text-primary transition-colors shrink-0" title="Copy Lab ID"
                        @click.stop="navigator.clipboard.writeText('{{ $patient['labNo'] }}')">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                </button>
            </div>
            <span class="text-base-content/50 font-semibold mt-0.5 block truncate">({{ $patient['barcode'] }})</span>
        </x-table.cell>
        <x-table.cell>
            <div class="flex items-start gap-1.5 mb-1.5 font-bold">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-base-content/40 mt-0.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                <span class="truncate" title="{{ $patient['name'] }}">{{ $patient['name'] }}</span>
            </div>
            <div class="flex items-center gap-1.5 mb-1.5 text-base-content/60">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-base-content/40 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                <span class="truncate">{{ $patient['age'] }}Y / {{ $patient['gender'] }}</span>
            </div>
            <div class="flex items-center gap-2">
                @if($patient['patientFrom'] === 'IP')
                    <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold border border-purple-400 text-purple-600 bg-purple-50">IP</span>
                @elseif($patient['patientFrom'] === 'ER')
                    <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold border border-red-400 text-red-600 bg-red-50">ER</span>
                @else
                    <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold border border-blue-400 text-blue-500 bg-blue-50">OP</span>
                @endif
            </div>
        </x-table.cell>
        <x-table.cell class="text-base-content/70 font-semibold uppercase truncate" title="{{ $patient['referredBy'] }}">{{ $patient['referredBy'] }}</x-table.cell>
        <x-table.cell class="space-y-1 pr-4">
            @foreach($patient['investigations'] as $inv)
                <template x-if="activeTab === 'Patient List'">
                    <div class="font-bold text-base-content/80 truncate" title="{{ $inv }}">{{ $inv }}</div>
                </template>
                <template x-if="activeTab !== 'Patient List'">
                    <div @click="
                        const tabMap = {
                            'Sample Collection': 'sample-collection',
                            'Findings Entry':    'findings-entry',
                            'Verification':      'verification',
                            'Dispatch':          'dispatch',
                        };
                        Livewire.dispatch('open-lab-modal', {
                            labNo: '{{ $patient['labNo'] }}',
                            tab: tabMap[activeTab] || 'sample-collection'
                        });
                    " class="font-bold underline cursor-pointer hover:text-primary decoration-base-300 underline-offset-2 decoration-1 truncate" title="{{ $inv }}">{{ $inv }}</div>
                </template>
            @endforeach
        </x-table.cell>
        <x-table.cell align="center" class="px-1">
            <div class="pt-7 pb-1">
                <x-feedback.status :status="$patient['status']" />
            </div>
        </x-table.cell>
        <x-table.cell align="center" class="pr-5">
            <div class="pt-7 opacity-30 group-hover/row:opacity-100 transition-opacity duration-300">
                <button
                    @click="Livewire.dispatch('open-details-modal', { labNo: '{{ $patient['labNo'] }}' })"
                    class="btn btn-xs btn-circle bg-base-100 border border-base-300 shadow-sm mx-auto block hover:border-primary text-base-content/70 hover:text-primary hover:bg-primary/5"
                    title="View patient details">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                </button>
            </div>
        </x-table.cell>
    </x-table.row>
    @empty
    <x-table.row>
        <x-table.cell colspan="9" align="center" class="py-14">
            <div class="flex flex-col items-center gap-3 text-base-content/50">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 opacity-40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2M9 5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2m-6 9 2 2 4-4"/></svg>
                <p class="text-sm font-semibold">No lab orders match the current filters</p>
                <p class="text-xs">Try widening the date range or clearing a filter.</p>
            </div>
        </x-table.cell>
    </x-table.row>
    @endforelse
    </x-table.table>

{{-- Footer Pagination --}}
@php
    $total  = $patients->total();
    $last   = $patients->lastPage();
    $current = $patients->currentPage();
    $start  = max(1, $current - 2);
    $end    = min($last, $current + 2);
    $from   = $total ? (($current - 1) * $patients->perPage()) + 1 : 0;
    $to     = min($total, $current * $patients->perPage());
@endphp
<div class="bg-base-100 px-5 py-3 border-t border-base-200 flex flex-wrap gap-4 items-center justify-between shrink-0">
    <div class="flex items-center gap-3 text-xs text-base-content/60 font-medium">
        <div class="flex items-center gap-2">
            Show
            <select wire:model.live="perPage" class="select select-bordered select-xs w-16 bg-base-100 font-bold focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary/20 transition-all shadow-sm">
                <option value="15">15</option>
                <option value="30">30</option>
                <option value="50">50</option>
                <option value="100">100</option>
            </select>
        </div>
        <span>Showing <span class="font-bold text-base-content/80">{{ $from }}</span>–<span class="font-bold text-base-content/80">{{ $to }}</span> of <span class="font-bold text-base-content/80">{{ $total }}</span> entries</span>
    </div>

    @if($last > 1)
    <div class="join overflow-hidden font-bold border border-base-200 rounded-lg shadow-sm">
        <button wire:click="gotoPage({{ $current - 1 }})" @disabled($current <= 1)
                class="join-item btn btn-xs min-w-8 bg-base-100 text-base-content/40 border-r border-base-200 hover:bg-base-200 transition-colors disabled:opacity-40 disabled:pointer-events-none">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M15 18l-6-6 6-6"/></svg>
        </button>

        @if($start > 1)
            <button wire:click="gotoPage(1)" class="join-item btn btn-xs min-w-8 bg-base-100 hover:bg-base-200 border-r border-base-200 text-base-content/80 transition-colors">1</button>
            @if($start > 2)
                <span class="join-item btn btn-xs min-w-8 bg-base-100 border-r border-base-200 text-base-content/40 pointer-events-none">…</span>
            @endif
        @endif

        @for($p = $start; $p <= $end; $p++)
            <button wire:click="gotoPage({{ $p }})"
                    class="join-item btn btn-xs min-w-8 border-r border-base-200 transition-colors shadow-inner {{ $p === $current ? 'bg-primary text-white hover:bg-primary/90' : 'bg-base-100 hover:bg-base-200 text-base-content/80' }}">{{ $p }}</button>
        @endfor

        @if($end < $last)
            @if($end < $last - 1)
                <span class="join-item btn btn-xs min-w-8 bg-base-100 border-r border-base-200 text-base-content/40 pointer-events-none">…</span>
            @endif
            <button wire:click="gotoPage({{ $last }})" class="join-item btn btn-xs min-w-8 bg-base-100 hover:bg-base-200 border-r border-base-200 text-base-content/80 transition-colors">{{ $last }}</button>
        @endif

        <button wire:click="gotoPage({{ $current + 1 }})" @disabled($current >= $last)
                class="join-item btn btn-xs min-w-8 bg-base-100 hover:bg-base-200 text-base-content/80 transition-colors disabled:opacity-40 disabled:pointer-events-none">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 group-hover:-translate-x-0.5 transition-transform" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 18l6-6-6-6"/></svg>
        </button>
    </div>
    @endif
</div>
</div>
