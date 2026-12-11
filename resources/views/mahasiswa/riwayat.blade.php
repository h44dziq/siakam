@extends('layouts.app')
@section('title', 'Riwayat Laporan')

@section('content')
<div class="page-head">
    <div>
        <h2 class="page-title">Riwayat laporan</h2>
        <p class="page-sub">Semua laporan yang pernah Anda kirim beserta status penanganannya.</p>
    </div>
    <div class="page-actions">
        <a class="btn btn-primary" href="{{ route('mahasiswa.laporan.create') }}">
            <x-icon name="plus" :size="15" /> Buat laporan
        </a>
    </div>
</div>

<div class="card u-mt-4">
    <div class="card-body p-0">
        <nav class="status-tabs list-tabs border-0" aria-label="Filter status laporan">
            <a class="status-tab {{ $status === null ? 'on' : '' }}"
               aria-pressed="{{ $status === null ? 'true' : 'false' }}"
               href="{{ route('mahasiswa.riwayat', $q !== '' ? ['q' => $q] : []) }}">
                Semua <span class="tab-count">{{ $stats['total'] }}</span>
            </a>
            @foreach (\App\Models\Report::LABELS as $key => $label)
                <a class="status-tab {{ $status === $key ? 'on' : '' }}"
                   aria-pressed="{{ $status === $key ? 'true' : 'false' }}"
                   href="{{ route('mahasiswa.riwayat', ($q !== '' ? ['q' => $q] : []) + ['status' => $key]) }}">
                    {{ $label }} <span class="tab-count">{{ $stats[$key] }}</span>
                </a>
            @endforeach
        </nav>

        <form class="p-3 border-top" method="GET" role="search">
            @if ($status)
                <input type="hidden" name="status" value="{{ $status }}">
            @endif
            <div class="input-group">
                <span class="input-group-text"><x-icon name="search" :size="16" /></span>
                <input type="text" name="q" id="q" class="form-control" value="{{ $q }}" placeholder="Cari laporan…" autocomplete="off">
            </div>
        </form>
    </div>
</div>

<div class="toolbar u-mt-4">
    <div class="toolbar-line">
        <strong class="list-count">{{ $reports->total() }} laporan</strong>
        <span class="muted small">
            @if ($q !== '') hasil untuk "{{ $q }}" @endif
            @if ($status){{ $q !== '' ? '·' : '' }} status {{\App\Models\Report::LABELS[$status]}}@endif
            @if ($q === '' && ! $status) semua status @endif
        </span>
    </div>
</div>

<div class="card u-mt-4">
    @if ($reports->isEmpty())
        <div class="card-body">
            @if ($q !== '' || $status)
                <x-empty-state title="Tidak ada laporan yang cocok"
                    text="Coba kata kunci lain atau tampilkan semua status." icon="search">
                    <a class="btn btn-soft btn-sm" href="{{ route('mahasiswa.riwayat') }}">Reset filter</a>
                </x-empty-state>
            @else
                <x-empty-state title="Tidak ada laporan" text="Belum ada laporan dengan status ini." icon="list">
                    <a class="btn btn-soft btn-sm" href="{{ route('mahasiswa.laporan.create') }}">Buat laporan</a>
                </x-empty-state>
            @endif
        </div>
    @else
        <div class="card-body p-0">
            <div class="report-cards p-3">
                @foreach ($reports as $report)
                    <a class="report-card" href="{{ route('laporan.show', $report) }}">
                        <div class="report-card-main">
                            <div class="report-card-title">{{ $report->category->name }}</div>
                            <div class="report-card-meta">
                                #{{ $report->id }} · {{ $report->room->label() }} · {{ $report->room->building->name }}
                                · {{ $report->created_at->translatedFormat('d M Y') }}
                            </div>
                            <div class="report-card-meta meta-ink">
                                {{ \Illuminate\Support\Str::limit($report->description, 90) }}
                            </div>
                        </div>
                        <div class="report-card-side">
                            <span class="when">{{ $report->daysOpen() }} hari</span>
                            <x-status-badge :status="$report->status" />
                            <x-icon name="chevron-right" :size="14" />
                        </div>
                    </a>
                @endforeach
            </div>
            <div class="card-foot">
                {{ $reports->links() }}
            </div>
        </div>
    @endif
</div>
@endsection