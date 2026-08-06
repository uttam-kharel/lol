@props([])

<div x-data="{
    switcherOpen: false,
    searchOpen: false,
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
     @keydown.escape.window="switcherOpen = false; searchOpen = false; searchQuery = ''"
     @keydown.ctrl.e.window.prevent="searchOpen = true; switcherOpen = false"
>

{{-- ═══════════════ NAVBAR ═══════════════ --}}
<header {{ $attributes->merge(['class' => 'h-14 border-b border-base-200/80 px-4 flex items-center justify-between sticky top-0 bg-base-100/95 backdrop-blur-md z-50 shadow-sm']) }}>

    {{-- Left: Brand + Module grid button --}}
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

        {{-- Module switcher trigger --}}
        <button @click="switcherOpen = true"
                :class="switcherOpen ? 'bg-primary/10 text-primary border-primary/30' : 'hover:bg-base-200 text-base-content/50 border-transparent'"
                class="btn btn-ghost btn-sm btn-square rounded-lg border transition-all duration-200 ml-1"
                title="Switch Module">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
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
    </div>

    {{-- Center: Search trigger --}}
    <div class="flex-1 max-w-xl px-6">
        <button @click="searchOpen = true"
                class="w-full flex items-center gap-3 px-4 h-9 bg-base-200/70 border border-base-200 hover:border-primary/30 hover:bg-base-100 transition-all rounded-xl text-left group">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-base-content/35 group-hover:text-primary/60 transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
            </svg>
            <span class="text-xs text-base-content/40 flex-1">Search modules, menus, settings...</span>
            <span class="hidden lg:flex items-center gap-1 text-[10px] font-bold text-base-content/30 border border-base-300 rounded px-1.5 py-0.5 bg-base-200">
                <span class="text-[8px]">CTRL</span> E
            </span>
        </button>
    </div>

    {{-- Right --}}
    <div class="flex items-center gap-2">

        {{-- Facility --}}
        <div class="hidden md:flex items-center gap-2 bg-base-200 px-3 py-1.5 rounded-full border border-base-300">
            <div class="w-4 h-4 bg-primary/15 rounded-full flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M3 21h18M3 7v1a3 3 0 0 0 6 0V7M9 7v1a3 3 0 0 0 6 0V7M15 7v1a3 3 0 0 0 6 0V7M19 21v-4a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v4M3 3h18v4H3z"/>
                </svg>
            </div>
            <span class="text-xs font-bold text-base-content/60">LIS</span>
        </div>

        {{-- User dropdown --}}
        <div class="dropdown dropdown-end">
            <div tabindex="0" role="button" class="btn btn-ghost px-2 h-9 rounded-full border border-base-200 hover:border-base-300 hover:bg-base-100/50 gap-1.5">
                <div class="avatar placeholder">
                    <div class="bg-primary text-primary-content rounded-full w-6 h-6">
                        <span class="text-[9px] font-black">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(Auth::user()->name, 0, 2)) }}</span>
                    </div>
                </div>
                <span class="hidden sm:block text-xs font-bold text-base-content/80">{{ Auth::user()->name }}</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-base-content/40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"/></svg>
            </div>
            <ul tabindex="0" class="dropdown-content z-[999] menu p-2 bg-base-100 shadow-2xl rounded-2xl w-52 mt-2 border border-base-200">
                <li><a class="text-sm rounded-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    Profile
                </a></li>
                <li><a class="text-sm rounded-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
                    Settings
                </a></li>
                <div class="divider my-1"></div>
                <li><a href="/api/documentation" target="_blank" class="text-sm rounded-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                    API Docs
                </a></li>
                <li>
                    <li class="p-0">
                        <livewire:auth.logout />
                    </li>
            </ul>
        </div>

        {{-- Notifications --}}
        <div class="indicator">
            <span class="indicator-item badge badge-primary badge-xs border-none scale-90">3</span>
            <button class="btn btn-ghost btn-sm btn-circle bg-base-200/80 hover:bg-base-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-base-content/60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>
            </button>
        </div>
    </div>
</header>

{{-- ═════════════════════════════════════════════════
     MODULE SWITCHER MODAL — centered, blurred backdrop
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

        {{-- Header --}}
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
                    <h2 class="text-sm font-black text-base-content">Switch Module</h2>
                    <p class="text-[10px] text-base-content/40">{{ count(config('navigation.modules')) }} modules available</p>
                </div>
            </div>
            <button @click="switcherOpen = false"
                    class="btn btn-ghost btn-sm btn-circle hover:bg-base-200 hover:rotate-90 transition-all duration-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 6 6 18M6 6l12 12"/></svg>
            </button>
        </div>

        {{-- Grid --}}
        <div class="p-5 grid grid-cols-2 gap-3 max-h-[62vh] overflow-y-auto">
            @foreach(config('navigation.modules') as $mod)
                <a wire:navigate.hover href="{{ route('module.show', $mod['id']) }}"
                   @click="switcherOpen = false"
                   class="group flex items-start gap-3.5 p-4 rounded-2xl border border-base-200 hover:border-{{ $mod['color'] }}/40 hover:bg-{{ $mod['color'] }}/5 hover:shadow-md transition-all duration-200">
                    <div class="w-11 h-11 rounded-xl bg-{{ $mod['color'] }}/10 flex items-center justify-center shrink-0 group-hover:bg-{{ $mod['color'] }}/20 group-hover:scale-105 transition-all duration-200">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-{{ $mod['color'] }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="{{ $mod['icon'] }}"/>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0 pt-0.5">
                        <div class="text-sm font-bold text-base-content group-hover:text-{{ $mod['color'] }} transition-colors mb-1">{{ $mod['name'] }}</div>
                        <p class="text-[10px] text-base-content/40 leading-relaxed line-clamp-2">{{ $mod['description'] }}</p>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-base-content/20 group-hover:text-{{ $mod['color'] }}/50 shrink-0 mt-1 transform group-hover:translate-x-0.5 transition-all" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 18l6-6-6-6"/></svg>
                </a>
            @endforeach
        </div>

        {{-- Footer --}}
        <div class="px-6 py-3.5 border-t border-base-200 bg-base-50/60 flex items-center justify-between">
            <span class="text-[10px] text-base-content/30 font-bold uppercase tracking-widest">Press ESC to close</span>
            <a wire:navigate.hover href="{{ route('home') }}" @click="switcherOpen = false"
               class="flex items-center gap-1.5 text-xs font-bold text-primary hover:text-primary/70 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                Home
            </a>
        </div>
    </div>
</div>

{{-- ═════════════════════════════════════════════════
     SEARCH MODAL — centered, blurred backdrop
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
    <div class="absolute inset-0 bg-base-content/20" @click="searchOpen = false; searchQuery = ''"></div>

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

        {{-- Input --}}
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
                <button @click="searchOpen = false; searchQuery = ''">
                    <kbd class="kbd kbd-sm bg-base-300 text-base-content/50 text-[10px] cursor-pointer hover:bg-base-300/70">ESC</kbd>
                </button>
            </div>
        </div>

        {{-- Results --}}
        <div class="flex-1 overflow-y-auto" x-show="searchQuery.length > 0">
            <div class="px-4 pt-3 pb-1 flex items-center gap-2">
                <span class="text-[10px] font-black uppercase tracking-[0.2em] text-base-content/30">Results</span>
                <span class="text-[9px] font-black text-primary bg-primary/10 px-1.5 py-0.5 rounded-full" x-text="filteredResults.length"></span>
            </div>
            <div class="px-3 pb-3 space-y-1.5" x-show="filteredResults.length > 0">
                <template x-for="res in filteredResults" :key="res.href + res.label">
                    <div class="rounded-2xl border border-base-200 hover:border-base-300 hover:shadow-sm transition-all overflow-hidden group">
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
            <div x-show="filteredResults.length === 0" class="py-14 text-center">
                <div class="w-16 h-16 rounded-2xl bg-base-200 flex items-center justify-center mx-auto mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-base-content/20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                </div>
                <p class="text-sm font-bold text-base-content/40">No results for "<span x-text="searchQuery" class="text-base-content/70"></span>"</p>
                <p class="text-xs text-base-content/30 mt-1.5">Try a module name or menu item</p>
            </div>
        </div>

        {{-- Quick jump (empty) --}}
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

        {{-- Footer --}}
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
