@props([
    'variant' => 'neutral',
    'size'    => 'md',
    'outline' => false,
    'dot'     => false,
])

@php
    $variantMap = [
        'primary'   => $outline ? 'badge-outline badge-primary'   : 'badge-primary',
        'secondary' => $outline ? 'badge-outline badge-secondary' : 'badge-secondary',
        'accent'    => $outline ? 'badge-outline badge-accent'    : 'badge-accent',
        'neutral'   => $outline ? 'badge-outline'                 : 'badge-neutral',
        'ghost'     => 'badge-ghost',
        'success'   => $outline ? 'badge-outline badge-success'   : 'badge-success',
        'warning'   => $outline ? 'badge-outline badge-warning'   : 'badge-warning',
        'error'     => $outline ? 'badge-outline badge-error'     : 'badge-error',
        'info'      => $outline ? 'badge-outline badge-info'      : 'badge-info',
    ];

    $sizeMap = [
        'xs' => 'badge-xs',
        'sm' => 'badge-sm',
        'md' => '',
        'lg' => 'badge-lg',
    ];
@endphp

<span {{ $attributes->merge(['class' => collect(['badge', $variantMap[$variant] ?? 'badge-neutral', $sizeMap[$size] ?? ''])->filter()->implode(' ')]) }}>
    @if($dot)
        <span class="w-1.5 h-1.5 rounded-full bg-current opacity-80 mr-1"></span>
    @endif
    {{ $slot }}
</span>
