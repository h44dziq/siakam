@props([
    'variant' => 'neutral',
])

@php
    $variants = [
        'warn' => 'badge-warn',
        'info' => 'badge-info',
        'success' => 'badge-success',
        'neutral' => 'badge-neutral',
    ];
@endphp

<span {{ $attributes->class(['badge', $variants[$variant] ?? 'badge-neutral']) }}>{{ $slot }}</span>
