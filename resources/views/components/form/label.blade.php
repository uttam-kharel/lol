@props([
    'for'      => null,
    'required' => false,
])

<label
    @if($for) for="{{ $for }}" @endif
    {{ $attributes->merge(['class' => 'label text-xs font-semibold text-base-content/70 uppercase tracking-wider mb-1']) }}
>
    {{ $slot }}
    @if($required)
        <span class="text-error ml-0.5">*</span>
    @endif
</label>
