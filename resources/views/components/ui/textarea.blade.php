@props([
    'label'       => null,
    'name'        => '',
    'placeholder' => '',
    'rows'        => 4,
    'size'        => 'md',
    'error'       => null,
    'hint'        => null,
])

@php
    $sizeMap  = ['xs' => 'textarea-xs', 'sm' => 'textarea-sm', 'md' => '', 'lg' => 'textarea-lg'];
    $hasError = $error ?? $errors->has($name);
    $errorMsg = $error ?? $errors->first($name);
@endphp

<div class="w-full">
    @if($label)
        <x-form.label :for="$name" :required="$attributes->has('required')">{{ $label }}</x-form.label>
    @endif

    <textarea
        name="{{ $name }}"
        id="{{ $name }}"
        placeholder="{{ $placeholder }}"
        rows="{{ $rows }}"
        {{ $attributes->merge(['class' => collect(['textarea w-full', $sizeMap[$size] ?? '', $hasError ? 'textarea-error' : ''])->filter()->implode(' ')]) }}
    >{{ old($name, $slot->isNotEmpty() ? $slot : '') }}</textarea>

    @if($hasError)
        <x-form.error>{{ $errorMsg }}</x-form.error>
    @elseif($hint)
        <p class="text-xs text-base-content/50 mt-1">{{ $hint }}</p>
    @endif
</div>
