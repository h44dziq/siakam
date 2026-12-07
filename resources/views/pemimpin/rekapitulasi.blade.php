@extends('layouts.app')
@section('title', 'Rekapitulasi')

@section('content')
@php
    $topBuilding = $byBuilding[0] ?? null;
    $topCategory = $byCategory[0] ?? null;
    $topRoom = $topRooms[0] ?? null;
    $share = fn (?array $row) => $row && $recapStats['total'] ? (int) round($row['value'] / $recapStats['total'] * 100) : 0;
@endphp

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


<form class="filters filters-grid" method="GET">
    <div class="filter-grid">
        <div class="field">
            <label for="month">Periode</label>
            <div class="field-pair">
                <select id="month" name="month" aria-label="Bulan">
                    <option value="">Semua bulan</option>
                    @foreach (\App\Support\ReportStats::MONTHS as $number => $name)
                        <option value="{{ $number }}" @selected(($f['month'] ?? '') == $number)>{{ $name }}</option>
                    @endforeach
                </select>
                <select id="filter-year" name="year" aria-label="Tahun">
                    <option value="">Semua tahun</option>
                    @foreach ($years as $option)
                        <option value="{{ $option }}" @selected(($f['year'] ?? '') == $option)>{{ $option }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="field">
            <label for="building_id">Gedung</label>
            <select id="building_id" name="building_id">
                <option value="">Semua gedung</option>
                @foreach ($buildings as $building)
                    <option value="{{ $building->id }}" @selected(($f['building_id'] ?? '') == $building->id)>{{ $building->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="floor">Lantai</label>
            <select id="floor" name="floor">
                <option value="">Semua lantai</option>
                @foreach ($floors as $option)
                    <option value="{{ $option }}" @selected(($f['floor'] ?? '') == $option)>Lantai {{ $option }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="room_id">Ruangan</label>
            <select id="room_id" name="room_id">
                <option value="">Semua ruangan</option>
                @foreach ($rooms as $room)
                    <option value="{{ $room->id }}" @selected(($f['room_id'] ?? '') == $room->id)>{{ $room->label() }} — {{ $room->building->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="category_id">Kategori</label>
            <select id="category_id" name="category_id">
                <option value="">Semua kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(($f['category_id'] ?? '') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="">Semua status</option>
                @foreach (\App\Models\Report::LABELS as $key => $label)
                    <option value="{{ $key }}" @selected(($f['status'] ?? '') === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="filter-actions">
            <a class="btn btn-ghost" href="{{ route('pemimpin.rekapitulasi') }}">Reset</a>
            <button class="btn btn-primary">Terapkan</button>
        </div>
    </div>
</form>

<div class="toolbar">
    <div class="toolbar-line">
        <strong class="list-count">{{ $reports->total() }} laporan</strong>
        <span class="muted small">sesuai filter</span>
        <span class="badge badge-warn">{{ $recapStats['reported'] }} baru</span>
        <span class="badge badge-info">{{ $recapStats['in_progress'] }} diproses</span>
        <span class="badge badge-success">{{ $recapStats['resolved'] }} selesai</span>
    </div>
</div>

<div class="card card-clip">
    <x-report-table :reports="$reports" :show-age="true"
        empty-title="Belum ada laporan" empty-text="Coba longgarkan filter periode, lokasi, atau kategori." />
</div>


@endsection
