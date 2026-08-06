<div x-data="{
    activeTab: @entangle('activeTab'),
    activePills: @entangle('activePills'),
    searchQuery: @entangle('searchTerm').live,
    tabs: {{ json_encode($tabs) }},
    hiddenTabs: [],
    scrollPills(direction) {
        if (this.$refs.pillsContainer) {
            this.$refs.pillsContainer.scrollBy({ left: direction * 200, behavior: 'smooth' });
        }
    },
    get filteredTabs() {
        if (this.searchQuery === '') return this.hiddenTabs;
        return this.tabs.filter(tab => tab.toLowerCase().includes(this.searchQuery.toLowerCase()));
    },
    updateHiddenTabs() {
        setTimeout(() => {
            if (!this.$refs.tabsContainer) return;
            const container = this.$refs.tabsContainer;
            const containerRect = container.getBoundingClientRect();
            const newHidden = [];
            const tabElements = container.querySelectorAll('[data-tab-name]');
            tabElements.forEach(el => {
                const rect = el.getBoundingClientRect();
                if (rect.left < containerRect.left - 2 || rect.right > containerRect.right + 2) {
                    newHidden.push(el.getAttribute('data-tab-name'));
                }
            });
            if (JSON.stringify(this.hiddenTabs) !== JSON.stringify(newHidden)) {
                this.hiddenTabs = newHidden;
            }
        }, 10);
    },
    togglePill(pill) {
        $wire.togglePill(pill);
    },
    scrollToTab(tab) {
        const el = document.getElementById('tab-' + tab.replace(/\s+/g, '-'));
        if (el) {
            el.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
        }
    }
}"
x-init="
    $nextTick(() => updateHiddenTabs());
    const ro = new ResizeObserver(() => updateHiddenTabs());
    ro.observe($refs.tabsContainer);
    $watch('activeTab', value => $dispatch('tab-changed', value));
"
class="animate-fade-in flex flex-col h-full overflow-hidden gap-2 relative">

    {{-- Loading Overlay --}}
    <div wire:loading class="absolute inset-0 z-50 flex items-center justify-center bg-base-100/50 backdrop-blur-sm rounded-2xl">
        <span class="loading loading-spinner text-primary loading-lg"></span>
    </div>

    {{-- Tabs Row --}}
    <div class="flex items-center gap-2 pb-1 shrink-0 border-base-200 w-full relative">
        <div class="flex-1 flex items-center gap-3 overflow-x-auto no-scrollbar scroll-smooth relative"
             id="tabs-container"
             x-ref="tabsContainer"
             @scroll.passive="updateHiddenTabs">
            @foreach($tabs as $tab)
                <button
                    id="tab-{{ str_replace(' ', '-', $tab) }}"
                    data-tab-name="{{ $tab }}"
                    wire:click="setActiveTab('{{ $tab }}')"
                    @click="scrollToTab('{{ $tab }}')"
                    class="btn btn-sm shrink-0 font-bold px-4 rounded-xl transition-all duration-300 ease-out active:scale-95 {{ $activeTab === $tab ? 'bg-primary text-white shadow-lg shadow-primary/40 border-primary scale-105 ring-2 ring-primary/20 z-10' : 'bg-base-100 border border-base-300 text-base-content/70 hover:bg-base-200 hover:border-base-content/30 hover:text-base-content hover:scale-105' }}">
                    {{ $tab }}
                </button>
            @endforeach
        </div>
    
    </div>

    {{-- Header Content --}}
    <div class="shrink-0 bg-base-100/80 backdrop-blur-md rounded-2xl border border-base-200 shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:shadow-[0_8px_30px_rgb(0,0,0,0.08)] transition-all p-2 flex flex-col gap-1.5 relative overflow-hidden z-20">
        <div class="absolute inset-0 bg-gradient-to-br from-primary/5 via-transparent to-transparent pointer-events-none"></div>

        {{-- Top Row: date filters (Alpine manages local sync, Search pushes to server) --}}
        <div class="flex flex-wrap items-center justify-between gap-2 px-1"
             @do-search.window="doSearch()"
             x-data="{
                 fromDate: '{{ $fromDate }}',
                 toDate:   '{{ $toDate }}',
                 days: {{ $dateRangeDays }},
                 recalcDays() {
                     if (this.fromDate && this.toDate) {
                         const diff = Math.round((new Date(this.toDate) - new Date(this.fromDate)) / 86400000);
                         this.days = Math.max(0, diff);
                     }
                 },
                 applyDays() {
                     if (this.toDate) {
                         const d = new Date(this.toDate);
                         d.setDate(d.getDate() - Math.max(0, parseInt(this.days) || 0));
                         this.fromDate = d.toISOString().slice(0, 10);
                     }
                 },
                 doSearch() {
                     $wire.set('fromDate', this.fromDate);
                     $wire.set('toDate',   this.toDate);
                     $wire.set('dateRangeDays', this.days);
                     $wire.call('search');
                 },
                 doClear() {
                     const today = new Date().toISOString().slice(0, 10);
                     this.fromDate = today;
                     this.toDate   = today;
                     this.days     = 0;
                     $wire.call('clearFilters');
                 }
             }">
            <div class="flex items-center gap-3 flex-wrap">
                <div class="flex items-center gap-2.5 z-10 relative">
                    <div class="p-2 bg-primary/10 rounded-xl hidden md:block">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19.428 15.428a2 2 0 0 0-1.022-.547l-2.387-.477a6 6 0 0 0-3.86.517l-.318.158a6 6 0 0 1-3.86.517L6.05 15.21a2 2 0 0 0-1.806.547M8 4h8l-1 1v5.172a2 2 0 0 0 .586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 0 0 9 10.172V5L8 4z"/>
                        </svg>
                    </div>
                </div>

                <div class="h-6 w-px bg-base-300 hidden md:block mx-0"></div>

                <div class="flex items-center gap-2.5 flex-wrap">
                    <label class="text-xs font-bold text-base-content/60">From</label>
                    <div class="relative group">
                        <input type="date" x-model="fromDate" @change="recalcDays()" @keydown.enter="doSearch()"
                               class="input input-sm input-bordered w-32 text-xs font-semibold px-2 rounded-lg h-8 border-base-300 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all shadow-sm" />
                    </div>

                    <label class="text-xs font-bold text-base-content/60">To</label>
                    <div class="relative group">
                        <input type="date" x-model="toDate" @change="recalcDays()" @keydown.enter="doSearch()"
                               class="input input-sm input-bordered w-32 text-xs font-semibold px-2 rounded-lg h-8 border-base-300 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all shadow-sm" />
                    </div>

                    {{-- Days shortcut --}}
                    <div class="flex items-center gap-1.5">
                        <label class="text-xs font-bold text-base-content/60">Days</label>
                        <input type="number" min="0" x-model="days" @change="applyDays()" @keydown.enter="applyDays(); doSearch()"
                               class="input input-sm input-bordered w-16 text-xs font-semibold text-center rounded-lg h-8 border-base-300 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all shadow-sm"
                               placeholder="0" />
                    </div>
                </div>
            </div>

            <button @click="doClear()" class="btn btn-sm btn-ghost border border-base-300 rounded-lg text-xs font-bold text-base-content/70 flex items-center gap-1.5 h-8 hover:bg-red-50 hover:text-red-500 hover:border-red-200 transition-colors group z-10 w-full sm:w-auto mt-2 sm:mt-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-base-content/40 group-hover:text-red-500 transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 2v6h-6"/><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/></svg>
                Clear Filter
            </button>

            {{-- hidden trigger picked up by Search button below via Alpine $refs --}}
            <span x-ref="searchTrigger" class="hidden"></span>
        </div>

        {{-- Multi Filter Row --}}
        <div class="grid grid-cols-1 md:grid-cols-4 lg:grid-cols-[1fr_1fr_1fr_1fr_auto_auto] gap-2 items-end z-10 relative mt-1">
            <div class="group">
                <label class="block text-[10px] font-bold text-base-content/50 uppercase tracking-widest mb-1 px-1">Department</label>
                <select wire:model.live="department" class="select select-sm select-bordered w-full h-8 min-h-8 rounded-lg text-[11px] font-semibold text-base-content/70 border-base-300 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 shadow-sm transition-all group-hover:border-primary/50">
                    <option value="">All Departments</option>
                    @foreach($departments as $id => $name)
                        <option value="{{ $id }}">{{ $name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="group">
                <label class="block text-[10px] font-bold text-base-content/50 uppercase tracking-widest mb-1 px-1">Test Name</label>
                <select wire:model.live="testName" class="select select-sm select-bordered w-full h-8 min-h-8 rounded-lg text-[11px] font-semibold text-base-content/70 border-base-300 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 shadow-sm transition-all group-hover:border-primary/50">
                    <option value="">All Tests</option>
                    @foreach($tests as $id => $name)
                        <option value="{{ $id }}">{{ $name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="group">
                <label class="block text-[10px] font-bold text-base-content/50 uppercase tracking-widest mb-1 px-1">Scheme</label>
                <select wire:model.live="scheme" class="select select-sm select-bordered w-full h-8 min-h-8 rounded-lg text-[11px] font-semibold text-base-content/70 border-base-300 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 shadow-sm transition-all group-hover:border-primary/50">
                    <option value="">All Schemes</option>
                    @foreach($schemes as $schemeOption)
                        <option value="{{ $schemeOption }}">{{ $schemeOption }}</option>
                    @endforeach
                </select>
            </div>
            <div class="group">
                <label class="block text-[10px] font-bold text-base-content/50 uppercase tracking-widest mb-1 px-1">Referred by</label>
                <select wire:model.live="referredBy" class="select select-sm select-bordered w-full h-8 min-h-8 rounded-lg text-[11px] font-semibold text-base-content/70 border-base-300 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 shadow-sm transition-all group-hover:border-primary/50">
                    <option value="">All Referrers</option>
                    @foreach($referredBys as $ref)
                        <option value="{{ $ref }}">{{ $ref }}</option>
                    @endforeach
                </select>
            </div>

            <div class="px-2 pb-[3px]">
                <label class="block text-[10px] font-bold text-base-content/50 uppercase tracking-widest mb-1">Patient From:</label>
                <div class="flex flex-wrap items-center gap-2">
                    @foreach(['All', 'OP', 'IP', 'ER'] as $type)
                    <label class="flex items-center gap-1 cursor-pointer group">
                        <input type="radio" wire:model.live="patientFrom" value="{{ $type }}" class="radio radio-primary radio-xs transition-transform group-hover:scale-110" />
                        <span class="text-[11px] font-bold text-base-content/70 group-hover:text-base-content transition-colors">{{ $type }}</span>
                    </label>
                    @endforeach
                </div>
            </div>

            <div class="pb-[1px] w-full lg:w-32">
                <button @click="$dispatch('do-search')" class="btn btn-sm btn-primary hover:brightness-110 border-none text-primary-content font-bold h-8 min-h-8 px-4 rounded-lg shadow-lg shadow-primary/30 w-full group transition-all hover:scale-105 active:scale-95">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 mr-0.5 group-hover:-rotate-12 transition-transform" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    Search
                </button>
            </div>
        </div>

        {{-- Status Pills Row --}}
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-2 pt-1 border-t border-base-200/50 z-10 relative px-1">
            <div class="flex items-center gap-1.5 flex-1 min-w-0">
                <button @click="scrollPills(-1)" class="btn btn-xs btn-ghost btn-circle shrink-0 text-base-content/30 hover:bg-base-200 hover:text-base-content transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m15 18-6-6 6-6"/></svg>
                </button>

                <div class="flex items-center gap-1.5 overflow-x-auto no-scrollbar scroll-smooth flex-1 pt-2.5 pb-1 pr-2" x-ref="pillsContainer">
                    @foreach($currentPills as $pill)
                        <button
                            wire:click="togglePill('{{ $pill }}')"
                            class="relative btn btn-xs {{ in_array($pill, $activePills) ? 'bg-secondary text-secondary-content shadow-md shadow-secondary/30 scale-105 ring-1 ring-secondary/50 z-10' : 'bg-base-200/50 text-base-content/60 hover:bg-base-200 hover:text-base-content' }} rounded-full h-6 px-3.5 font-bold border-none transition-all duration-300 active:scale-95 shrink-0 whitespace-nowrap mr-1.5">
                            <span>{{ $pill }}</span>
                            <span class="absolute -top-2 -right-2 bg-[#f05216] text-white text-[9px] font-black px-1.5 min-w-[18px] h-[18px] flex items-center justify-center rounded-full shadow-sm ring-2 ring-base-100 transition-all {{ in_array($pill, $activePills) ? 'scale-110 shadow-md ring-base-100/50' : '' }}">
                                {{ $counts[$pill] ?? 0 }}
                            </span>
                        </button>
                    @endforeach
                </div>

                <button @click="scrollPills(1)" class="btn btn-xs btn-ghost btn-circle shrink-0 text-base-content/30 hover:bg-base-200 hover:text-base-content transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 18 6-6-6-6"/></svg>
                </button>
            </div>

            <div class="flex items-center gap-3 shrink-0 z-10 w-full sm:w-auto mt-1 sm:mt-0">
                <label class="flex items-center gap-2 cursor-pointer group hover:bg-base-200/50 px-2 py-1 rounded-lg transition-colors">
                    <input type="checkbox" class="toggle toggle-xs bg-base-300 border-none hover:bg-base-300 checked:bg-error checked:text-error-content shadow-sm transition-all" />
                    <span class="text-[11px] font-bold text-base-content/60 group-hover:text-base-content transition-colors">Stat</span>
                </label>

                <div class="relative group w-full sm:w-auto">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 absolute left-2.5 top-1/2 -translate-y-1/2 text-base-content/40 group-focus-within:text-primary transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <input type="text" wire:model.live.debounce.300ms="searchTerm" placeholder="Search UHID, LABID..." class="input input-xs input-bordered pl-7 w-full sm:w-60 text-[11px] font-semibold rounded-lg h-7 border-base-300 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all shadow-sm bg-base-100 hover:border-primary/50" />
                </div>
            </div>
        </div>
    </div>

    {{-- Main Content Views (Table) --}}
    <div class="flex-1 min-h-0 flex flex-col w-full relative pt-2">
        <div class="flex-1 min-h-0 bg-base-100 rounded-2xl border border-base-200 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] overflow-hidden flex flex-col transition-all hover:shadow-[0_4px_25px_-4px_rgba(0,0,0,0.1)]">
            @include('modules.investigation.components.pathology-table', ['patients' => $patients])
        </div>
    </div>
</div>
