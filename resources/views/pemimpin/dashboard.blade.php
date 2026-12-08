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

@php
    $mahasiswaCount = $userCounts['mahasiswa'] ?? 0;
    $adminCount = $userCounts['admin'] ?? 0;
    $pemimpinCount = $userCounts['pemimpin'] ?? 0;
    $totalUsers = $mahasiswaCount + $adminCount + $pemimpinCount;
@endphp

@if ($totalUsers > 0)
<div class="card u-mt-20">
    <div class="card-head">
        <div>
            <h3 class="card-title">Pengguna aktif</h3>
            <p class="card-sub">Jumlah akun aktif per peran pada sistem.</p>
        </div>
        <span class="count-pill">{{ $totalUsers }} total</span>
    </div>
    <div class="card-body">
        <div class="stat-cards">
            <div class="stat-card">
                <span>Mahasiswa</span>
                <b class="is-info">{{ $mahasiswaCount }}</b>
                <small>pelapor</small>
            </div>
            <div class="stat-card">
                <span>Admin</span>
                <b class="is-warn">{{ $adminCount }}</b>
                <small>petugas & verifikator</small>
            </div>
            <div class="stat-card">
                <span>Pemimpin</span>
                <b class="is-success">{{ $pemimpinCount }}</b>
                <small>pengawas</small>
            </div>
            <div class="stat-card">
                <span>Total</span>
                <b class="is-total">{{ $mahasiswaCount + $pemimpinCount + $adminCount }}</b>
                <small>Total pengguna</small>
            </div>
        </div>
    </div>
</div>
@endif

<div class="split-wide dash-equal u-mt-20">
    <div class="card">
        <div class="card-head">
            <div>
                <h3 class="card-title">Tren laporan {{ $year }}</h3>
                <p class="card-sub">Laporan masuk dibandingkan laporan selesai per bulan.</p>
            </div>
            <span class="count-pill">12 bulan</span>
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

<div class="u-mt-20">
    <div class="card">
        <div class="card-head">
            <div>
                <h3 class="card-title">Perlu perhatian</h3>
                <p class="card-sub">Laporan terlama yang belum selesai.</p>
            </div>
            <span class="count-pill">{{ $open }} terbuka</span>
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
