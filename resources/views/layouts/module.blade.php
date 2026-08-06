@extends('layouts.base')

@section('base-content')
<div class="h-screen bg-base-200 flex flex-col overflow-hidden"
     x-data="{
        searchOpen: false,
        switcherOpen: false,
        searchQuery: '',
        modules: {{ json_encode(config('navigation.modules')) }},
        get filteredResults() {
            if (!this.searchQuery) return [];
            let q = this.searchQuery.toLowerCase();
            let results = [];
            this.modules.forEach(m => {
                if (m.name.toLowerCase().includes(q)) {
                    results.push({ type: 'module', label: m.name, href: '/modules/' + m.id, module: m.name, icon: m.icon, color: m.color, menus: m.menus });
                }
                m.menus.forEach(menu => {
                    if (menu.label.toLowerCase().includes(q) || (m.name + ' ' + menu.label).toLowerCase().includes(q)) {
                        results.push({ type: 'menu', label: menu.label, href: menu.href, module: m.name, icon: m.icon, color: m.color, menus: m.menus });
                    }
                });
            });
            return results.filter((v,i,a) => a.findIndex(t => t.href===v.href && t.label===v.label)===i);
        }
     }"
     @keydown.ctrl.e.window.prevent="searchOpen = true; switcherOpen = false"
     @keydown.escape.window="searchOpen = false; switcherOpen = false"
>

    {{-- ═══════════════ NAVBAR ═══════════════ --}}
    <header class="h-14 border-b border-base-200/80 px-4 flex items-center justify-between sticky top-0 bg-base-100/95 backdrop-blur-md z-50 shadow-sm shrink-0">

        {{-- Left: Brand + Switcher button --}}
        <div class="flex items-center gap-2">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-primary flex items-center justify-center shadow-sm shadow-primary/30">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-primary-content" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 3H5a2 2 0 0 0-2 2v4m6-6h10a2 2 0 0 1 2 2v4M9 3v18m0 0h10a2 2 0 0 0 2-2v-4M9 21H5a2 2 0 0 1-2-2v-4m0 0h18"/>
                    </svg>
                </div>
                <div class="leading-none">
                    <span class="text-sm font-black text-primary tracking-tight">LIS</span>
                    <p class="text-[8px] uppercase tracking-[0.2em] text-base-content/40 font-bold leading-tight mt-0.5">Health Services</p>
                </div>
            </div>

            <div class="w-px h-5 bg-base-300 mx-1"></div>

            {{-- Module Switcher trigger button --}}
            @if(isset($moduleName))
            <button @click="switcherOpen = true"
                    :class="switcherOpen ? 'bg-primary/10 border-primary/30 text-primary' : 'bg-base-200 border-transparent hover:bg-base-300'"
                    class="flex items-center gap-2 rounded-xl px-2.5 py-1.5 transition-all border text-base-content/70 cursor-pointer"
                    title="Switch Module">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="currentColor">
                    <rect x="3" y="3" width="4" height="4" rx="0.5" fill="#e8431a"/>
                    <rect x="10" y="3" width="4" height="4" rx="0.5" fill="#4caf7d"/>
                    <rect x="17" y="3" width="4" height="4" rx="0.5" fill="#2196f3"/>
                    <rect x="3" y="10" width="4" height="4" rx="0.5" fill="#ff9800"/>
                    <rect x="10" y="10" width="4" height="4" rx="0.5" fill="#3b6bda"/>
                    <rect x="17" y="10" width="4" height="4" rx="0.5" fill="#e8431a"/>
                    <rect x="3" y="17" width="4" height="4" rx="0.5" fill="#9c27b0"/>
                    <rect x="10" y="17" width="4" height="4" rx="0.5" fill="#4caf7d"/>
                    <rect x="17" y="17" width="4" height="4" rx="0.5" fill="#ff9800"/>
                </svg>
                <span class="text-xs font-bold">{{ $moduleName }}</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-base-content/40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"/></svg>
            </button>
            @else
            <button @click="switcherOpen = true"
                    :class="switcherOpen ? 'bg-primary/10 border-primary/30' : 'hover:bg-base-200 border-transparent'"
                    class="btn btn-ghost btn-sm btn-square rounded-lg border transition-all"
                    title="Switch Module">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-base-content/50" viewBox="0 0 24 24" fill="currentColor">
                    <rect x="3" y="3" width="4" height="4" rx="0.5" fill="#e8431a"/>
                    <rect x="10" y="3" width="4" height="4" rx="0.5" fill="#4caf7d"/>
                    <rect x="17" y="3" width="4" height="4" rx="0.5" fill="#2196f3"/>
                    <rect x="3" y="10" width="4" height="4" rx="0.5" fill="#ff9800"/>
                    <rect x="10" y="10" width="4" height="4" rx="0.5" fill="#3b6bda"/>
                    <rect x="17" y="10" width="4" height="4" rx="0.5" fill="#e8431a"/>
                    <rect x="3" y="17" width="4" height="4" rx="0.5" fill="#9c27b0"/>
                    <rect x="10" y="17" width="4" height="4" rx="0.5" fill="#4caf7d"/>
                    <rect x="17" y="17" width="4" height="4" rx="0.5" fill="#ff9800"/>
                </svg>
            </button>
            @endif
        </div>

        {{-- Center: Search trigger --}}
        <div class="flex-1 max-w-lg px-6">
            <button @click="searchOpen = true; switcherOpen = false"
                    class="w-full flex items-center gap-3 px-4 h-9 bg-base-200/70 border border-base-200 hover:border-primary/30 hover:bg-base-100 transition-all rounded-xl text-left group">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-base-content/40 group-hover:text-primary/60 transition-colors shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                </svg>
                <span class="text-xs text-base-content/40 flex-1">Search modules, menus, settings...</span>
                <span class="hidden lg:flex items-center gap-1 text-[10px] font-bold text-base-content/30 border border-base-300 rounded px-1.5 py-0.5 bg-base-200 shrink-0">
                    <span class="text-[8px]">CTRL</span> E
                </span>
            </button>
        </div>

        {{-- Right: Facility + User + Bell --}}
        <div class="flex items-center gap-2">
            <div class="hidden md:flex items-center gap-2 bg-base-200 px-3 py-1.5 rounded-full border border-base-300">
                <div class="w-4 h-4 bg-primary/20 rounded-full flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M3 21h18M3 7v1a3 3 0 0 0 6 0V7M9 7v1a3 3 0 0 0 6 0V7M15 7v1a3 3 0 0 0 6 0V7M19 21v-4a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v4M3 3h18v4H3z"/>
                    </svg>
                </div>
                <span class="text-xs font-bold text-base-content/60">LIS</span>
            </div>

            <div class="dropdown dropdown-end">
                <div tabindex="0" role="button" class="btn btn-ghost px-2 h-9 rounded-full border border-base-200 hover:border-base-300 hover:bg-base-100/50 gap-1.5">
                    <div class="avatar placeholder">
                        <div class="bg-primary text-primary-content rounded-full w-6 h-6">
                            <span class="text-[9px] font-black">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(Auth::user()->name, 0, 2)) }}</span>
                        </div>
                    </div>
                    <span class="hidden sm:block text-xs font-bold">{{ Auth::user()->name }}</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-base-content/40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"/></svg>
                </div>
                <ul tabindex="0" class="dropdown-content z-[999] menu p-2 bg-base-100 shadow-2xl rounded-2xl w-52 mt-2 border border-base-200">
                    <li><a class="text-sm">Profile</a></li>
                    <li><a class="text-sm">Settings</a></li>
                    <div class="divider my-1"></div>
                    <li class="p-0">
                        <livewire:auth.logout />
                    </li>
                </ul>
            </div>

            <div class="indicator">
                <span class="indicator-item badge badge-primary badge-xs border-none scale-90">3</span>
                <button class="btn btn-ghost btn-sm btn-circle bg-base-200/80 hover:bg-base-200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-base-content/70" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>
                </button>
            </div>
        </div>
    </header>

    {{-- ═══════════════ BODY ═══════════════ --}}
    <style>
        /* Smooth icon centering and text hiding for Sidebar */
        .sidebar-collapsed #sidebar-nav a, .sidebar-collapsed #sidebar-nav button.nav-btn { justify-content: center !important; padding-left: 0 !important; padding-right: 0 !important; }
        .sidebar-collapsed #sidebar-nav a span, .sidebar-collapsed #sidebar-nav button.nav-btn span { display: none !important; }
        .sidebar-expanded #sidebar-nav a, .sidebar-expanded #sidebar-nav button.nav-btn { justify-content: flex-start !important; padding-left: 0.625rem !important; padding-right: 0.625rem !important; }
        .sidebar-expanded #sidebar-nav a span, .sidebar-expanded #sidebar-nav button.nav-btn span { display: inline !important; }
        .sidebar-collapsed #sidebar-nav button.nav-btn svg.nav-caret { display: none !important; }
        .sidebar-expanded #sidebar-nav button.nav-btn svg.nav-caret { display: inline !important; }
    </style>
    <div class="flex flex-1 overflow-hidden relative">

        {{-- Invisible static placeholder to keep main content exactly 72px from left, never shifting --}}
        <div class="w-[72px] shrink-0 hidden md:block border-r border-base-200 bg-base-100"></div>

        {{-- Sidebar (managed by Livewire component) --}}
        <livewire:navigation.sidebar />


        {{-- Main --}}
        <main class="flex-1 flex flex-col overflow-y-auto bg-base-200">
            <div class="bg-base-100 border-b border-base-200 px-6 py-2 shrink-0">
                <x-navigation.breadcrumbs x-data="{ currentBreadcrumbTab: 'Patient List' }" @tab-changed.window="currentBreadcrumbTab = $event.detail">
                    @yield('breadcrumbs')
                </x-navigation.breadcrumbs>
            </div>
            <div class="p-3 md:p-4 flex-1 flex flex-col min-h-0">
                @if(session('success'))
                    <x-feedback.toast type="success" :message="session('success')" />
                @endif
                @yield('module-content')
            </div>
        </main>
    </div>

    {{-- ═════════════════════════════════════════════════
         MODULE SWITCHER — centered full-screen modal
    ═════════════════════════════════════════════════ --}}
    <div x-show="switcherOpen"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-[200] flex items-center justify-center p-4"
         style="display:none;">

        {{-- Darkened backdrop (no full-screen blur to improve animation speed) --}}
        <div class="absolute inset-0 bg-base-content/20" @click="switcherOpen = false"></div>

        {{-- Centered card --}}
        <div x-show="switcherOpen"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95 translate-y-2"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
             x-transition:leave-end="opacity-0 scale-95 translate-y-2"
             class="relative w-full max-w-2xl bg-base-100/85 backdrop-blur-2xl rounded-3xl shadow-2xl border border-white/20 overflow-hidden">

            {{-- Card Header --}}
            <div class="flex items-center justify-between px-6 py-4 border-b border-base-200">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-xl bg-primary/10 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-primary" viewBox="0 0 24 24" fill="currentColor">
                            <rect x="3" y="3" width="4" height="4" rx="0.5"/>
                            <rect x="10" y="3" width="4" height="4" rx="0.5"/>
                            <rect x="17" y="3" width="4" height="4" rx="0.5"/>
                            <rect x="3" y="10" width="4" height="4" rx="0.5"/>
                            <rect x="10" y="10" width="4" height="4" rx="0.5"/>
                            <rect x="17" y="10" width="4" height="4" rx="0.5"/>
                            <rect x="3" y="17" width="4" height="4" rx="0.5"/>
                            <rect x="10" y="17" width="4" height="4" rx="0.5"/>
                            <rect x="17" y="17" width="4" height="4" rx="0.5"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-sm font-black text-base-content tracking-tight">Switch Module</h2>
                        <p class="text-[10px] text-base-content/40 font-medium">{{ count(config('navigation.modules')) }} modules available</p>
                    </div>
                </div>
                <button @click="switcherOpen = false"
                        class="btn btn-ghost btn-sm btn-circle hover:bg-base-200 hover:rotate-90 transition-all duration-200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 6 6 18M6 6l12 12"/></svg>
                </button>
            </div>

            {{-- Module Grid --}}
            <div class="p-5 grid grid-cols-2 gap-3 max-h-[65vh] overflow-y-auto">
                @foreach(config('navigation.modules') as $mod)
                    <a wire:navigate.hover href="{{ route('module.show', $mod['id']) }}"
                       @click="switcherOpen = false"
                       class="group flex items-start gap-3.5 p-4 rounded-2xl border transition-all duration-200 hover:shadow-md
                              {{ isset($moduleId) && $moduleId === $mod['id']
                                    ? 'border-primary/40 bg-primary/5 shadow-sm'
                                    : 'border-base-200 hover:border-'.$mod['color'].'/40 hover:bg-'.$mod['color'].'/5' }}">

                        {{-- Icon --}}
                        <div class="w-11 h-11 rounded-xl bg-{{ $mod['color'] }}/10 flex items-center justify-center shrink-0 group-hover:bg-{{ $mod['color'] }}/20 transition-colors group-hover:scale-105 duration-200">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-{{ $mod['color'] }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="{{ $mod['icon'] }}"/>
                            </svg>
                        </div>

                        {{-- Info --}}
                        <div class="flex-1 min-w-0 pt-0.5">
                            <div class="flex items-center gap-1.5 mb-1">
                                <span class="text-sm font-bold text-base-content group-hover:text-{{ $mod['color'] }} transition-colors leading-tight">{{ $mod['name'] }}</span>
                                @if(isset($moduleId) && $moduleId === $mod['id'])
                                    <span class="text-[8px] font-black uppercase tracking-wider px-1.5 py-0.5 rounded-full bg-primary/15 text-primary shrink-0">Active</span>
                                @endif
                            </div>
                            <p class="text-[10px] text-base-content/45 leading-relaxed line-clamp-2">{{ str_replace(' · ', ', ', $mod['description']) }}</p>
                        </div>

                        {{-- Arrow --}}
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="w-4 h-4 text-base-content/20 group-hover:text-{{ $mod['color'] }}/60 shrink-0 mt-1 transform group-hover:translate-x-0.5 transition-all"
                             viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <path d="M9 18l6-6-6-6"/>
                        </svg>
                    </a>
                @endforeach
            </div>

            {{-- Card Footer --}}
            <div class="px-6 py-3.5 border-t border-base-200 bg-base-50/60 flex items-center justify-between">
                <span class="text-[10px] text-base-content/30 font-bold uppercase tracking-widest">Press ESC to close</span>
                <a wire:navigate.hover href="{{ route('home') }}" @click="switcherOpen = false"
                   class="flex items-center gap-1.5 text-xs font-bold text-primary hover:text-primary/70 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                    All Modules
                </a>
            </div>
        </div>
    </div>

    {{-- ═════════════════════════════════════════════════
         SEARCH — centered full-screen modal
    ═════════════════════════════════════════════════ --}}
    <div x-show="searchOpen"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-[200] flex items-start justify-center pt-[8vh] px-4"
         style="display:none;">

        {{-- Darkened backdrop (no full-screen blur to improve animation speed) --}}
        <div class="absolute inset-0 bg-base-content/20" @click="searchOpen = false"></div>

        {{-- Search card --}}
        <div x-show="searchOpen"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95 -translate-y-2"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
             x-transition:leave-end="opacity-0 scale-95 -translate-y-2"
             class="relative w-full max-w-2xl bg-base-100/85 backdrop-blur-2xl rounded-3xl shadow-2xl border border-white/20 overflow-hidden flex flex-col"
             style="max-height: 78vh;">

            {{-- Search Input --}}
            <div class="p-4 border-b border-base-200">
                <div class="flex items-center gap-3 bg-base-200/60 rounded-2xl px-4 h-12">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-primary shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                    </svg>
                    <input type="text"
                           x-model="searchQuery"
                           x-ref="searchInput"
                           x-effect="if (searchOpen) $nextTick(() => { if($refs.searchInput) $refs.searchInput.focus(); })"
                           placeholder="Search modules, menus... (e.g. 'pathology', 'billing')"
                           class="flex-1 bg-transparent border-none focus:outline-none focus:ring-0 text-sm font-medium h-full text-base-content py-0" />
                    <button @click="searchOpen = false" class="shrink-0">
                        <kbd class="kbd kbd-sm bg-base-300 text-base-content/50 text-[10px] cursor-pointer hover:bg-base-content/10 transition-colors">ESC</kbd>
                    </button>
                </div>
            </div>

            {{-- Results when query exists --}}
            <div class="flex-1 overflow-y-auto" x-show="searchQuery.length > 0">
                <div class="px-4 pt-3 pb-1 flex items-center gap-2">
                    <span class="text-[10px] font-black uppercase tracking-[0.2em] text-base-content/30">Results</span>
                    <span class="text-[9px] font-black text-primary bg-primary/10 px-1.5 py-0.5 rounded-full" x-text="filteredResults.length"></span>
                </div>

                <div class="px-3 pb-3 space-y-1.5" x-show="filteredResults.length > 0">
                    <template x-for="res in filteredResults" :key="res.href + res.label">
                        <div class="rounded-2xl border border-base-200 hover:border-base-300 hover:shadow-sm transition-all overflow-hidden group">
                            {{-- Main row --}}
                            <a wire:navigate.hover :href="res.href" @click="searchOpen = false; searchQuery = ''"
                               class="flex items-center gap-3 p-3.5 hover:bg-base-200/40 transition-colors">
                                <div :class="'w-10 h-10 rounded-xl flex items-center justify-center shrink-0 bg-' + res.color + '/10 group-hover:bg-' + res.color + '/15 transition-colors'">
                                    <svg xmlns="http://www.w3.org/2000/svg" :class="'w-5 h-5 text-' + res.color" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path :d="res.icon"/>
                                    </svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-2 mb-0.5">
                                        <span class="text-sm font-bold text-base-content group-hover:text-primary transition-colors" x-text="res.label"></span>
                                        <span :class="'text-[9px] font-black uppercase tracking-wider px-1.5 py-0.5 rounded-full bg-' + res.color + '/10 text-' + res.color" x-text="res.type"></span>
                                    </div>
                                    <div class="text-[10px] text-base-content/40 flex items-center gap-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                                        <span x-text="res.module"></span>
                                    </div>
                                </div>
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-base-content/20 group-hover:text-primary/50 transform group-hover:translate-x-0.5 transition-all shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18l6-6-6-6"/></svg>
                            </a>
                            {{-- Quick menu pills --}}
                            <div class="flex flex-wrap gap-1.5 px-3.5 pb-3 pt-1 border-t border-base-100/80">
                                <span class="text-[9px] font-black uppercase tracking-widest text-base-content/20 self-center mr-0.5">Go to:</span>
                                <template x-for="menu in (res.menus || [])" :key="menu.label">
                                    <a wire:navigate.hover :href="menu.href"
                                       @click.stop="searchOpen = false; searchQuery = ''"
                                       :class="'text-[10px] font-semibold px-2.5 py-1 rounded-lg border transition-all border-base-200 hover:border-' + res.color + '/40 hover:bg-' + res.color + '/10 hover:text-' + res.color + ' text-base-content/50'"
                                       x-text="menu.label"></a>
                                </template>
                            </div>
                        </div>
                    </template>
                </div>

                {{-- No results --}}
                <div x-show="filteredResults.length === 0" class="py-14 text-center">
                    <div class="w-16 h-16 rounded-2xl bg-base-200 flex items-center justify-center mx-auto mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-base-content/20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    </div>
                    <p class="text-sm font-bold text-base-content/40">No results for "<span x-text="searchQuery" class="text-base-content/70"></span>"</p>
                    <p class="text-xs text-base-content/30 mt-1.5">Try a module name or menu item</p>
                </div>
            </div>

            {{-- Quick jump when empty --}}
            <div class="flex-1 overflow-y-auto p-4" x-show="searchQuery.length === 0">
                <p class="text-[10px] font-black uppercase tracking-[0.2em] text-base-content/30 mb-3">Quick Jump</p>
                <div class="grid grid-cols-2 gap-2.5">
                    <template x-for="mod in modules" :key="mod.id">
                        <div class="border border-base-200 rounded-2xl overflow-hidden hover:border-primary/20 hover:shadow-sm transition-all">
                            <a wire:navigate.hover :href="'/modules/' + mod.id" @click="searchOpen = false; searchQuery = ''"
                               class="flex items-center gap-2.5 p-3 hover:bg-base-200/50 transition-colors group">
                                <div :class="'w-8 h-8 rounded-lg flex items-center justify-center shrink-0 bg-' + mod.color + '/10 group-hover:bg-' + mod.color + '/20 transition-colors'">
                                    <svg xmlns="http://www.w3.org/2000/svg" :class="'w-4 h-4 text-' + mod.color" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path :d="mod.icon"/>
                                    </svg>
                                </div>
                                <span class="text-xs font-bold text-base-content group-hover:text-primary transition-colors flex-1" x-text="mod.name"></span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-base-content/20 group-hover:text-primary/50 transform group-hover:translate-x-0.5 transition-all shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18l6-6-6-6"/></svg>
                            </a>
                            <div class="flex flex-wrap gap-1 px-3 pb-2.5 border-t border-base-100 pt-1.5">
                                <template x-for="menu in (mod.menus || [])" :key="menu.label">
                                    <a wire:navigate.hover :href="menu.href"
                                       @click="searchOpen = false; searchQuery = ''"
                                       :class="'text-[9px] font-semibold px-2 py-0.5 rounded-full bg-base-200 hover:bg-' + mod.color + '/10 hover:text-' + mod.color + ' text-base-content/50 transition-colors border border-transparent hover:border-' + mod.color + '/20'"
                                       x-text="menu.label"></a>
                                </template>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            {{-- Footer hints --}}
            <div class="px-4 py-3 bg-base-200/40 border-t border-base-200 flex items-center justify-between shrink-0">
                <div class="flex items-center gap-4">
                    <div class="flex items-center gap-1.5 text-[10px] text-base-content/40 font-bold uppercase tracking-wider">
                        <kbd class="kbd kbd-xs bg-base-100">↵</kbd> Select
                    </div>
                    <div class="flex items-center gap-1.5 text-[10px] text-base-content/40 font-bold uppercase tracking-wider">
                        <kbd class="kbd kbd-xs bg-base-100">ESC</kbd> Close
                    </div>
                </div>
                <span class="text-[10px] text-base-content/25 font-black uppercase tracking-widest">LIS Search</span>
            </div>
        </div>
    </div>

</div>

{{-- Scripts removed as Alpine.js handles sidebar state --}}
@endsection
