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
    <x-navigation.breadcrumb-item active="true">Dashboard</x-navigation.breadcrumb-item>
@endsection

@section('module-content')
<div class="animate-fade-in flex flex-col gap-4 relative">

    {{-- Header Card --}}
    <div class="shrink-0 bg-base-100/80 backdrop-blur-md rounded-2xl border border-base-200 shadow-[0_8px_30px_rgb(0,0,0,0.04)] p-4 flex items-center justify-between relative overflow-hidden z-20">
        <div class="absolute inset-0 bg-gradient-to-br from-primary/5 via-transparent to-transparent pointer-events-none"></div>
        <div class="flex items-center gap-4 z-10 relative">
            <x-ui.icon-chip tone="secondary" size="lg" bordered name="user-plus" />
            <div>
                <h1 class="text-base font-black text-base-content tracking-tight uppercase leading-none">User Management</h1>
                <p class="text-[10px] font-bold text-base-content/40 uppercase tracking-[0.2em] mt-1">User Setup · Roles · Audit Logs</p>
            </div>
        </div>
    </div>

    {{-- Cards Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

        {{-- User Setup Card --}}
        <a wire:navigate.hover href="{{ route('module.show', ['module' => 'user-management', 'submodule' => 'user-setup']) }}"
           class="group flex flex-col bg-base-100 rounded-2xl border border-base-200 p-6 shadow-sm hover:shadow-[0_8px_30px_rgb(0,0,0,0.08)] hover:-translate-y-0.5 hover:border-secondary/30 transition-all duration-300">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-secondary/10 flex items-center justify-center text-secondary border border-secondary/20 group-hover:bg-secondary group-hover:text-white transition-all duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                    </svg>
                </div>
                <div class="flex flex-col">
                    <h2 class="text-sm font-black text-base-content uppercase tracking-tight leading-none mb-1 group-hover:text-secondary transition-colors">User Setup</h2>
                    <span class="text-[10px] font-bold text-base-content/30 uppercase tracking-[0.2em]">User Role &amp; Access</span>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-base-content/20 group-hover:text-secondary/60 group-hover:translate-x-0.5 transition-all ml-auto shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 18l6-6-6-6"/></svg>
            </div>
        </a>

        {{-- Setup Card --}}
        <a wire:navigate.hover href="{{ route('module.show', ['module' => 'user-management', 'submodule' => 'setup']) }}"
           class="group flex flex-col bg-base-100 rounded-2xl border border-base-200 p-6 shadow-sm hover:shadow-[0_8px_30px_rgb(0,0,0,0.08)] hover:-translate-y-0.5 hover:border-secondary/30 transition-all duration-300">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-secondary/10 flex items-center justify-center text-secondary border border-secondary/20 group-hover:bg-secondary group-hover:text-white transition-all duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
                <div class="flex flex-col">
                    <h2 class="text-sm font-black text-base-content uppercase tracking-tight leading-none mb-1 group-hover:text-secondary transition-colors">Setup</h2>
                    <span class="text-[10px] font-bold text-base-content/30 uppercase tracking-[0.2em]">Position Department</span>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-base-content/20 group-hover:text-secondary/60 group-hover:translate-x-0.5 transition-all ml-auto shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 18l6-6-6-6"/></svg>
            </div>
        </a>

        {{-- Roles Card --}}
        <a wire:navigate.hover href="{{ route('module.show', ['module' => 'user-management', 'submodule' => 'role-setup']) }}"
           class="group flex flex-col bg-base-100 rounded-2xl border border-base-200 p-6 shadow-sm hover:shadow-[0_8px_30px_rgb(0,0,0,0.08)] hover:-translate-y-0.5 hover:border-secondary/30 transition-all duration-300">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-secondary/10 flex items-center justify-center text-secondary border border-secondary/20 group-hover:bg-secondary group-hover:text-white transition-all duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15a3 3 0 100-6 3 3 0 000 6z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.5 4.5l1.2 1.8 2.1-.4 1.2 1.8-1.4 1.6.4 2.2-2 1.1-2-1.1.4-2.2-1.4-1.6 1.2-1.8 2.1.4 1.2-1.8z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9 9 0 100-18 9 9 0 000 18z" />
                    </svg>
                </div>
                <div class="flex flex-col">
                    <h2 class="text-sm font-black text-base-content uppercase tracking-tight leading-none mb-1 group-hover:text-secondary transition-colors">Roles &amp; Permissions</h2>
                    <span class="text-[10px] font-bold text-base-content/30 uppercase tracking-[0.2em]">Access Control</span>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-base-content/20 group-hover:text-secondary/60 group-hover:translate-x-0.5 transition-all ml-auto shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 18l6-6-6-6"/></svg>
            </div>
        </a>

    </div>
</div>
@endsection
