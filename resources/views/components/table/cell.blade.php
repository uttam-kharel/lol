@props([
    'header' => false,
    'align'  => 'left',
    'nowrap' => false,
    'width'  => null,
    'sortable'=> false,
    'sortHref'=> null,
    'sorted' => null,
])

@php
    $alignMap = ['left' => 'text-left', 'center' => 'text-center', 'right' => 'text-right'];
    $tag      = $header ? 'th' : 'td';
@endphp

<{{ $tag }}
    {{ $attributes->merge(['class' => collect([
        'px-4 py-3',
        $alignMap[$align] ?? 'text-left',
        $nowrap  ? 'whitespace-nowrap' : '',
        $header  ? 'font-bold text-base-content/60' : 'text-base-content/90',
    ])->filter()->implode(' ')]) }}
    @if($width) style="width: {{ $width }}" @endif
>
    @if($sortable && $sortHref)
        <a wire:navigate.hover href="{{ $sortHref }}" class="flex items-center gap-1 group hover:text-base-content transition-colors">
            {{ $slot }}
            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 opacity-40 group-hover:opacity-70" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                @if($sorted === 'asc')
                    <path d="M12 5v14M5 12l7-7 7 7"/>
                @elseif($sorted === 'desc')
                    <path d="M12 19V5M5 12l7 7 7-7"/>
                @else
                    <path d="M8 9l4-4 4 4M16 15l-4 4-4-4"/>
                @endif
            </svg>
        </a>
    @else
        {{ $slot }}
    @endif
</{{ $tag }}>
