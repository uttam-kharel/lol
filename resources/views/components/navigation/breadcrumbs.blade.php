@props(['homeRoute' => route('home')])

<div {{ $attributes->merge(['class' => 'flex items-center gap-2 text-sm font-semibold text-base-content/50']) }}>
    <a wire:navigate.hover href="{{ $homeRoute }}" class="hover:text-primary transition-colors flex items-center justify-center p-0.5 rounded-md hover:bg-base-200">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
    </a>
    {{ $slot }}
</div>
