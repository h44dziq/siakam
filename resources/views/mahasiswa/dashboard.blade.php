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
                Ada {{ $active }} laporanmu yang masih berjalan. Pantau perkembangannya di bawah.
            @elseif ($stats['total'] > 0)
                Semua laporanmu sudah selesai. Terima kasih sudah menjaga fasilitas kampus.
            @else
                Menemukan fasilitas yang bermasalah? Kirim laporan pertamamu dalam satu menit.
            @endif
        </p>
    </div>
    <div class="page-actions">
        <x-button variant="primary" tag="a" href="{{ route('mahasiswa.laporan.create') }}">
            <x-icon name="plus" :size="15" /> Buat laporan
        </x-button>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-6 col-md-3">
        <x-stat-card label="Total laporan" :value="$stats['total']" />
    </div>
    <div class="col-6 col-md-3">
        <x-stat-card label="Menunggu" :value="$stats['reported']" tone="warn" />
    </div>
    <div class="col-6 col-md-3">
        <x-stat-card label="Diproses" :value="$stats['in_progress']" tone="info" />
    </div>
    <div class="col-6 col-md-3">
        <x-stat-card label="Selesai" :value="$stats['resolved']" tone="success" />
    </div>
</div>

<x-card title="Aktivitas laporan" sub="Enam laporan terakhir yang kamu kirim." class="mt-4">
    <x-slot:header>
        <a class="link" href="{{ route('mahasiswa.riwayat') }}">Lihat semua <x-icon name="chevron-right" :size="12" /></a>
    </x-slot:header>
        @if ($reports->isEmpty())
            <x-empty-state title="Belum ada laporan"
                text="Menemukan fasilitas rusak atau pemborosan listrik? Kirim laporan pertamamu."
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
                                <x-badge variant="neutral">#{{ $report->id }}</x-badge>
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
</x-card>
@endsection