@props([
    'label'    => null,
    'name'     => '',
    'options'  => [],
    'selected' => null,
    'placeholder' => 'Select an option',
    'size'     => 'md',
    'error'    => null,
    'hint'     => null,
])

@php
    $sizeMap = ['xs' => 'select-xs', 'sm' => 'select-sm', 'md' => '', 'lg' => 'select-lg'];
    $hasError = $error ?? $errors->has($name);
    $errorMsg = $error ?? $errors->first($name);
    $old      = old($name, $selected);
@endphp

<div class="w-full">
    @if($label)
        <x-form.label :for="$name" :required="$attributes->has('required')">{{ $label }}</x-form.label>
    @endif

    <select
        name="{{ $name }}"
        id="{{ $name }}"
        {{ $attributes->merge(['class' => collect(['select w-full', $sizeMap[$size] ?? '', $hasError ? 'select-error' : ''])->filter()->implode(' ')]) }}
    >
        @if($placeholder)
            <option value="" disabled {{ $old === null ? 'selected' : '' }}>{{ $placeholder }}</option>
        @endif

        @foreach($options as $value => $label)
            <option value="{{ $value }}" {{ $old == $value ? 'selected' : '' }}>{{ $label }}</option>
        @endforeach

        {{ $slot }}
    </select>

    @if($hasError)
        <x-form.error>{{ $errorMsg }}</x-form.error>
    @elseif($hint)
        <p class="text-xs text-base-content/50 mt-1">{{ $hint }}</p>
    @endif
</div>
