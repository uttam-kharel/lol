@props([
    'title'    => '',
    'subtitle' => null,
    'icon'     => null,
    'name'     => null,   // named icon from the central catalog — preferred over raw icon
    'tone'     => 'primary', // primary|secondary|accent|info|success|warning|error|neutral
    'back'     => null,
    'backLabel'=> 'Back',
])

@php
    // Icon chip styling is centralized in x-ui.icon-chip (tone/border/size maps).
@endphp

<div {{ $attributes->merge(['class' => 'mb-6']) }}>
    <div class="flex items-start justify-between gap-4">
        <div class="flex items-center gap-3">
            @if($back)
                <a wire:navigate.hover href="{{ $back }}" class="btn btn-ghost btn-sm btn-circle bg-base-200 hover:bg-base-300 shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 12H5"/>
                        <path d="M12 19l-7-7 7-7"/>
                    </svg>
                </a>
            @endif

            @if($icon || $name)
                <x-ui.icon-chip :tone="$tone" size="lg" bordered :icon="$icon" :name="$name" />
            @endif

            <div>
                <h1 class="text-xl font-bold text-base-content tracking-tight leading-tight">{{ $title }}</h1>
                @if($subtitle)
                    <p class="text-sm text-base-content/50 mt-0.5">{{ $subtitle }}</p>
                @endif
            </div>
        </div>

        @if(isset($actions))
            <div class="flex items-center gap-2 shrink-0">
                {{ $actions }}
            </div>
        @endif
    </div>

    @if(isset($breadcrumbs))
        <div class="text-xs breadcrumbs mt-2 text-base-content/50">
            {{ $breadcrumbs }}
        </div>
    @endif
</div>
