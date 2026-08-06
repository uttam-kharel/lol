@extends('layouts.module')

@section('module-title', 'Reports')
@section('module-icon')
    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-info" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
@endsection

@php $moduleName = 'Reports'; @endphp

@section('breadcrumbs')
    <x-navigation.breadcrumb-item :href="route('module.show', ['module' => 'reports'])">Reports</x-navigation.breadcrumb-item>
    <x-navigation.breadcrumb-item active="true">Dashboard</x-navigation.breadcrumb-item>
@endsection

@section('module-content')
<div class="flex flex-col gap-4 p-1 animate-fade-in">

    {{-- Header --}}
    <x-layout.page-header
        title="Reports"
        subtitle="Every report in the system · one place"
        tone="info"
        name="file-text" />

    {{-- Report cards --}}
    @foreach($categories as $categoryName => $reports)
    <div>
        <div class="flex items-center gap-2 mb-3">
            <div class="w-1 h-4 rounded-full bg-info"></div>
            <span class="text-[10px] font-black text-base-content/50 uppercase tracking-widest">{{ $categoryName }}</span>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3">
            @foreach($reports as $report)
            <a href="{{ $report['href'] }}"
               class="group bg-base-100 rounded-2xl border border-base-200 shadow-sm p-4 hover:shadow-md hover:-translate-y-0.5 hover:border-primary/30 transition-all">
                <div class="flex items-start justify-between mb-3">
                    <x-ui.icon-chip :tone="$report['color']" size="md" hover :icon="$report['icon']" />
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-base-content/20 group-hover:text-primary/60 group-hover:translate-x-0.5 transition-all" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 18l6-6-6-6"/></svg>
                </div>
                <div class="text-xs font-black text-base-content uppercase tracking-tight">{{ $report['title'] }}</div>
                <p class="text-[10px] font-semibold text-base-content/45 leading-relaxed mt-1 line-clamp-2">{{ $report['desc'] }}</p>
            </a>
            @endforeach
        </div>
    </div>
    @endforeach

    {{-- Directory table --}}
    <div class="bg-base-100 rounded-2xl border border-base-200 shadow-sm overflow-hidden">
        <div class="px-4 py-3 border-b border-base-200">
            <div class="text-xs font-black text-base-content uppercase tracking-tight">Reports Directory</div>
            <div class="text-[10px] font-semibold text-base-content/40 mt-0.5">All reports with their source location</div>
        </div>
        <div class="overflow-x-auto">
            <table class="table table-sm w-full">
                <thead>
                    <tr>
                        <th>Report</th>
                        <th>Category</th>
                        <th>Description</th>
                        <th class="text-right">Open</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-base-100">
                    @foreach($categories as $categoryName => $reports)
                        @foreach($reports as $report)
                            <tr class="hover:bg-base-200/30 transition-colors">
                                <td>
                                    <div class="flex items-center gap-3">
                                        <x-ui.icon-chip :tone="$report['color']" size="xs" :icon="$report['icon']" />
                                        <span class="text-xs font-bold text-base-content">{{ $report['title'] }}</span>
                                    </div>
                                </td>
                                <td><span class="badge badge-ghost badge-sm text-[9px] font-black uppercase tracking-wider">{{ $categoryName }}</span></td>
                                <td class="text-base-content/50 font-semibold max-w-md">{{ $report['desc'] }}</td>
                                <td class="text-right">
                                    <x-ui.button variant="ghost" size="xs" href="{{ $report['href'] }}" icon="<path d='M9 18l6-6-6-6'/>" class="text-primary hover:bg-primary/10 text-[9px] uppercase tracking-widest">
                                        Open
                                    </x-ui.button>
                                </td>
                            </tr>
                        @endforeach
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
