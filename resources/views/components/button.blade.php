@props([
    'variant' => 'primary',
    'type' => 'submit',
    'size' => null,
    'tag' => 'button',
    'href' => null,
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
    $classes = ['btn', $variants[$variant] ?? 'btn-primary'];
    if ($size === 'sm') $classes[] = 'btn-sm';
@endphp

@if ($tag === 'a')
    <a
        href="{{ $href }}"
        {{ $attributes->class($classes) }}
    >
        {{ $slot }}
    </a>
@else
    <button
        type="{{ $type }}"
        {{ $attributes->class($classes) }}
    >
        {{ $slot }}
    </button>
@endif
