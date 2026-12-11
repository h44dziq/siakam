@props([
    'variant' => 'primary',
    'type' => 'submit',
    'size' => null,
])

@php
    $variants = [
        'primary' => 'btn-primary',
        'ghost' => 'btn-ghost',
        'soft' => 'btn-soft',
        'danger' => 'btn-danger',
        'secondary' => 'btn-secondary',
        'light' => 'btn-light',
    ];
@endphp

<button
    type="{{ $type }}"
    {{ $attributes->class(['btn', $variants[$variant] ?? 'btn-primary', 'btn-sm' => $size === 'sm']) }}
>
    {{ $slot }}
</button>
