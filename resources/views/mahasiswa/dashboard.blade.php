@extends('layouts.app')
@section('title', 'Beranda')

@section('content')
@php
    $u = auth()->user();
    $active = $stats['reported'] + $stats['in_progress'];
    $latest = $reports->first();
    $completion = $stats['total'] ? (int) round($stats['resolved'] / $stats['total'] * 100) : 0;
    $pct = fn ($n) => $stats['total'] ? round($n / $stats['total'] * 100, 2) : 0;
@endphp

<div class="page-head">
    <div>
        <h2 class="page-title">Halo, {{ $u->name }}.</h2>
        <p class="page-sub">
            @if ($active > 0)
                Ada {{ $active }} laporan Anda yang masih berjalan. Pantau perkembangannya di bawah.
            @elseif ($stats['total'] > 0)
                Semua laporan Anda sudah selesai. Terima kasih sudah menjaga fasilitas kampus.
            @else
                Menemukan fasilitas yang bermasalah? Kirim laporan pertama Anda dalam satu menit.
            @endif
        </p>
    </div>
    <div class="page-actions">
        <a class="btn btn-primary" href="{{ route('mahasiswa.laporan.create') }}">
            <x-icon name="plus" :size="15" /> Buat laporan
        </a>
    </div>
</div>

<section class="brief brief-stack" aria-label="Ringkasan laporan Anda">
    <span class="kicker">Ringkasan Anda</span>
    <h3 class="brief-title">
        @if ($active > 0)
            {{ $active }} laporan <em>sedang berjalan</em>.
        @else
            Tidak ada laporan <em>yang tertunda</em>.
        @endif
    </h3>
    <p class="muted small">
        Setiap perubahan status dan catatan petugas tampil pada detail laporan Anda.
        Ringkasan mengikuti seluruh laporan yang Anda kirim.
    </p>
    <div class="brief-meter">
        <div class="meter-label"><span>Penyelesaian</span><b>{{ $stats['resolved'] }}/{{ $stats['total'] }}</b></div>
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
        <small>Semua yang Anda kirim</small>
    </div>
    <div class="stat-card">
        <span>Menunggu</span>
        <b class="is-warn">{{ $stats['reported'] }}</b>
        <small>Belum diverifikasi</small>
    </div>
    <div class="stat-card">
        <span>Diproses</span>
        <b class="is-info">{{ $stats['in_progress'] }}</b>
        <small>Sedang ditangani</small>
    </div>
    <div class="stat-card">
        <span>Selesai</span>
        <b class="is-success">{{ $stats['resolved'] }}</b>
        <small>Sudah tuntas</small>
    </div>
</div>

<div class="card mt-20">
    <div class="card-head">
        <div>
            <h3 class="card-title">Aktivitas laporan</h3>
            <p class="card-sub">Enam laporan terakhir yang Anda kirim.</p>
        </div>
        <a class="link" href="{{ route('mahasiswa.riwayat') }}">Lihat semua <x-icon name="chevron-right" :size="12" /></a>
    </div>
    <div class="card-body">
        @if ($reports->isEmpty())
            <x-empty-state title="Belum ada laporan"
                text="Menemukan fasilitas rusak atau pemborosan listrik? Kirim laporan pertama Anda."
                icon="inbox">
                <a class="btn btn-soft btn-sm" href="{{ route('mahasiswa.laporan.create') }}">Buat laporan</a>
            </x-empty-state>
        @else
            <div class="report-cards">
                @foreach ($reports as $report)
                    <a class="report-card" href="{{ route('laporan.show', $report) }}">
                        <div class="report-card-main">
                            <div class="report-card-title">
                                {{ $report->category->name }}
                                <span class="id-pill">#{{ $report->id }}</span>
                            </div>
                            <div class="report-card-meta">
                                {{ $report->room->label() }} · {{ $report->room->building->name }}
                                · {{ $report->created_at->translatedFormat('d M Y') }}
                            </div>
                        </div>
                        <div class="report-card-side">
                            <x-status-badge :status="$report->status" />
                            <x-icon name="chevron-right" :size="14" />
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
