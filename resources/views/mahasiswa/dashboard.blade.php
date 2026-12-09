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

<div class="stat-hero">
    <div class="stat-hero-total">
        <span class="stat-hero-label">Total laporan</span>
        <b class="stat-hero-value">{{ $stats['total'] }}</b>
        <small>Semua yang Anda kirim</small>
    </div>
    <div class="stat-hero-grid">
        <div class="stat-mini is-warn">
            <span>Menunggu</span>
            <b>{{ $stats['reported'] }}</b>
            <small>Belum diverifikasi</small>
        </div>
        <div class="stat-mini is-info">
            <span>Diproses</span>
            <b>{{ $stats['in_progress'] }}</b>
            <small>Sedang ditangani</small>
        </div>
        <div class="stat-mini is-success">
            <span>Selesai</span>
            <b>{{ $stats['resolved'] }}</b>
            <small>Sudah tuntas</small>
        </div>
    </div>
</div>

<div class="card u-mt-20">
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
