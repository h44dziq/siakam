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
        <form method="GET">
            <div class="field">
                <label for="year">Tahun analisis</label>
                <select id="year" name="year" data-auto>
                    @foreach ($years as $option)
                        <option value="{{ $option }}" @selected($year === $option)>{{ $option }}</option>
                    @endforeach
                </select>
            </div>
        </form>
        <a class="btn" href="{{ route('pemimpin.export', ['year' => $year]) }}">
            <x-icon name="download" :size="15" /> Unduh CSV
        </a>
    </div>
</div>

<section class="brief brief-stack" aria-label="Kondisi saat ini">
    <span class="kicker">Kondisi saat ini</span>
    <h3 class="brief-title">
        {{ $stats['total'] }} laporan tercatat,
        <em>{{ $completion }}%</em> sudah tuntas.
    </h3>
    <p class="muted small">
        {{ $stats['reported'] }} laporan baru menunggu verifikasi.
        Ringkasan mengikuti filter aktif, seluruh periode.
    </p>
    <div class="brief-meter">
        <div class="meter-label"><span>Penyelesaian</span><b>{{ $stats['resolved'] }}/{{ $stats['total'] }}</b></div>
        @php $pct = fn ($n) => $stats['total'] ? round($n / $stats['total'] * 100, 2) : 0; @endphp
        <div class="progress-split" role="img"
             aria-label="{{ $stats['resolved'] }} selesai, {{ $stats['in_progress'] }} diproses, {{ $stats['reported'] }} dilaporkan">
            <i style="flex-basis: {{ $pct($stats['resolved']) }}%; background: var(--green)"></i>
            <i style="flex-basis: {{ $pct($stats['in_progress']) }}%; background: var(--blue)"></i>
            <i style="flex-basis: {{ $pct($stats['reported']) }}%; background: var(--amber)"></i>
        </div>
    </div>
</section>

<div class="stat-cards">
    <div class="stat-card">
        <span>Total laporan</span>
        <b>{{ $stats['total'] }}</b>
        <small>Sesuai filter terkini</small>
    </div>
    <div class="stat-card">
        <span>Baru / belum ditangani</span>
        <b class="is-warn">{{ $stats['reported'] }}</b>
        <small>Perlu diverifikasi</small>
    </div>
    <div class="stat-card">
        <span>Sedang diproses</span>
        <b class="is-info">{{ $stats['in_progress'] }}</b>
        <small>Dalam penanganan</small>
    </div>
    <div class="stat-card">
        <span>Selesai</span>
        <b class="is-success">{{ $stats['resolved'] }}</b>
        <small>Sudah tuntas</small>
    </div>
</div>

<div class="split-wide dash-equal mt-20">
    <div class="card">
        <div class="card-head">
            <div>
                <h3 class="card-title">Tren laporan {{ $year }}</h3>
                <p class="card-sub">Laporan masuk dibandingkan laporan selesai per bulan.</p>
            </div>
            <span class="count-pill">12 bulan</span>
        </div>
        <div class="card-body">
            <x-chart-area :labels="$trend['labels']" :series="[
                ['name' => 'Laporan masuk', 'color' => '#2f7d57', 'data' => $trend['incoming']],
                ['name' => 'Laporan selesai', 'color' => '#7fb99a', 'data' => $trend['resolved']],
            ]" :height="250" />
        </div>
    </div>

    <div class="card">
        <div class="card-head">
            <div>
                <h3 class="card-title">Distribusi status</h3>
                <p class="card-sub">Komposisi laporan {{ $year }}.</p>
            </div>
        </div>
        <div class="card-body">
            <x-chart-donut :data="[
                ['label' => 'Dilaporkan', 'value' => $stats['reported'], 'color' => '#b86f10'],
                ['label' => 'Diproses', 'value' => $stats['in_progress'], 'color' => '#4f74e3'],
                ['label' => 'Selesai', 'value' => $stats['resolved'], 'color' => '#2f9468'],
            ]" :center="$stats['total']" label="Laporan" />
        </div>
    </div>
</div>

<div class="mt-20">
    <div class="card">
        <div class="card-head">
            <div>
                <h3 class="card-title">Perlu perhatian</h3>
                <p class="card-sub">Laporan terlama yang belum selesai.</p>
            </div>
            <span class="count-pill">{{ $open }} terbuka</span>
        </div>
        <div class="card-body">
            @if ($attention->isEmpty())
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
