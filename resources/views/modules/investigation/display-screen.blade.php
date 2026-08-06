@extends('layouts.module')

@section('module-title', 'Investigation')
@section('module-icon')
    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M9.75 17 9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2z"/>
    </svg>
@endsection

@php $moduleName = 'Investigation'; @endphp

@section('breadcrumbs')
    <x-navigation.breadcrumb-item :href="route('module.show', ['module' => 'investigation'])">Investigation</x-navigation.breadcrumb-item>
    <x-navigation.breadcrumb-item active="true">Display Screen</x-navigation.breadcrumb-item>
@endsection

@section('module-content')
<div class="flex flex-col gap-4 h-full min-h-0" x-data="displayScreen()">

    {{-- ── Header strip ────────────────────────────────────────────────── --}}
    <div class="shrink-0 bg-base-100 rounded-2xl border border-base-200 shadow-sm px-4 py-3 flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-primary/10 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            </div>
            <div>
                <h1 class="text-lg font-black text-base-content tracking-tight leading-tight">Display Screen</h1>
                <p class="text-[11px] text-base-content/50 font-semibold flex items-center gap-1.5">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-success opacity-60"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-success"></span>
                    </span>
                    Live queue · auto-refreshes every <span x-text="refreshInterval / 1000">20</span>s
                </p>
            </div>
        </div>

        <div class="flex items-center gap-2.5">
            <div class="text-right hidden sm:block">
                <p class="text-[10px] font-black uppercase tracking-[0.2em] text-base-content/40" x-text="dateStr"></p>
                <p class="text-lg font-black text-base-content tabular-nums leading-tight" x-text="timeStr">--:--:--</p>
            </div>
            <div class="w-px h-8 bg-base-200 hidden sm:block"></div>
            <button @click="toggleFullscreen()"
                    class="btn btn-sm btn-ghost border border-base-300 rounded-lg text-xs font-bold text-base-content/70 hover:text-primary hover:border-primary/40 transition-colors h-9 min-h-9">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M8 3H5a2 2 0 0 0-2 2v3m18 0V5a2 2 0 0 0-2-2h-3m0 18h3a2 2 0 0 0 2-2v-3M3 16v3a2 2 0 0 0 2 2h3"/></svg>
                <span x-text="isFullscreen ? 'Exit Fullscreen' : 'Fullscreen'">Fullscreen</span>
            </button>
            <button @click="refreshNow()"
                    class="btn btn-sm btn-primary rounded-lg text-xs font-bold h-9 min-h-9 shadow-sm shadow-primary/25 hover:brightness-110 transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 12a9 9 0 1 1-2.64-6.36M21 3v6h-6"/></svg>
                Refresh
            </button>
        </div>
    </div>

    {{-- ── Stat strip ──────────────────────────────────────────────────── --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 shrink-0">
        @foreach([
            ['key' => 'awaiting', 'label' => 'Awaiting Collection', 'tone' => 'warning', 'icon' => 'M12 6v6l4 2'],
            ['key' => 'processing', 'label' => 'Processing', 'tone' => 'info', 'icon' => 'M12 2a10 10 0 1 0 10 10'],
            ['key' => 'completed', 'label' => 'Completed', 'tone' => 'success', 'icon' => 'M20 6 9 17l-5-5'],
        ] as $stat)
        <div class="bg-base-100 rounded-2xl border border-base-200 shadow-sm px-4 py-3 flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-{{ $stat['tone'] }}/10 flex items-center justify-center shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-{{ $stat['tone'] }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $stat['icon'] }}"/></svg>
            </div>
            <div class="flex-1">
                <p class="text-[11px] font-black uppercase tracking-wider text-base-content/50">{{ $stat['label'] }}</p>
                <p class="text-2xl font-black text-base-content tabular-nums leading-none mt-0.5">
                    <span x-text="queue.counts.{{ $stat['key'] }}">{{ $queue['counts'][$stat['key']] }}</span>
                </p>
            </div>
        </div>
        @endforeach
    </div>

    {{-- ── Queue columns ───────────────────────────────────────────────── --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-3 flex-1 min-h-0">
        @foreach([
            ['key' => 'awaiting', 'label' => 'Awaiting Collection', 'tone' => 'warning', 'desc' => 'Samples not yet drawn'],
            ['key' => 'processing', 'label' => 'In Lab', 'tone' => 'info', 'desc' => 'Collected / results entered'],
            ['key' => 'completed', 'label' => 'Ready & Completed', 'tone' => 'success', 'desc' => 'Verified / dispatched'],
        ] as $col)
        <div class="bg-base-100 rounded-2xl border border-base-200 shadow-sm flex flex-col min-h-0 overflow-hidden">
            <div class="px-4 py-3 border-b border-base-200/80 flex items-center gap-2.5 shrink-0">
                <div class="w-8 h-8 rounded-lg bg-{{ $col['tone'] }}/10 flex items-center justify-center shrink-0">
                    <span class="w-2.5 h-2.5 rounded-full bg-{{ $col['tone'] }}"></span>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-[12px] font-black text-base-content tracking-tight leading-tight">{{ $col['label'] }}</p>
                    <p class="text-[10px] text-base-content/45 font-semibold leading-tight">{{ $col['desc'] }}</p>
                </div>
                <span class="badge badge-sm border-none bg-{{ $col['tone'] }}/10 text-{{ $col['tone'] }} font-black text-[11px] tabular-nums"
                      x-text="queue.counts.{{ $col['key'] }}">{{ $queue['counts'][$col['key']] }}</span>
            </div>

            <div class="flex-1 min-h-0 overflow-y-auto p-2.5 space-y-2 no-scrollbar" x-ref="col-{{ $col['key'] }}">
                {{-- server-rendered initial cards --}}
                @forelse($queue[$col['key']] as $item)
                    <div class="display-card rounded-xl border border-base-200 bg-base-100 p-3 shadow-sm hover:shadow-md hover:border-{{ $col['tone'] }}/40 transition-all">
                        <div class="flex items-center justify-between gap-2 mb-1.5">
                            <span class="font-mono text-[11px] font-black text-{{ $col['tone'] }} bg-{{ $col['tone'] }}/10 px-2 py-0.5 rounded-md tracking-wide">{{ $item['labNo'] }}</span>
                            <span class="text-[10px] font-bold text-base-content/40 tabular-nums">{{ $item['time'] }}</span>
                        </div>
                        <p class="text-[15px] font-black text-base-content leading-tight truncate" title="{{ $item['name'] }}">{{ $item['name'] }}</p>
                        <p class="text-[11px] font-semibold text-base-content/50 mb-2">{{ $item['age'] }} / {{ $item['gender'] }} · {{ $item['uhid'] }}</p>
                        <div class="flex flex-wrap gap-1">
                            @foreach($item['tests'] as $t)
                                <span class="text-[10px] font-semibold text-base-content/60 bg-base-200 px-1.5 py-0.5 rounded-md truncate max-w-full">{{ $t }}</span>
                            @endforeach
                            @if($item['testCount'] > count($item['tests']))
                                <span class="text-[10px] font-bold text-base-content/40 px-1">+{{ $item['testCount'] - count($item['tests']) }}</span>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="display-empty text-center py-10 px-4 rounded-xl border border-dashed border-base-300">
                        <p class="text-3xl mb-1 opacity-40">🧪</p>
                        <p class="text-xs font-bold text-base-content/40">Nothing here yet</p>
                        <p class="text-[10px] text-base-content/30">New orders will appear automatically</p>
                    </div>
                @endforelse

                @if($queue['counts'][$col['key']] > count($queue[$col['key']]))
                    <div class="text-center text-[10px] font-bold text-base-content/35 py-1">+ {{ $queue['counts'][$col['key']] - count($queue[$col['key']]) }} more in queue</div>
                @endif
            </div>
        </div>
        @endforeach
    </div>

    <p class="shrink-0 text-center text-[10px] font-bold text-base-content/30 uppercase tracking-[0.2em]">
        Last updated <span class="tabular-nums" x-text="queue.updatedAt">{{ $queue['updatedAt'] }}</span>
        · LIS Health Services
    </p>
</div>

<style>
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    .display-card { animation: displayIn 0.4s ease both; }
    @keyframes displayIn {
        from { opacity: 0; transform: translateY(6px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

@push('scripts')    <script>
    // Escape every DB-sourced value before it touches innerHTML (XSS guard).
    function dsEscape(str) {
        return String(str ?? '').replace(/[&<>"']/g, c => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
        }[c]));
    }

    function displayScreen() {
        return {
            queue: @js($queue),
            refreshInterval: 20000,
            timer: null,
            refreshTimer: null,
            lastFingerprint: null,
            timeStr: '--:--:--',
            dateStr: '',
            isFullscreen: false,

            init() {
                this.tick();
                // Clock ticks every second…
                this.timer = setInterval(() => this.tick(), 1000);
                // …but the queue only refreshes on the coarse cadence.
                this.refreshTimer = setInterval(() => {
                    if (!document.hidden) this.refreshNow();
                }, this.refreshInterval);

                document.addEventListener('fullscreenchange', () => {
                    this.isFullscreen = !!document.fullscreenElement;
                });
            },

            destroy() {
                clearInterval(this.timer);
                clearInterval(this.refreshTimer);
            },

            tick() {
                const now = new Date();
                this.timeStr = now.toLocaleTimeString('en-GB');
                this.dateStr = now.toLocaleDateString('en-GB', {
                    weekday: 'short', day: '2-digit', month: 'short', year: 'numeric'
                });
            },

            async refreshNow() {
                try {
                    const res = await fetch('/modules/investigation/display-screen/data', {
                        headers: { 'Accept': 'application/json' }
                    });
                    if (!res.ok) return;
                    const data = await res.json();

                    // Content fingerprint — only re-render when the queue really changed.
                    const fingerprint = JSON.stringify([data.awaiting, data.processing, data.completed]);
                    this.queue.updatedAt = data.updatedAt;
                    if (fingerprint === this.lastFingerprint) return;

                    this.lastFingerprint = fingerprint;
                    this.queue = data;
                    this.renderColumns();
                } catch (e) { /* keep last known queue on network failure */ }
            },

            renderColumns() {
                const spec = [
                    ['awaiting', 'warning', '🧪'],
                    ['processing', 'info', '⚗️'],
                    ['completed', 'success', '✅'],
                ];
                spec.forEach(([key, tone, emptyIcon]) => {
                    const el = this.$refs['col-' + key];
                    if (!el) return;
                    const items = this.queue[key] || [];
                    const total = this.queue.counts?.[key] ?? items.length;

                    if (!items.length) {
                        el.innerHTML = `
                            <div class="display-empty text-center py-10 px-4 rounded-xl border border-dashed border-base-300">
                                <p class="text-3xl mb-1 opacity-40">${emptyIcon}</p>
                                <p class="text-xs font-bold text-base-content/40">Nothing here yet</p>
                                <p class="text-[10px] text-base-content/30">New orders will appear automatically</p>
                            </div>`;
                        return;
                    }

                    el.innerHTML = items.map(item => `
                        <div class="display-card rounded-xl border border-base-200 bg-base-100 p-3 shadow-sm hover:shadow-md hover:border-${tone}/40 transition-all">
                            <div class="flex items-center justify-between gap-2 mb-1.5">
                                <span class="font-mono text-[11px] font-black text-${tone} bg-${tone}/10 px-2 py-0.5 rounded-md tracking-wide">${dsEscape(item.labNo)}</span>
                                <span class="text-[10px] font-bold text-base-content/40 tabular-nums">${dsEscape(item.time)}</span>
                            </div>
                            <p class="text-[15px] font-black text-base-content leading-tight truncate" title="${dsEscape(item.name)}">${dsEscape(item.name)}</p>
                            <p class="text-[11px] font-semibold text-base-content/50 mb-2">${dsEscape(item.age)} / ${dsEscape(item.gender)} · ${dsEscape(item.uhid)}</p>
                            <div class="flex flex-wrap gap-1">
                                ${(item.tests || []).map(t => `<span class="text-[10px] font-semibold text-base-content/60 bg-base-200 px-1.5 py-0.5 rounded-md truncate max-w-full">${dsEscape(t)}</span>`).join('')}
                                ${item.testCount > (item.tests || []).length ? `<span class="text-[10px] font-bold text-base-content/40 px-1">+${item.testCount - (item.tests || []).length}</span>` : ''}
                            </div>
                        </div>`).join('');

                    if (total > items.length) {
                        el.insertAdjacentHTML('beforeend', `
                            <div class="text-center text-[10px] font-bold text-base-content/35 py-1">+ ${total - items.length} more in queue</div>`);
                    }
                });
            },

            toggleFullscreen() {
                if (!document.fullscreenElement) {
                    document.documentElement.requestFullscreen?.();
                } else {
                    document.exitFullscreen?.();
                }
            },
        };
    }
    </script>
@endpush
@endsection
