@extends('layouts.module')

@php $moduleName = $moduleConfig->name ?? 'Reports'; @endphp

@section('breadcrumbs')
    <x-navigation.breadcrumb-item :href="route('module.show', ['module' => 'reports'])">Reports</x-navigation.breadcrumb-item>
    <x-navigation.breadcrumb-item>Lab Reports</x-navigation.breadcrumb-item>
@endsection

@section('module-content')
<div class="space-y-6 pb-10">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-info flex items-center justify-center shadow-lg shadow-info/20">
                <x-heroicon-m-document-text class="w-5 h-5 text-info-content" />
            </div>
            <div>
                <h1 class="text-xl font-black text-base-content tracking-tight">Lab Reports</h1>
                <p class="text-[11px] font-bold text-base-content/40 uppercase tracking-widest leading-none mt-1.5">Dispatched Patient Reports</p>
            </div>
        </div>
    </div>

    @php
        $patientsCount = $dispatchedOrders->pluck('patient_id')->unique()->count();
        $topTests = $dispatchedOrders->flatMap(fn($o) => $o->samples)->groupBy(fn($s) => $s->test->name ?? 'Unknown')
            ->map(fn($g) => $g->count())->sortDesc()->take(5);
        $todayCount = $dispatchedOrders->filter(fn($o) => $o->dispatches->first()?->dispatched_at?->isToday())->count();
        $thisMonth = $dispatchedOrders->filter(fn($o) => $o->dispatches->first()?->dispatched_at?->isCurrentMonth())->count();
    @endphp

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-base-100 p-5 rounded-2xl border border-base-200 shadow-sm flex flex-col justify-between h-36 relative overflow-hidden group hover:border-info/30 transition-all">
            <div class="flex justify-between items-start z-10">
                <div>
                    <h4 class="text-[10px] font-black uppercase tracking-widest text-base-content/40 mb-1">Total Dispatched</h4>
                    <p class="text-3xl font-black text-base-content tracking-tight">{{ $dispatchedOrders->count() }}</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-info/10 flex items-center justify-center shrink-0">
                    <x-heroicon-m-check-circle class="w-5 h-5 text-info" />
                </div>
            </div>
        </div>

        <div class="bg-base-100 p-5 rounded-2xl border border-base-200 shadow-sm flex flex-col justify-between h-36 relative overflow-hidden group hover:border-success/30 transition-all">
            <div class="flex justify-between items-start z-10">
                <div>
                    <h4 class="text-[10px] font-black uppercase tracking-widest text-base-content/40 mb-1">Unique Patients</h4>
                    <p class="text-3xl font-black text-base-content tracking-tight">{{ $patientsCount }}</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-success/10 flex items-center justify-center shrink-0">
                    <x-heroicon-m-users class="w-5 h-5 text-success" />
                </div>
            </div>
        </div>

        <div class="bg-base-100 p-5 rounded-2xl border border-base-200 shadow-sm flex flex-col justify-between h-36 relative overflow-hidden group hover:border-accent/30 transition-all">
            <div class="flex justify-between items-start z-10">
                <div>
                    <h4 class="text-[10px] font-black uppercase tracking-widest text-base-content/40 mb-1">Today</h4>
                    <p class="text-3xl font-black text-base-content tracking-tight">{{ $todayCount }}</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-accent/10 flex items-center justify-center shrink-0">
                    <x-heroicon-m-calendar class="w-5 h-5 text-accent" />
                </div>
            </div>
        </div>

        <div class="bg-base-100 p-5 rounded-2xl border border-base-200 shadow-sm flex flex-col justify-between h-36 relative overflow-hidden group hover:border-primary/30 transition-all">
            <div class="flex justify-between items-start z-10">
                <div>
                    <h4 class="text-[10px] font-black uppercase tracking-widest text-base-content/40 mb-1">This Month</h4>
                    <p class="text-3xl font-black text-base-content tracking-tight">{{ $thisMonth }}</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-primary/10 flex items-center justify-center shrink-0">
                    <x-heroicon-m-chart-bar class="w-5 h-5 text-primary" />
                </div>
            </div>
        </div>
    </div>

    @if($topTests->isNotEmpty())
    <div class="bg-base-100 border border-base-200 rounded-2xl shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-base-200">
            <h3 class="text-sm font-black text-base-content tracking-tight">Top Tests Dispatched</h3>
        </div>
        <div class="px-6 py-4">
            <div class="flex flex-wrap gap-3">
                @foreach($topTests as $testName => $count)
                    <div class="px-3 py-2 rounded-xl bg-info/10 border border-info/20 flex items-center gap-3">
                        <span class="text-[11px] font-bold text-base-content/80">{{ $testName }}</span>
                        <span class="badge badge-info badge-sm font-black">{{ $count }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <div class="bg-base-100 border border-base-200 rounded-2xl shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-base-200 flex items-center justify-between">
            <h3 class="text-sm font-black text-base-content tracking-tight">Dispatched Reports</h3>
            <span class="text-xs text-base-content/40">{{ $dispatchedOrders->count() }} records</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-xs">
                <thead>
                    <tr class="bg-base-200/50 text-base-content/60 uppercase tracking-wider text-[10px]">
                        <th class="text-left px-4 py-3 font-bold">Lab No</th>
                        <th class="text-left px-4 py-3 font-bold">Patient</th>
                        <th class="text-left px-4 py-3 font-bold">Tests</th>
                        <th class="text-left px-4 py-3 font-bold">Bill No</th>
                        <th class="text-left px-4 py-3 font-bold">Dispatched By</th>
                        <th class="text-left px-4 py-3 font-bold">Dispatched At</th>
                        <th class="text-center px-4 py-3 font-bold">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-base-200/60">
                    @forelse($dispatchedOrders as $order)
                    <tr class="hover:bg-primary/5 transition-colors group/row">
                        <td class="px-4 py-3.5 font-semibold text-base-content/80">{{ $order->lab_no }}</td>
                        <td class="px-4 py-3.5">
                            <div class="font-semibold text-base-content">{{ $order->patient->name ?? '—' }}</div>
                            <div class="text-[10px] text-base-content/40">{{ $order->patient->uhid ?? '' }} | {{ $order->patient->age ?? '' }} / {{ $order->patient->gender ?? '' }}</div>
                            <div class="text-[9px] text-base-content/30">{{ $order->patient->phone ?? '' }}</div>
                        </td>
                        <td class="px-4 py-3.5">
                            <div class="flex flex-wrap gap-1">
                                @foreach($order->samples as $sample)
                                    <span class="px-1.5 py-0.5 rounded text-[9px] font-semibold bg-base-200 text-base-content/70">{{ $sample->test->name ?? '—' }}</span>
                                @endforeach
                            </div>
                        </td>
                        <td class="px-4 py-3.5 font-semibold text-base-content/60">{{ $order->bill_no }}</td>
                        <td class="px-4 py-3.5">
                            @if($order->dispatches->isNotEmpty())
                                <span class="font-semibold text-base-content/70">{{ $order->dispatches->first()->dispatchedBy->name ?? '—' }}</span>
                            @else
                                <span class="text-base-content/40">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-3.5">
                            @if($order->dispatches->isNotEmpty())
                                <span class="font-semibold text-base-content/70">{{ $order->dispatches->first()->dispatched_at->format('d M Y h:i A') }}</span>
                            @else
                                <span class="text-base-content/40">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-3.5 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <button onclick="window.open('{{ route('billing.print', $order->id) }}', '_blank', 'width=900,height=700')"
                                        class="inline-flex items-center gap-1 text-[10px] font-bold text-info hover:text-info/70 transition-colors">
                                    <x-heroicon-m-eye class="w-3.5 h-3.5" />
                                    Preview
                                </button>
                                <a href="{{ route('billing.print', $order->id) }}" target="_blank"
                                   class="inline-flex items-center gap-1 text-[10px] font-bold text-primary hover:text-primary/70 transition-colors">
                                    <x-heroicon-m-printer class="w-3.5 h-3.5" />
                                    Print
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-4 py-12 text-center text-base-content/40">
                            <div class="flex flex-col items-center gap-2">
                                <x-heroicon-m-document-text class="w-8 h-8 text-base-content/20" />
                                <span class="text-sm font-semibold">No dispatched reports found</span>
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