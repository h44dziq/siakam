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
        'naik' => 'var(--warning)',
        'turun' => 'var(--success)',
        default => 'var(--info)',
    };
    $nextMonth = $d['forecast'][0] ?? null;
    $peak = $d['peak'] ?? null;
    $historyYear = $d['history_year'] ?? null;
    $historyLabel = $historyYear ? $historyYear.'–'.$year : (string) $year;
    $chartLabels = array_merge($d['labels'], array_column($d['forecast'], 'label_short'));
    $chartPredicted = array_merge($d['predicted'], array_column($d['forecast'], 'value'));
    $forecastFrom = count($d['predicted']);
@endphp

<div class="page-head">
    <div>
        <h2 class="page-title">Prediksi beban laporan</h2>
    </div>
    <div class="page-actions">
        <form method="GET" class="d-flex gap-2 align-items-end">
            <div class="col-auto">
                <x-form.select name="year" label="Tahun data" id="year"
                    :options="collect($years)->mapWithKeys(fn($y) => [$y => $y])->toArray()"
                    :value="$year" data-auto />
            </div>
        </form>
    </div>
</div>

@if (! $d['has_data'])
    <x-card class="mt-4">
        <x-empty-state title="Belum ada laporan pada tahun {{ $year }}"
            text="Prediksi membutuhkan data laporan. Pilih tahun lain yang memiliki laporan masuk."
            icon="chart" />
    </x-card>
@else
    <div class="row g-4 mb-4">
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <span>Bulan depan ({{ $nextMonth['label'] ?? '—' }})</span>
                <b style="color: {{ $trendColor }}">{{ $num($nextMonth['value'] ?? 0) }}</b>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <span>Rata-rata {{ $year }}</span>
                <b>{{ $num($d['average']) }}</b>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <span>Total {{ $year }}</span>
                <b>{{ $d['total'] }}</b>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <span>Bulan tersibuk</span>
                <b>{{ $peak['label'] ?? '—' }}</b>
            </div>
        </div>
    </div>

    <x-card title="Tren aktual vs prediksi {{ $year }}" sub="Garis penuh = data nyata {{ $historyLabel }}; garis aksen = prediksi model; garis putus-putus = perkiraan 3 bulan ke depan." class="mt-4">
        <x-slot:header>
            <x-badge variant="neutral">{{ count($d['actual']) }} bulan data + 3 bulan perkiraan · MAPE {{ $d['mape'] === null ? '—' : $num($d['mape']).'%' }}</x-badge>
        </x-slot:header>
        <x-chart-area :labels="$chartLabels" :series="[
            ['name' => 'Aktual', 'color' => 'var(--primary)', 'data' => $d['actual']],
            ['name' => 'Prediksi', 'color' => 'var(--accent)', 'data' => $chartPredicted, 'dashed_from' => $forecastFrom],
        ]" :height="200" />
    </x-card>

    <div class="row g-4 mt-4">
        <div class="col-12">
            <x-card title="Perkiraan 3 bulan ke depan" sub="Basis perencanaan sumber daya dan jadwal petugas (regresi {{ $historyLabel }}).">
                    <div class="timeline">
                        @foreach ($d['forecast'] as $row)
                            <div class="timeline-item">
                                <span class="timeline-dot" style="background: var(--warning)"></span>
                                <div class="timeline-body">
                                    <b>{{ $row['label'] }}</b>
                                    <div class="timeline-meta">Perkiraan <b>{{ $num($row['value']) }}</b> laporan masuk</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
            </x-card>
        </div>
    </div>
@endif
@endsection