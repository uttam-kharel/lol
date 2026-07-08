@extends('layouts.module', ['moduleName' => $moduleConfig->name ?? 'Setup'])

@section('module-icon')
    <x-heroicon-m-cog-6-tooth class="w-4 h-4 text-neutral-content" />
@endsection

@section('breadcrumbs')
    <x-navigation.breadcrumb-item :href="route('module.show', ['module' => 'settings'])">Settings</x-navigation.breadcrumb-item>
    <x-navigation.breadcrumb-item>{{ $submodule ? ucwords(str_replace('-', ' ', $submodule)) : 'Setup' }}</x-navigation.breadcrumb-item>
@endsection

@section('module-content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 h-full overflow-y-auto w-full">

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
@endsection
