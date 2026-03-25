@extends('layouts.base')

@section('base-content')
<div class="min-h-screen grid grid-cols-1 lg:grid-cols-[420px_1fr]">

    {{-- ═══════════════════════════════════
         LEFT — Gradient Brand Panel
    ═══════════════════════════════════ --}}
    <div class="hidden lg:flex flex-col justify-between relative overflow-hidden p-10"
         style="background: linear-gradient(135deg, oklch(62% 0.20 48) 0%, oklch(48% 0.22 20) 40%, oklch(36% 0.18 295) 100%);">

        {{-- Hex grid pattern --}}
        <div class="absolute inset-0 opacity-[0.07] pointer-events-none">
            <svg class="w-full h-full" viewBox="0 0 200 200" preserveAspectRatio="none" fill="none" stroke="white">
                <defs>
                    <pattern id="hexgrid" width="20" height="20" patternUnits="userSpaceOnUse">
                        <path d="M10 0 L20 5 L20 15 L10 20 L0 15 L0 5 Z" stroke-width="0.3"/>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#hexgrid)"/>
            </svg>
        </div>
        <div class="absolute inset-0 bg-gradient-to-b from-transparent via-transparent to-black/30 pointer-events-none"></div>

        {{-- Header (logo) --}}
        <div class="z-10 flex items-center gap-3">
            <div class="w-9 h-9 rounded-lg bg-white/15 backdrop-blur-sm border border-white/20 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 3H5a2 2 0 0 0-2 2v4m6-6h10a2 2 0 0 1 2 2v4M9 3v18m0 0h10a2 2 0 0 0 2-2v-4M9 21H5a2 2 0 0 1-2-2v-4m0 0h18"/>
                </svg>
            </div>
            <div class="border-l border-white/25 pl-3">
                <span class="text-xl font-black text-white tracking-tight leading-none block">LIS</span>
                <span class="text-[9px] uppercase tracking-[0.25em] font-bold text-white/55 leading-none mt-0.5 block">Health Services</span>
            </div>
        </div>

        {{-- Center content --}}
        <div class="z-10 space-y-5">
            <div class="w-14 h-14 rounded-2xl bg-white/12 border border-white/20 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-white/80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M19.428 15.428a2 2 0 0 0-1.022-.547l-2.387-.477a6 6 0 0 0-3.86.517l-.318.158a6 6 0 0 1-3.86.517L6.05 15.21a2 2 0 0 0-1.806.547M8 4h8l-1 1v5.172a2 2 0 0 0 .586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 0 0 9 10.172V5L8 4z"/>
                </svg>
            </div>
            <h1 class="text-3xl font-black text-white tracking-tight leading-snug">
                Welcome to<br/>LIS System
            </h1>
            <p class="text-sm text-white/65 leading-relaxed max-w-xs">
                Manage your laboratory workflows, sample tracking, test results, and reports — all in one unified platform.
            </p>
        </div>

        {{-- Footer --}}
        <div class="z-10">
            <p class="text-[10px] text-white/35 font-bold uppercase tracking-[0.2em]">LIS EMR ERP V1.0.0</p>
        </div>
    </div>

    {{-- ═══════════════════════════════════
         RIGHT — Login Form
    ═══════════════════════════════════ --}}
    <div class="flex items-center justify-center bg-base-100 p-8 sm:p-12">
        <div class="w-full max-w-[360px]">

            {{-- Logo (centered) --}}
            <div class="flex flex-col items-center mb-8">
                <div class="w-14 h-14 rounded-xl bg-primary flex items-center justify-center mb-3 shadow-lg shadow-primary/25">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-primary-content" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 3H5a2 2 0 0 0-2 2v4m6-6h10a2 2 0 0 1 2 2v4M9 3v18m0 0h10a2 2 0 0 0 2-2v-4M9 21H5a2 2 0 0 1-2-2v-4m0 0h18"/>
                    </svg>
                </div>
                <span class="text-xl font-black text-primary tracking-tight">LIS</span>
                <span class="text-[9px] uppercase tracking-[0.25em] text-base-content/40 font-bold mt-0.5">Health Services</span>
            </div>

            {{-- Heading --}}
            <div class="text-center mb-6">
                <h2 class="text-lg font-bold text-base-content tracking-tight">Welcome back</h2>
                <p class="text-xs text-base-content/45 mt-1">Enter your username and password to sign in</p>
            </div>

            {{-- Error --}}
            @if($errors->any())
                <div class="alert alert-error border-none mb-4 py-2.5 text-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            {{-- Form --}}
            <form action="{{ route('login.attempt') }}" method="POST" class="space-y-3">
                @csrf

                {{-- Username --}}
                <label class="input w-full flex items-center gap-2 h-11 rounded-lg {{ $errors->has('username') ? 'input-error' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-base-content/35 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    <input
                        type="text"
                        name="username"
                        value="{{ old('username') }}"
                        placeholder="Enter Username"
                        class="grow text-sm"
                        required
                        autocomplete="username"
                    />
                </label>
                @error('username')
                    <p class="text-error text-[11px] font-semibold -mt-1 flex items-center gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                        {{ $message }}
                    </p>
                @enderror

                {{-- Password --}}
                <label class="input w-full flex items-center gap-2 h-11 rounded-lg {{ $errors->has('password') ? 'input-error' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-base-content/35 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter Password"
                        class="grow text-sm"
                        required
                        autocomplete="current-password"
                    />
                    <button type="button" id="toggle-password" class="text-base-content/30 hover:text-base-content/60 transition-colors shrink-0" tabindex="-1">
                        <svg id="eye-show" xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        <svg id="eye-hide" xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
                    </button>
                </label>
                @error('password')
                    <p class="text-error text-[11px] font-semibold -mt-1 flex items-center gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                        {{ $message }}
                    </p>
                @enderror

                {{-- Submit --}}
                <button type="submit"
                    class="btn btn-primary w-full h-11 min-h-0 font-bold text-sm rounded-lg shadow-md shadow-primary/20 mt-1 active:scale-[0.98] transition-all">
                    Submit
                </button>
            </form>

            {{-- Footer --}}
            <p class="text-center text-[10px] text-base-content/25 mt-8 font-medium uppercase tracking-widest">
                LIS &copy; {{ date('Y') }}
            </p>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('toggle-password')?.addEventListener('click', function () {
        const pw   = document.getElementById('password');
        const show = document.getElementById('eye-show');
        const hide = document.getElementById('eye-hide');
        const isPass = pw.type === 'password';
        pw.type = isPass ? 'text' : 'password';
        show.classList.toggle('hidden', isPass);
        hide.classList.toggle('hidden', !isPass);
    });
</script>
@endpush
@endsection
