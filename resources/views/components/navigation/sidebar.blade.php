@props([
    'title' => null,
    'collapsible' => false,
    'items' => [],
    'showPromo' => true,
])

@php
    $currentRoute = request()->path();
@endphp

<aside {{ $attributes->merge(['class' => 'sidebar-base fixed left-0 top-14 bottom-0 z-40 bg-base-100 border-r border-base-200 flex flex-col overflow-hidden']) }}
       x-data="{ collapsed: true }"
       x-on:mouseenter="collapsed = false"
       x-on:mouseleave="collapsed = true"
       x-effect="
        if (collapsed) { $el.classList.add('sidebar-collapsed'); $el.classList.remove('sidebar-expanded'); }
        else { $el.classList.remove('sidebar-collapsed'); $el.classList.add('sidebar-expanded'); }
       ">

    {{-- Sidebar header --}}
    @if($title)
        <div class="px-3 pt-4 pb-2 flex items-center gap-2.5 overflow-hidden">
            <div class="w-8 h-8 rounded-lg bg-primary/10 flex items-center justify-center shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                    <polyline points="9 22 9 12 15 12 15 22"/>
                </svg>
            </div>
            <span class="text-xs font-black uppercase tracking-wider text-base-content/50 whitespace-nowrap sidebar-label">{{ $title }}</span>
        </div>
        <div class="mx-3 mb-1 h-px bg-base-200 sidebar-collapsed-hide"></div>
    @endif

    {{-- Navigation items --}}
    <nav class="flex-1 overflow-y-auto overflow-x-hidden px-2 py-2 flex flex-col gap-0.5 sidebar-nav" id="sidebar-nav">
        {{ $slot }}

        {{-- If items array is passed --}}
        @if(count($items) > 0)
            @php
                $currentGroup = null;
            @endphp

            @foreach($items as $item)
                @if(isset($item['group']) && $item['group'] !== $currentGroup)
                    @php $currentGroup = $item['group']; @endphp
                    <div class="sidebar-label pt-3 pb-1 px-2 overflow-hidden">
                        <span class="text-[9px] font-black uppercase tracking-[0.2em] text-base-content/30 whitespace-nowrap">{{ $currentGroup }}</span>
                    </div>
                @endif

                @if(isset($item['children']))
                    {{-- Dropdown group --}}
                    <div x-data="{ open: {{ $item['open'] ?? false ? 'true' : 'false' }} }" class="sidebar-group">
                        <button @click="open = !open"
                                class="nav-btn flex items-center gap-2.5 w-full px-2.5 py-2 rounded-lg text-xs font-semibold text-base-content/60 hover:bg-base-200 hover:text-base-content transition-all duration-150 group/btn">
                            @if(isset($item['icon']))
                                <span class="w-4 h-4 shrink-0 flex items-center justify-center text-base-content/50 group-hover/btn:text-base-content/70 transition-colors">
                                    {!! $item['icon'] !!}
                                </span>
                            @endif
                            <span class="flex-1 text-left whitespace-nowrap sidebar-label">{{ $item['label'] }}</span>
                            <svg class="nav-caret w-3 h-3 text-base-content/30 transition-transform duration-200 shrink-0" :class="{ 'rotate-90': open }" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 18l6-6-6-6"/></svg>
                            @if(isset($item['badge']))
                                <span class="badge badge-xs badge-primary sidebar-label">{{ $item['badge'] }}</span>
                            @endif
                        </button>
                        <div x-show="open"
                             x-collapse.duration.200ms
                             class="ml-2 pl-2 border-l border-base-200 space-y-0.5 mt-0.5"
                             style="display: none;">
                            @foreach($item['children'] as $child)
                                <a wire:navigate.hover href="{{ $child['href'] ?? '#' }}"
                                   class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-lg text-xs font-medium transition-all duration-150
                                          {{ request()->is(ltrim($child['href'] ?? '', '/') . '*') ? 'bg-primary/10 text-primary font-semibold' : 'text-base-content/50 hover:bg-base-200 hover:text-base-content' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ request()->is(ltrim($child['href'] ?? '', '/') . '*') ? 'bg-primary' : 'bg-base-300' }} shrink-0"></span>
                                    <span class="whitespace-nowrap sidebar-label">{{ $child['label'] }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @else
                    {{-- Single link --}}
                    <a wire:navigate.hover href="{{ $item['href'] ?? '#' }}"
                       class="flex items-center gap-2.5 px-2.5 py-2 rounded-lg text-xs font-semibold transition-all duration-150
                              {{ request()->is(ltrim($item['href'] ?? '', '/') . '*') ? 'bg-primary text-primary-content shadow-sm shadow-primary/20' : 'text-base-content/60 hover:bg-base-200 hover:text-base-content' }}">
                        @if(isset($item['icon']))
                            <span class="w-4 h-4 shrink-0 flex items-center justify-center">
                                {!! $item['icon'] !!}
                            </span>
                        @endif
                        <span class="flex-1 whitespace-nowrap sidebar-label">{{ $item['label'] }}</span>
                        @if(isset($item['badge']))
                            <span class="badge badge-xs {{ request()->is(ltrim($item['href'] ?? '', '/') . '*') ? 'badge-primary-content bg-white/20 text-white border-none' : 'badge-neutral' }} sidebar-label">{{ $item['badge'] }}</span>
                        @endif
                    </a>
                @endif
            @endforeach
        @endif
    </nav>

    {{-- Promo card (ref: frontend ModuleSidebar's promo card) --}}
    @if($showPromo)
        <div class="mx-2 mb-3 p-3 rounded-xl bg-gradient-to-br from-primary/10 to-primary/5 border border-primary/15 sidebar-label overflow-hidden">
            <div class="flex items-center gap-2 mb-1.5">
                <div class="w-6 h-6 rounded-lg bg-primary/15 flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                <span class="text-[11px] font-black text-primary">Pro Tips</span>
            </div>
            <p class="text-[10px] text-base-content/50 leading-relaxed">Press <kbd class="kbd kbd-xs bg-base-100 text-[8px]">Ctrl+E</kbd> to quickly search modules</p>
        </div>
    @endif

    {{-- Footer --}}
    @if(isset($footer))
        <div class="p-3 border-t border-base-200 sidebar-label">
            {{ $footer }}
        </div>
    @endif
</aside>

{{-- Inline style for sidebar collapse behavior --}}
<style>
    .sidebar-base {
        width: 72px;
        transition: width 0.2s ease-in-out;
    }
    .sidebar-base.sidebar-expanded {
        width: 224px;
    }
    .sidebar-collapsed .sidebar-label {
        opacity: 0;
        transition: opacity 0.1s ease;
        pointer-events: none;
    }
    .sidebar-expanded .sidebar-label {
        opacity: 1;
        transition: opacity 0.15s ease 0.1s;
        pointer-events: auto;
    }
    .sidebar-collapsed .sidebar-collapsed-hide {
        opacity: 0;
    }
    .sidebar-expanded .sidebar-collapsed-hide {
        opacity: 1;
    }
    .sidebar-collapsed .sidebar-group .nav-caret {
        opacity: 0;
    }
    .sidebar-expanded .sidebar-group .nav-caret {
        opacity: 1;
    }
</style>
