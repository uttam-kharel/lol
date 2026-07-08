@extends('layouts.module')

@php $moduleName = $moduleConfig->name ?? 'Settings'; @endphp

@section('breadcrumbs')
    <x-navigation.breadcrumb-item :href="route('module.show', ['module' => 'settings'])">Settings</x-navigation.breadcrumb-item>
    <x-navigation.breadcrumb-item>Dashboard</x-navigation.breadcrumb-item>
@endsection

@section('module-content')
<div class="space-y-6 pb-10">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-neutral flex items-center justify-center shadow-lg shadow-neutral/20">
                <x-heroicon-m-cog-6-tooth class="w-5 h-5 text-neutral-content" />
            </div>
            <div>
                <h1 class="text-xl font-black text-base-content tracking-tight">Settings</h1>
                <p class="text-[11px] font-bold text-base-content/40 uppercase tracking-widest leading-none mt-1.5">System Overview & Configuration</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
        <div class="bg-base-100 border border-base-200 rounded-xl p-5 transition-all duration-200 hover:shadow-md hover:border-base-300">
            <div class="flex items-start justify-between mb-3">
                <div class="flex-1 min-w-0">
                    <p class="text-[11px] font-bold uppercase tracking-widest text-base-content/40 mb-1.5">Modules</p>
                    <p class="text-2xl font-black text-base-content tracking-tight">{{ $moduleCount }}</p>
                </div>
                <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 bg-primary/10 text-primary border-primary/20">
                    <x-heroicon-m-squares-plus class="w-5 h-5" />
                </div>
            </div>
            <div class="flex items-center gap-1.5 mt-2 pt-3 border-t border-base-100">
                <x-heroicon-m-arrow-trending-up class="w-3.5 h-3.5 text-success" />
                <span class="text-xs font-bold text-success">+{{ $moduleCount }}</span>
                <span class="text-[10px] text-base-content/40">active</span>
            </div>
        </div>

        <div class="bg-base-100 border border-base-200 rounded-xl p-5 transition-all duration-200 hover:shadow-md hover:border-base-300">
            <div class="flex items-start justify-between mb-3">
                <div class="flex-1 min-w-0">
                    <p class="text-[11px] font-bold uppercase tracking-widest text-base-content/40 mb-1.5">Active Users</p>
                    <p class="text-2xl font-black text-base-content tracking-tight">{{ $userCount }}</p>
                </div>
                <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 bg-info/10 text-info border-info/20">
                    <x-heroicon-m-users class="w-5 h-5" />
                </div>
            </div>
            <a wire:navigate.hover href="{{ url('/modules/user-management') }}" class="mt-3 inline-flex items-center gap-1 text-xs font-semibold text-primary/70 hover:text-primary transition-colors">
                View details
                <x-heroicon-m-chevron-right class="w-3.5 h-3.5" />
            </a>
        </div>

        <div class="bg-base-100 border border-base-200 rounded-xl p-5 transition-all duration-200 hover:shadow-md hover:border-base-300">
            <div class="flex items-start justify-between mb-3">
                <div class="flex-1 min-w-0">
                    <p class="text-[11px] font-bold uppercase tracking-widest text-base-content/40 mb-1.5">Patients</p>
                    <p class="text-2xl font-black text-base-content tracking-tight">{{ $patientCount }}</p>
                </div>
                <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 bg-success/10 text-success border-success/20">
                    <x-heroicon-m-user-group class="w-5 h-5" />
                </div>
            </div>
            <a wire:navigate.hover href="{{ url('/modules/patient-administration') }}" class="mt-3 inline-flex items-center gap-1 text-xs font-semibold text-primary/70 hover:text-primary transition-colors">
                View details
                <x-heroicon-m-chevron-right class="w-3.5 h-3.5" />
            </a>
        </div>

        <div class="bg-base-100 border border-base-200 rounded-xl p-5 transition-all duration-200 hover:shadow-md hover:border-base-300">
            <div class="flex items-start justify-between mb-3">
                <div class="flex-1 min-w-0">
                    <p class="text-[11px] font-bold uppercase tracking-widest text-base-content/40 mb-1.5">System</p>
                    <p class="text-2xl font-black text-base-content tracking-tight">{{ $appVersion }}</p>
                </div>
                <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 bg-accent/10 text-accent border-accent/20">
                    <x-heroicon-m-cog-6-tooth class="w-5 h-5" />
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-base-100 border border-base-200 rounded-2xl shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-base-200 flex items-center gap-3">
                <x-heroicon-m-squares-plus class="w-5 h-5 text-primary" />
                <h3 class="text-sm font-black text-base-content tracking-tight">Installed Modules</h3>
            </div>
            <div class="divide-y divide-base-200/60">
                @foreach($allModules as $mod)
                <div class="px-6 py-4 flex items-center justify-between hover:bg-base-100/50 transition-colors">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-xl bg-{{ $mod->color ?? 'base' }}/10 flex items-center justify-center">
                            <span class="text-sm font-black text-base-content/60">{{ strtoupper(substr($mod->name, 0, 2)) }}</span>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-base-content">{{ $mod->name }}</p>
                            <p class="text-[10px] text-base-content/40">{{ $mod->description ?? '' }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="badge badge-sm bg-success/10 text-success border-success/30 font-bold gap-1">
                            <x-heroicon-m-check class="w-2.5 h-2.5" />
                            Active
                        </span>
                        <a wire:navigate href="{{ url('/modules/' . $mod->id) }}"
                           class="text-[10px] font-bold text-primary hover:text-primary/70 transition-colors inline-flex items-center gap-1">
                            Open
                            <x-heroicon-m-chevron-right class="w-3 h-3" />
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="px-6 py-3 border-t border-base-200 bg-base-50/50 text-center">
                <a wire:navigate href="{{ url('/modules/settings/module-setup') }}"
                   class="text-[11px] font-bold text-primary hover:text-primary/70 transition-colors inline-flex items-center gap-1">
                    <x-heroicon-m-plus class="w-3.5 h-3.5" />
                    Manage Modules
                </a>
            </div>
        </div>

        <div class="bg-base-100 border border-base-200 rounded-2xl shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-base-200 flex items-center gap-3">
                <x-heroicon-m-server class="w-5 h-5 text-accent" />
                <h3 class="text-sm font-black text-base-content tracking-tight">System Information</h3>
            </div>
            <div class="divide-y divide-base-200/60">
                <div class="px-6 py-3.5 flex items-center justify-between">
                    <span class="text-xs font-bold text-base-content/60">Application Name</span>
                    <span class="text-xs font-semibold text-base-content">{{ $appName }}</span>
                </div>
                <div class="px-6 py-3.5 flex items-center justify-between">
                    <span class="text-xs font-bold text-base-content/60">Laravel Version</span>
                    <span class="text-xs font-semibold text-base-content">{{ $laravelVersion }}</span>
                </div>
                <div class="px-6 py-3.5 flex items-center justify-between">
                    <span class="text-xs font-bold text-base-content/60">PHP Version</span>
                    <span class="text-xs font-semibold text-base-content">{{ $phpVersion }}</span>
                </div>
                <div class="px-6 py-3.5 flex items-center justify-between">
                    <span class="text-xs font-bold text-base-content/60">Environment</span>
                    <span class="text-xs font-semibold text-base-content">{{ $appEnv }}</span>
                </div>
                <div class="px-6 py-3.5 flex items-center justify-between">
                    <span class="text-xs font-bold text-base-content/60">Debug Mode</span>
                    <span class="text-xs font-semibold {{ $appDebug ? 'text-warning' : 'text-success' }}">{{ $appDebug ? 'Enabled' : 'Disabled' }}</span>
                </div>
                <div class="px-6 py-3.5 flex items-center justify-between">
                    <span class="text-xs font-bold text-base-content/60">DB Connection</span>
                    <span class="text-xs font-semibold text-base-content">{{ strtoupper($dbConnection) }}</span>
                </div>
                <div class="px-6 py-3.5 flex items-center justify-between">
                    <span class="text-xs font-bold text-base-content/60">App Version</span>
                    <span class="text-xs font-semibold text-base-content">{{ $appVersion }}</span>
                </div>
                <div class="px-6 py-3.5 flex items-center justify-between">
                    <span class="text-xs font-bold text-base-content/60">Total DB Records</span>
                    <span class="text-xs font-semibold text-base-content">{{ number_format($patientCount + $userCount + $labOrderCount + $sampleCount) }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection