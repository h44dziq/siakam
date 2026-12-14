@extends('layouts.app')
@section('title', 'Riwayat Laporan')

@section('content')
@php
    $searchBase = $q !== '' ? ['q' => $q] : [];
    $statusTabs = [
        ['key' => 'all', 'label' => 'Semua', 'href' => route('mahasiswa.riwayat', $searchBase), 'count' => $stats['total'], 'active' => $status === null],
    ];
    foreach (\App\Models\Report::LABELS as $key => $label) {
        $statusTabs[] = [
            'key' => $key,
            'label' => $label,
            'href' => route('mahasiswa.riwayat', $searchBase + ['status' => $key]),
            'count' => $stats[$key],
            'active' => $status === $key,
            'tone' => $key === 'reported' ? 'warn' : ($key === 'in_progress' ? 'info' : 'success'),
        ];
    }
@endphp
<div class="page-head">
    <div>
        <h2 class="page-title">Riwayat laporan</h2>
        <p class="page-sub">Semua laporan yang pernah kamu kirim beserta status penanganannya.</p>
    </div>
    <div class="page-actions">
        <x-button variant="primary" tag="a" href="{{ route('mahasiswa.laporan.create') }}">
            <x-icon name="plus" :size="17" /> Buat laporan
        </x-button>
    </div>
</div>

<form class="filters" method="GET" role="search">
    @if ($status)
        <input type="hidden" name="status" value="{{ $status }}">
    @endif
    <div class="row g-2 align-items-end">
        <div class="col-12 col-md-7">
            <x-form.input name="q" label="Cari laporan" :value="$q"
                placeholder="Jenis masalah, ruangan, gedung, atau nomor laporan" />
        </div>
        <div class="col-12 col-md-5 d-flex align-items-center justify-content-start justify-content-md-end gap-2">
            <x-button type="submit"><x-icon name="search" :size="17" /> Cari</x-button>
            @if ($q !== '')
                <x-button variant="ghost" tag="a" href="{{ route('mahasiswa.riwayat', $status ? ['status' => $status] : []) }}">Reset</x-button>
            @endif
        </div>
    </div>
</form>

<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mt-4">
    <div class="d-flex align-items-center gap-3 flex-wrap">
        <x-tabs variant="status" :tabs="$statusTabs" :active="$status ?? 'all'" aria-label="Filter status laporan" class="mb-0" />
        <strong class="list-count d-none d-sm-inline-flex">{{ $reports->total() }} laporan</strong>
    </div>
    <span class="muted small d-none d-sm-inline">
        @if ($q !== '') hasil untuk "{{ $q }}" @endif
        @if ($status){{ $q !== '' ? '·' : '' }} status {{\App\Models\Report::LABELS[$status]}}@endif
        @if ($q === '' && ! $status) semua status @endif
    </span>
</div>

<x-card class="mt-4">
    @if ($reports->isEmpty())
        @if ($q !== '' || $status)
            <x-empty-state title="Tidak ada laporan yang cocok"
                text="Coba kata kunci lain atau tampilkan semua status." icon="search">
                <x-button variant="soft" size="sm" tag="a" href="{{ route('mahasiswa.riwayat') }}">Reset filter</x-button>
            </x-empty-state>
        @else
            <x-empty-state title="Tidak ada laporan" text="Belum ada laporan dengan status ini." icon="list">
                <x-button variant="soft" size="sm" tag="a" href="{{ route('mahasiswa.laporan.create') }}">Buat laporan</x-button>
            </x-empty-state>
        @endif
    @else
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Laporan</th>
                        <th>Lokasi</th>
                        <th class="d-none d-md-table-cell">Tanggal</th>
                        <th class="d-none d-md-table-cell">Usia</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($reports as $report)
                        <tr data-href="{{ route('laporan.show', $report) }}">
                            <td>
                                <span class="cell-title">{{ $report->category->name }}</span>
                                <span class="cell-sub"><span class="id-pill">#{{ $report->id }}</span></span>
                            </td>
                            <td>
                                <span class="cell-title">{{ $report->room->name }}</span>
                                <span class="cell-sub">{{ $report->room->building->name }}@if ($report->room->floor) · Lantai {{ $report->room->floor }}@endif</span>
                            </td>
                            <td class="d-none d-md-table-cell nowrap">{{ $report->created_at->translatedFormat('d M Y') }}</td>
                            <td class="d-none d-md-table-cell nowrap {{ $report->daysOpen() > 3 && $report->status !== 'resolved' ? 'muted' : '' }}">{{ $report->daysOpen() }} hari</td>
                            <td><x-status-badge :status="$report->status" /></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <x-slot:footer>
            {{ $reports->links() }}
        </x-slot:footer>
    @endif
</x-card>
@endsection
