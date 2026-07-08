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
    </div>

    {{-- Stats/Overview Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        @for($i = 1; $i <= 4; $i++)
            <div class="bg-base-100 p-5 rounded-2xl border border-base-200 shadow-sm hover:shadow-md transition-all group">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-10 h-10 rounded-xl bg-primary/10 flex items-center justify-center text-primary group-hover:scale-110 transition-transform">
                        <x-heroicon-m-document-text class="w-5 h-5" />
                    </div>
                </div>
                <div class="text-[11px] font-bold text-base-content/40 uppercase tracking-widest mb-1">Total Items {{ $i }}</div>
                <div class="text-2xl font-black text-base-content tracking-tight">&mdash;</div>
            </div>
        @endfor
    </div>

    {{-- Placeholder for charts or tables --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-base-100 border border-base-200 rounded-3xl p-6 min-h-[400px] shadow-sm flex flex-col items-center justify-center text-center">
            <div class="w-20 h-20 bg-base-200 rounded-3xl flex items-center justify-center mb-4">
                <x-heroicon-m-chart-bar class="w-10 h-10 text-base-content/20" />
            </div>
            <h3 class="text-base font-bold text-base-content mb-2">Coming Soon</h3>
            <p class="text-xs text-base-content/40 max-w-xs leading-relaxed">This section will show real-time activity and analytics for the {{ $moduleName }} module once connected to the database.</p>
        </div>

        <div class="bg-base-100 border border-base-200 rounded-3xl p-6 shadow-sm">
            <h3 class="text-base font-bold text-base-content mb-4 tracking-tight">Recent Actions</h3>
            <div class="flex flex-col items-center justify-center text-center py-8">
                <p class="text-xs text-base-content/40 leading-relaxed">No recent actions available yet. Activity will appear here once the module is fully implemented.</p>
            </div>
        </div>
    </div>
</div>
@endsection
