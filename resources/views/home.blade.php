@extends('layouts.app')

@section('content')

    {{-- Page heading row --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-black text-base-content tracking-tight">Modules</h1>
            <p class="text-xs font-bold text-base-content/40 uppercase tracking-widest mt-1">Select a module to get started</p>
        </div>
        <div class="flex items-center gap-2">
            <a wire:navigate.hover href="{{ route('design-guide') }}" class="btn btn-ghost btn-sm gap-1.5 text-base-content/50 hover:text-base-content">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 19l7-7 3 3-7 7-3-3z"/><path d="M18 13l-1.5-7.5L2 2l3.5 14.5L13 18l5-5z"/><path d="M2 2l7.586 7.586"/><circle cx="11" cy="11" r="2"/></svg>
                Design Guide
            </a>
            <a wire:navigate.hover href="#" class="btn btn-ghost btn-sm gap-1.5 text-base-content/60 hover:text-base-content">
                All Modules
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18l6-6-6-6"/></svg>
            </a>
        </div>
    </div>

    {{-- Module cards grid --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach(config('navigation.modules') as $mod)
            <a wire:navigate.hover href="{{ route('module.show', $mod['id']) }}" class="group card bg-base-100 rounded-2xl border border-base-200 hover:border-{{ $mod['color'] }}/30 hover:shadow-[0_8px_30px_rgb(0,0,0,0.06)] hover:-translate-y-0.5 transition-all duration-300 cursor-pointer">
                <div class="card-body p-5 flex-row items-start gap-4">
                    <div class="w-12 h-12 rounded-xl bg-{{ $mod['color'] }}/10 flex items-center justify-center shrink-0 group-hover:bg-{{ $mod['color'] }}/20 group-hover:scale-105 transition-all duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-{{ $mod['color'] }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="{{ $mod['icon'] }}"/>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <h3 class="font-bold text-base-content text-sm mb-1 group-hover:text-{{ $mod['color'] }} transition-colors">{{ $mod['name'] }}</h3>
                        <p class="text-xs text-base-content/45 leading-relaxed">{{ $mod['description'] }}</p>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-base-content/20 group-hover:text-{{ $mod['color'] }}/60 group-hover:translate-x-0.5 transition-all shrink-0 mt-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 18l6-6-6-6"/></svg>
                </div>
            </a>
        @endforeach
    </div>
@endsection
