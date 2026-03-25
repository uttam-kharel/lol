@props([
    'type'        => 'info',
    'title'       => null,
    'dismissible' => false,
    'icon'        => null,
])

@php
    $typeMap = [
        'info'    => ['alert-info',    'text-info',    'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
        'success' => ['alert-success', 'text-success', 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
        'warning' => ['alert-warning', 'text-warning', 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z'],
        'error'   => ['alert-error',   'text-error',   'M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z'],
    ];
    [$alertClass, $iconColor, $iconPath] = $typeMap[$type] ?? $typeMap['info'];
@endphp

<div role="alert" {{ $attributes->merge(['class' => "alert $alertClass border-none shadow-sm"]) }}>
    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0 {{ $iconColor }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconPath }}"/>
    </svg>
    <div class="flex-1">
        @if($title)
            <h4 class="font-bold text-sm">{{ $title }}</h4>
        @endif
        <p class="{{ $title ? 'text-xs mt-0.5 opacity-80' : 'text-sm' }}">{{ $slot }}</p>
    </div>
    @if($dismissible)
        <button onclick="this.closest('[role=alert]').remove()" class="btn btn-ghost btn-xs btn-circle opacity-60 hover:opacity-100">✕</button>
    @endif
</div>
