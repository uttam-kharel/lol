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
    $variantMap = [
        'primary'   => $outline ? 'btn-outline btn-primary'   : ($ghost ? 'btn-ghost' : 'btn-primary'),
        'secondary' => $outline ? 'btn-outline btn-secondary' : 'btn-secondary',
        'accent'    => $outline ? 'btn-outline btn-accent'    : 'btn-accent',
        'neutral'   => $outline ? 'btn-outline btn-neutral'   : 'btn-neutral',
        'ghost'     => 'btn-ghost',
        'error'     => $outline ? 'btn-outline btn-error'     : 'btn-error',
        'success'   => $outline ? 'btn-outline btn-success'   : 'btn-success',
        'warning'   => $outline ? 'btn-outline btn-warning'   : 'btn-warning',
        'info'      => $outline ? 'btn-outline btn-info'      : 'btn-info',
        'link'      => 'btn-link',
    ];

    $sizeMap = [
        'xs' => 'btn-xs',
        'sm' => 'btn-sm',
        'md' => '',
        'lg' => 'btn-lg',
        'xl' => 'btn-xl',
    ];

    $classes = collect([
        'btn',
        $variantMap[$variant] ?? 'btn-primary',
        $sizeMap[$size] ?? '',
        $block ? 'w-full' : '',
        $circle ? 'btn-circle' : '',
        $square ? 'btn-square' : '',
        $loading ? 'btn-disabled' : '',
    ])->filter()->implode(' ');
@endphp

<button
    type="{{ $type }}"
    {{ $attributes->merge(['class' => $classes]) }}
    @if($loading) disabled @endif
>
    @if($loading)
        <span class="loading loading-spinner loading-xs"></span>
    @elseif($icon)
        {!! $icon !!}
    @endif

    @if(!$circle && !$square)
        {{ $slot }}
    @endif

    @if($iconEnd && !$loading && !$circle && !$square)
        {!! $iconEnd !!}
    @endif
</button>
