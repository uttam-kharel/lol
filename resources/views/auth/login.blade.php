@extends('layouts.base')

@section('base-content')
<div class="min-h-screen grid grid-cols-1 lg:grid-cols-[420px_1fr]">

    {{-- ═══════════════════════════════════
         LEFT — Gradient Brand Panel (ref: frontend login.tsx)
    ═══════════════════════════════════ --}}
    <div class="hidden lg:flex flex-col justify-between relative overflow-hidden p-10"
         style="background: linear-gradient(135deg, oklch(62% 0.20 48) 0%, oklch(48% 0.22 20) 40%, oklch(36% 0.18 295) 100%);">

        {{-- Hex grid pattern overlay --}}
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

        {{-- Header (logo + version) --}}
        <div class="z-10 flex items-center justify-between">
            <div class="flex items-center gap-3">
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
            <span class="text-[9px] font-bold text-white/30 uppercase tracking-[0.15em] border border-white/10 rounded px-2 py-0.5">V1.0.0</span>
        </div>

        {{-- Center content --}}
        <div class="z-10 space-y-5">
            <div class="w-14 h-14 rounded-2xl bg-white/12 border border-white/20 flex items-center justify-center backdrop-blur-sm">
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

            {{-- Feature list --}}
            <div class="space-y-2 pt-2">
                @foreach([
                    ['icon' => 'M9 12l2 2 4-4', 'label' => 'Sample tracking & management'],
                    ['icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
                    ['icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', 'label' => 'Auto-report generation'],
                    ['icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z', 'label' => 'Billing & insurance support'],
                ] as $feature)
                <div class="flex items-center gap-2.5">
                    <div class="w-6 h-6 rounded-lg bg-white/10 border border-white/10 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-white/70" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="{{ $feature['icon'] }}"/>
                        </svg>
                    </div>
                    <span class="text-xs text-white/60 font-medium">{{ $feature['label'] }}</span>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Footer --}}
        <div class="z-10">
            <p class="text-[10px] text-white/35 font-bold uppercase tracking-[0.2em]">LIS EMR ERP V1.0.0</p>
        </div>
    </div>

    {{-- ═══════════════════════════════════
         RIGHT — Enhanced Login Form (ref: shadcn form patterns)
    ═══════════════════════════════════ --}}
    <div class="flex items-center justify-center bg-base-100 p-8 sm:p-12">
        <div class="w-full max-w-[360px]">

            {{-- Logo (centered, mobile visible) --}}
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
            <div class="text-center mb-7">
                <h2 class="text-lg font-bold text-base-content tracking-tight">Welcome back</h2>
                <p class="text-xs text-base-content/45 mt-1">Enter your credentials to access the system</p>
            </div>

            {{-- Error alert --}}
            @if($errors->any())
                <div class="alert alert-error border-none mb-4 py-2.5 text-sm animate-fade-in">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            {{-- Form --}}
            <form action="{{ route('login.attempt') }}" method="POST" class="space-y-4"
                  x-data="{ loading: false }"
                  x-on:submit="loading = true">
                @csrf

                {{-- Username field --}}
                <div class="form-control w-full">
                    <label class="label text-xs font-semibold text-base-content/70 uppercase tracking-wider mb-1.5" for="username">
                        Username <span class="text-error ml-0.5">*</span>
                    </label>
                    <div class="flex items-center gap-2.5 h-11 px-3 rounded-lg border bg-base-100 transition-all duration-200
                                {{ $errors->has('username') ? 'border-error' : 'border-base-300 hover:border-base-content/30 focus-within:border-primary focus-within:ring-2 focus-within:ring-primary/20' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-base-content/35 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="12" r="4"/></svg>
                        <input
                            type="text"
                            name="username"
                            id="username"
                            value="{{ old('username') }}"
                            placeholder="Enter username"
                            class="grow text-sm bg-transparent border-none focus:outline-none focus:ring-0 h-full py-0"
                            required
                            autocomplete="username"
                            autofocus
                        />
                    </div>
                    @error('username')
                        <p class="text-error text-[11px] font-semibold mt-1.5 flex items-center gap-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Password field --}}
                <div class="form-control w-full">
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="text-xs font-semibold text-base-content/70 uppercase tracking-wider" for="password">
                            Password <span class="text-error ml-0.5">*</span>
                        </label>
                        <a href="#" class="text-[11px] font-semibold text-primary/70 hover:text-primary transition-colors">Forgot?</a>
                    </div>
                    <div class="flex items-center gap-2.5 h-11 px-3 rounded-lg border bg-base-100 transition-all duration-200
                                {{ $errors->has('password') ? 'border-error' : 'border-base-300 hover:border-base-content/30 focus-within:border-primary focus-within:ring-2 focus-within:ring-primary/20' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-base-content/35 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        <input
                            type="password"
                            name="password"
                            id="password"
                            placeholder="Enter password"
                            class="grow text-sm bg-transparent border-none focus:outline-none focus:ring-0 h-full py-0"
                            required
                            autocomplete="current-password"
                        />
                        <button type="button" id="toggle-password" class="text-base-content/30 hover:text-base-content/60 transition-colors shrink-0 p-0.5" tabindex="-1" aria-label="Toggle password visibility">
                            <svg id="eye-show" xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            <svg id="eye-hide" xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
                        </button>
                    </div>
                    @error('password')
                        <p class="text-error text-[11px] font-semibold mt-1.5 flex items-center gap-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Submit button with Alpine.js loading state (ref: shadcn button pattern) --}}
                <button type="submit"
                    :disabled="loading"
                    :class="loading ? 'opacity-60 cursor-not-allowed' : ''"
                    class="w-full h-11 rounded-lg bg-primary text-primary-content font-bold text-sm shadow-md shadow-primary/25
                           hover:brightness-110 hover:shadow-lg hover:shadow-primary/30
                           active:scale-[0.98] transition-all duration-150
                           flex items-center justify-center gap-2.5 mt-1">
                    <template x-if="!loading">
                        <span>Sign in</span>
                    </template>
                    <template x-if="loading">
                        <span class="flex items-center gap-2">
                            <span class="loading loading-spinner loading-xs"></span>
                            Signing in...
                        </span>
                    </template>
                </button>
            </form>

            {{-- Divider --}}
            <div class="relative my-7">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-base-200"></div>
                </div>
                <div class="relative flex justify-center text-[10px] uppercase font-bold tracking-widest">
                    <span class="bg-base-100 px-3 text-base-content/30">Laboratory Info System</span>
                </div>
            </div>

            {{-- Footer --}}
            <p class="text-center text-[10px] text-base-content/25 font-medium uppercase tracking-[0.2em]">
                &copy; {{ date('Y') }} LIS — All rights reserved
            </p>
        </div>
    </div>
</div>

{{-- Password toggle script --}}
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const toggleBtn = document.getElementById('toggle-password');
        if (toggleBtn) {
            toggleBtn.addEventListener('click', function () {
                const pw   = document.getElementById('password');
                const show = document.getElementById('eye-show');
                const hide = document.getElementById('eye-hide');
                const isPass = pw.type === 'password';
                pw.type = isPass ? 'text' : 'password';
                show.classList.toggle('hidden', isPass);
                hide.classList.toggle('hidden', !isPass);
            });
        }
    });
</script>
@endpush
@endsection
