@props([
    'label'    => '',
    'name'     => '',
    'required' => false,
])

<div {{ $attributes->merge(['class' => 'form-control w-full']) }}>
    @if($label)
        <x-form.label :for="$name" :required="$required">{{ $label }}</x-form.label>
    @endif
    {{ $slot }}
    @if($errors->has($name))
        <x-form.error>{{ $errors->first($name) }}</x-form.error>
    @endif
</div>
