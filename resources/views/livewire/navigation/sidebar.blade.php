<aside id="module-sidebar" @click.outside="sidebarExpanded = false" x-cloak x-data="{ sidebarExpanded: $persist(false).as('sidebarExpanded') }"
    class="absolute inset-y-0 left-0 bg-base-100 flex flex-col transition-all duration-300 z-40 overflow-visible w-[72px] border-r border-base-200 sidebar-collapsed"
    :class="sidebarExpanded ? '!w-[240px] shadow-2xl border-base-200/50 sidebar-expanded' : ''">

    {{-- Toggle Button --}}
    <button @click="sidebarExpanded = !sidebarExpanded"
        class="absolute -right-3 top-1/2 -translate-y-1/2 w-6 h-6 rounded-full bg-primary text-primary-content flex items-center justify-center shadow-lg hover:scale-110 transition-all z-50 border-[3px] border-base-100"
        title="Toggle Sidebar">
        <svg xmlns="http://www.w3.org/2000/svg" :class="sidebarExpanded ? 'rotate-180' : ''"
            class="w-3.5 h-3.5 transition-transform duration-300" viewBox="0 0 24 24" fill="none" stroke="currentColor"
            stroke-width="2.5">
            <path d="M15 18l-6-6 6-6" />
        </svg>
    </button>

    {{-- Sidebar Header --}}
    <div class="flex items-center px-4 pt-5 pb-4 border-b border-base-200 h-[68px] justify-center w-full transition-all duration-300"
        id="sidebar-header" :class="sidebarExpanded ? '!justify-start' : ''">
        <div id="sidebar-brand" class="flex items-center gap-3 overflow-hidden" x-cloak>
            <div
                class="w-9 h-9 rounded-xl bg-primary/10 border border-primary/20 flex items-center justify-center shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4.5 h-4.5 text-primary" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round">
                    <path d="{{ $moduleIcon }}" />
                </svg>
            </div>
            <span id="sidebar-title" x-show="sidebarExpanded" x-transition.opacity.duration.300ms
                class="text-sm font-black text-base-content tracking-tight truncate whitespace-nowrap">
                {{ $moduleTitle }}
            </span>
        </div>
    </div>

    <nav id="sidebar-nav" class="flex-1 py-3 px-3 space-y-1"
        :class="sidebarExpanded ? 'overflow-y-auto overflow-x-hidden' : 'overflow-visible'">
        @foreach ($navItems as $item)
            @php
                $hasSubmenu = isset($item['submenu']);
                $hasActiveChild = $hasSubmenu && collect($item['submenu'])->contains('active', true);
                $parentActive = $item['active'] || $hasActiveChild;
            @endphp

            @if ($hasSubmenu)
                <div x-data="{
                    open: {{ $parentActive ? 'true' : 'false' }},
                    dropdownOpen: false,
                    searchQuery: ''
                }" @mouseenter="if (!sidebarExpanded) dropdownOpen = true"
                    @mouseleave="if (!sidebarExpanded) { dropdownOpen = false; setTimeout(() => searchQuery = '', 100); }"
                    class="relative group w-full">

                    <button @click="if (sidebarExpanded) open = !open"
                        class="nav-btn w-full flex items-center justify-between px-2.5 py-2 rounded-lg text-xs font-medium transition-all duration-100
                              {{ $hasActiveChild ? 'bg-[#7cdbc6]/20 text-primary' : ($item['active'] ? 'bg-primary text-primary-content' : 'text-base-content/60 hover:bg-base-200 hover:text-base-content') }}">
                        <div class="flex items-center gap-2.5">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="w-3.5 h-3.5 shrink-0 {{ $hasActiveChild || $item['active'] ? ($item['active'] && !$hasActiveChild ? 'text-primary-content' : 'text-primary') : 'text-base-content/40 group-hover:text-base-content/60' }}"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="{{ $item['icon'] }}" />
                            </svg>
                            <span class="nav-label whitespace-nowrap">{{ $item['label'] }}</span>
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="nav-caret w-3.5 h-3.5 shrink-0 transition-transform duration-200"
                            :class="open ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path d="m18 15-6-6-6 6" />
                        </svg>
                    </button>

                    {{-- EXPANDED MODE ACCORDION --}}
                    <div x-show="sidebarExpanded && open" x-collapse class="py-1 space-y-0.5 mt-0.5 w-full">
                        @foreach ($item['submenu'] as $sub)
                            <a wire:navigate.hover href="{{ $sub['href'] }}"
                                class="flex items-center gap-2 px-3 py-2 pl-[38px] rounded-lg text-[11px] font-medium transition-colors
                                      {{ $sub['active'] ? 'bg-primary text-primary-content shadow-sm shadow-primary/20' : 'text-base-content/60 hover:bg-base-200 hover:text-base-content' }}">
                                {{ $sub['label'] }}
                            </a>
                        @endforeach
                    </div>

                    {{-- COLLAPSED MODE DROPDOWN (With Search) --}}
                    <div x-show="!sidebarExpanded && dropdownOpen" x-cloak
                        x-transition:enter="transition ease-out duration-100"
                        x-transition:enter-start="opacity-0 translate-x-[-5px]"
                        x-transition:enter-end="opacity-100 translate-x-0"
                        x-transition:leave="transition ease-in duration-75"
                        x-transition:leave-start="opacity-100 translate-x-0"
                        x-transition:leave-end="opacity-0 translate-x-[-5px]" style="display: none;"
                        class="absolute left-full top-0 ml-3 w-64 bg-base-100 rounded-xl shadow-[0_4px_20px_-4px_rgba(0,0,0,0.1)] border border-base-200 flex flex-col z-[100] max-h-[70vh]">

                        <div
                            class="absolute -left-1.5 top-3.5 w-3 h-3 bg-base-100 border-l border-b border-base-200 rotate-45 z-[-1]">
                        </div>

                        <div class="px-2 pt-2 pb-2 mb-1 border-b border-base-200 shrink-0">
                            <div class="font-bold text-xs text-base-content mb-2 px-1">{{ $item['label'] }}</div>
                            <div class="relative">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="w-3.5 h-3.5 absolute left-2.5 top-1/2 -translate-y-1/2 text-base-content/40"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="11" cy="11" r="8" />
                                    <line x1="21" y1="21" x2="16.65" y2="16.65" />
                                </svg>
                                <input type="text" x-model="searchQuery" placeholder="Search menus..."
                                    class="w-full bg-base-200 text-[11px] font-semibold rounded-lg pl-8 pr-7 h-7 focus:outline-none focus:ring-2 focus:ring-primary/20 border border-transparent focus:border-primary/40 transition-all text-base-content placeholder:text-base-content/40"
                                    @click.stop />
                                <button x-show="searchQuery.length > 0" @click.stop="searchQuery = ''"
                                    class="absolute right-2 top-1/2 -translate-y-1/2 text-base-content/40 hover:text-base-content transition-colors"
                                    style="display:none;">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2">
                                        <line x1="18" y1="6" x2="6" y2="18" />
                                        <line x1="6" y1="6" x2="18" y2="18" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <div class="overflow-y-auto flex-1 p-1 space-y-0.5 min-h-0" style="scrollbar-width: thin;">
                            @foreach ($item['submenu'] as $sub)
                                <a wire:navigate.hover href="{{ $sub['href'] }}"
                                    x-show="searchQuery === '' || '{{ strtolower(addslashes($sub['label'])) }}'.includes(searchQuery.toLowerCase())"
                                    class="flex items-center gap-2 px-3 py-2 rounded-lg text-[11px] font-medium transition-colors
                                          {{ $sub['active'] ? 'bg-primary text-primary-content shadow-sm shadow-primary/20' : 'text-base-content/60 hover:bg-base-200 hover:text-base-content' }}">
                                    {{ $sub['label'] }}
                                </a>
                            @endforeach
                            <div x-show="searchQuery !== '' && !Array.from($el.parentElement.children).some(child => child.tagName === 'A' && child.style.display !== 'none')"
                                class="px-3 py-8 text-center flex flex-col items-center gap-2" style="display:none;">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-base-content/20"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                    <circle cx="11" cy="11" r="8" />
                                    <line x1="21" y1="21" x2="16.65" y2="16.65" />
                                </svg>
                                <div class="text-[10px] font-bold text-base-content/50 uppercase tracking-wider">No
                                    matches</div>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <a wire:navigate.hover href="{{ $item['href'] }}"
                    class="nav-btn relative flex items-center gap-3 px-[0.625rem] py-2.5 rounded-2xl text-sm font-bold transition-all duration-300 group/btn w-full text-left
                          {{ $item['active'] ? 'bg-primary text-primary-content shadow-sm shadow-primary/20' : 'text-base-content/60 hover:bg-base-200 hover:text-base-content' }}">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-3.5 h-3.5 shrink-0 {{ $item['active'] ? 'text-primary-content' : 'text-base-content/40 group-hover:text-base-content/60' }}"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="{{ $item['icon'] }}" />
                    </svg>
                    <span
                        class="nav-label whitespace-nowrap text-xs overflow-hidden transition-all duration-300">{{ $item['label'] }}</span>
                </a>
            @endif
        @endforeach
    </nav>
</aside>
