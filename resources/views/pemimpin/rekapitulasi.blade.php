@extends('layouts.app')
@section('title', 'Rekapitulasi')

@section('content')

<div class="page-head">
    <div>
        <h2 class="page-title">Rekapitulasi laporan</h2>
        <p class="page-sub">Rincian laporan per periode, lokasi, kategori, dan status sesuai filter.</p>
    </div>
    <div class="page-actions">
        <a class="btn" href="{{ route('pemimpin.rekapitulasi.export', array_filter($f)) }}">
            <x-icon name="download" :size="15" /> Unduh CSV
        </a>
    </div>
</div>

<div class="card u-mt-4">
    <div class="card-head">
        <h3 class="card-title">Filter</h3>
    </div>
    <div class="card-body">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-12 col-md-3">
                <label class="form-label">Periode</label>
                <div class="input-group">
                    <x-form.select name="month" id="month" aria-label="Bulan"
                        :options="['' => 'Semua bulan'] + \App\Support\ReportStats::MONTHS"
                        :selected="$f['month'] ?? ''" class="flex-grow-1" />
                    <x-form.select name="year" id="filter-year" aria-label="Tahun"
                        :options="['' => 'Semua tahun'] + $years->mapWithKeys(fn($y) => [$y => $y])->toArray()"
                        :selected="$f['year'] ?? ''" class="flex-grow-1" />
                </div>
            </div>
            <div class="col-12 col-md-2">
                <x-form.select name="building_id" label="Gedung"
                    :options="['' => 'Semua gedung'] + $buildings->pluck('name', 'id')->toArray()"
                    :selected="$f['building_id'] ?? ''" />
            </div>
            <div class="col-12 col-md-2">
                <x-form.select name="floor" label="Lantai"
                    :options="['' => 'Semua lantai'] + $floors->mapWithKeys(fn($f) => [$f => 'Lantai ' . $f])->toArray()"
                    :selected="$f['floor'] ?? ''" />
            </div>
            <div class="col-12 col-md-2">
                <x-form.select name="room_id" label="Ruangan"
                    :options="['' => 'Semua ruangan'] + $rooms->pluck('label', 'id')->toArray()"
                    :selected="$f['room_id'] ?? ''" />
            </div>
            <div class="col-12 col-md-2">
                <x-form.select name="category_id" label="Kategori"
                    :options="['' => 'Semua kategori'] + $categories->pluck('name', 'id')->toArray()"
                    :selected="$f['category_id'] ?? ''" />
            </div>
            <div class="col-12 col-md-2">
                <x-form.select name="status" label="Status"
                    :options="['' => 'Semua status'] + \App\Models\Report::LABELS"
                    :selected="$f['status'] ?? ''" />
            </div>
            <div class="col-12">
                <div class="d-flex gap-2">
                    <a class="btn btn-ghost" href="{{ route('pemimpin.rekapitulasi') }}">Reset</a>
                    <x-button type="submit">Terapkan</x-button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="toolbar u-mt-4">
    <div class="toolbar-line">
        <strong class="list-count">{{ $reports->total() }} laporan</strong>
        <span class="muted small">sesuai filter</span>
        <span class="badge text-bg-warning">{{ $recapStats['reported'] }} baru</span>
        <span class="badge text-bg-info">{{ $recapStats['in_progress'] }} diproses</span>
        <span class="badge text-bg-success">{{ $recapStats['resolved'] }} selesai</span>
    </div>
</div>

<div class="card u-mt-4">
    <x-report-table :reports="$reports" :show-age="true"
        empty-title="Belum ada laporan" empty-text="Ubah filter periode, lokasi, atau kategori." />
</div>

@endsection