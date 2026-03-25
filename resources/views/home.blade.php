@extends('layouts.app')

@section('content')

    {{-- Page heading row --}}
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-xl font-black text-primary tracking-tight">Modules</h1>
        <a wire:navigate.hover href="#" class="btn btn-ghost btn-sm gap-1.5 text-base-content/60 hover:text-base-content">
            All Modules
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18l6-6-6-6"/></svg>
        </a>
    </div>

    {{-- Module cards grid --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach(config('navigation.modules') as $mod)
            <a wire:navigate.hover href="{{ route('module.show', $mod['id']) }}" class="group card bg-base-100 border border-base-200 hover:border-primary/30 hover:shadow-md transition-all duration-200 cursor-pointer">
                <div class="card-body p-5 flex-row items-start gap-4">
                    <div class="w-12 h-12 rounded-xl bg-{{ $mod['color'] }}/10 flex items-center justify-center shrink-0 group-hover:bg-{{ $mod['color'] }}/15 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-{{ $mod['color'] }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="{{ $mod['icon'] }}"/>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <h3 class="font-bold text-primary text-sm mb-1 group-hover:text-primary/80 transition-colors">{{ $mod['name'] }}</h3>
                        <p class="text-xs text-base-content/45 leading-relaxed">{{ $mod['description'] }}</p>
                    </div>
                </div>
            </a>
        @endforeach
    </div>
@endsection
