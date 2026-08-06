@props([
    'title'   => '',
    'value'   => '',
    'icon'    => null,
    'trend'   => null,
    'trendUp' => true,
    'variant' => 'primary',
    'subtitle'=> null,
    'href'    => null,
    'chart'   => null,
])

@php
    $variantMap = [
        'primary'   => 'bg-primary/10 text-primary border-primary/20',
        'secondary' => 'bg-secondary/10 text-secondary border-secondary/20',
        'accent'    => 'bg-accent/10 text-accent border-accent/20',
        'info'      => 'bg-info/10 text-info border-info/20',
        'success'   => 'bg-success/10 text-success border-success/20',
        'warning'   => 'bg-warning/10 text-warning border-warning/20',
        'error'     => 'bg-error/10 text-error border-error/20',
    ];

    $trendIcon = $trendUp
        ? 'M13 7h8m0 0v8m0-8l-8 8-4-4-6 6'
        : 'M13 17h8m0 0v-8m0 8l-8-8-4 4-6-6';
@endphp

<div {{ $attributes->merge(['class' => 'bg-base-100 border border-base-200 rounded-xl p-5 transition-all duration-200 hover:shadow-md hover:border-base-300 card-elevate']) }}>
    <div class="flex items-start justify-between mb-3">
        <div class="flex-1 min-w-0">
            <p class="text-[11px] font-bold uppercase tracking-widest text-base-content/40 mb-1.5">{{ $title }}</p>
            <p class="text-2xl font-black text-base-content tracking-tight">{{ $value }}</p>
            @if($subtitle)
                <p class="text-xs text-base-content/50 mt-0.5">{{ $subtitle }}</p>
            @endif
        </div>
        @if($icon)
            <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 {{ $variantMap[$variant] ?? $variantMap['primary'] }}">
                {!! $icon !!}
            </div>
        @endif
    </div>

    @if($trend !== null)
        <div class="flex items-center gap-1.5 mt-2 pt-3 border-t border-base-100">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 {{ $trendUp ? 'text-success' : 'text-error' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="{{ $trendIcon }}"/>
            </svg>
            <span class="text-xs font-bold {{ $trendUp ? 'text-success' : 'text-error' }}">{{ $trend }}</span>
            <span class="text-[10px] text-base-content/40">vs last period</span>
        </div>
    @endif

    @if($chart)
        <div class="mt-2">
            {{ $chart }}
        </div>
    @endif

    @if($href)
        <a wire:navigate.hover href="{{ $href }}" class="mt-3 inline-flex items-center gap-1 text-xs font-semibold text-primary/70 hover:text-primary transition-colors">
            View details
            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 18l6-6-6-6"/></svg>
        </a>
    @endif

    {{ $slot }}
</div>
