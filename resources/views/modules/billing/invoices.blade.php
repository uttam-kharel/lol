@extends('layouts.module')

@php $moduleName = $moduleConfig->name ?? 'Billing'; @endphp

@section('breadcrumbs')
    <x-navigation.breadcrumb-item :href="route('module.show', ['module' => 'billing'])">Billing</x-navigation.breadcrumb-item>
    <x-navigation.breadcrumb-item>Invoices</x-navigation.breadcrumb-item>
@endsection

@section('module-content')
<div class="space-y-6 pb-10" x-data="{ previewUrl: null }">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-success flex items-center justify-center shadow-lg shadow-success/20">
                <x-heroicon-m-banknotes class="w-5 h-5 text-success-content" />
            </div>
            <div>
                <h1 class="text-xl font-black text-base-content tracking-tight">Invoices</h1>
                <p class="text-[11px] font-bold text-base-content/40 uppercase tracking-widest leading-none mt-1.5">All Billed Tests & Orders</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-base-100 p-5 rounded-2xl border border-base-200 shadow-sm flex flex-col justify-between h-36 relative overflow-hidden group hover:border-success/30 transition-all">
            <div class="flex justify-between items-start z-10">
                <div>
                    <h4 class="text-[10px] font-black uppercase tracking-widest text-base-content/40 mb-1">Total Orders</h4>
                    <p class="text-3xl font-black text-base-content tracking-tight">{{ $totalOrders }}</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-success/10 flex items-center justify-center shrink-0">
                    <x-heroicon-m-document-text class="w-5 h-5 text-success" />
                </div>
            </div>
        </div>

        <div class="bg-base-100 p-5 rounded-2xl border border-base-200 shadow-sm flex flex-col justify-between h-36 relative overflow-hidden group hover:border-success/30 transition-all">
            <div class="flex justify-between items-start z-10">
                <div>
                    <h4 class="text-[10px] font-black uppercase tracking-widest text-base-content/40 mb-1">Total Revenue</h4>
                    <p class="text-3xl font-black text-base-content tracking-tight">Rs. {{ number_format($totalAmount) }}</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-success/10 flex items-center justify-center shrink-0">
                    <x-heroicon-m-currency-dollar class="w-5 h-5 text-success" />
                </div>
            </div>
        </div>

        <div class="bg-base-100 p-5 rounded-2xl border border-base-200 shadow-sm flex flex-col justify-between h-36 relative overflow-hidden group hover:border-warning/30 transition-all">
            <div class="flex justify-between items-start z-10">
                <div>
                    <h4 class="text-[10px] font-black uppercase tracking-widest text-base-content/40 mb-1">Pending</h4>
                    <p class="text-3xl font-black text-base-content tracking-tight">{{ $pendingCount }}</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-warning/10 flex items-center justify-center shrink-0">
                    <x-heroicon-m-clock class="w-5 h-5 text-warning" />
                </div>
            </div>
        </div>

        <div class="bg-base-100 p-5 rounded-2xl border border-base-200 shadow-sm flex flex-col justify-between h-36 relative overflow-hidden group hover:border-info/30 transition-all">
            <div class="flex justify-between items-start z-10">
                <div>
                    <h4 class="text-[10px] font-black uppercase tracking-widest text-base-content/40 mb-1">Dispatched</h4>
                    <p class="text-3xl font-black text-base-content tracking-tight">{{ $dispatchedCount }}</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-info/10 flex items-center justify-center shrink-0">
                    <x-heroicon-m-check-circle class="w-5 h-5 text-info" />
                </div>
            </div>
        </div>
    </div>

    <div class="bg-base-100 border border-base-200 rounded-2xl shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-base-200 flex items-center justify-between">
            <h3 class="text-sm font-black text-base-content tracking-tight">All Lab Orders</h3>
            <span class="text-xs text-base-content/40">{{ $labOrders->count() }} records</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-xs">
                <thead>
                    <tr class="bg-base-200/50 text-base-content/60 uppercase tracking-wider text-[10px]">
                        <th class="text-left px-4 py-3 font-bold">Lab No</th>
                        <th class="text-left px-4 py-3 font-bold">Patient</th>
                        <th class="text-left px-4 py-3 font-bold">Bill No</th>
                        <th class="text-left px-4 py-3 font-bold">Date</th>
                        <th class="text-left px-4 py-3 font-bold">Tests</th>
                        <th class="text-right px-4 py-3 font-bold">Amount</th>
                        <th class="text-center px-4 py-3 font-bold">Status</th>
                        <th class="text-center px-4 py-3 font-bold">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-base-200/60">
                    @forelse($labOrders as $order)
                    @php
                        $isDispatched = $order->dispatches->count() > 0;
                        $isVerified = $order->samples->every(fn($s) => $s->status === 'Verified' || $s->status === 'Dispatched');
                        $hasFindings = $order->samples->filter(fn($s) => $s->findings->count() > 0)->isNotEmpty();
                        $isCollected = $order->samples->every(fn($s) => $s->status === 'Collected');
                        $badge = match(true) {
                            $isDispatched => ['Dispatched', 'bg-info/20 text-info border-info/30'],
                            $isVerified => ['Verified', 'bg-accent/20 text-accent border-accent/30'],
                            $hasFindings => ['Findings Entered', 'bg-indigo-100 text-indigo-700 border-indigo-300'],
                            $isCollected => ['Collected', 'bg-warning/20 text-warning-content border-warning/30'],
                            default => ['Pending', 'bg-base-200 text-base-content/60'],
                        };
                        $amount = $order->samples->sum(fn($s) => $s->test->default_price ?? 0);
                    @endphp
                    <tr class="hover:bg-primary/5 transition-colors group/row">
                        <td class="px-4 py-3.5 font-semibold text-base-content/80">{{ $order->lab_no }}</td>
                        <td class="px-4 py-3.5">
                            <div class="font-semibold text-base-content">{{ $order->patient->name ?? '—' }}</div>
                            <div class="text-[10px] text-base-content/40">{{ $order->patient->uhid ?? '' }}</div>
                        </td>
                        <td class="px-4 py-3.5 font-semibold text-base-content/60">{{ $order->bill_no }}</td>
                        <td class="px-4 py-3.5 text-base-content/60">{{ $order->created_at->format('d M Y') }}<br><span class="text-[9px]">{{ $order->created_at->format('h:i A') }}</span></td>
                        <td class="px-4 py-3.5">
                            <div class="flex flex-wrap gap-1">
                                @foreach($order->samples as $sample)
                                    <span class="px-1.5 py-0.5 rounded text-[9px] font-semibold bg-base-200 text-base-content/70">{{ $sample->test->name ?? '—' }}</span>
                                @endforeach
                            </div>
                        </td>
                        <td class="px-4 py-3.5 text-right font-bold text-base-content">Rs. {{ number_format($amount) }}</td>
                        <td class="px-4 py-3.5 text-center">
                            <span class="px-2 py-0.5 rounded text-[9px] font-bold border {{ $badge[1] }}">{{ $badge[0] }}</span>
                        </td>
                        <td class="px-4 py-3.5 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <button @click="window.open('{{ route('billing.print', $order->id) }}', '_blank', 'width=900,height=700')"
                                        class="inline-flex items-center gap-1 text-[10px] font-bold text-info hover:text-info/70 transition-colors"
                                        title="Preview">
                                    <x-heroicon-m-eye class="w-3.5 h-3.5" />
                                    Preview
                                </button>
                                <a href="{{ route('billing.print', $order->id) }}" target="_blank"
                                   class="inline-flex items-center gap-1 text-[10px] font-bold text-primary hover:text-primary/70 transition-colors"
                                   title="Reprint">
                                    <x-heroicon-m-printer class="w-3.5 h-3.5" />
                                    Print
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-4 py-12 text-center text-base-content/40">
                            <div class="flex flex-col items-center gap-2">
                                <x-heroicon-m-banknotes class="w-8 h-8 text-base-content/20" />
                                <span class="text-sm font-semibold">No lab orders found</span>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection