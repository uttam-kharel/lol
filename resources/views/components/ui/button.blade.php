@props([
    'variant' => 'primary',
    'size'    => 'md',
    'type'    => 'button',
    'icon'    => null,
    'iconEnd' => null,
    'block'   => false,
    'loading' => false,
    'outline' => false,
    'ghost'   => false,
    'circle'  => false,
    'square'  => false,
])

@php
    // DaisyUI-based variant map matching shadcn patterns
    $variantMap = [
        'default'    => 'btn-primary',
        'primary'    => 'btn-primary',
        'secondary'  => $ghost ? 'btn-ghost' : ($outline ? 'btn-outline btn-secondary' : 'btn-secondary'),
        'accent'     => $outline ? 'btn-outline btn-accent' : 'btn-accent',
        'neutral'    => $outline ? 'btn-outline btn-neutral' : 'btn-neutral',
        'ghost'      => 'btn-ghost',
        'destructive'=> $outline ? 'btn-outline btn-error' : 'btn-error',
        'error'      => $outline ? 'btn-outline btn-error' : 'btn-error',
        'success'    => $outline ? 'btn-outline btn-success' : 'btn-success',
        'warning'    => $outline ? 'btn-outline btn-warning' : 'btn-warning',
        'info'       => $outline ? 'btn-outline btn-info' : 'btn-info',
        'link'       => 'btn-link',
        'outline'    => 'btn-outline',
    ];

    $sizeMap = [
        'xs'  => 'btn-xs min-h-0 h-7 text-[10px]',
        'sm'  => 'btn-sm min-h-0 h-8 text-xs',
        'md'  => 'min-h-0 h-10 text-sm',
        'lg'  => 'btn-lg min-h-0 h-12 text-base',
        'xl'  => 'btn-xl min-h-0 h-14 text-lg',
        'icon' => 'btn-sm min-h-0 h-9 w-9 p-0',
    ];

    $classes = collect([
        'btn rounded-lg font-semibold transition-all duration-150',
        $variantMap[$variant] ?? 'btn-primary',
        $sizeMap[$size] ?? '',
        $block ? 'w-full' : '',
        $circle ? 'btn-circle' : '',
        $square ? 'btn-square' : '',
        $loading ? 'pointer-events-none opacity-80' : '',
        'active:scale-[0.97]',
        'disabled:opacity-50 disabled:cursor-not-allowed disabled:active:scale-100',
    ])->filter()->implode(' ');
@endphp

<button
    type="{{ $type }}"
    {{ $attributes->merge(['class' => $classes]) }}
    @if($loading || $attributes->has('disabled')) disabled @endif
>
    @if($loading)
        <span class="loading loading-spinner loading-{{ $size === 'xs' ? 'xs' : ($size === 'sm' ? 'xs' : 'sm') }}"></span>
        @if(!$circle && !$square)
            <span>{{ $slot }}</span>
        @endif
    @elseif($icon && ($circle || $square))
        {!! $icon !!}
    @elseif($icon)
        {!! $icon !!}
        {{ $slot }}
    @else
        {{ $slot }}
    @endif

    @if($iconEnd && !$loading && !$circle && !$square)
        {!! $iconEnd !!}
    @endif
</button>
