@extends('layouts.app')
@section('title', 'Laporan')

@section('content')
@php
    $tabBase = array_filter($summaryFilters);
    $activeStatus = $f['status'] ?? '';
    $statusTabs = [
        ['key' => 'all', 'label' => 'Semua', 'href' => route('admin.laporan.index', $tabBase), 'count' => $stats['total'], 'active' => $activeStatus === ''],
    ];
    foreach (\App\Models\Report::LABELS as $key => $label) {
        $statusTabs[] = [
            'key' => $key,
            'label' => $label,
            'href' => route('admin.laporan.index', array_merge($tabBase, ['status' => $key])),
            'count' => $stats[$key],
            'active' => $activeStatus === $key,
            'tone' => $key === 'reported' ? 'warn' : ($key === 'in_progress' ? 'info' : 'success'),
        ];
    }
@endphp

<div class="page-head">
    <div>
        <h2 class="page-title">Laporan</h2>
        <p class="page-sub">Satu tempat untuk memantau kondisi, memverifikasi, dan menangani seluruh laporan mahasiswa.</p>
    </div>
    <div class="page-actions">
        <form method="GET" class="d-flex gap-2 align-items-end">
            <div class="col-auto">
                <x-form.select name="year" label="Tahun analisis" id="year"
                    :options="collect($years)->mapWithKeys(fn($y) => [$y => $y])->toArray()"
                    :value="$year" data-auto />
            </div>
            <x-button variant="primary" tag="a" href="{{ route('admin.laporan.export', array_filter($f)) }}">
                <x-icon name="download" :size="15" /> Unduh CSV
            </x-button>
        </form>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-6 col-md-3">
        <x-stat-card label="Total laporan" :value="$dashboardStats['total']" />
    </div>
    <div class="col-6 col-md-3">
        <x-stat-card label="Belum ditangani" :value="$dashboardStats['reported']"
            tone="warn" icon="alert" class="is-alert" />
    </div>
    <div class="col-6 col-md-3">
        <x-stat-card label="Sedang diproses" :value="$dashboardStats['in_progress']" tone="info" />
    </div>
    <div class="col-6 col-md-3">
        <x-stat-card label="Selesai" :value="$dashboardStats['resolved']" tone="success" />
    </div>
</div>

<div class="row g-4 dash-row">
    <div class="col-12 col-lg-8">
        <x-card :title="'Tren laporan '.$year" class="h-100">
            <div class="chart-key">
                <span><i style="background: var(--text-2)"></i>Masuk</span>
                <span><i style="background: var(--success)"></i>Selesai</span>
            </div>
            @if ($dashboardStats['total'] === 0)
                <x-empty-state title="Belum ada data grafik"
                    text="Tidak ada laporan masuk pada tahun {{ $year }}." icon="chart" />
            @else
                <x-chart-area :labels="$trend['labels']" :series="[
                    ['name' => 'Laporan masuk', 'color' => 'var(--text-2)', 'data' => $trend['incoming']],
                    ['name' => 'Laporan selesai', 'color' => 'var(--success)', 'data' => $trend['resolved']],
                ]" :height="235" :ticks="2" :area="false" :dots="false" :legend="false" />
            @endif
        </x-card>
    </div>

    <div class="col-12 col-lg-4">
        <x-user-stats :counts="$userCounts" variant="compact" class="h-100" />
    </div>
</div>

<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mt-4">
    <div class="d-flex align-items-center gap-3 flex-wrap">
        <x-tabs variant="status" :tabs="$statusTabs" :active="$activeStatus ?: 'all'" aria-label="Filter status laporan" class="mb-0" />
        <strong class="list-count d-none d-sm-inline-flex">{{ $reports->total() }} laporan</strong>
    </div>
    <x-button variant="ghost" type="button" data-bs-toggle="modal" data-bs-target="#dlg-filter-laporan">
        <x-icon name="filter" :size="15" /> Filter
    </x-button>
</div>

<x-modal id="dlg-filter-laporan" title="Filter laporan" size="modal-lg">
    <form id="laporan-filter-form" method="GET" class="row g-3">
        @if ($activeStatus)
            <input type="hidden" name="status" value="{{ $activeStatus }}">
        @endif
        <div class="col-12 col-md-6">
            <x-form.input name="q" label="Cari pelapor" :value="$f['q'] ?? ''"
                placeholder="Nama atau NIM mahasiswa" />
        </div>
        <div class="col-12 col-md-6">
            <x-form.select name="building_id" label="Gedung" :options="['' => 'Semua gedung'] + $buildings->pluck('name', 'id')->toArray()"
                :value="$f['building_id'] ?? ''" />
        </div>
        <div class="col-12 col-md-6">
            <x-form.select name="floor" label="Lantai" :options="['' => 'Semua lantai'] + $floors->mapWithKeys(fn ($v) => [$v => 'Lantai ' . $v])->toArray()"
                :value="$f['floor'] ?? ''" />
        </div>
        <div class="col-12 col-md-6">
            <x-form.select name="room_id" label="Ruangan" :options="['' => 'Semua ruangan'] + $rooms->mapWithKeys(fn ($r) => [$r->id => $r->label()])->toArray()"
                :value="$f['room_id'] ?? ''" />
        </div>
        <div class="col-12 col-md-6">
            <x-form.select name="category_id" label="Kategori" :options="['' => 'Semua kategori'] + $categories->pluck('name', 'id')->toArray()"
                :value="$f['category_id'] ?? ''" />
        </div>
        <div class="col-12 col-md-6">
            <x-form.select name="sort" label="Urutkan" :options="['latest' => 'Terbaru', 'oldest' => 'Terlama']"
                :value="$f['sort'] ?? 'latest'" />
        </div>
        <div class="col-12 col-md-6">
            <x-form.input name="from" type="date" label="Dari tanggal" :value="$f['from'] ?? ''" />
        </div>
        <div class="col-12 col-md-6">
            <x-form.input name="to" type="date" label="Sampai tanggal" :value="$f['to'] ?? ''" />
        </div>
    </form>
    <x-slot:footer>
        <x-button variant="ghost" tag="a" href="{{ route('admin.laporan.index') }}">Reset</x-button>
        <x-button type="submit" form="laporan-filter-form">Terapkan filter</x-button>
    </x-slot:footer>
</x-modal>

<x-card class="mt-4">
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
                        <tr data-href="{{ route('laporan.show', $report) }}">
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
                            <td class="d-none d-md-table-cell nowrap {{ $report->daysOpen() > 3 && $report->status !== 'resolved' ? 'muted' : '' }}">{{ $report->daysOpen() }} hari</td>
                            <td><x-status-badge :status="$report->status" /></td>
                            <td class="text-end">
                                <div class="table-actions d-flex gap-2 justify-content-end">
                                    <x-button variant="ghost" size="sm" tag="a" href="{{ route('admin.laporan.edit', $report) }}" onclick="event.stopPropagation()">Ubah</x-button>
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
        <x-slot:footer>
            {{ $reports->links() }}
        </x-slot:footer>
    @endif
</x-card>
@endsection