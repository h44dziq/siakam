@extends('layouts.app')
@section('title', 'Riwayat Laporan')

@section('content')
<div class="page-head">
    <div>
        <span class="kicker">Beranda / Riwayat</span>
        <h2 class="page-title">Riwayat laporan</h2>
        <p class="page-sub">Semua laporan yang pernah Anda kirim beserta status penanganannya.</p>
    </div>
    <div class="page-actions">
        <a class="btn btn-primary" href="{{ route('mahasiswa.laporan.create') }}">
            <x-icon name="plus" :size="15" /> Buat laporan
        </a>
    </div>
</div>

<form class="filters" method="GET">
    <div class="filter-grid">
        <div class="field">
            <label for="status">Status</label>
            <select id="status" name="status" data-auto>
                <option value="">Semua status</option>
                @foreach (\App\Models\Report::LABELS as $key => $label)
                    <option value="{{ $key }}" @selected($status === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="filter-actions">
            <button class="btn">Terapkan</button>
            @if ($status)<a class="btn btn-ghost" href="{{ route('mahasiswa.riwayat') }}">Reset</a>@endif
        </div>
    </div>
</form>

<div class="toolbar">
    <div class="toolbar-line">
        <strong style="font-size:13px">{{ $reports->total() }} laporan</strong>
        <span class="muted small">{{ $status ? 'dengan status '.\App\Models\Report::LABELS[$status] : 'semua status' }}</span>
    </div>
    <span class="data-note"><i></i> Riwayat pribadi</span>
</div>

<div class="card">
    <div class="card-body">
        @if ($reports->isEmpty())
            <x-empty-state title="Tidak ada laporan" text="Belum ada laporan dengan status ini." icon="list">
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
                                <x-status-badge :status="$report->status" />
                            </div>
                            <div class="report-card-meta">
                                {{ $report->room->label() }} · {{ $report->room->building->name }}
                                · {{ $report->created_at->translatedFormat('d M Y') }}
                            </div>
                            <div class="report-card-meta" style="margin-top:5px;color:var(--ink-2)">
                                {{ \Illuminate\Support\Str::limit($report->description, 90) }}
                            </div>
                        </div>
                        <div class="report-card-side">
                            <span class="when">{{ $report->daysOpen() }} hari</span>
                            <x-icon name="chevron-right" :size="14" />
                        </div>
                    </a>
                @endforeach
            </div>
            {{ $reports->links() }}
        @endif
    </div>
</div>
@endsection
