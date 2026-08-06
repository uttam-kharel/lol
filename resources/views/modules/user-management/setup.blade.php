@extends('layouts.module')

@section('module-title', 'User Management')
@section('module-icon')
    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M12 4.354a4 4 0 1 1 0 5.292M15 21H3v-1a6 6 0 0 1 12 0v1zm0 0h6v-1a6 6 0 0 0-9-5.197L15 21z"/>
    </svg>
@endsection

@php $moduleName = 'User Management'; @endphp

@section('breadcrumbs')
    <x-navigation.breadcrumb-item :href="route('module.show', ['module' => 'user-management'])">User Management</x-navigation.breadcrumb-item>
    <x-navigation.breadcrumb-item active="true">{{ match($submodule) { 'user-setup' => 'User Setup', 'role-setup' => 'Role Setup', default => 'Setup' } }}</x-navigation.breadcrumb-item>
@endsection

@section('module-content')
<div class="flex flex-col h-full gap-2 relative">
    @if($submodule === 'user-setup')
        <livewire:user-management.user-setup />
    @elseif($submodule === 'role-setup')
        <div class="flex-1 flex items-center justify-center">
            <div class="hero min-h-[60vh] bg-base-100 rounded-3xl shadow-sm border border-base-200 w-full">
                <div class="hero-content text-center">
                    <div class="max-w-md">
                        <div class="w-14 h-14 rounded-2xl bg-secondary/10 border border-secondary/20 flex items-center justify-center text-secondary mx-auto mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 8v4m0 4h.01"/></svg>
                        </div>
                        <h1 class="text-2xl font-black text-base-content/60 tracking-tight">Role Setup</h1>
                        <p class="py-4 text-base-content/40 text-sm">Role configuration is available from the Setup module.</p>
                        <a wire:navigate.hover href="{{ route('module.show', ['module' => 'user-management', 'submodule' => 'user-setup']) }}" class="btn btn-primary btn-sm rounded-lg px-6">Go to User Setup</a>
                    </div>
                </div>
            </div>
        </div>
    @elseif($submodule === 'setup')
        <div class="flex-1 flex items-center justify-center">
            <div class="hero min-h-[60vh] bg-base-100 rounded-3xl shadow-sm border border-base-200 w-full">
                <div class="hero-content text-center">
                    <div class="max-w-md">
                        <h1 class="text-3xl font-black text-base-content/60 tracking-tight">Advanced Setup</h1>
                        <p class="py-4 text-base-content/40 text-sm">This area is under construction.</p>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="hero min-h-full bg-base-200/30">
            <div class="hero-content text-center">
                <div class="max-w-md">
                    <h1 class="text-3xl font-black text-base-content/50 tracking-tight">Select Submodule</h1>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
