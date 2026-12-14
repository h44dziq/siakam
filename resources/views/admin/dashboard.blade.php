@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
@php
    $open = $stats['reported'] + $stats['in_progress'];
@endphp

<div class="page-head">
    <div>
        <h2 class="page-title">Dashboard</h2>
        <p class="page-sub">Ringkasan kondisi fasilitas, tren laporan, dan laporan yang perlu ditangani.</p>
    </div>
    <div class="page-actions">
        <form method="GET" class="d-flex gap-2 align-items-end">
            <div class="col-auto">
                <x-form.select name="year" label="Tahun analisis" id="year"
                    :options="collect($years)->mapWithKeys(fn($y) => [$y => $y])->toArray()"
                    :value="$year" data-auto />
            </div>
            <x-button variant="primary" tag="a" href="{{ route('admin.laporan.index') }}">
                <x-icon name="inbox" :size="17" /> Kelola laporan
            </x-button>
        </form>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-6 col-md-3">
        <x-stat-card label="Total laporan" :value="$stats['total']" />
    </div>
    <div class="col-6 col-md-3">
        <x-stat-card label="Belum ditangani" :value="$stats['reported']"
            tone="warn" icon="alert" class="is-alert" />
    </div>
    <div class="col-6 col-md-3">
        <x-stat-card label="Sedang diproses" :value="$stats['in_progress']" tone="info" />
    </div>
    <div class="col-6 col-md-3">
        <x-stat-card label="Selesai" :value="$stats['resolved']" tone="success" />
    </div>
</div>

<div class="row g-4 dash-row">
    <div class="col-12 col-lg-8">
        <x-card :title="'Tren laporan '.$year" class="h-100">
            <div class="chart-key">
                <span><i style="background: var(--primary)"></i>Masuk</span>
                <span><i style="background: var(--text-2)"></i>Selesai</span>
            </div>
            @if ($stats['total'] === 0)
                <x-empty-state title="Belum ada data grafik"
                    text="Tidak ada laporan masuk pada tahun {{ $year }}." icon="chart" />
            @else
                <x-chart-area :labels="$trend['labels']" :series="[
                    ['name' => 'Laporan masuk', 'color' => 'var(--primary)', 'data' => $trend['incoming']],
                    ['name' => 'Laporan selesai', 'color' => 'var(--text-2)', 'data' => $trend['resolved']],
                ]" :height="235" :ticks="2" :area="false" :dots="false" :legend="false" />
            @endif
        </x-card>
    </div>

    <div class="col-12 col-lg-4">
        <x-user-stats :counts="$userCounts" variant="compact" class="h-100" />
    </div>
</div>

<div class="mt-4">
    <x-card title="Perlu perhatian" sub="Laporan terlama yang belum selesai.">
        <x-slot:header>
            <x-badge variant="neutral">{{ $open }} terbuka</x-badge>
        </x-slot:header>
        <x-slot:actions>
            <a class="link" href="{{ route('admin.laporan.index') }}">Lihat semua <x-icon name="chevron-right" :size="12" /></a>
        </x-slot:actions>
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
        </x-card>
    </div>
</div>
@endsection
