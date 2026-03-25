@props([
    'title' => null,
    'collapsible' => false,
])
{{--
    Optional sidebar component – can be included in app layout if needed.
    Usage: <x-navigation.sidebar>
                <x-navigation.nav-link href="/home" :icon="'...svg...'" >Dashboard</x-navigation.nav-link>
           </x-navigation.sidebar>
--}}
<aside {{ $attributes->merge(['class' => 'w-60 bg-base-100 border-r border-base-200 flex flex-col h-full']) }}>
    @if($title)
        <div class="px-4 pt-5 pb-2">
            <p class="text-[10px] uppercase tracking-widest font-bold text-base-content/40">{{ $title }}</p>
        </div>
    @endif

    <nav class="flex-1 overflow-y-auto px-2 py-3 flex flex-col gap-0.5">
        {{ $slot }}
    </nav>

    @if(isset($footer))
        <div class="p-3 border-t border-base-200">
            {{ $footer }}
        </div>
    @endif
</aside>
