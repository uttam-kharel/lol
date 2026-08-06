@extends('layouts.module')

@section('module-title', 'Investigation')
@section('module-icon')
    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
    </svg>
@endsection

@php $moduleName = 'Investigation'; @endphp

@section('breadcrumbs')
    <x-navigation.breadcrumb-item :href="route('module.show', ['module' => 'investigation'])">Investigation</x-navigation.breadcrumb-item>
    <x-navigation.breadcrumb-item :href="route('module.show', ['module' => 'investigation', 'submodule' => 'report', 'item' => 'tat'])">Report</x-navigation.breadcrumb-item>
    <x-navigation.breadcrumb-item active="true">{{ $meta['title'] }}</x-navigation.breadcrumb-item>
@endsection

@section('module-content')
    <div class="flex flex-col gap-4 animate-fade-in">
        {{-- Report header --}}
        <div class="shrink-0 bg-base-100/80 backdrop-blur-md rounded-2xl border border-base-200 shadow-[0_8px_30px_rgb(0,0,0,0.04)] p-4 relative overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-br from-{{ $meta['color'] }}/10 via-transparent to-transparent pointer-events-none"></div>
            <div class="flex flex-wrap items-center justify-between gap-3 relative z-10">
                <div class="flex items-center gap-4">
                    <x-ui.icon-chip :tone="$meta['color']" size="lg" bordered :icon="$meta['icon']" />
                    <div>
                        <h1 class="text-base font-black text-base-content tracking-tight uppercase leading-none">{{ $meta['title'] }}</h1>
                        <p class="text-[10px] font-bold text-base-content/40 uppercase tracking-[0.2em] mt-1">{{ $meta['desc'] }}</p>
                    </div>
                </div>
                <span class="badge badge-{{ $meta['color'] }}/10 text-{{ $meta['color'] }} text-[9px] font-black uppercase tracking-widest h-6 px-3">Live data</span>
            </div>
        </div>

        @include('modules.investigation.reports.' . $report, ['data' => $data])
    </div>
@endsection
