@props([
    'variant' => 'primary', // primary|secondary|accent|info|success|warning|error|ghost|outline|neutral
    'size'    => 'sm',      // xs | sm | md | lg
    'icon'    => null,      // raw SVG inner content or bare path data shown before the label
    'name'    => null,      // named icon from the central catalog (App\Support\Icons) — preferred
    'iconOnly'=> false,     // square icon-only button
    'loading' => false,     // shows the spinner and disables
    'block'   => false,     // w-full
    'href'    => null,      // pass href to render an <a> (wire:navigate is auto-added)
    'target'  => null,
])

@php
    $glyph = $name ? \App\Support\Icons::paths($name) : \App\Support\Icons::normalize($icon);
@endphp

@php
    // ONE canonical button language. All classes are literal strings so both
    // daisyUI (btn-*) and Tailwind's scanner pick them up.
    $variants = [
        'primary'   => 'btn-primary',
        'secondary' => 'btn-secondary',
        'accent'    => 'btn-accent',
        'info'      => 'btn-info text-white',
        'success'   => 'btn-success text-white',
        'warning'   => 'btn-warning',
        'error'     => 'btn-error text-white',
        'ghost'     => 'btn-ghost',
        'outline'   => 'btn-outline',
        'neutral'   => '',
    ];

    $sizes = [
        'xs' => 'btn-xs',
        'sm' => 'btn-sm',
        'md' => '',
        'lg' => 'btn-lg',
    ];

    $classes = 'btn '
        . ($variants[$variant] ?? $variants['primary']) . ' '
        . ($sizes[$size] ?? $sizes['sm'])
        . ($block ? ' btn-block' : '')
        . ($iconOnly ? ' btn-square' : '')
        . ' gap-1.5 font-bold transition-all duration-150 active:scale-95'
        . ($variant !== 'ghost' ? ' shadow-sm shadow-primary/10' : '');
@endphp

@if($href)
    <a href="{{ $href }}" @if($target) target="{{ $target }}" @else wire:navigate.hover @endif
       {{ $attributes->merge(['class' => $classes]) }}>
        @if($loading)
            <span class="loading loading-spinner loading-xs"></span>
        @elseif($glyph)
            <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">{!! $glyph !!}</svg>
        @endif
        {{ $slot }}
    </a>
@else
    <button type="button" {{ $attributes->merge(['class' => $classes]) }} @if($loading) disabled @endif>
        @if($loading)
            <span class="loading loading-spinner loading-xs"></span>
        @elseif($glyph)
            <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">{!! $glyph !!}</svg>
        @endif
        {{ $slot }}
    </button>
@endif
