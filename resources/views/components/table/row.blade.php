@props([
    'active'  => false,
    'actions' => null,
])

<tr {{ $attributes->merge(['class' => collect([
    'transition-colors duration-100',
    $active ? 'bg-primary/5 border-l-2 border-l-primary' : '',
])->filter()->implode(' ')]) }}>
    {{ $slot }}
</tr>
