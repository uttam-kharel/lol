@extends('layouts.module')

@section('module-title', 'Billing')
@section('module-icon')
    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-success" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
@endsection

@php $moduleName = 'Billing'; @endphp

@section('breadcrumbs')
    <x-navigation.breadcrumb-item :href="route('module.show', ['module' => 'billing'])">Billing</x-navigation.breadcrumb-item>
    <x-navigation.breadcrumb-item active="true">Dashboard</x-navigation.breadcrumb-item>
@endsection

@section('module-content')
<div class="flex flex-col gap-4 p-1 animate-fade-in">

    <x-layout.page-header
        title="Billing"
        subtitle="Invoices · Payments · Receipts"
        tone="success"
        name="credit-card" />

    {{-- Stats — scoped to the selected Today / All view --}}
    @php
        $scope = $day === 'today' ? 'today' : 'all time';
        $primaryLabel = $day === 'today' ? "Today's Billed" : 'Total Billed';
        $secondaryLabel = $day === 'today' ? 'Total Billed (all time)' : "Today's Billed";
    @endphp
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
        <x-ui.metric-card
            :label="$primaryLabel"
            value="Rs. {{ number_format($todayBilled, 2) }}"
            tone="success"
            :sub="$todayBills . ' bill' . ($todayBills === 1 ? '' : 's') . ' · Rs. ' . number_format($todayRevenue, 2) . ' collected'"
            name="banknote" />
        <x-ui.metric-card
            :label="$secondaryLabel"
            value="Rs. {{ number_format($totalBilled, 2) }}"
            tone="primary"
            :sub="'Rs. ' . number_format($totalRevenue, 2) . ' collected · ' . $scope"
            name="rupee" />
        <x-ui.metric-card
            :label="$day === 'today' ? 'Bills Today' : 'Total Bills'"
            value="{{ number_format($todayBills) }}"
            tone="info"
            :sub="$day === 'today' ? 'bills billed today' : 'all lab orders'"
            name="file-text" />
        <x-ui.metric-card
            :label="$day === 'today' ? 'Pending Today' : 'Pending Payment'"
            value="{{ number_format($pendingBills) }}"
            tone="warning"
            :sub="'not yet paid · ' . $scope"
            name="layers" />
    </div>

    {{-- Payment split --}}
    @if($methodSplit->isNotEmpty())
    <div class="bg-base-100 rounded-2xl border border-base-200 shadow-sm p-4">
        <div class="text-[10px] font-bold text-base-content/50 uppercase tracking-widest mb-3">Paid by Method{{ $day === 'today' ? ' · Today' : '' }}</div>
        <div class="flex flex-wrap gap-2">
            @foreach($methodSplit as $m)
                <span class="badge badge-ghost border-base-300 badge-md text-[10px] font-bold uppercase tracking-wider px-4 py-3">
                    {{ $m->payment_method }}
                    <span class="ml-2 text-base-content/50 font-semibold">{{ $m->c }} bills</span>
                    <span class="ml-2 text-success font-bold tabular-nums">Rs. {{ number_format((float) $m->total, 2) }}</span>
                </span>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Bills table --}}
    <div class="bg-base-100 rounded-2xl border border-base-200 shadow-sm overflow-hidden">
        <div class="px-4 py-3 border-b border-base-200 flex flex-wrap items-center justify-between gap-3">
            <div>
                <div class="text-xs font-bold text-base-content uppercase tracking-tight">Bills</div>
                <div class="text-[10px] font-medium text-base-content/40 mt-0.5">
                    {{ $orders->count() }} shown{{ $day === 'today' ? ' · today' : ' · all time' }}{{ $q !== '' ? ' · filtered' : '' }}
                </div>
            </div>
            <div class="flex items-center gap-2 w-full max-w-xs">
                <div class="flex rounded-xl border border-base-300 overflow-hidden shrink-0">
                    <a href="{{ route('module.show', ['module' => 'billing']) }}"
                       class="px-3 py-1.5 text-[10px] font-bold uppercase tracking-widest {{ $day === 'today' ? 'bg-primary text-primary-content' : 'text-base-content/50 hover:bg-base-200' }}">Today</a>
                    <a href="{{ route('module.show', ['module' => 'billing', 'day' => 'all']) }}"
                       class="px-3 py-1.5 text-[10px] font-bold uppercase tracking-widest {{ $day !== 'today' ? 'bg-primary text-primary-content' : 'text-base-content/50 hover:bg-base-200' }}">All</a>
                </div>
                <form method="GET" class="relative flex-1">
                    <input type="hidden" name="day" value="{{ $day }}" />
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-base-content/30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <input type="text" name="q" value="{{ $q }}" placeholder="Search lab no, bill no or patient..."
                           class="input input-bordered h-10 pl-9 pr-16 rounded-xl w-full text-sm" />
                    @if($q !== '')
                        <a href="{{ route('module.show', ['module' => 'billing', 'day' => $day]) }}" class="absolute right-3 top-1/2 -translate-y-1/2 text-base-content/30 hover:text-error text-[10px] font-bold uppercase">✕</a>
                    @else
                        <button class="absolute right-3 top-1/2 -translate-y-1/2 text-primary text-[10px] font-bold uppercase tracking-widest">Go</button>
                    @endif
                </form>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="table table-sm w-full">
                <thead>
                    <tr>
                        <th>Lab No</th>
                        <th>Bill No</th>
                        <th>Patient</th>
                        <th>Date</th>
                        <th class="text-center">Tests</th>
                        <th>Method</th>
                        <th class="text-center">Status</th>
                        <th class="text-right">Amount</th>
                        <th class="text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-base-100">
                    @forelse($orders as $order)
                        <tr class="hover:bg-base-200/30 transition-colors">
                            <td class="font-bold text-base-content/80">{{ $order->lab_no }}</td>
                            <td class="text-base-content/60 font-medium">{{ $order->bill_no ?? '—' }}</td>
                            <td>
                                <div class="font-bold text-base-content">{{ $order->patient?->name ?? '—' }}</div>
                                <div class="text-[10px] font-medium text-base-content/40 uppercase tracking-wider">{{ $order->patient?->uhid ?? '' }}</div>
                            </td>
                            <td class="whitespace-nowrap text-base-content/60">{{ $order->bill_date?->format('d M Y') ?? '—' }}</td>
                            <td class="text-center"><span class="badge badge-ghost badge-sm text-[9px] font-bold tabular-nums">{{ $order->samples->count() }}</span></td>
                            <td class="text-base-content/60 font-medium">
                                @php $pm = $order->payment_method; @endphp
                                {{ $pm ?? (($order->payment_status ?? 'Pending') === 'Paid' ? 'Cash' : '—') }}
                            </td>
                            <td class="text-center">
                                <x-feedback.status :status="$order->payment_status ?? 'Pending'" />
                            </td>
                            <td class="text-right">
                                @php $paid = ($order->payment_status ?? 'Pending') === 'Paid'; @endphp
                                <div class="font-bold tabular-nums {{ $paid ? 'text-success' : 'text-warning' }}">Rs. {{ number_format($order->amount, 2) }}</div>
                                @if($paid && (float) $order->paid_amount !== $order->amount)
                                    <div class="text-[9px] font-semibold text-base-content/40 tabular-nums">paid Rs. {{ number_format((float) $order->paid_amount, 2) }}</div>
                                @endif
                            </td>
                            <td class="text-right">
                                <x-ui.button variant="ghost" size="xs" href="{{ route('billing.print', $order->id) }}" target="_blank" icon="<path d='M6 9V2h12v7M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2'/><rect x='6' y='14' width='12' height='8'/>" class="text-primary hover:bg-primary/10 text-[9px] uppercase tracking-widest">
                                    Print
                                </x-ui.button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9">
                                <x-ui.empty-state name="inbox"
                                    :title="'No bills found'"
                                    :message="$q !== '' ? 'No bills match &quot;' . $q . '&quot;. Try a different search.' : 'No bills registered yet. Create the first bill to get started.'" />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
