@extends('layouts.app')
@section('title', 'Laporan')

@section('content')
@php
    $tabBase = array_filter($summaryFilters);
    $activeStatus = $f['status'] ?? '';
    $period = ($f['from'] ?? null) || ($f['to'] ?? null)
        ? trim(($f['from'] ?? 'awal') . ' – ' . ($f['to'] ?? 'kini'))
        : 'seluruh periode';
    $completion = $stats['total'] ? (int) round($stats['resolved'] / $stats['total'] * 100) : 0;
    $pct = fn ($n) => $stats['total'] ? round($n / $stats['total'] * 100, 2) : 0;
@endphp

<div class="page-head">
    <div>
        <h2 class="page-title">Laporan</h2>
        <p class="page-sub">Satu tempat untuk memantau kondisi, memverifikasi, dan menangani seluruh laporan mahasiswa.</p>
    </div>
    <div class="page-actions">
        <a class="btn" href="{{ route('admin.laporan.export', array_filter($f)) }}">
            <x-icon name="download" :size="15" /> Unduh CSV
        </a>
    </div>
</div>

<div class="row g-3 u-mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <span>Total laporan</span>
            <b>{{ $stats['total'] }}</b>
            <small>Sesuai filter berjalan</small>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <span>Baru / belum ditangani</span>
            <b class="text-warning">{{ $stats['reported'] }}</b>
            <small>Perlu diverifikasi</small>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <span>Sedang diproses</span>
            <b class="text-info">{{ $stats['in_progress'] }}</b>
            <small>Dalam penanganan</small>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <span>Selesai</span>
            <b class="text-success">{{ $stats['resolved'] }}</b>
            <small>Sudah tuntas</small>
        </div>
    </div>
</div>

<x-user-stats :counts="$userCounts" title="Pengguna aktif" class="u-mt-4" />

<nav class="status-tabs u-mt-4" role="navigation" aria-label="Filter status laporan">
    <a class="status-tab {{ $activeStatus === '' ? 'on' : '' }}"
       href="{{ route('admin.laporan.index', $tabBase) }}">
        Semua <span>{{ $stats['total'] }}</span>
    </a>
    @foreach (\App\Models\Report::LABELS as $key => $label)
        <a class="status-tab tone-{{ $key === 'reported' ? 'warn' : ($key === 'in_progress' ? 'info' : 'success') }} {{ $activeStatus === $key ? 'on' : '' }}"
           href="{{ route('admin.laporan.index', array_merge($tabBase, ['status' => $key])) }}">
            {{ $label }} <span>{{ $stats[$key] }}</span>
        </a>
    @endforeach
</nav>

<div class="card u-mt-4">
    <div class="card-head">
        <h3 class="card-title">Filter lanjutan</h3>
    </div>
    <div class="card-body">
        <form method="GET" class="row g-3 align-items-end">
            @if ($activeStatus)
                <input type="hidden" name="status" value="{{ $activeStatus }}">
            @endif
            <div class="col-12 col-md-3">
                <x-form.input name="q" label="Cari pelapor" :value="$f['q'] ?? ''"
                    placeholder="Nama atau NIM mahasiswa" />
            </div>
            <div class="col-12 col-md-2">
                <x-form.select name="building_id" label="Gedung" :options="['' => 'Semua gedung'] + $buildings->pluck('name', 'id')->toArray()"
                    :selected="$f['building_id'] ?? ''" />
            </div>
            <div class="col-12 col-md-2">
                <x-form.select name="floor" label="Lantai" :options="['' => 'Semua lantai'] + $floors->mapWithKeys(fn($f) => [$f => 'Lantai ' . $f])->toArray()"
                    :selected="$f['floor'] ?? ''" />
            </div>
            <div class="col-12 col-md-2">
                <x-form.select name="room_id" label="Ruangan" :options="['' => 'Semua ruangan'] + $rooms->pluck('label', 'id')->toArray()"
                    :selected="$f['room_id'] ?? ''" />
            </div>
            <div class="col-12 col-md-2">
                <x-form.select name="category_id" label="Kategori" :options="['' => 'Semua kategori'] + $categories->pluck('name', 'id')->toArray()"
                    :selected="$f['category_id'] ?? ''" />
            </div>
            <div class="col-12 col-md-2">
                <x-form.input name="from" type="date" label="Dari tanggal" :value="$f['from'] ?? ''" />
            </div>
            <div class="col-12 col-md-2">
                <x-form.input name="to" type="date" label="Sampai tanggal" :value="$f['to'] ?? ''" />
            </div>
            <div class="col-12 col-md-2">
                <x-form.select name="sort" label="Urutkan" :options="['latest' => 'Terbaru', 'oldest' => 'Terlama']"
                    :selected="$f['sort'] ?? 'latest'" />
            </div>
            <div class="col-12">
                <div class="d-flex gap-2">
                    <a class="btn btn-ghost" href="{{ route('admin.laporan.index') }}">Reset</a>
                    <x-button type="submit">Terapkan</x-button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="toolbar u-mt-4">
    <div class="toolbar-line">
        <strong class="list-count">{{ $reports->total() }} laporan</strong>
        <span class="muted small">ditampilkan</span>
        @if ($stats['reported'] > 0)
            <a class="badge text-bg-warning" href="{{ route('admin.laporan.index', array_merge($tabBase, ['status' => 'reported'])) }}">
                <i class="dot"></i> {{ $stats['reported'] }} perlu verifikasi
            </a>
        @endif
    </div>
</div>

<div class="card u-mt-4">
    @if ($reports->isEmpty())
        <div class="card-body">
            <x-empty-state title="Tidak ada laporan yang cocok"
                text="Ubah kata kunci, status, atau rentang tanggalnya untuk melihat laporan lain." icon="inbox" />
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Laporan</th>
                        <th class="d-none d-md-table-cell">Pelapor</th>
                        <th>Lokasi</th>
                        <th class="d-none d-md-table-cell">Tanggal</th>
                        <th class="d-none d-md-table-cell">Usia</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($reports as $report)
                        <tr data-href="{{ route('laporan.show', $report) }}" style="cursor: pointer;">
                            <td>
                                <span class="cell-title">{{ $report->category->name }}</span>
                                <span class="cell-sub"><span class="id-pill">#{{ $report->id }}</span></span>
                            </td>
                            <td class="d-none d-md-table-cell">
                                <span class="cell-title">{{ $report->user->name }}</span>
                                <span class="cell-sub">{{ $report->user->nim ?: $report->user->email }}</span>
                            </td>
                            <td>
                                <span class="cell-title">{{ $report->room->name }}</span>
                                <span class="cell-sub">{{ $report->room->building->name }}@if ($report->room->floor) · Lantai {{ $report->room->floor }}@endif</span>
                            </td>
                            <td class="d-none d-md-table-cell nowrap">{{ $report->created_at->translatedFormat('d M Y') }}</td>
                            <td class="d-none d-md-table-cell nowrap {{ $report->daysOpen() > 3 && $report->status !== 'resolved' ? 'text-muted' : '' }}">{{ $report->daysOpen() }} hari</td>
                            <td><x-status-badge :status="$report->status" /></td>
                            <td class="text-end">
                                <div class="table-actions d-flex gap-2 justify-content-end">
                                    <a class="btn btn-sm" href="{{ route('admin.laporan.edit', $report) }}" onclick="event.stopPropagation()">Edit</a>
                                    <form method="POST" action="{{ route('laporan.destroy', $report) }}"
                                          data-confirm="Hapus laporan #{{ $report->id }}? Foto bukti dan riwayat penanganannya ikut terhapus.">
                                        @csrf
                                        @method('DELETE')
                                        <x-button variant="danger" size="sm" type="submit" onclick="event.stopPropagation()">Hapus</x-button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-foot">
            {{ $reports->links() }}
        </div>
    @endif
</div>

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('tr[data-href]').forEach(function (row) {
                row.addEventListener('click', function (event) {
                    if (event.target.closest('a, button, form')) {
                        return;
                    }
                    window.location.href = row.dataset.href;
                });
            });
        });
    </script>
@endpush
@endsection