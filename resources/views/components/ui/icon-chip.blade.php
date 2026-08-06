@props([
    'icon'     => null,   // raw SVG inner content, or bare path data (auto-wrapped)
    'name'     => null,   // named icon from the central catalog (App\Support\Icons) — preferred
    'tone'     => 'primary', // primary|secondary|accent|info|success|warning|error|neutral
    'size'     => 'md',   // xs | sm | md | lg | xl
    'bordered' => false,
    'hover'    => false,  // group-hover:scale-110 — requires a .group ancestor
    'label'    => null,   // initials text instead of an icon (avatars)
])

@php
    // Resolve the glyph: named catalog entry wins; otherwise normalize legacy
    // path data into a well-formed <path> element (no HTML-entity games).
    $glyph = $name ? \App\Support\Icons::paths($name) : \App\Support\Icons::normalize($icon);

    // ONE canonical icon-chip language: a tinted rounded square with a matching
    // colored glyph — the same chip used on the Reports directory cards. All
    // classes are literal strings so Tailwind's scanner generates them.
    $tones = [
        'primary'   => 'bg-primary/10 text-primary',
        'secondary' => 'bg-secondary/10 text-secondary',
        'accent'    => 'bg-accent/10 text-accent',
        'info'      => 'bg-info/10 text-info',
        'success'   => 'bg-success/10 text-success',
        'warning'   => 'bg-warning/10 text-warning',
        'error'     => 'bg-error/10 text-error',
        'neutral'   => 'bg-base-200 text-base-content/60',
    ];

    $borders = [
        'primary'   => 'border-primary/20',
        'secondary' => 'border-secondary/20',
        'accent'    => 'border-accent/20',
        'info'      => 'border-info/20',
        'success'   => 'border-success/20',
        'warning'   => 'border-warning/20',
        'error'     => 'border-error/20',
        'neutral'   => 'border-base-300',
    ];

    $sizes = [
        'xs' => ['box' => 'w-8 h-8 rounded-lg',    'icon' => 'w-4 h-4', 'text' => 'text-[10px]'],
        'sm' => ['box' => 'w-9 h-9 rounded-lg',    'icon' => 'w-4 h-4', 'text' => 'text-[11px]'],
        'md' => ['box' => 'w-10 h-10 rounded-xl',  'icon' => 'w-5 h-5', 'text' => 'text-[12px]'],
        'lg' => ['box' => 'w-11 h-11 rounded-xl',  'icon' => 'w-5 h-5', 'text' => 'text-[13px]'],
        'xl' => ['box' => 'w-12 h-12 rounded-xl',  'icon' => 'w-6 h-6', 'text' => 'text-sm'],
    ];

    $sizeMap = $sizes[$size] ?? $sizes['md'];
    $box = $sizeMap['box']
        . ' ' . ($tones[$tone] ?? $tones['primary'])
        . ($bordered ? ' border ' . ($borders[$tone] ?? $borders['primary']) : '')
        . ($hover ? ' group-hover:scale-110 transition-transform duration-200' : '');
@endphp

<div {{ $attributes->merge(['class' => 'flex items-center justify-center shrink-0 ' . $box]) }}>
    @if($label !== null)
        <span class="font-black leading-none uppercase tracking-tight {{ $sizeMap['text'] }}">{{ $label }}</span>
    @elseif($glyph)
        <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" class="{{ $sizeMap['icon'] }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">{!! $glyph !!}</svg>
    @endif
</div>
