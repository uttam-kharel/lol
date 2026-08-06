@props([
    'striped'  => false,
    'hoverable'=> true,
    'compact'  => false,
    'bordered' => false,
    'stickyHeader' => false,
    'empty'    => 'No records found.',
    'wrapperClass' => '',
])

<div class="overflow-x-auto rounded-2xl border border-base-200 bg-base-100 {{ $wrapperClass }}">
    <table {{ $attributes->merge(['class' => collect([
        'table w-full',
        $compact  ? 'table-xs' : 'table-sm',
        $striped  ? 'table-zebra' : '',
        $bordered ? 'table-bordered' : '',
    ])->filter()->implode(' ')]) }}>

        @if(isset($head))
            <thead class="{{ $stickyHeader ? 'sticky top-0 z-20 bg-base-200 shadow-sm' : 'bg-base-200/60' }}">
                <tr class="text-base-content/60 text-[11px] uppercase tracking-wider font-bold border-b border-base-200">
                    {{ $head }}
                </tr>
            </thead>
        @endif

        <tbody class="{{ $hoverable ? 'hover' : '' }}">
            {{ $slot }}
        </tbody>

        @if(isset($foot))
            <tfoot class="bg-base-200/40">
                {{ $foot }}
            </tfoot>
        @endif
    </table>
</div>
