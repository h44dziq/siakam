@extends('layouts.app')
@section('title', 'Prediksi')

@section('content')
@php
    $d = $forecast;
    $num = fn ($value, int $decimals = 1) => number_format((float) $value, $decimals, ',', '.');
    $trend = $d['slope'] > 0.05 ? 'naik' : ($d['slope'] < -0.05 ? 'turun' : 'stabil');
    $trendLabel = match ($trend) {
        'naik' => 'naik',
        'turun' => 'turun',
        default => 'stabil',
    };
    $trendIcon = match ($trend) {
        'naik' => 'trend-up',
        'turun' => 'trend-down',
        default => 'activity',
    };
    $trendColor = match ($trend) {
        'naik' => 'var(--amber)',
        'turun' => 'var(--green)',
        default => 'var(--blue)',
    };
    $nextMonth = $d['forecast'][0] ?? null;
    $peak = $d['peak'] ?? null;
@endphp

<div class="page-head">
    <div>
        <h2 class="page-title">Prediksi beban laporan</h2>
        <p class="page-sub">Perkiraan laporan masuk 3 bulan ke depan berdasarkan pola {{ $year }}.</p>
    </div>
    <div class="page-actions">
        <form method="GET" class="d-flex gap-2 align-items-end">
            <div class="col-auto">
                <x-form.select name="year" label="Tahun data" id="year"
                    :options="$years->mapWithKeys(fn($y) => [$y => $y])->toArray()"
                    :selected="$year" data-auto />
            </div>
        </form>
    </div>
</div>

@if (! $d['has_data'])
    <div class="card u-mt-4">
        <div class="card-body">
            <x-empty-state title="Belum ada laporan pada tahun {{ $year }}"
                text="Prediksi membutuhkan data laporan. Pilih tahun lain yang memiliki laporan masuk."
                icon="chart" />
        </div>
    </div>
@else
    <div class="row g-3 u-mb-4">
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <span>Bulan depan ({{ $nextMonth['label'] ?? '—' }})</span>
                <b style="color: {{ $trendColor }}">{{ $num($nextMonth['value'] ?? 0) }}</b>
                <small>laporan diperkirakan</small>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <span>Rata-rata {{ $year }}</span>
                <b>{{ $num($d['average']) }}</b>
                <small>laporan per bulan</small>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <span>Total {{ $year }}</span>
                <b>{{ $d['total'] }}</b>
                <small>laporan tercatat</small>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <span>Bulan tersibuk</span>
                <b>{{ $peak['label'] ?? '—' }}</b>
                <small>{{ $peak['value'] ?? 0 }} laporan</small>
            </div>
        </div>
    </div>

    <div class="card u-mt-4">
        <div class="card-head">
            <div>
                <h3 class="card-title">Tren aktual vs prediksi {{ $year }}</h3>
                <p class="card-sub">Garis putus-putus = perkiraan model; garis penuh = data nyata.</p>
            </div>
            <span class="badge text-bg-secondary">12 bulan</span>
        </div>
        <div class="card-body">
            <x-chart-area :labels="$d['labels']" :series="[
                ['name' => 'Aktual', 'color' => '#2f7d57', 'data' => $d['actual']],
                ['name' => 'Prediksi', 'color' => '#b86f10', 'data' => $d['predicted']],
            ]" :height="270" />
        </div>
    </div>

    <div class="row g-4 u-mt-4">
        <div class="col-12 col-lg-6">
            <div class="card">
                <div class="card-head">
                    <div>
                        <h3 class="card-title">Perkiraan 3 bulan ke depan</h3>
                        <p class="card-sub">Basis perencanaan sumber daya dan jadwal petugas.</p>
                    </div>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        @foreach ($d['forecast'] as $row)
                            <div class="timeline-item">
                                <span class="timeline-dot" style="background: var(--amber)"></span>
                                <div class="timeline-body">
                                    <b>{{ $row['label'] }}</b>
                                    <div class="timeline-meta">Perkiraan <b>{{ $num($row['value']) }}</b> laporan masuk</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-6">
            <div class="card">
                <div class="card-head">
                    <div>
                        <h3 class="card-title">Catatan untuk keputusan</h3>
                    </div>
                </div>
                <div class="card-body">
                    <ul class="text-muted small" style="line-height: 2; padding-left: 20px;">
                        <li>Angka prediksi berbasis pola historis, bukan jaminan pasti.</li>
                        <li>Jika tren <b>naik</b>: pertimbangkan tambah petugas / siapkan stok suku cadang.</li>
                        <li>Jika tren <b>turun</b>: evaluasi apakah perbaikan preventif sudah efektif.</li>
                        <li>Bulan tersibuk ({{ $peak['label'] ?? '—' }}) jadi referensi jadwal inspeksi rutin.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endif
@endsection