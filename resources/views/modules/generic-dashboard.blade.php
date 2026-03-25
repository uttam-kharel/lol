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
<div class="space-y-6">
    {{-- Header Section --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-black text-base-content tracking-tight">{{ $moduleName }}</h1>
            <p class="text-sm text-base-content/50 mt-1">Welcome to the {{ $moduleName }} module. Select a task from the sidebar to begin.</p>
        </div>
        <div class="flex items-center gap-3">
            <button class="btn btn-primary btn-sm rounded-xl px-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 mr-2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
                New Task
            </button>
        </div>
    </div>

    {{-- Stats/Overview Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        @for($i = 1; $i <= 4; $i++)
            <div class="bg-base-100 p-5 rounded-2xl border border-base-200 shadow-sm hover:shadow-md transition-all group">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-10 h-10 rounded-xl bg-primary/10 flex items-center justify-center text-primary group-hover:scale-110 transition-transform">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"/><polyline points="13 2 13 9 20 9"/></svg>
                    </div>
                    <span class="text-[10px] font-black text-success bg-success/10 px-2 py-0.5 rounded-full uppercase tracking-wider">+12%</span>
                </div>
                <div class="text-[11px] font-bold text-base-content/40 uppercase tracking-widest mb-1">Total Items {{ $i }}</div>
                <div class="text-2xl font-black text-base-content tracking-tight">{{ rand(100, 999) }}</div>
            </div>
        @endfor
    </div>

    {{-- Placeholder for charts or tables --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-base-100 border border-base-200 rounded-3xl p-6 min-h-[400px] shadow-sm flex flex-col items-center justify-center text-center">
            <div class="w-20 h-20 bg-base-200 rounded-3xl flex items-center justify-center mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-base-content/20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 3v18h18"/><path d="M18 9l-5 5-2-2-4 4"/></svg>
            </div>
            <h3 class="text-base font-bold text-base-content mb-2">Dynamic Activity Chart</h3>
            <p class="text-xs text-base-content/40 max-w-xs leading-relaxed">This section will show real-time activity and analytics for the {{ $moduleName }} module once connected to the database.</p>
        </div>

        <div class="bg-base-100 border border-base-200 rounded-3xl p-6 shadow-sm">
            <h3 class="text-base font-bold text-base-content mb-4 tracking-tight">Recent Actions</h3>
            <div class="space-y-4">
                @foreach(['User assigned role', 'System backup completed', 'Report generated', 'Settings updated'] as $action)
                    <div class="flex items-start gap-3">
                        <div class="w-2 h-2 rounded-full bg-primary mt-1.5 shrink-0"></div>
                        <div>
                            <p class="text-xs font-bold text-base-content leading-tight">{{ $action }}</p>
                            <p class="text-[10px] text-base-content/40 mt-0.5">{{ rand(1, 59) }} mins ago</p>
                        </div>
                    </div>
                @endforeach
            </div>
            <button class="btn btn-ghost btn-xs w-full mt-6 text-primary hover:bg-primary/5 rounded-lg font-bold">View Audit Logs</button>
        </div>
    </div>
</div>
@endsection
