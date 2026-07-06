@props([
    'label'       => null,
    'name'        => '',
    'type'        => 'text',
    'placeholder' => '',
    'size'        => 'md',
    'prefix'      => null,
    'suffix'      => null,
    'icon'        => null,
    'iconEnd'     => null,
    'error'       => null,
    'hint'        => null,
    'required'    => false,
    'disabled'    => false,
])

@php
    $sizeMap = [
        'xs' => 'h-8 text-xs px-2',
        'sm' => 'h-9 text-xs px-2.5',
        'md' => 'h-11 text-sm px-3',
        'lg' => 'h-12 text-base px-4',
    ];
    $hasError  = $error ?? $errors->has($name);
    $errorMsg  = $error ?? $errors->first($name);
    $inputHeight = $sizeMap[$size] ?? 'h-11 text-sm px-3';
@endphp

<div class="w-full">
    @if($label)
        <label for="{{ $name }}" class="label text-xs font-semibold text-base-content/70 uppercase tracking-wider mb-1.5">
            {{ $label }}
            @if($required)<span class="text-error ml-0.5">*</span>@endif
        </label>
    @endif

    <div class="flex items-center gap-2.5 border rounded-lg bg-base-100 transition-all duration-200 {{ $inputHeight }}
                {{ $hasError
                    ? 'border-error focus-within:ring-2 focus-within:ring-error/20'
                    : 'border-base-300 hover:border-base-content/30 focus-within:border-primary focus-within:ring-2 focus-within:ring-primary/20' }}
                {{ $disabled ? 'opacity-50 cursor-not-allowed bg-base-200' : '' }}">

        @if($icon)
            <span class="text-base-content/40 shrink-0 ml-0.5">
                {!! $icon !!}
            </span>
        @endif

        @if($prefix)
            <span class="text-xs font-semibold text-base-content/40 shrink-0 border-r border-base-200 pr-2.5 -ml-1">{{ $prefix }}</span>
        @endif

        <input
            type="{{ $type }}"
            name="{{ $name }}"
            id="{{ $name }}"
            placeholder="{{ $placeholder }}"
            {{ $disabled ? 'disabled' : '' }}
            {{ $required ? 'required' : '' }}
            {{ $attributes->except(['class', 'label', 'icon', 'iconEnd', 'error', 'hint', 'prefix', 'suffix']) }}
            class="grow bg-transparent border-none focus:outline-none focus:ring-0 h-full py-0 placeholder:text-base-content/30 disabled:cursor-not-allowed"
        />

        @if($suffix)
            <span class="text-xs font-semibold text-base-content/40 shrink-0 border-l border-base-200 pl-2.5 -mr-1">{{ $suffix }}</span>
        @endif

        @if($iconEnd)
            <span class="text-base-content/30 shrink-0 -mr-0.5">
                {!! $iconEnd !!}
            </span>
        @endif
    </div>

    @if($hasError)
        <p class="text-error text-[11px] font-semibold mt-1.5 flex items-center gap-1">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            {{ $errorMsg }}
        </p>
    @elseif($hint)
        <p class="text-xs text-base-content/50 mt-1.5">{{ $hint }}</p>
    @endif
</div>
