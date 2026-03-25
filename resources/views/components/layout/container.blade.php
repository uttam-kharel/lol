@props([
    'size'   => '7xl',
    'padded' => true,
])

@php
    $sizeMap = [
        'sm'  => 'max-w-sm',
        'md'  => 'max-w-md',
        'lg'  => 'max-w-lg',
        'xl'  => 'max-w-xl',
        '2xl' => 'max-w-2xl',
        '4xl' => 'max-w-4xl',
        '6xl' => 'max-w-6xl',
        '7xl' => 'max-w-7xl',
        'full'=> 'max-w-full',
    ];
@endphp

<div {{ $attributes->merge(['class' => collect([$sizeMap[$size] ?? 'max-w-7xl', 'mx-auto w-full', $padded ? 'px-4 sm:px-6 lg:px-8' : ''])->filter()->implode(' ')]) }}>
    {{ $slot }}
</div>
