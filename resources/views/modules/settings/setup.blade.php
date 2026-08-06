@extends('layouts.module')

@php $moduleName = $moduleConfig->name ?? 'Setup'; @endphp

@section('module-title', $moduleName)

@section('breadcrumbs')
    <x-navigation.breadcrumb-item :href="route('home')">Home</x-navigation.breadcrumb-item>
    <x-navigation.breadcrumb-item active="true">{{ $submodule ?? 'Modules' }}</x-navigation.breadcrumb-item>
@endsection

@section('module-content')
<div class="flex flex-col h-full gap-4 relative">
    {{-- Page Header --}}
    <div class="shrink-0 bg-base-100/80 backdrop-blur-md rounded-2xl border border-base-200 shadow-[0_8px_30px_rgb(0,0,0,0.04)] p-4 flex items-center justify-between relative overflow-hidden z-20">
        <div class="absolute inset-0 bg-gradient-to-br from-primary/5 via-transparent to-transparent pointer-events-none"></div>
        <div class="flex items-center gap-4 z-10 relative">
            <x-ui.icon-chip tone="primary" size="lg" bordered name="settings" />
            <div>
                <h1 class="text-base font-black text-base-content tracking-tight uppercase leading-none">{{ $moduleName }} Modules</h1>
                <p class="text-[10px] font-bold text-base-content/40 uppercase tracking-[0.2em] mt-1">System configuration &amp; administration</p>
            </div>
        </div>
    </div>

    {{-- Content --}}
    <div class="flex-1 min-h-0">
        @if($submodule === 'module-setup')
            <livewire:setup.module-setup />
        @elseif($submodule === 'user-setup')
            <livewire:setup.user-setup />
        @elseif($submodule === 'test-setup')
            <livewire:setup.test-setup />
        @elseif($submodule === 'role-setup')
            <livewire:setup.role-setup />
        @else
            <div class="hero min-h-[50vh] bg-base-100 rounded-3xl shadow-sm border border-base-200">
                <div class="hero-content text-center">
                    <div class="max-w-md">
                        <h1 class="text-4xl font-bold bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent">Setup Area</h1>
                        <p class="py-6 text-base-content/70">Select a setup module from the sidebar to configure the dynamic system settings.</p>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
