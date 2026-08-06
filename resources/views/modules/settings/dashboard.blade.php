@extends('layouts.module')

@php
    $moduleName = $moduleConfig->name ?? 'Settings';

    // Live counts — every number on this page is real.
    $stats = [
        ['label' => 'Users', 'value' => number_format(\App\Models\User::count()), 'icon' => '<path d="M16 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0zM12 14a7 7 0 0 0-7 7h14a7 7 0 0 0-7-7z"/>', 'tone' => 'primary', 'href' => route('module.show', ['module' => 'settings', 'submodule' => 'user-setup'])],
        ['label' => 'Roles', 'value' => number_format(\Spatie\Permission\Models\Role::count()), 'icon' => '<path d="M15 7a2 2 0 0 1 2 2m4 0a6 6 0 0 1-7.743 5.743L11 17H9v2H7v2H4a1 1 0 0 1-1-1v-2.586a1 1 0 0 1 .293-.707l5.964-5.964A6 6 0 1 1 21 9z"/>', 'tone' => 'secondary', 'href' => route('module.show', ['module' => 'settings', 'submodule' => 'role-setup'])],
        ['label' => 'Modules', 'value' => number_format(\App\Models\Module::count()), 'icon' => '<path d="M4 5a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v4a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V5zm10 0a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v4a1 1 0 0 1-1 1h-4a1 1 0 0 1-1-1V5zM4 15a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v4a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-4zm10 0a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v4a1 1 0 0 1-1 1h-4a1 1 0 0 1-1-1v-4z"/>', 'tone' => 'accent', 'href' => route('module.show', ['module' => 'settings', 'submodule' => 'module-setup'])],
        ['label' => 'Tests', 'value' => number_format(\App\Models\Test::count()), 'icon' => '<path d="M19.428 15.428a2 2 0 0 0-1.022-.547l-2.387-.477a6 6 0 0 0-3.86.517l-.318.158a6 6 0 0 1-3.86.517L6.05 15.21a2 2 0 0 0-1.806.547M8 4h8l-1 1v5.172a2 2 0 0 0 .586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 0 0 9 10.172V5L8 4z"/>', 'tone' => 'success', 'href' => route('module.show', ['module' => 'settings', 'submodule' => 'test-setup'])],
        ['label' => 'Parameters', 'value' => number_format(\App\Models\TestParameter::count()), 'icon' => '<path d="M9 3H5a2 2 0 0 0-2 2v4m6-6h10a2 2 0 0 1 2 2v4M9 3v18m0 0h10a2 2 0 0 0 2-2v-4M9 21H5a2 2 0 0 1-2-2v-4m0 0h18"/>', 'tone' => 'warning', 'href' => route('module.show', ['module' => 'settings', 'submodule' => 'test-setup'])],
        ['label' => 'Reference Ranges', 'value' => number_format(\App\Models\ReferenceRange::count()), 'icon' => '<path d="M3 3v18h18M8 17v-5m4 5v-9m4 9v-3"/>', 'tone' => 'info', 'href' => route('module.show', ['module' => 'settings', 'submodule' => 'test-setup'])],
    ];

    $areas = [
        [
            'key' => 'module-setup', 'title' => 'Module Setup', 'tone' => 'accent',
            'desc' => 'Enable or disable system modules and control their ordering.',
            'icon' => '<path d="M4 5a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v4a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V5zm10 0a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v4a1 1 0 0 1-1 1h-4a1 1 0 0 1-1-1V5zM4 15a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v4a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-4zm10 0a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v4a1 1 0 0 1-1 1h-4a1 1 0 0 1-1-1v-4z"/>',
        ],
        [
            'key' => 'user-setup', 'title' => 'User Setup', 'tone' => 'primary',
            'desc' => 'Create and manage system users, their credentials and departments.',
            'icon' => '<path d="M16 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0zM12 14a7 7 0 0 0-7 7h14a7 7 0 0 0-7-7z"/>',
        ],
        [
            'key' => 'test-setup', 'title' => 'Test Setup', 'tone' => 'success',
            'desc' => 'Departments, groups, tests, parameters and reference ranges.',
            'icon' => '<path d="M19.428 15.428a2 2 0 0 0-1.022-.547l-2.387-.477a6 6 0 0 0-3.86.517l-.318.158a6 6 0 0 1-3.86.517L6.05 15.21a2 2 0 0 0-1.806.547M8 4h8l-1 1v5.172a2 2 0 0 0 .586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 0 0 9 10.172V5L8 4z"/>',
        ],
        [
            'key' => 'role-setup', 'title' => 'Role Setup', 'tone' => 'warning',
            'desc' => 'Define roles and assign permissions across the whole system.',
            'icon' => '<path d="M15 7a2 2 0 0 1 2 2m4 0a6 6 0 0 1-7.743 5.743L11 17H9v2H7v2H4a1 1 0 0 1-1-1v-2.586a1 1 0 0 1 .293-.707l5.964-5.964A6 6 0 1 1 21 9z"/>',
        ],
    ];
@endphp

@section('module-title', $moduleName)

@section('breadcrumbs')
    <x-navigation.breadcrumb-item :href="route('home')">Home</x-navigation.breadcrumb-item>
    <x-navigation.breadcrumb-item active="true">{{ $moduleName }}</x-navigation.breadcrumb-item>
@endsection

@section('module-content')
<div class="flex flex-col gap-5 p-1">

    {{-- ── Page Header ───────────────────────────────────────────────────── --}}
    <div class="shrink-0 bg-base-100/80 backdrop-blur-md rounded-2xl border border-base-200 shadow-[0_8px_30px_rgb(0,0,0,0.04)] p-5 flex items-center justify-between relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-primary/5 via-transparent to-transparent pointer-events-none"></div>
        <div class="flex items-center gap-4 relative z-10">
            <x-ui.icon-chip tone="neutral" size="lg" bordered name="settings" />
            <div>
                <h1 class="text-base font-bold text-base-content tracking-tight uppercase leading-none">{{ $moduleName }}</h1>
                <p class="text-[10px] font-semibold text-base-content/40 uppercase tracking-[0.2em] mt-1.5">System configuration &amp; administration</p>
            </div>
        </div>
        <div class="hidden sm:flex items-center gap-2 relative z-10">
            <x-ui.button variant="outline" size="xs" href="{{ route('module.show', ['module' => 'user-management']) }}">
                User Management
            </x-ui.button>
        </div>
    </div>

    {{-- ── Live metric row ───────────────────────────────────────────────── --}}
    <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-6 gap-3">
        @foreach($stats as $stat)
            <x-ui.metric-card
                :label="$stat['label']"
                :value="$stat['value']"
                :tone="$stat['tone']"
                :href="$stat['href']"
                :icon="$stat['icon']"
            />
        @endforeach
    </div>

    {{-- ── Quick access areas ────────────────────────────────────────────── --}}
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">
        @foreach($areas as $area)
            @php $href = route('module.show', ['module' => 'settings', 'submodule' => $area['key']]); @endphp
            <a href="{{ $href }}" class="group relative bg-base-100 rounded-2xl border border-base-200 shadow-sm p-5 hover:shadow-md hover:-translate-y-0.5 hover:border-primary/25 transition-all duration-200 overflow-hidden flex flex-col">
                <div class="absolute inset-0 bg-gradient-to-br from-primary/5 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none"></div>
                <div class="flex items-start justify-between relative z-10">
                    <x-ui.icon-chip tone="{{ $area['tone'] }}" size="lg" hover :icon="$area['icon']" />
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-base-content/20 group-hover:text-primary group-hover:translate-x-0.5 transition-all duration-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18l6-6-6-6"/></svg>
                </div>
                <h3 class="text-sm font-bold text-base-content tracking-tight mt-4 relative z-10">{{ $area['title'] }}</h3>
                <p class="text-[11px] text-base-content/45 font-medium leading-relaxed mt-1 flex-1 relative z-10">{{ $area['desc'] }}</p>
                <span class="text-[10px] font-bold uppercase tracking-widest text-primary mt-3 relative z-10">Open setup →</span>
            </a>
        @endforeach
    </div>

    {{-- ── System information ────────────────────────────────────────────── --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <div class="lg:col-span-2 bg-base-100 border border-base-200 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-bold text-base-content tracking-tight">System Status</h3>
                <span class="badge badge-success badge-sm text-[9px] font-bold gap-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-success animate-pulse"></span> ONLINE
                </span>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                @php
                    $info = [
                        ['label' => 'Application', 'value' => config('app.name') . ' · ' . app()->environment()],
                        ['label' => 'Laravel', 'value' => \Illuminate\Foundation\Application::VERSION],
                        ['label' => 'PHP', 'value' => PHP_VERSION],
                        ['label' => 'Database', 'value' => strtoupper(config('database.default'))],
                        ['label' => 'Session', 'value' => ucfirst(config('session.driver'))],
                        ['label' => 'Cache', 'value' => ucfirst(config('cache.default'))],
                    ];
                @endphp
                @foreach($info as $row)
                    <div class="rounded-xl border border-base-200 bg-base-50/50 p-3">
                        <p class="text-[9px] font-bold text-base-content/35 uppercase tracking-widest">{{ $row['label'] }}</p>
                        <p class="text-xs font-bold text-base-content mt-1 truncate">{{ $row['value'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="bg-base-100 border border-base-200 rounded-2xl p-5 shadow-sm">
            <h3 class="text-sm font-bold text-base-content tracking-tight mb-4">Database Snapshot</h3>
            <div class="space-y-3">
                @php
                    $snapshot = [
                        ['label' => 'Patients', 'value' => \App\Models\Patient::count()],
                        ['label' => 'Lab Orders', 'value' => \App\Models\LabOrder::count()],
                        ['label' => 'Findings', 'value' => \App\Models\Finding::count()],
                        ['label' => 'Departments', 'value' => \App\Models\TestDepartment::count()],
                        ['label' => 'Appointments', 'value' => \App\Models\Appointment::count()],
                    ];
                @endphp
                @foreach($snapshot as $row)
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-semibold text-base-content/45">{{ $row['label'] }}</span>
                        <span class="text-xs font-bold text-base-content tabular-nums">{{ number_format($row['value']) }}</span>
                    </div>
                    @if(!$loop->last)<div class="border-t border-base-100"></div>@endif
                @endforeach
            </div>
            <x-ui.button variant="outline" size="xs" block class="mt-4" href="{{ route('module.show', ['module' => 'settings', 'submodule' => 'module-setup']) }}">
                Manage Modules
            </x-ui.button>
        </div>
    </div>
</div>
@endsection
