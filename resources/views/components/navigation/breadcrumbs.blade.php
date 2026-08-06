@props([
    'homeRoute' => route('home'),
    'homeLabel' => 'Home',
    'size' => 'sm',
])

@php
    $sizeClasses = [
        'xs' => 'text-[10px] gap-1',
        'sm' => 'text-xs gap-1.5',
        'md' => 'text-sm gap-2',
    ];
@endphp

<nav aria-label="Breadcrumb" {{ $attributes->merge(['class' => 'flex items-center gap-1.5 text-xs font-semibold text-base-content/50']) }}>
    <a wire:navigate.hover href="{{ $homeRoute }}"
       class="flex items-center gap-1 hover:text-primary transition-colors p-0.5 rounded-md hover:bg-base-200 group"
       title="{{ $homeLabel }}">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 group-hover:text-primary transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
            <polyline points="9 22 9 12 15 12 15 22"/>
        </svg>
    </a>
    {{ $slot }}
</nav>
