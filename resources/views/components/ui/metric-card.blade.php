@props([
    'label' => '',
    'value' => '',
    'icon'  => null,   // full inline SVG, or bare path data (auto-wrapped)
    'name'  => null,   // named icon from the central catalog (App\Support\Icons) — preferred
    'tone'  => 'primary', // primary|secondary|accent|info|success|warning|error|neutral
    'sub'   => null,
    'href'  => null,
])

@php
    if ($name) {
        $icon = \App\Support\Icons::svg($name, 'w-4 h-4');
    } elseif ($icon !== null && trim($icon) !== '' && !str_starts_with(ltrim($icon), '<svg')) {
        // Accept bare path data and wrap it in a proper stroke-based SVG.
        $icon = '<svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">' . \App\Support\Icons::normalize($icon) . '</svg>';
    }
@endphp

@php
    $tints = [
        'primary'   => 'bg-primary/10 text-primary',
        'secondary' => 'bg-secondary/10 text-secondary',
        'accent'    => 'bg-accent/10 text-accent',
        'info'      => 'bg-info/10 text-info',
        'success'   => 'bg-success/10 text-success',
        'warning'   => 'bg-warning/10 text-warning',
        'error'     => 'bg-error/10 text-error',
        'neutral'   => 'bg-base-200 text-base-content/60',
    ];
    $toneClass = $tints[$tone] ?? $tints['primary'];

    // Hover border color — literal strings so Tailwind's scanner picks them up.
    $hoverBorders = [
        'primary'   => 'hover:border-primary/30',
        'secondary' => 'hover:border-secondary/30',
        'accent'    => 'hover:border-accent/30',
        'info'      => 'hover:border-info/30',
        'success'   => 'hover:border-success/30',
        'warning'   => 'hover:border-warning/30',
        'error'     => 'hover:border-error/30',
        'neutral'   => 'hover:border-base-300',
    ];
    $hoverBorder = $hoverBorders[$tone] ?? $hoverBorders['primary'];

    $inner = '<div class="flex items-start justify-between gap-3 relative z-10">
        <div class="min-w-0">
            <p class="text-[10px] font-bold text-base-content/40 uppercase tracking-widest truncate">' . e($label) . '</p>
            <p class="text-2xl font-bold text-base-content tracking-tight mt-1.5 tabular-nums truncate">' . e($value) . '</p>
            ' . ($sub !== null ? '<p class="text-[10px] font-medium text-base-content/30 mt-1 truncate">' . e($sub) . '</p>' : '') . '
        </div>
        ' . ($icon ? '<div class="w-9 h-9 rounded-lg flex items-center justify-center shrink-0 ' . $toneClass . '">' . $icon . '</div>' : '') . '
    </div>';
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => 'group relative bg-base-100 rounded-2xl border border-base-200 shadow-sm p-4 hover:shadow-md hover:-translate-y-0.5 ' . $hoverBorder . ' transition-all duration-200 overflow-hidden block']) }}>
        {!! $inner !!}
    </a>
@else
    <div {{ $attributes->merge(['class' => 'group relative bg-base-100 rounded-2xl border border-base-200 shadow-sm p-4 hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 overflow-hidden']) }}>
        {!! $inner !!}
        @isset($footer)
            <div class="relative z-10 mt-4 pt-3 border-t border-base-100">{{ $footer }}</div>
        @endisset
    </div>
@endif
