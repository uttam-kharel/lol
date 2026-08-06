@props([
    'paginator' => null,
    'perPageOptions' => [15, 30, 50, 100],
    'showPerPage' => true,
])

@php
    $total   = $paginator->total();
    $last    = $paginator->lastPage();
    $current = $paginator->currentPage();
    $start   = max(1, $current - 2);
    $end     = min($last, $current + 2);
    $from    = $total ? (($current - 1) * $paginator->perPage()) + 1 : 0;
    $to      = min($total, $current * $paginator->perPage());
@endphp

<div class="bg-base-100 px-5 py-3 border-t border-base-200 flex flex-wrap gap-4 items-center justify-between shrink-0">
    <div class="flex items-center gap-3 text-xs text-base-content/60 font-medium">
        @if($showPerPage)
        <div class="flex items-center gap-2">
            Show
            <select wire:model.live="perPage" class="select select-bordered select-xs w-16 bg-base-100 font-bold focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary/20 transition-all shadow-sm">
                @foreach($perPageOptions as $option)
                    <option value="{{ $option }}">{{ $option }}</option>
                @endforeach
            </select>
        </div>
        @endif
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
            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 transition-transform" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 18l6-6-6-6"/></svg>
        </button>
    </div>
    @endif
</div>
