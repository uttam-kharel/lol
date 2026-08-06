<div class="animate-fade-in flex flex-col h-full overflow-hidden gap-2 bg-base-200/30 p-2 font-sans">

    {{-- Header Bar --}}
    <div class="bg-base-100 rounded-2xl p-4 shadow-sm border border-base-200 flex items-center justify-between h-14 shrink-0 relative overflow-hidden px-6">
        <div class="absolute top-0 left-0 w-1 h-full bg-primary/40"></div>
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-lg bg-primary/10 flex items-center justify-center text-primary">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
            </div>
            <div class="flex items-center gap-2 text-[10px] font-bold uppercase tracking-widest text-base-content/40">
                <a href="/home" class="hover:text-primary transition-colors">Home</a>
                <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path d="m9 18 6-6-6-6"/></svg>
                <a href="{{ route('module.show', ['module' => 'investigation']) }}" class="hover:text-primary transition-colors">Investigation</a>
                <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path d="m9 18 6-6-6-6"/></svg>
                <span class="text-primary">Test Setup</span>
            </div>
        </div>
        @if($activeTab !== 'ranges')
            <button wire:click="create" onclick="test_modal.showModal()" class="btn btn-primary btn-sm h-8 min-h-8 rounded-lg text-[10px] font-black uppercase tracking-widest px-6 shadow-lg shadow-primary/20 gap-2">
                <div class="w-4 h-4 rounded-full border border-white flex items-center justify-center text-xs pb-0.5 leading-none">+</div>
                Add {{ rtrim(ucfirst($activeTab), 's') }}
            </button>
        @else
            <span class="text-[10px] font-bold text-base-content/40 uppercase tracking-widest hidden sm:flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M4 4v16h16M8 16l4-4 4 4"/></svg>
                Select a parameter to add ranges
            </span>
        @endif
    </div>

    {{-- Tabs --}}
    <div class="bg-base-100 rounded-2xl p-1.5 shadow-sm border border-base-200 flex items-center gap-1 shrink-0 overflow-x-auto">
        @php
            $tabs = [
                'departments' => ['Departments', 'M3 21v-6a2 2 0 012-2h2a2 2 0 012 2v6'],
                'groups' => ['Test Groups', 'M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z'],
                'tests' => ['Tests', 'M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z'],
                'parameters' => ['Parameters', 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
                'ranges' => ['Reference Ranges', 'M4 4v16h16M8 16l4-4 4 4'],
            ];
        @endphp
        @foreach($tabs as $key => [$label, $icon])
            <button wire:click="switchTab('{{ $key }}')"
                    class="flex items-center gap-2 px-4 h-9 rounded-xl text-[11px] uppercase tracking-widest transition-all whitespace-nowrap {{ $activeTab === $key ? 'bg-primary text-primary-content shadow-sm font-black' : 'text-base-content/50 hover:text-base-content hover:bg-base-200/60 font-bold' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="{{ $icon }}"/></svg>
                {{ $label }}
                @if($key === 'parameters' && $selectedTestId) <span class="badge badge-sm badge-ghost text-[8px] font-black">FILTERED</span> @endif
            </button>
        @endforeach
    </div>

    @if($activeTab === 'ranges')
        {{-- Reference Ranges --}}
        <div class="flex-1 bg-base-100 rounded-2xl border border-base-200 shadow-sm overflow-hidden flex flex-col min-h-0">
            <div class="px-4 py-3 border-b border-base-200 flex flex-wrap items-center justify-between gap-3 shrink-0">
                <div>
                    <div class="text-[11px] font-black text-base-content uppercase tracking-tight">Reference Ranges</div>
                    <div class="text-[10px] font-bold text-base-content/40 mt-0.5">Gender &amp; age-specific normal and critical ranges — used for flagging results and delta analysis.</div>
                </div>
                <div class="flex items-center gap-2">
                    {{-- Searchable parameter picker (grouped by test, shows range count) --}}
                    <div class="relative w-72"
                         x-data="{ open: false, q: '', selectedId: @entangle('selectedParameterId'),
                             params: @js($allParameters->map(fn ($p) => [
                                 'id' => $p->id,
                                 'test' => $p->test->name ?? 'Unassigned',
                                 'name' => $p->name,
                                 'ranges' => $p->referenceRanges->count(),
                             ])->values()),
                             get selected() { return this.params.find(p => p.id == this.selectedId); },
                             get groups() {
                                 const s = this.q.trim().toLowerCase();
                                 const filtered = this.params.filter(p => !s || (p.test + ' ' + p.name).toLowerCase().includes(s));
                                 const map = {};
                                 filtered.forEach(p => { (map[p.test] = map[p.test] || []).push(p); });
                                 return Object.entries(map).sort((a, b) => a[0].localeCompare(b[0]));
                             } }"
                         @click.outside="open = false">
                        <button type="button" @click="open = !open"
                                class="select select-sm select-bordered h-8 min-h-8 rounded-lg text-[11px] font-bold border-base-200 w-full focus:ring-2 focus:ring-primary/20 focus:border-primary/40 flex items-center justify-between gap-2 pr-2">
                            @if($selectedParameterId)
                                <span class="shrink-0" @click.stop="$wire.clearParameterForRanges()" title="Clear selection">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-base-content/40 hover:text-error transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                                </span>
                            @endif
                            <span class="truncate {{ $selectedParameterId ? '' : 'text-base-content/40' }}">
                                <template x-if="selected">
                                    <span x-text="selected.test + ' · ' + selected.name"></span>
                                </template>
                                <template x-if="!selected">
                                    <span>— Choose a test parameter —</span>
                                </template>
                            </span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-base-content/40 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="m19.5 8.25-7.5 7.5-7.5-7.5"/></svg>
                        </button>

                        <div x-show="open" x-transition:enter="transition ease-out duration-100" x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0"
                             x-cloak
                             class="absolute z-50 mt-1.5 w-full rounded-xl border border-base-200 bg-base-100 shadow-xl shadow-base-300/30 overflow-hidden">
                            <div class="p-2 border-b border-base-200/70 bg-base-200/30">
                                <div class="relative">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 absolute left-3 top-1/2 -translate-y-1/2 text-base-content/30" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
                                    <input type="text" x-model="q" placeholder="Search parameter or test..."
                                           class="w-full h-8 pl-9 pr-3 rounded-lg bg-base-100 border border-base-200 text-[11px] font-bold focus:ring-2 focus:ring-primary/20 focus:border-primary/40 outline-none placeholder:text-base-content/30" />
                                </div>
                            </div>
                            <div class="max-h-64 overflow-y-auto scrollbar-thin scrollbar-thumb-base-200 scrollbar-track-transparent p-1">
                                <template x-for="[test, items] in groups" :key="test">
                                    <div class="mb-0.5">
                                        <div class="px-3 py-1.5 text-[9px] font-black uppercase tracking-widest text-primary/60">
                                            <span x-text="test"></span>
                                            <span class="text-base-content/25" x-text="'(' + items.length + ')'"></span>
                                        </div>
                                        <template x-for="p in items" :key="p.id">
                                            <button type="button" @click="open = false; $wire.selectParameterForRanges(p.id)"
                                                    class="w-full flex items-center justify-between gap-2 px-3 py-1.5 rounded-lg text-left hover:bg-primary/10 transition-colors group/opt">
                                                <span class="flex items-center gap-2 min-w-0">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-primary/50 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                                    <span class="text-[11px] font-bold text-base-content/80 group-hover/opt:text-primary truncate" x-text="p.name"></span>
                                                </span>
                                                <span class="shrink-0" x-show="p.ranges > 0">
                                                    <span class="badge badge-ghost border-base-300 text-[8px] font-black h-4 px-2 rounded-md" x-text="p.ranges + ' range' + (p.ranges === 1 ? '' : 's')"></span>
                                                </span>
                                            </button>
                                        </template>
                                    </div>
                                </template>
                                <div x-show="groups.length === 0" class="text-center py-8 opacity-40 italic text-[10px] font-bold uppercase tracking-widest">
                                    No parameters match
                                </div>
                            </div>
                        </div>
                    </div>
                    @if($selectedParameterId)
                        <button wire:click="createRange" onclick="range_modal.showModal()" class="btn btn-primary btn-sm h-8 min-h-8 rounded-lg text-[10px] font-black uppercase tracking-widest px-4 shadow-lg shadow-primary/20 gap-1.5">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
                            Add Range
                        </button>
                    @endif
                </div>
            </div>

            @if($selectedParameterId)
                <div class="overflow-x-auto h-full scrollbar-thin scrollbar-thumb-base-200 scrollbar-track-transparent">
                    <table class="table table-pin-rows table-sm w-full border-separate border-spacing-0">
                        <thead>
                            <tr class="h-10">
                                <th class="bg-base-200/50 text-[10px] font-black text-base-content/50 uppercase tracking-widest px-6 border-b border-base-200">Name</th>
                                <th class="bg-base-200/50 text-[10px] font-black text-base-content/50 uppercase tracking-widest px-6 border-b border-base-200">Gender</th>
                                <th class="bg-base-200/50 text-[10px] font-black text-base-content/50 uppercase tracking-widest px-6 border-b border-base-200">Age Range</th>
                                <th class="bg-base-200/50 text-[10px] font-black text-base-content/50 uppercase tracking-widest px-6 border-b border-base-200">Normal</th>
                                <th class="bg-base-200/50 text-[10px] font-black text-base-content/50 uppercase tracking-widest px-6 border-b border-base-200">Critical</th>
                                <th class="bg-base-200/50 text-[10px] font-black text-base-content/50 uppercase tracking-widest px-6 border-b border-base-200">Display</th>
                                <th class="bg-base-200/50 text-[10px] font-black text-base-content/50 uppercase tracking-widest px-6 border-b border-base-200 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-base-100">
                            @forelse($ranges as $range)
                                <tr class="hover:bg-primary/5 transition-colors group h-14">
                                    <td class="px-6 text-[11px] font-black text-base-content uppercase leading-none group-hover:text-primary transition-colors">{{ $range->name ?? '—' }}</td>
                                    <td class="px-6"><span class="badge badge-ghost border-base-300 text-[8px] font-black uppercase tracking-widest h-5 px-3 rounded-lg">{{ $range->gender }}</span></td>
                                    <td class="px-6 text-[11px] font-bold text-base-content/60 whitespace-nowrap">{{ $range->age_from }} {{ $range->age_from_type }} – {{ $range->age_to }} {{ $range->age_to_type }}</td>
                                    <td class="px-6 text-[11px] font-bold text-base-content/60 whitespace-nowrap">{{ $range->normal_low ?? '—' }} – {{ $range->normal_high ?? '—' }}</td>
                                    <td class="px-6 text-[11px] font-bold text-base-content/60 whitespace-nowrap">{{ $range->critical_low ?? '—' }} – {{ $range->critical_high ?? '—' }}</td>
                                    <td class="px-6"><code class="text-[10px] font-bold bg-base-200/70 px-2 py-0.5 rounded-lg text-base-content/60">{{ $range->display_range ?? '—' }}</code></td>
                                    <td class="px-6 text-right">
                                        <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                            <button wire:click="editRange({{ $range->id }})" onclick="range_modal.showModal()" class="w-8 h-8 rounded-lg bg-base-200 text-base-content/60 hover:bg-primary hover:text-white transition-all flex items-center justify-center" title="Edit range">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="m16.862 4.487 1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.863 4.487zm0 0L19.5 7.125"/></svg>
                                            </button>
                                            <button wire:click="deleteRange({{ $range->id }})" onclick="return confirm('Delete this range?')" class="w-8 h-8 rounded-lg bg-base-200 text-base-content/60 hover:bg-error hover:text-white transition-all flex items-center justify-center" title="Delete range">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M19 7l-.867 12.142A2 2 0 0 1 16.138 21H7.862a2 2 0 0 1-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-20 bg-base-100">
                                        <div class="flex flex-col items-center gap-4 opacity-20 italic">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path d="M4 4v16h16M8 16l4-4 4 4"/></svg>
                                            <span class="text-xs font-black uppercase tracking-widest">No reference ranges defined yet</span>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @else
                <div class="flex-1 flex items-center justify-center">
                    <div class="flex flex-col items-center gap-4 opacity-20 italic">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path d="M4 4v16h16M8 16l4-4 4 4"/></svg>
                        <span class="text-xs font-black uppercase tracking-widest">Select a parameter to manage its ranges</span>
                    </div>
                </div>
            @endif
        </div>
    @else
        {{-- Main Data Table --}}
        <div class="flex-1 bg-base-100 rounded-2xl border border-base-200 shadow-sm overflow-hidden flex flex-col min-h-0">
            <div class="overflow-x-auto h-full scrollbar-thin scrollbar-thumb-base-200 scrollbar-track-transparent">
                <table class="table table-pin-rows table-sm w-full border-separate border-spacing-0">
                    <thead>
                        <tr class="h-10">
                            <th class="bg-base-200/50 text-[10px] font-black text-base-content/50 uppercase tracking-widest px-6 border-b border-base-200">S.N.</th>
                            <th class="bg-base-200/50 text-[10px] font-black text-base-content/50 uppercase tracking-widest px-6 border-b border-base-200">{{ ucfirst($activeTab === 'groups' ? 'Test Group' : rtrim(ucfirst($activeTab), 's')) }} Name</th>
                            @if($activeTab === 'tests')
                                <th class="bg-base-200/50 text-[10px] font-black text-base-content/50 uppercase tracking-widest px-6 border-b border-base-200">Department</th>
                                <th class="bg-base-200/50 text-[10px] font-black text-base-content/50 uppercase tracking-widest px-6 border-b border-base-200">Group</th>
                                <th class="bg-base-200/50 text-[10px] font-black text-base-content/50 uppercase tracking-widest px-6 border-b border-base-200">Method</th>
                                <th class="bg-base-200/50 text-[10px] font-black text-base-content/50 uppercase tracking-widest px-6 border-b border-base-200 text-right">Price</th>
                                <th class="bg-base-200/50 text-[10px] font-black text-base-content/50 uppercase tracking-widest px-6 border-b border-base-200 text-center">Parameters</th>
                            @elseif($activeTab === 'parameters')
                                <th class="bg-base-200/50 text-[10px] font-black text-base-content/50 uppercase tracking-widest px-6 border-b border-base-200 text-center">Header</th>
                                <th class="bg-base-200/50 text-[10px] font-black text-base-content/50 uppercase tracking-widest px-6 border-b border-base-200">Unit</th>
                                <th class="bg-base-200/50 text-[10px] font-black text-base-content/50 uppercase tracking-widest px-6 border-b border-base-200">Ref Range</th>
                            @endif
                            <th class="bg-base-200/50 text-[10px] font-black text-base-content/50 uppercase tracking-widest px-6 border-b border-base-200 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-base-100">
                        @php
                            $list = [];
                            if ($activeTab === 'departments') $list = $departments;
                            if ($activeTab === 'groups') $list = $groups;
                            if ($activeTab === 'tests') $list = $tests;
                            if ($activeTab === 'parameters') $list = $parameters;
                        @endphp
                        @forelse($list as $item)
                            <tr class="hover:bg-primary/5 transition-colors group h-14">
                                <td class="px-6 text-[11px] font-bold text-base-content/30 italic">{{ $loop->iteration }}</td>
                                <td class="px-6">
                                    <span class="text-[11px] font-black text-base-content uppercase leading-none group-hover:text-primary transition-colors {{ ($activeTab === 'parameters' && $item->is_header) ? 'text-info' : '' }}">
                                        {{ $item->name }}
                                    </span>
                                    @if($activeTab === 'parameters' && $item->is_header)
                                        <span class="ml-2 badge badge-info/10 text-info border-none text-[8px] font-black uppercase tracking-widest h-5 px-2.5 rounded-lg">Header</span>
                                    @endif
                                </td>

                                @if($activeTab === 'tests')
                                    <td class="px-6 text-[11px] font-bold text-base-content/60">{{ $item->department->name ?? 'N/A' }}</td>
                                    <td class="px-6 text-[11px] font-bold text-base-content/60">{{ $item->group->name ?? 'N/A' }}</td>
                                    <td class="px-6 text-[11px] font-bold text-base-content/60">{{ $item->method ?: '—' }}</td>
                                    <td class="px-6 text-right text-[11px] font-black text-base-content whitespace-nowrap">Rs. {{ number_format((float) $item->default_price, 2) }}</td>
                                    <td class="px-6 text-center">
                                        <button wire:click="loadParametersForTest({{ $item->id }})"
                                                class="inline-flex items-center gap-1.5 h-7 px-3 rounded-lg bg-primary/10 text-primary hover:bg-primary hover:text-primary-content transition-all text-[9px] font-black uppercase tracking-widest">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                            {{ $item->parameters->count() }}
                                        </button>
                                    </td>
                                @elseif($activeTab === 'parameters')
                                    <td class="px-6 text-center">
                                        @if($item->is_header)
                                            <span class="badge badge-success/10 text-success border-none text-[8px] font-black uppercase tracking-widest h-5 px-3 rounded-lg">Yes</span>
                                        @else
                                            <span class="badge badge-ghost border-base-300 text-[8px] font-black uppercase tracking-widest h-5 px-3 rounded-lg">No</span>
                                        @endif
                                    </td>
                                    <td class="px-6 text-[11px] font-bold text-base-content/60">{{ $item->unit ?: '—' }}</td>
                                    <td class="px-6 text-[11px] font-bold text-base-content/60">{{ $item->reference_range ?: '—' }}</td>
                                @endif

                                <td class="px-6 text-right">
                                    <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                        <button wire:click="edit({{ $item->id }})" onclick="test_modal.showModal()" class="w-8 h-8 rounded-lg bg-base-200 text-base-content/60 hover:bg-primary hover:text-white transition-all flex items-center justify-center" title="Edit">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="m16.862 4.487 1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.863 4.487zm0 0L19.5 7.125"/></svg>
                                        </button>
                                        <button wire:click="delete({{ $item->id }})" onclick="return confirm('Delete this item?')" class="w-8 h-8 rounded-lg bg-base-200 text-base-content/60 hover:bg-error hover:text-white transition-all flex items-center justify-center" title="Delete">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M19 7l-.867 12.142A2 2 0 0 1 16.138 21H7.862a2 2 0 0 1-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-20 bg-base-100">
                                    <div class="flex flex-col items-center gap-4 opacity-20 italic">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                                        <span class="text-xs font-black uppercase tracking-widest">No {{ ucfirst($activeTab) }} found</span>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    {{-- Test / Department / Group / Parameter Modal --}}
    <dialog id="test_modal" class="modal" wire:ignore.self>
        <div class="modal-box bg-base-100 rounded-3xl max-w-2xl border border-base-200 p-0 overflow-hidden">
            <div class="px-8 py-6 border-b border-base-200 bg-gradient-to-r from-primary/5 to-transparent flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-black text-base-content uppercase tracking-tight leading-none">{{ $editMode ? 'Edit' : 'New' }} {{ rtrim(ucfirst($activeTab), 's') }}</h3>
                    <p class="text-[10px] font-bold text-base-content/40 uppercase tracking-widest mt-1">Configure the {{ strtolower(rtrim(ucfirst($activeTab), 's')) }} details</p>
                </div>
                <button type="button" onclick="test_modal.close()" class="w-8 h-8 rounded-full bg-base-200/50 flex items-center justify-center text-base-content/40 hover:text-base-content transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path d="m18 6-12 12m0-6 12 12"/></svg>
                </button>
            </div>

            <form wire:submit.prevent="save" class="p-8 space-y-6">
                <div class="form-control w-full">
                    <label class="label pt-0"><span class="label-text text-[10px] font-black text-base-content/50 uppercase tracking-[0.2em]">Name</span></label>
                    <input type="text" wire:model="name" class="input input-bordered h-10 min-h-10 rounded-xl text-xs font-bold border-base-200 focus:ring-4 focus:ring-primary/10 transition-all uppercase" required />
                    @error('name') <span class="text-[9px] font-bold text-error uppercase mt-1 tracking-wider">{{ $message }}</span> @enderror
                </div>

                @if($activeTab === 'tests')
                    <div class="grid grid-cols-2 gap-x-6 gap-y-5">
                        <div class="form-control w-full">
                            <label class="label pt-0"><span class="label-text text-[10px] font-black text-base-content/50 uppercase tracking-[0.2em]">Department</span></label>
                            <select wire:model="selectedDepartmentId" class="select select-bordered h-10 min-h-10 rounded-xl text-xs font-bold border-base-200 focus:ring-4 focus:ring-primary/10 transition-all uppercase" required>
                                <option value="">Select Dept...</option>
                                @foreach($departments as $dept)
                                    <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                                @endforeach
                            </select>
                            @error('selectedDepartmentId') <span class="text-[9px] font-bold text-error uppercase mt-1 tracking-wider">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-control w-full">
                            <label class="label pt-0"><span class="label-text text-[10px] font-black text-base-content/50 uppercase tracking-[0.2em]">Test Group</span></label>
                            <select wire:model="selectedGroupId" class="select select-bordered h-10 min-h-10 rounded-xl text-xs font-bold border-base-200 focus:ring-4 focus:ring-primary/10 transition-all uppercase" required>
                                <option value="">Select Group...</option>
                                @foreach($groups as $grp)
                                    <option value="{{ $grp->id }}">{{ $grp->name }}</option>
                                @endforeach
                            </select>
                            @error('selectedGroupId') <span class="text-[9px] font-bold text-error uppercase mt-1 tracking-wider">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-control w-full">
                            <label class="label pt-0"><span class="label-text text-[10px] font-black text-base-content/50 uppercase tracking-[0.2em]">Method</span></label>
                            <input type="text" wire:model="method" class="input input-bordered h-10 min-h-10 rounded-xl text-xs font-bold border-base-200 focus:ring-4 focus:ring-primary/10 transition-all uppercase" placeholder="e.g. Colorimetric" />
                        </div>
                        <div class="form-control w-full">
                            <label class="label pt-0"><span class="label-text text-[10px] font-black text-base-content/50 uppercase tracking-[0.2em]">Default Price (Rs.)</span></label>
                            <input type="number" step="0.01" min="0" wire:model="default_price" class="input input-bordered h-10 min-h-10 rounded-xl text-xs font-bold border-base-200 focus:ring-4 focus:ring-primary/10 transition-all" />
                        </div>
                        <div class="form-control w-full col-span-2">
                            <label class="label pt-0"><span class="label-text text-[10px] font-black text-base-content/50 uppercase tracking-[0.2em]">Unit (Optional)</span></label>
                            <input type="text" wire:model="unit" class="input input-bordered h-10 min-h-10 rounded-xl text-xs font-bold border-base-200 focus:ring-4 focus:ring-primary/10 transition-all uppercase" placeholder="e.g. mg/dl" />
                        </div>
                    </div>
                @endif

                @if($activeTab === 'parameters')
                    @if(!$selectedTestId)
                        <div class="alert alert-warning shadow-sm rounded-xl text-[11px] font-bold uppercase tracking-wider">
                            <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-5 w-5" fill="none" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                            <span>Please assign this parameter to a specific test.</span>
                        </div>
                    @endif
                    <div class="form-control w-full">
                        <label class="label pt-0"><span class="label-text text-[10px] font-black text-base-content/50 uppercase tracking-[0.2em]">Assign to Test</span></label>
                        <select wire:model="selectedTestId" class="select select-bordered h-10 min-h-10 rounded-xl text-xs font-bold border-base-200 focus:ring-4 focus:ring-primary/10 transition-all uppercase" required>
                            <option value="">Select Test...</option>
                            @foreach($tests as $t)
                                <option value="{{ $t->id }}">{{ $t->name }} ({{ $t->department->name ?? '' }})</option>
                            @endforeach
                        </select>
                        @error('selectedTestId') <span class="text-[9px] font-bold text-error uppercase mt-1 tracking-wider">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-control w-full">
                        <label class="cursor-pointer label justify-start gap-3 rounded-xl border border-base-200 px-4 py-3 bg-base-100">
                            <input type="checkbox" wire:model="is_header" class="checkbox checkbox-primary checkbox-sm" />
                            <span class="label-text text-[10px] font-black uppercase tracking-wider">Is this a Header only? (e.g., "DIFFERENTIAL LEUKOCYTE COUNT")</span>
                        </label>
                    </div>

                    @if(!$is_header)
                        <div class="grid grid-cols-2 gap-x-6 gap-y-5">
                            <div class="form-control w-full">
                                <label class="label pt-0"><span class="label-text text-[10px] font-black text-base-content/50 uppercase tracking-[0.2em]">Unit</span></label>
                                <input type="text" wire:model="unit" class="input input-bordered h-10 min-h-10 rounded-xl text-xs font-bold border-base-200 focus:ring-4 focus:ring-primary/10 transition-all uppercase" placeholder="e.g. mg/dl" />
                            </div>
                            <div class="form-control w-full">
                                <label class="label pt-0"><span class="label-text text-[10px] font-black text-base-content/50 uppercase tracking-[0.2em]">Reference Range</span></label>
                                <input type="text" wire:model="reference_range" class="input input-bordered h-10 min-h-10 rounded-xl text-xs font-bold border-base-200 focus:ring-4 focus:ring-primary/10 transition-all" placeholder="e.g. 70-110" />
                            </div>
                        </div>
                    @endif
                @endif

                <div class="pt-6 flex justify-end gap-3 border-t border-dotted border-base-200">
                    <button type="button" onclick="test_modal.close()" class="btn btn-ghost btn-sm h-10 min-h-10 rounded-xl text-[10px] font-bold uppercase tracking-widest px-6 hover:bg-base-200 transition-all">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm h-10 min-h-10 rounded-xl text-[10px] font-black uppercase tracking-widest px-10 shadow-xl shadow-primary/20">Save {{ rtrim(ucfirst($activeTab), 's') }}</button>
                </div>
            </form>
        </div>
        <form method="dialog" class="modal-backdrop"><button>close</button></form>
    </dialog>

    {{-- Reference Range Modal --}}
    <dialog id="range_modal" class="modal" wire:ignore.self>
        <div class="modal-box bg-base-100 rounded-3xl max-w-2xl border border-base-200 p-0 overflow-hidden">
            <div class="px-8 py-6 border-b border-base-200 bg-gradient-to-r from-primary/5 to-transparent flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-black text-base-content uppercase tracking-tight leading-none">{{ $rangeId ? 'Edit' : 'New' }} Reference Range</h3>
                    <p class="text-[10px] font-bold text-base-content/40 uppercase tracking-widest mt-1">Gender &amp; age-specific normal and critical values</p>
                </div>
                <button type="button" onclick="range_modal.close()" class="w-8 h-8 rounded-full bg-base-200/50 flex items-center justify-center text-base-content/40 hover:text-base-content transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path d="m18 6-12 12m0-6 12 12"/></svg>
                </button>
            </div>

            <form wire:submit.prevent="saveRange" class="p-8 space-y-6">
                <div class="grid grid-cols-2 gap-x-6 gap-y-5">
                    <div class="form-control w-full col-span-2">
                        <label class="label pt-0"><span class="label-text text-[10px] font-black text-base-content/50 uppercase tracking-[0.2em]">Name (Optional)</span></label>
                        <input type="text" wire:model="rangeName" class="input input-bordered h-10 min-h-10 rounded-xl text-xs font-bold border-base-200 focus:ring-4 focus:ring-primary/10 transition-all uppercase" placeholder="e.g. Adult Male" />
                    </div>
                    <div class="form-control w-full">
                        <label class="label pt-0"><span class="label-text text-[10px] font-black text-base-content/50 uppercase tracking-[0.2em]">Gender</span></label>
                        <select wire:model="rangeGender" class="select select-bordered h-10 min-h-10 rounded-xl text-xs font-bold border-base-200 focus:ring-4 focus:ring-primary/10 transition-all uppercase">
                            <option value="Both">Both</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                    </div>
                    <div class="form-control w-full"></div>
                    <div class="form-control w-full">
                        <label class="label pt-0"><span class="label-text text-[10px] font-black text-base-content/50 uppercase tracking-[0.2em]">Age From</span></label>
                        <div class="flex gap-2">
                            <input type="number" min="0" wire:model="rangeAgeFrom" class="input input-bordered h-10 min-h-10 w-24 rounded-xl text-xs font-bold border-base-200 focus:ring-4 focus:ring-primary/10 transition-all" />
                            <select wire:model="rangeAgeFromType" class="select select-bordered h-10 min-h-10 flex-1 rounded-xl text-xs font-bold border-base-200 focus:ring-4 focus:ring-primary/10 transition-all uppercase">
                                <option value="Days">Days</option>
                                <option value="Months">Months</option>
                                <option value="Years">Years</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-control w-full">
                        <label class="label pt-0"><span class="label-text text-[10px] font-black text-base-content/50 uppercase tracking-[0.2em]">Age To</span></label>
                        <div class="flex gap-2">
                            <input type="number" min="0" wire:model="rangeAgeTo" class="input input-bordered h-10 min-h-10 w-24 rounded-xl text-xs font-bold border-base-200 focus:ring-4 focus:ring-primary/10 transition-all" />
                            <select wire:model="rangeAgeToType" class="select select-bordered h-10 min-h-10 flex-1 rounded-xl text-xs font-bold border-base-200 focus:ring-4 focus:ring-primary/10 transition-all uppercase">
                                <option value="Days">Days</option>
                                <option value="Months">Months</option>
                                <option value="Years">Years</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-control w-full">
                        <label class="label pt-0"><span class="label-text text-[10px] font-black text-base-content/50 uppercase tracking-[0.2em]">Normal Low</span></label>
                        <input type="number" step="any" wire:model="rangeNormalLow" class="input input-bordered h-10 min-h-10 rounded-xl text-xs font-bold border-base-200 focus:ring-4 focus:ring-primary/10 transition-all" placeholder="e.g. 13" />
                    </div>
                    <div class="form-control w-full">
                        <label class="label pt-0"><span class="label-text text-[10px] font-black text-base-content/50 uppercase tracking-[0.2em]">Normal High</span></label>
                        <input type="number" step="any" wire:model="rangeNormalHigh" class="input input-bordered h-10 min-h-10 rounded-xl text-xs font-bold border-base-200 focus:ring-4 focus:ring-primary/10 transition-all" placeholder="e.g. 18" />
                    </div>
                    <div class="form-control w-full">
                        <label class="label pt-0"><span class="label-text text-[10px] font-black text-base-content/50 uppercase tracking-[0.2em]">Critical Low</span></label>
                        <input type="number" step="any" wire:model="rangeCriticalLow" class="input input-bordered h-10 min-h-10 rounded-xl text-xs font-bold border-base-200 focus:ring-4 focus:ring-primary/10 transition-all" placeholder="e.g. 6" />
                    </div>
                    <div class="form-control w-full">
                        <label class="label pt-0"><span class="label-text text-[10px] font-black text-base-content/50 uppercase tracking-[0.2em]">Critical High</span></label>
                        <input type="number" step="any" wire:model="rangeCriticalHigh" class="input input-bordered h-10 min-h-10 rounded-xl text-xs font-bold border-base-200 focus:ring-4 focus:ring-primary/10 transition-all" placeholder="e.g. 24" />
                    </div>
                    <div class="form-control w-full col-span-2">
                        <label class="label pt-0"><span class="label-text text-[10px] font-black text-base-content/50 uppercase tracking-[0.2em]">Display Range (Report Text)</span></label>
                        <input type="text" wire:model="rangeDisplayRange" class="input input-bordered h-10 min-h-10 rounded-xl text-xs font-bold border-base-200 focus:ring-4 focus:ring-primary/10 transition-all" placeholder="e.g. 13-18 gm/dl" />
                    </div>
                </div>
                <div class="pt-6 flex justify-end gap-3 border-t border-dotted border-base-200">
                    <button type="button" onclick="range_modal.close()" class="btn btn-ghost btn-sm h-10 min-h-10 rounded-xl text-[10px] font-bold uppercase tracking-widest px-6 hover:bg-base-200 transition-all">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm h-10 min-h-10 rounded-xl text-[10px] font-black uppercase tracking-widest px-10 shadow-xl shadow-primary/20">Save Range</button>
                </div>
            </form>
        </div>
        <form method="dialog" class="modal-backdrop"><button>close</button></form>
    </dialog>
</div>
