@extends('layouts.base')

@section('base-content')
    <div class="min-h-screen bg-base-100 flex flex-col"
         @keydown.ctrl.e.window.prevent="$dispatch('open-search')"
         @keydown.escape.window="$dispatch('close-search')">

        {{-- Navbar (includes its own Alpine scope for switcher + search) --}}
        <x-navigation.navbar />

        {{-- Session flash --}}
        @if(session('success'))
            <x-feedback.toast type="success" :message="session('success')" />
        @endif
        @if(session('error'))
            <x-feedback.toast type="error" :message="session('error')" />
        @endif

        {{-- Main --}}
        <main class="flex-1 bg-base-100 overflow-y-auto">
            <div class="max-w-7xl mx-auto px-6 py-8">
                @yield('content')
            </div>
        </main>
    </div>
@endsection
