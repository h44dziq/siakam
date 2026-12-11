@props(['status'])

@php
    $map = [
        'reported' => ['Dilaporkan', 'warn'],
        'in_progress' => ['Diproses', 'info'],
        'resolved' => ['Selesai', 'success'],
    ];
    [$label, $tone] = $map[$status] ?? [$status, 'neutral'];
@endphp

<x-badge :variant="$tone">{{ $label }}</x-badge>
