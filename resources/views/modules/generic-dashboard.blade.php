@extends('layouts.module')

@php $moduleName = $moduleConfig['name']; @endphp

@section('breadcrumbs')
    <x-navigation.breadcrumb-item :href="route('module.show', ['module' => $module])">{{ $moduleName }}</x-navigation.breadcrumb-item>
    @if($submodule)
        <x-navigation.breadcrumb-item>{{ ucfirst($submodule) }}</x-navigation.breadcrumb-item>
    @else
        <x-navigation.breadcrumb-item>Dashboard</x-navigation.breadcrumb-item>
    @endif
@endsection

@section('module-content')
@php
    // Real global counts so every fallback module dashboard is live, not fake.
    $globalStats = [
        ['label' => 'Patients', 'value' => \App\Models\Patient::count(), 'icon' => 'M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8zm13 10v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75'],
        ['label' => 'Lab Orders', 'value' => \App\Models\LabOrder::count(), 'icon' => 'M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8zM14 2v6h6M9 15h6M9 11h2'],
        ['label' => 'Tests / Profiles', 'value' => \App\Models\Test::count(), 'icon' => 'M9 3H5a2 2 0 0 0-2 2v4m6-6h10a2 2 0 0 1 2 2v4M9 3v18m0 0h10a2 2 0 0 0 2-2v-4M9 21H5a2 2 0 0 1-2-2v-4m0 0h18'],
        ['label' => 'Users', 'value' => \App\Models\User::count(), 'icon' => 'M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8zm14 10v-2a4 4 0 0 0-3-3.87'],
    ];

    // Latest activity across the system (real).
    $recentOrders = \App\Models\LabOrder::with('patient')->latest('bill_date')->take(5)->get()
        ->map(fn ($o) => [
            'name' => $o->patient?->name ?? 'Unknown patient',
            'meta' => $o->lab_no . ' · ' . ($o->bill_date?->diffForHumans() ?? '—'),
        ])->all();
@endphp
<div class="space-y-6">
    {{-- Header Section --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-black text-base-content tracking-tight">{{ $moduleName }}</h1>
            <p class="text-sm text-base-content/50 mt-1">Welcome to the {{ $moduleName }} module. Select a task from the sidebar to begin.</p>
        </div>
        <div class="flex items-center gap-3">
            <x-ui.button variant="outline" size="sm" href="{{ route('module.show', ['module' => 'investigation', 'submodule' => 'pathology']) }}">
                Pathology Queue
            </x-ui.button>
            <x-ui.button variant="primary" size="sm" icon="<path d='M12 5v14M5 12h14'/>" href="{{ route('module.show', ['module' => 'patient-administration']) }}">
                New Patient
            </x-ui.button>
        </div>
    </div>

    {{-- Stats/Overview Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        @foreach($globalStats as $stat)
            <div class="bg-base-100 p-5 rounded-2xl border border-base-200 shadow-sm hover:shadow-md transition-all group">
                <div class="flex items-center justify-between mb-3">
                    <x-ui.icon-chip tone="primary" size="md" hover :icon="$stat['icon']" />
                </div>
                <div class="text-[11px] font-bold text-base-content/40 uppercase tracking-widest mb-1">{{ $stat['label'] }}</div>
                <div class="text-2xl font-black text-base-content tracking-tight tabular-nums">{{ number_format($stat['value']) }}</div>
            </div>
        @endforeach
    </div>

    {{-- Activity --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-base-100 border border-base-200 rounded-3xl p-6 min-h-[400px] shadow-sm flex flex-col items-center justify-center text-center">
            <div class="w-20 h-20 bg-base-200 rounded-3xl flex items-center justify-center mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-base-content/20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 3v18h18"/><path d="M18 9l-5 5-2-2-4 4"/></svg>
            </div>
            <h3 class="text-base font-bold text-base-content mb-2">Live Module Activity</h3>
            <p class="text-xs text-base-content/40 max-w-xs leading-relaxed">
                {{ number_format(\App\Models\LabOrder::whereDate('bill_date', today())->count()) }} orders billed today ·
                {{ number_format(\App\Models\Finding::count()) }} findings recorded ·
                {{ number_format(\App\Models\Patient::whereDate('created_at', today())->count()) }} new patients today.
            </p>
            <x-ui.button variant="outline" size="xs" class="mt-5" href="{{ route('module.show', ['module' => 'reports']) }}">
                View All Reports
            </x-ui.button>
        </div>

        <div class="bg-base-100 border border-base-200 rounded-3xl p-6 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-bold text-base-content tracking-tight">Recent Orders</h3>
            </div>
            <div class="space-y-4">
                @forelse($recentOrders as $action)
                    <div class="flex items-start gap-3">
                        <div class="w-2 h-2 rounded-full bg-primary mt-1.5 shrink-0"></div>
                        <div>
                            <p class="text-xs font-bold text-base-content leading-tight">{{ $action['name'] }}</p>
                            <p class="text-[10px] text-base-content/40 mt-0.5">{{ $action['meta'] }}</p>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-base-content/40">No orders yet.</p>
                @endforelse
            </div>
            <x-ui.button variant="ghost" size="xs" block class="mt-6 text-primary hover:bg-primary/5 rounded-lg font-bold"
                         href="{{ route('module.show', ['module' => 'investigation', 'submodule' => 'pathology']) }}">
                View Pathology Worklist
            </x-ui.button>
        </div>
    </div>
</div>
@endsection
