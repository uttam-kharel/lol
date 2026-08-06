@props([
    'icon'    => null,
    'name'    => null,   // named icon from the central catalog — preferred
    'title'   => 'No records found',
    'message' => null,
    'action'  => null,
])

@php
    $glyph = $name ? \App\Support\Icons::svg($name, 'w-6 h-6', 1.5) : null;
@endphp

<div {{ $attributes->merge(['class' => 'flex flex-col items-center justify-center text-center px-6 py-16']) }}>
    @if($glyph || $icon)
        <div class="w-14 h-14 rounded-2xl bg-base-200 flex items-center justify-center text-base-content/25 mb-4">
            {!! $glyph ?? $icon !!}
        </div>
    @endif
    <p class="text-sm font-bold text-base-content/50">{{ $title }}</p>
    @if($message)
        <p class="text-xs text-base-content/35 mt-1 max-w-sm">{{ $message }}</p>
    @endif
    @if($action)
        <div class="mt-4">{{ $action }}</div>
    @endif
</div>
