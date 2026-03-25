@extends('layouts.app')

@section('content')
<div class="animate-fade-in flex flex-col h-full overflow-hidden bg-base-200/30 p-8 font-sans">

    {{-- Main Container Wrapper --}}
    <div class="bg-white rounded-3xl p-10 shadow-sm border border-base-200 flex flex-col h-full max-w-[1200px] mx-auto w-full">

        {{-- Breadcrumb Header --}}
        <div class="flex items-center gap-3 mb-10 text-xs font-bold">
            <div class="w-6 h-6 rounded-lg bg-primary/10 flex items-center justify-center text-primary shadow-sm border border-primary/10">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                    <rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/>
                </svg>
            </div>
            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-base-content/20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3.5"><path d="m9 18 6-6-6-6"/></svg>
            <span class="text-base-content/40 uppercase tracking-widest">Dashboard</span>
            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-base-content/20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3.5"><path d="m9 18 6-6-6-6"/></svg>
            <span class="text-base-content/60 uppercase tracking-widest">User</span>
        </div>

        {{-- Cards Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

            {{-- User Setup Card --}}
            <a wire:navigate href="{{ route('module.show', ['module' => 'user-management', 'submodule' => 'user-setup']) }}"
               class="group flex flex-col bg-white rounded-2xl border border-base-200 p-8 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                <div class="flex items-center gap-6">
                    <div class="w-14 h-14 rounded-2xl bg-secondary/10 flex items-center justify-center text-secondary border border-secondary/20 group-hover:bg-secondary group-hover:text-white transition-all duration-300 shadow-inner">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                        </svg>
                    </div>
                    <div class="flex flex-col">
                        <h2 class="text-lg font-black text-primary uppercase tracking-tight leading-none mb-1.5">User Setup</h2>
                        <span class="text-[10px] font-bold text-base-content/30 uppercase tracking-[0.2em]">User Role</span>
                    </div>
                </div>
            </a>

            {{-- Setup Card --}}
            <a wire:navigate href="{{ route('module.show', ['module' => 'user-management', 'submodule' => 'setup']) }}"
               class="group flex flex-col bg-white rounded-2xl border border-base-200 p-8 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                <div class="flex items-center gap-6">
                    <div class="w-14 h-14 rounded-2xl bg-secondary/10 flex items-center justify-center text-secondary border border-secondary/20 group-hover:bg-secondary group-hover:text-white transition-all duration-300 shadow-inner">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <div class="flex flex-col">
                        <h2 class="text-lg font-black text-primary uppercase tracking-tight leading-none mb-1.5">Setup</h2>
                        <span class="text-[10px] font-bold text-base-content/30 uppercase tracking-[0.2em]">Position Department</span>
                    </div>
                </div>
            </a>

            {{-- Audit Logs Card --}}
            <div class="group flex flex-col bg-white rounded-2xl border border-base-200 p-8 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 opacity-60">
                <div class="flex items-center gap-6">
                    <div class="w-14 h-14 rounded-2xl bg-secondary/10 flex items-center justify-center text-secondary border border-secondary/20 shadow-inner">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5.586a1 1 0 0 1 .707.293l5.414 5.414a1 1 0 0 1 .293.707V19a2 2 0 0 1-2 2z" />
                        </svg>
                    </div>
                    <div class="flex flex-col">
                        <h2 class="text-lg font-black text-primary uppercase tracking-tight leading-none mb-1.5">Audit Logs</h2>
                        <span class="text-[10px] font-bold text-base-content/30 uppercase tracking-[0.2em]">Audit Logs</span>
                    </div>
                </div>
            </div>

        </div>

        {{-- Footer Detail --}}
        <div class="mt-auto pt-10 border-t border-dotted border-base-200 flex items-center justify-between opacity-30">
            <span class="text-[9px] font-black uppercase tracking-[0.3em]">Midas Health Information Systems v4.0</span>
            <span class="text-[9px] font-black uppercase tracking-[0.3em]">&copy; 2026 LIS</span>
        </div>

    </div>
</div>
@endsection
