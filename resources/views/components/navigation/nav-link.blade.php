@props([
    'href'    => '#',
    'active'  => false,
    'icon'    => null,
    'badge'   => null,
    'exact'   => false,
])

@php
    $isActive = $active || request()->is(ltrim($href, '/') . ($exact ? '' : '*'));
@endphp

<a
    wire:navigate.hover
    href="{{ $href }}"
    {{ $attributes->merge(['class' => collect([
        'flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-all duration-150',
        $isActive
            ? 'bg-primary text-primary-content shadow-sm shadow-primary/20'
            : 'text-base-content/70 hover:bg-base-200 hover:text-base-content',
    ])->implode(' ')]) }}
>
    @if($icon)
        <span class="w-4 h-4 shrink-0 {{ $isActive ? 'text-primary-content' : 'text-base-content/50' }}">
            {!! $icon !!}
        </span>
    @endif

    <span class="flex-1 leading-none">{{ $slot }}</span>

    @if($badge)
        <span class="badge badge-xs {{ $isActive ? 'badge-primary-content bg-white/20 text-white border-none' : 'badge-neutral' }}">
            {{ $badge }}
        </span>
    @endif
</a>
