@props([
    'title'   => null,
    'footer'  => null,
    'padded'  => true,
    'compact' => false,
    'glass'   => false,
    'shadow'  => true,
    'border'  => true,
])

@php
    $classes = collect([
        'card bg-base-100 rounded-2xl',
        $shadow ? 'shadow-sm hover:shadow-[0_8px_30px_rgb(0,0,0,0.06)] transition-all duration-300' : '',
        $border ? 'border border-base-200' : '',
        $glass ? 'backdrop-blur-sm bg-base-100/80' : '',
    ])->filter()->implode(' ');

    $bodyClass = collect([
        'card-body',
        $compact ? 'p-4' : ($padded ? 'p-5 md:p-6' : 'p-0'),
    ])->filter()->implode(' ');
@endphp

<div {{ $attributes->merge(['class' => $classes]) }}>
    <div class="{{ $bodyClass }}">
        @if($title)
            <div class="flex items-center justify-between mb-4">
                <h3 class="card-title text-[15px] font-extrabold text-base-content/80 tracking-tight">{{ $title }}</h3>
                @if(isset($actions))
                    <div class="flex items-center gap-2">{{ $actions }}</div>
                @endif
            </div>
        @endif

        {{ $slot }}

        @if($footer)
            <div class="card-actions justify-end mt-4 pt-4 border-t border-base-200">
                {{ $footer }}
            </div>
        @endif
    </div>
</div>
