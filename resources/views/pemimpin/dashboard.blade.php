@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
@php
    $open = $stats['reported'] + $stats['in_progress'];
@endphp

<div class="page-head">
    <div>
        <h2 class="page-title">Dashboard</h2>
        <p class="page-sub">Ringkasan singkat kondisi, tren, dan hal yang perlu perhatian.</p>
    </div>
    <div class="page-actions">
        <form method="GET" class="d-flex gap-2 align-items-end">
            <div class="col-auto">
                <x-form.select name="year" label="Tahun analisis" id="year"
                    :options="$years->mapWithKeys(fn($y) => [$y => $y])->toArray()"
                    :selected="$year" data-auto />
            </div>
            <a class="btn" href="{{ route('pemimpin.export', ['year' => $year]) }}">
                <x-icon name="download" :size="15" /> Unduh CSV
            </a>
        </form>
    </div>
</div>

<div class="row g-3 u-mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <span>Total laporan</span>
            <b>{{ $stats['total'] }}</b>
            <small>Sesuai filter terkini</small>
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

<x-user-stats :counts="$userCounts" class="u-mt-4" />

<div class="row g-4 u-mt-4">
    <div class="col-12 col-lg-6">
        <div class="card">
            <div class="card-head">
                <div>
                    <h3 class="card-title">Tren laporan {{ $year }}</h3>
                    <p class="card-sub">Laporan masuk dibandingkan laporan selesai per bulan.</p>
                </div>
                <span class="badge text-bg-secondary">12 bulan</span>
            </div>
            <div class="card-body">
                @if ($stats['total'] === 0)
                    <x-empty-state title="Belum ada data grafik"
                        text="Tidak ada laporan masuk pada tahun {{ $year }}." icon="chart" />
                @else
                    <x-chart-area :labels="$trend['labels']" :series="[
                        ['name' => 'Laporan masuk', 'color' => '#2f7d57', 'data' => $trend['incoming']],
                        ['name' => 'Laporan selesai', 'color' => '#7fb99a', 'data' => $trend['resolved']],
                    ]" :height="250" />
                @endif
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-6">
        <div class="card">
            <div class="card-head">
                <div>
                    <h3 class="card-title">Distribusi status</h3>
                    <p class="card-sub">Komposisi laporan {{ $year }}.</p>
                </div>
            </div>
            <div class="card-body">
                @if ($stats['total'] === 0)
                    <x-empty-state title="Belum ada data status"
                        text="Distribusi status belum bisa dihitung pada tahun {{ $year }}." icon="inbox" />
                @else
                    <x-chart-donut :data="[
                        ['label' => 'Dilaporkan', 'value' => $stats['reported'], 'color' => '#b86f10'],
                        ['label' => 'Diproses', 'value' => $stats['in_progress'], 'color' => '#4f74e3'],
                        ['label' => 'Selesai', 'value' => $stats['resolved'], 'color' => '#2f9468'],
                    ]" :center="$stats['total']" label="Laporan" />
                @endif
            </div>
        </div>
    </div>
</div>

<div class="u-mt-4">
    <div class="card">
        <div class="card-head">
            <div>
                <h3 class="card-title">Perlu perhatian</h3>
                <p class="card-sub">Laporan terlama yang belum selesai.</p>
            </div>
            <span class="badge text-bg-secondary">{{ $open }} terbuka</span>
        </div>
        <div class="card-body">
            @if ($stats['total'] === 0)
                <x-empty-state title="Belum ada laporan pada tahun {{ $year }}"
                    text="Tidak ada data yang bisa ditindaklanjuti. Pilih tahun lain untuk melihat laporan." icon="inbox" />
            @elseif ($attention->isEmpty())
                <x-empty-state title="Semua laporan tertangani"
                    text="Tidak ada laporan yang menunggu tindak lanjut pada periode ini." icon="check" />
            @else
                <div class="timeline">
                    @foreach ($attention as $report)
                        <div class="timeline-item {{ $report->daysOpen() > 7 ? 'is-warn' : 'is-info' }}">
                            <span class="timeline-dot"></span>
                            <div class="timeline-body">
                                <b>{{ $report->category->name }} · {{ $report->room->label() }}</b>
                                <div class="timeline-meta">
                                    {{ $report->room->building->name }} · {{ $report->daysOpen() }} hari terbuka
                                </div>
                                <a class="link" href="{{ route('laporan.show', $report) }}">Lihat detail <x-icon name="chevron-right" :size="12" /></a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection