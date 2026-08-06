@props([
    'status'   => '',
    'label'    => null,
    'dot'      => true,
    'size'     => 'sm', // sm | md
    'uppercase'=> true,
])

@php
    $key = strtolower(trim((string) $status));

    // ONE mapping for the whole system — a status always means the same
    // color everywhere. Tints are soft (10% bg + solid text) so they read
    // quietly in tables while staying scannable.
    $tints = [
        'warning'   => 'bg-warning/10 text-warning',
        'info'      => 'bg-info/10 text-info',
        'secondary' => 'bg-secondary/10 text-secondary',
        'success'   => 'bg-success/10 text-success',
        'accent'    => 'bg-accent/10 text-accent',
        'error'     => 'bg-error/10 text-error',
        'neutral'   => 'bg-base-200 text-base-content/50',
    ];

    $dots = [
        'warning'   => 'bg-warning',
        'info'      => 'bg-info',
        'secondary' => 'bg-secondary',
        'success'   => 'bg-success',
        'accent'    => 'bg-accent',
        'error'     => 'bg-error',
        'neutral'   => 'bg-base-content/30',
    ];

    $tone = match ($key) {
        // Waiting to move
        'pending', 'registered', 'booked', 'unpaid', 'no show' => 'warning',

        // In motion
        'sample collected', 'collected', 'arrived', 'in progress', 'outsource', 'outsourced' => 'info',

        // Work done, needs the next hand
        'finding entered', 'in consultation', 'in consult', 'processing', 'verifying' => 'secondary',

        // Paused for review
        'hold', 'on hold' => 'warning',

        // Approved / done
        'verified', 'paid', 'completed', 'active', 'approved', 'success' => 'success',

        // Handed over
        'dispatched', 'delivered' => 'accent',

        // Dead ends
        'cancelled', 'rejected', 'failed', 'expired' => 'error',

        default => 'neutral',
    };

    $sizeClass = match ($size) {
        'md' => 'px-3 py-1 text-xs',
        'xs' => 'px-2 py-0.5 text-[8px]',
        default => 'px-2.5 py-1 text-[10px]',
    };
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 rounded-lg font-bold leading-none whitespace-nowrap ' . $sizeClass . ' ' . ($uppercase ? 'uppercase tracking-wider ' : '') . ($tints[$tone] ?? $tints['neutral'])]) }}>
    @if($dot)
        <span class="w-1.5 h-1.5 rounded-full shrink-0 {{ $dots[$tone] ?? $dots['neutral'] }}"></span>
    @endif
    <span class="leading-none">{{ $label ?? $status }}</span>
</span>
