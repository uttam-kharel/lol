@extends('layouts.module', ['moduleName' => $moduleConfig->name ?? 'Setup'])

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 h-full overflow-y-auto w-full">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-black tracking-tight text-base-content">{{ $moduleConfig->name ?? 'Setup' }} Modules</h1>
            <div class="text-sm breadcrumbs text-base-content/60 mt-1">
                <ul>
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li>Setup</li>
                    <li class="capitalize">{{ $submodule ?? 'Modules' }}</li>
                </ul>
            </div>
        </div>
    </div>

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
