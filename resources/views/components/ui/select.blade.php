@props([
    'label'    => null,
    'name'     => '',
    'options'  => [],
    'selected' => null,
    'placeholder' => 'Select an option',
    'size'     => 'md',
    'icon'     => null,
    'error'    => null,
    'hint'     => null,
    'required' => false,
    'disabled' => false,
    'groups'   => null,
])

@php
    $sizeMap = [
        'xs' => 'h-8 text-xs px-2',
        'sm' => 'h-9 text-xs px-2.5',
        'md' => 'h-11 text-sm px-3',
        'lg' => 'h-12 text-base px-4',
    ];
    $hasError = $error ?? $errors->has($name);
    $errorMsg = $error ?? $errors->first($name);
    $old      = old($name, $selected);
    $sizeClass = $sizeMap[$size] ?? 'h-11 text-sm px-3';
@endphp

<div class="w-full">
    @if($label)
        <label for="{{ $name }}" class="label text-xs font-semibold text-base-content/70 uppercase tracking-wider mb-1.5">
            {{ $label }}
            @if($required)<span class="text-error ml-0.5">*</span>@endif
        </label>
    @endif

    <div class="relative">
        <select
            name="{{ $name }}"
            id="{{ $name }}"
            {{ $disabled ? 'disabled' : '' }}
            {{ $attributes->merge(['class' => collect([
                'w-full rounded-lg border bg-base-100 appearance-none cursor-pointer transition-all duration-200',
                $sizeClass,
                $hasError
                    ? 'border-error focus:ring-2 focus:ring-error/20'
                    : 'border-base-300 hover:border-base-content/30 focus:border-primary focus:ring-2 focus:ring-primary/20',
                $disabled ? 'opacity-50 cursor-not-allowed bg-base-200' : '',
            ])->filter()->implode(' ')]) }}
        >
            @if($placeholder)
                <option value="" disabled {{ $old === null || $old === '' ? 'selected' : '' }} class="text-base-content/40">{{ $placeholder }}</option>
            @endif

            @if($groups)
                @foreach($groups as $groupLabel => $groupOptions)
                    <optgroup label="{{ $groupLabel }}" class="font-bold text-xs uppercase tracking-wider text-base-content/50">
                        @foreach($groupOptions as $value => $label)
                            <option value="{{ $value }}" {{ (string)$old === (string)$value ? 'selected' : '' }} class="font-normal text-base-content/80">{{ $label }}</option>
                        @endforeach
                    </optgroup>
                @endforeach
            @else
                @foreach($options as $value => $label)
                    <option value="{{ $value }}" {{ (string)$old === (string)$value ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            @endif

            {{ $slot }}
        </select>

        {{-- Custom dropdown arrow --}}
        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-base-content/40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="m6 9 6 6 6-6"/>
            </svg>
        </div>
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
