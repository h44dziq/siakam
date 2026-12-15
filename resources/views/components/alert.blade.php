@props([
    'type' => 'ok',
    'dismissible' => false,
])

@php
    $types = [
        'ok' => 'alert-ok',
        'success' => 'alert-success',
        'err' => 'alert-err',
        'error' => 'alert-err',
        'danger' => 'alert-danger',
        'info' => 'alert-info',
        'warning' => 'alert-warning',
    ];
    $role = in_array($type, ['ok', 'success'], true) ? 'status' : 'alert';
@endphp

<div {{ $attributes->class(['alert', $types[$type] ?? 'alert-info']) }} role="{{ $role }}">
    <div class="flex-grow-1">{{ $slot }}</div>

    @if ($dismissible)
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup pemberitahuan"></button>
    @endif
</div>
