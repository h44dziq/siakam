@extends('layouts.app')
@section('title', 'Rekapitulasi')

@section('content')

<div class="page-head">
    <div>
        <h2 class="page-title">Rekapitulasi laporan</h2>
        <p class="page-sub">Rincian laporan per periode, lokasi, kategori, dan status.</p>
    </div>
    <div class="page-actions">
        <x-button variant="ghost" type="button" data-bs-toggle="modal" data-bs-target="#dlg-filter-rekap">
            <x-icon name="filter" :size="15" /> Filter
        </x-button>
        <x-button variant="primary" tag="a" href="{{ route('pemimpin.rekapitulasi.export', array_filter($f)) }}">
            <x-icon name="download" :size="15" /> Unduh CSV
        </x-button>
    </div>
</div>

<x-modal id="dlg-filter-rekap" title="Filter rekapitulasi" size="modal-lg">
    <form id="rekap-filter-form" method="GET" class="row g-3">
        <div class="col-12 col-md-6">
            <span class="form-label d-block">Periode</span>
            <div class="row g-2">
                <div class="col-6">
                    <x-form.select name="month" aria-label="Bulan"
                        :options="['' => 'Semua bulan'] + \App\Support\ReportStats::MONTHS"
                        :value="$f['month'] ?? ''" />
                </div>
                <div class="col-6">
                    <x-form.select name="year" aria-label="Tahun"
                        :options="['' => 'Semua tahun'] + collect($years)->mapWithKeys(fn ($y) => [$y => $y])->toArray()"
                        :value="$f['year'] ?? ''" />
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6">
            <x-form.select name="building_id" label="Gedung"
                :options="['' => 'Semua gedung'] + $buildings->pluck('name', 'id')->toArray()"
                :value="$f['building_id'] ?? ''" />
        </div>
        <div class="col-12 col-md-6">
            <x-form.select name="floor" label="Lantai"
                :options="['' => 'Semua lantai'] + $floors->mapWithKeys(fn ($v) => [$v => 'Lantai ' . $v])->toArray()"
                :value="$f['floor'] ?? ''" />
        </div>
        <div class="col-12 col-md-6">
            <x-form.select name="room_id" label="Ruangan"
                :options="['' => 'Semua ruangan'] + $rooms->mapWithKeys(fn ($r) => [$r->id => $r->label()])->toArray()"
                :value="$f['room_id'] ?? ''" />
        </div>
        <div class="col-12 col-md-6">
            <x-form.select name="category_id" label="Kategori"
                :options="['' => 'Semua kategori'] + $categories->pluck('name', 'id')->toArray()"
                :value="$f['category_id'] ?? ''" />
        </div>
        <div class="col-12 col-md-6">
            <x-form.select name="status" label="Status"
                :options="['' => 'Semua status'] + \App\Models\Report::LABELS"
                :value="$f['status'] ?? ''" />
        </div>
    </form>
    <x-slot:footer>
        <x-button variant="ghost" tag="a" href="{{ route('pemimpin.rekapitulasi') }}">Reset</x-button>
        <x-button type="submit" form="rekap-filter-form">Terapkan filter</x-button>
    </x-slot:footer>
</x-modal>

<div class="toolbar mt-4">
    <div class="toolbar-line">
        <strong class="list-count">{{ $reports->total() }} laporan</strong>
    </div>
</div>

<x-card class="mt-4">
    <x-report-table :reports="$reports" :show-age="true"
        empty-title="Belum ada laporan" empty-text="Ubah filter periode, lokasi, atau kategori." />
</x-card>

@endsection