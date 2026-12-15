@props([
    'counts' => [],
])

@php
    $tabs = [
        ['key' => 'gedung', 'label' => 'Gedung', 'href' => route('admin.gedung.index'), 'count' => $counts['gedung'] ?? null, 'active' => request()->routeIs('admin.gedung.*')],
        ['key' => 'ruangan', 'label' => 'Ruangan', 'href' => route('admin.ruangan.index'), 'count' => $counts['ruangan'] ?? null, 'active' => request()->routeIs('admin.ruangan.*')],
        ['key' => 'kategori', 'label' => 'Kategori', 'href' => route('admin.kategori.index'), 'count' => $counts['kategori'] ?? null, 'active' => request()->routeIs('admin.kategori.*')],
    ];

    $activeTab = match (true) {
        request()->routeIs('admin.gedung.*') => 'gedung',
        request()->routeIs('admin.ruangan.*') => 'ruangan',
        default => 'kategori',
    };
@endphp

<div {{ $attributes->class(['d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4']) }}>
    <x-tabs :tabs="$tabs" :active="$activeTab" class="mb-0" aria-label="Data fasilitas" />

    @if (! $slot->isEmpty())
        <div class="page-actions">{{ $slot }}</div>
    @endif
</div>
