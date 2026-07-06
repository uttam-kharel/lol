@extends('layouts.app')

@section('content')

    {{-- Welcome header --}}
    <div class="flex items-center justify-between mb-1">
        <div>
            <h1 class="text-xl font-black text-base-content tracking-tight">Dashboard</h1>
            <p class="text-sm text-base-content/50 mt-0.5">Welcome back, {{ Auth::user()->name }}</p>
        </div>
        <div class="flex items-center gap-2">
            <span class="text-xs text-base-content/40 font-medium bg-base-200 px-3 py-1.5 rounded-full border border-base-300">
                {{ now()->format('l, M j, Y') }}
            </span>
        </div>
    </div>

    {{-- Quick stats row --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mt-6 mb-8">
        @php
            $moduleCount = count(config('navigation.modules'));
        @endphp
        <x-layout.stat-card
            title="Modules"
            :value="$moduleCount"
            variant="primary"
            trend="+1"
            :trendUp="true">
            <x-slot:icon>
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>
                </svg>
            </x-slot:icon>
        </x-layout.stat-card>

        <x-layout.stat-card
            title="Active Users"
            value="—"
            variant="info"
            href="{{ route('module.show', ['module' => 'user-management']) }}">
            <x-slot:icon>
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
            </x-slot:icon>
        </x-layout.stat-card>

        <x-layout.stat-card
            title="Patients"
            value="—"
            variant="success"
            href="{{ route('module.show', ['module' => 'patient-administration']) }}">
            <x-slot:icon>
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
            </x-slot:icon>
        </x-layout.stat-card>

        <x-layout.stat-card
            title="System"
            value="v1.0"
            variant="accent"
            :trendUp="true">
            <x-slot:icon>
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/>
                </svg>
            </x-slot:icon>
        </x-layout.stat-card>
    </div>

    {{-- Section heading --}}
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-sm font-black uppercase tracking-widest text-base-content/50">Modules</h2>
        <a wire:navigate.hover href="#" class="text-xs font-semibold text-primary/70 hover:text-primary transition-colors flex items-center gap-1">
            All modules
            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 18l6-6-6-6"/></svg>
        </a>
    </div>

    {{-- Module cards grid (ref: frontend home.tsx grid) --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach(config('navigation.modules') as $mod)
            <a wire:navigate.hover href="{{ route('module.show', $mod['id']) }}"
               class="group card bg-base-100 border border-base-200 hover:border-{{ $mod['color'] }}/40 hover:shadow-lg transition-all duration-200 card-elevate cursor-pointer rounded-xl overflow-hidden">
                <div class="p-5">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded-xl bg-{{ $mod['color'] }}/10 flex items-center justify-center shrink-0 group-hover:bg-{{ $mod['color'] }}/15 group-hover:scale-105 transition-all duration-200">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-{{ $mod['color'] }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="{{ $mod['icon'] }}"/>
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 class="font-bold text-base-content text-sm mb-1 group-hover:text-{{ $mod['color'] }} transition-colors">{{ $mod['name'] }}</h3>
                            <p class="text-xs text-base-content/45 leading-relaxed line-clamp-2">{{ $mod['description'] }}</p>
                            @if(isset($mod['menus']) && count($mod['menus']) > 0)
                                <div class="flex flex-wrap gap-1.5 mt-2.5">
                                    @foreach(array_slice($mod['menus'], 0, 3) as $menu)
                                        <span class="text-[9px] font-semibold px-2 py-0.5 rounded-full bg-base-200 text-base-content/50">{{ $menu['label'] }}</span>
                                    @endforeach
                                    @if(count($mod['menus']) > 3)
                                        <span class="text-[9px] font-semibold text-base-content/30">+{{ count($mod['menus']) - 3 }}</span>
                                    @endif
                                </div>
                            @endif
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-base-content/20 group-hover:text-{{ $mod['color'] }}/50 group-hover:translate-x-0.5 transition-all shrink-0 mt-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 18l6-6-6-6"/></svg>
                    </div>
                </div>
            </a>
        @endforeach
    </div>
@endsection
