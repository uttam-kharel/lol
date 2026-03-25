@props([
    'type'     => 'success',
    'message'  => '',
    'position' => 'bottom-right',
    'duration' => 4000,
    'id'       => 'toast-' . uniqid(),
])

@php
    $positionMap = [
        'top-right'    => 'toast-top toast-end',
        'top-left'     => 'toast-top toast-start',
        'top-center'   => 'toast-top toast-center',
        'bottom-right' => 'toast-bottom toast-end',
        'bottom-left'  => 'toast-bottom toast-start',
        'bottom-center'=> 'toast-bottom toast-center',
    ];
    $alertMap = [
        'success' => 'alert-success',
        'error'   => 'alert-error',
        'warning' => 'alert-warning',
        'info'    => 'alert-info',
    ];
@endphp

<div class="toast {{ $positionMap[$position] ?? 'toast-bottom toast-end' }} z-[9999]" id="{{ $id }}">
    <div class="alert {{ $alertMap[$type] ?? 'alert-info' }} border-none shadow-xl pr-3">
        <span class="text-sm font-medium">{{ $message ?: $slot }}</span>
        <button onclick="document.getElementById('{{ $id }}').remove()" class="btn btn-ghost btn-circle btn-xs opacity-70 hover:opacity-100">✕</button>
    </div>
</div>

@if($duration > 0)
    <script>
        setTimeout(() => {
            const el = document.getElementById('{{ $id }}');
            if (el) { el.style.opacity = '0'; el.style.transition = 'opacity 0.3s'; setTimeout(() => el.remove(), 300); }
        }, {{ $duration }});
    </script>
@endif
