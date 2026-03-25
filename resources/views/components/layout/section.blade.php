@props([
    'title'   => null,
    'divider' => false,
    'compact' => false,
])

<section {{ $attributes->merge(['class' => collect(['w-full', $compact ? 'mb-4' : 'mb-8'])->implode(' ')]) }}>
    @if($title)
        <div class="flex items-center justify-between gap-4 {{ $divider ? 'border-b border-base-200 pb-3' : '' }} mb-4">
            <h2 class="text-sm font-bold text-base-content/60 uppercase tracking-widest">{{ $title }}</h2>
            @if(isset($actions))
                <div class="flex items-center gap-2">{{ $actions }}</div>
            @endif
        </div>
    @endif
    {{ $slot }}
</section>
