@props([
    'label'       => null,
    'name'        => '',
    'type'        => 'text',
    'placeholder' => '',
    'size'        => 'md',
    'icon'        => null,
    'iconEnd'     => null,
    'error'       => null,
    'hint'        => null,
])

@php
    $sizeMap = [
        'xs' => 'input-xs',
        'sm' => 'input-sm',
        'md' => '',
        'lg' => 'input-lg',
    ];
    $hasError  = $error ?? $errors->has($name);
    $errorMsg  = $error ?? $errors->first($name);
    $inputClass = collect([
        'input w-full',
        $sizeMap[$size] ?? '',
        $hasError ? 'input-error' : '',
    ])->filter()->implode(' ');
@endphp

<div class="w-full">
    @if($label)
        <x-form.label :for="$name" :required="$attributes->has('required')">{{ $label }}</x-form.label>
    @endif

    <label class="input w-full flex items-center gap-2 {{ $hasError ? 'input-error' : '' }}">
        @if($icon)
            <span class="text-base-content/40">
                {!! $icon !!}
            </span>
        @endif
        <input
            type="{{ $type }}"
            name="{{ $name }}"
            id="{{ $name }}"
            placeholder="{{ $placeholder }}"
            {{ $attributes->except(['class', 'label', 'icon', 'iconEnd', 'error', 'hint']) }}
            class="grow {{ $attributes->get('class') }}"
        />
        @if($iconEnd)
            <span class="text-base-content/40">
                {!! $iconEnd !!}
            </span>
        @endif
    </label>

    @if($hasError)
        <x-form.error>{{ $errorMsg }}</x-form.error>
    @elseif($hint)
        <p class="text-xs text-base-content/50 mt-1">{{ $hint }}</p>
    @endif
</div>
