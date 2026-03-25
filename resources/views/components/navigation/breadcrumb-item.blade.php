@props(['href' => null, 'active' => false, 'xText' => null, 'xCloak' => false])

<svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-primary/60 shrink-0 transform translate-y-[1px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>

@if($href)
    <a wire:navigate.hover href="{{ $href }}" class="hover:text-primary transition-colors">
        {{ $slot }}
    </a>
@else
    <span class="{{ $active ? 'text-base-content font-bold' : '' }}"
        @if($xText) x-text="{{ $xText }}" @endif
        @if($xCloak) x-cloak @endif>
        {{ $slot }}
    </span>
@endif
