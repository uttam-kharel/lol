@extends('layouts.module', ['moduleName' => $moduleConfig->name ?? 'User Management'])

@section('breadcrumbs')
    <x-navigation.breadcrumb-item :href="route('module.show', ['module' => 'user-management'])">User Management</x-navigation.breadcrumb-item>
    <x-navigation.breadcrumb-item>Dashboard</x-navigation.breadcrumb-item>
@endsection

@section('module-content')
<div class="space-y-6 pb-10">
    <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-warning/10 flex items-center justify-center shadow-sm border border-warning/20">
            <x-heroicon-m-users class="w-5 h-5 text-warning" />
        </div>
        <div>
            <h1 class="text-xl font-black text-base-content tracking-tight">{{ $moduleConfig->name ?? 'User Management' }}</h1>
            <p class="text-[11px] font-bold text-base-content/40 uppercase tracking-widest leading-none mt-1.5">System Accounts & Access Control</p>
        </div>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
        <div class="bg-base-100 border border-base-200 rounded-xl p-5 transition-all duration-200 hover:shadow-md hover:border-base-300">
            <div class="flex items-start justify-between mb-3">
                <div class="flex-1 min-w-0">
                    <p class="text-[11px] font-bold uppercase tracking-widest text-base-content/40 mb-1.5">Active Users</p>
                    <p class="text-2xl font-black text-base-content tracking-tight">{{ $activeUsers }}</p>
                </div>
                <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 bg-success/10 text-success border-success/20">
                    <x-heroicon-m-check-circle class="w-5 h-5" />
                </div>
            </div>
            <div class="flex items-center gap-1.5 mt-2 pt-3 border-t border-base-100">
                <x-heroicon-m-arrow-trending-up class="w-3.5 h-3.5 text-success" />
                <span class="text-xs font-bold text-success">+{{ $activeUsers }}</span>
                <span class="text-[10px] text-base-content/40">active</span>
            </div>
        </div>

        <div class="bg-base-100 border border-base-200 rounded-xl p-5 transition-all duration-200 hover:shadow-md hover:border-base-300">
            <div class="flex items-start justify-between mb-3">
                <div class="flex-1 min-w-0">
                    <p class="text-[11px] font-bold uppercase tracking-widest text-base-content/40 mb-1.5">Total Users</p>
                    <p class="text-2xl font-black text-base-content tracking-tight">{{ $totalUsers }}</p>
                </div>
                <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 bg-base-200/50 text-base-content/60 border-base-200">
                    <x-heroicon-m-users class="w-5 h-5" />
                </div>
            </div>
            <div class="flex items-center gap-1.5 mt-2 pt-3 border-t border-base-100">
                <x-heroicon-m-arrow-trending-up class="w-3.5 h-3.5 text-base-content/40" />
                <span class="text-xs font-bold text-base-content/60">{{ $totalUsers }}</span>
                <span class="text-[10px] text-base-content/40">registered</span>
            </div>
        </div>

        <div class="bg-base-100 border border-base-200 rounded-xl p-5 transition-all duration-200 hover:shadow-md hover:border-base-300">
            <div class="flex items-start justify-between mb-3">
                <div class="flex-1 min-w-0">
                    <p class="text-[11px] font-bold uppercase tracking-widest text-base-content/40 mb-1.5">With Role</p>
                    <p class="text-2xl font-black text-base-content tracking-tight">{{ $usersWithRole }}</p>
                </div>
                <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 bg-accent/10 text-accent border-accent/20">
                    <x-heroicon-m-key class="w-5 h-5" />
                </div>
            </div>
            <div class="flex items-center gap-1.5 mt-2 pt-3 border-t border-base-100">
                <x-heroicon-m-shield-check class="w-3.5 h-3.5 text-accent" />
                <span class="text-xs font-bold text-accent">{{ $totalUsers > 0 ? round(($usersWithRole / $totalUsers) * 100) : 0 }}%</span>
                <span class="text-[10px] text-base-content/40">assigned</span>
            </div>
        </div>

        <div class="bg-base-100 border border-base-200 rounded-xl p-5 transition-all duration-200 hover:shadow-md hover:border-base-300">
            <div class="flex items-start justify-between mb-3">
                <div class="flex-1 min-w-0">
                    <p class="text-[11px] font-bold uppercase tracking-widest text-base-content/40 mb-1.5">Uptime</p>
                    <p class="text-2xl font-black text-base-content tracking-tight">{{ floor(microtime(true) - $_SERVER['REQUEST_TIME'] ?? time()) / 86400 > 1 ? number_format((microtime(true) - ($_SERVER['REQUEST_TIME'] ?? time())) / 86400, 1) . 'd' : 'Online' }}</p>
                </div>
                <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 bg-success/10 text-success border-success/20">
                    <x-heroicon-m-signal class="w-5 h-5" />
                </div>
            </div>
            <div class="flex items-center gap-1.5 mt-2 pt-3 border-t border-base-100">
                <x-heroicon-m-check-circle class="w-3.5 h-3.5 text-success" />
                <span class="text-xs font-bold text-success">Running</span>
                <span class="text-[10px] text-base-content/40">since {{ date('M j, Y', $_SERVER['REQUEST_TIME'] ?? time()) }}</span>
            </div>
        </div>
    </div>

    <h3 class="text-sm font-black text-base-content tracking-tight mt-4 flex items-center gap-2">
        <x-heroicon-m-arrow-right-on-rectangle class="w-4 h-4 text-warning" />
        Quick Actions
    </h3>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <a wire:navigate href="{{ route('module.show', ['module' => 'user-management', 'submodule' => 'user-setup']) }}"
           class="group bg-base-100 border border-base-200 rounded-xl px-5 py-6 shadow-sm hover:shadow-md hover:border-warning/40 transition-all duration-200">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-warning/10 flex items-center justify-center text-warning border border-warning/20 group-hover:bg-warning group-hover:text-white transition-all duration-200">
                    <x-heroicon-m-user-plus class="w-6 h-6" stroke-width="1.5" />
                </div>
                <div class="min-w-0">
                    <h2 class="text-sm font-black text-base-content tracking-tight group-hover:text-warning transition-colors">User Setup</h2>
                    <p class="text-[10px] font-bold text-base-content/30 uppercase tracking-[0.15em] mt-0.5">Create & Manage Accounts</p>
                </div>
            </div>
        </a>

        <a wire:navigate href="{{ route('module.show', ['module' => 'user-management', 'submodule' => 'role-setup']) }}"
           class="group bg-base-100 border border-base-200 rounded-xl px-5 py-6 shadow-sm hover:shadow-md hover:border-warning/40 transition-all duration-200">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-warning/10 flex items-center justify-center text-warning border border-warning/20 group-hover:bg-warning group-hover:text-white transition-all duration-200">
                    <x-heroicon-m-shield-check class="w-6 h-6" stroke-width="1.5" />
                </div>
                <div class="min-w-0">
                    <h2 class="text-sm font-black text-base-content tracking-tight group-hover:text-warning transition-colors">Role Setup</h2>
                    <p class="text-[10px] font-bold text-base-content/30 uppercase tracking-[0.15em] mt-0.5">Permissions & Access Levels</p>
                </div>
            </div>
        </a>

        <a wire:navigate href="{{ route('module.show', ['module' => 'user-management', 'submodule' => 'setup']) }}"
           class="group bg-base-100 border border-base-200 rounded-xl px-5 py-6 shadow-sm hover:shadow-md hover:border-warning/40 transition-all duration-200">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-warning/10 flex items-center justify-center text-warning border border-warning/20 group-hover:bg-warning group-hover:text-white transition-all duration-200">
                    <x-heroicon-m-cog-6-tooth class="w-6 h-6" stroke-width="1.5" />
                </div>
                <div class="min-w-0">
                    <h2 class="text-sm font-black text-base-content tracking-tight group-hover:text-warning transition-colors">Setup</h2>
                    <p class="text-[10px] font-bold text-base-content/30 uppercase tracking-[0.15em] mt-0.5">Module & System Configuration</p>
                </div>
            </div>
        </a>
    </div>
</div>
@endsection