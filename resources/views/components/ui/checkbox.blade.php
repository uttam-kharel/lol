@props([
    'label'   => null,
    'name'    => '',
    'value'   => '1',
    'checked' => false,
    'variant' => 'primary',
    'size'    => 'md',
    'hint'    => null,
    'error'   => null,
])

@php
    $variantMap = ['primary' => 'checkbox-primary', 'secondary' => 'checkbox-secondary', 'accent' => 'checkbox-accent', 'success' => 'checkbox-success', 'warning' => 'checkbox-warning', 'error' => 'checkbox-error'];
    $sizeMap    = ['xs' => 'checkbox-xs', 'sm' => 'checkbox-sm', 'md' => '', 'lg' => 'checkbox-lg'];
    $hasError   = $error ?? $errors->has($name);
    $errorMsg   = $error ?? $errors->first($name);
    $isChecked  = old($name) ? old($name) == $value : $checked;
@endphp

<div class="w-full">
    <label class="flex items-center gap-3 cursor-pointer group">
        <input
            type="checkbox"
            name="{{ $name }}"
            id="{{ $name }}"
            value="{{ $value }}"
            {{ $isChecked ? 'checked' : '' }}
            {{ $attributes->except(['class']) }}
            class="{{ collect(['checkbox', $variantMap[$variant] ?? 'checkbox-primary', $sizeMap[$size] ?? ''])->filter()->implode(' ') }}"
        />
        @if($label)
            <span class="text-sm text-base-content group-hover:text-base-content/80 transition-colors select-none">
                {{ $label }}
            </span>
        @endif
        {{ $slot }}
    </label>

    @if($hasError)
        <x-form.error>{{ $errorMsg }}</x-form.error>
    @elseif($hint)
        <p class="text-xs text-base-content/50 mt-1 ml-7">{{ $hint }}</p>
    @endif
</div>
