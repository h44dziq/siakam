@extends('layouts.app')
@section('title', 'Beranda')

@section('content')
@php
    $u = auth()->user();
    $active = $stats['reported'] + $stats['in_progress'];
    $latest = $reports->first();
@endphp

<div class="page-head">
    <div>
        <span class="kicker">Beranda / {{ now()->translatedFormat('l, d F Y') }}</span>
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

<section class="brief" aria-label="Ringkasan laporan Anda">
    <div class="brief-copy">
        <div>
            <span class="kicker">Ringkasan Anda</span>
            <h3 class="brief-title" style="margin-top:9px">
                @if ($active > 0)
                    {{ $active }} laporan <em>sedang berjalan</em>.
                @else
                    Tidak ada laporan <em>yang tertunda</em>.
                @endif
            </h3>
            <p class="muted small" style="margin-top:9px">
                Setiap perubahan status dan catatan petugas tampil pada detail laporan Anda.
            </p>
        </div>
        <div class="brief-meta">
            <a class="btn btn-sm" href="{{ route('mahasiswa.riwayat') }}">Lihat riwayat <x-icon name="chevron-right" :size="13" /></a>
            <span class="data-note"><i></i> Data laporan Anda</span>
        </div>
    </div>
    <div class="brief-figures">
        <div class="brief-figure">
            <b>{{ $stats['total'] }}</b>
            <span>Total laporan</span>
            <small>Semua yang Anda kirim</small>
        </div>
        <div class="brief-figure">
            <b style="color: var(--amber)">{{ $stats['reported'] }}</b>
            <span>Menunggu</span>
            <small>Belum diverifikasi</small>
        </div>
        <div class="brief-figure">
            <b style="color: var(--blue)">{{ $stats['in_progress'] }}</b>
            <span>Diproses</span>
            <small>Sedang ditangani</small>
        </div>
        <div class="brief-figure">
            <b style="color: var(--green)">{{ $stats['resolved'] }}</b>
            <span>Selesai</span>
            <small>Sudah tuntas</small>
        </div>
    </div>
</section>

<div class="split" style="margin-top:18px">
    <div class="stack">
        @if ($latest)
            <div class="card">
                <div class="card-head">
                    <div>
                        <h3 class="card-title">Laporan terbaru</h3>
                        <p class="card-sub">#{{ $latest->id }} · {{ $latest->created_at->translatedFormat('d M Y, H:i') }}</p>
                    </div>
                    <x-status-badge :status="$latest->status" />
                </div>
                <div class="card-body">
                    <div class="meta-row" style="justify-content:space-between">
                        <div>
                            <div class="cell-title" style="font-size:15px">{{ $latest->category->name }}</div>
                            <div class="cell-sub">{{ $latest->room->label() }} · {{ $latest->room->building->name }}</div>
                        </div>
                        <a class="link" href="{{ route('laporan.show', $latest) }}">Buka detail <x-icon name="chevron-right" :size="12" /></a>
                    </div>
                    <div class="divider"></div>
                    <div class="stepper">
                        @foreach (\App\Models\Report::LABELS as $key => $label)
                            @php $step = $loop->iteration; @endphp
                            <div class="step {{ $step < $latest->step() ? 'is-done' : ($step === $latest->step() ? 'is-current' : '') }}">
                                {{ $label }}
                            </div>
                        @endforeach
                    </div>
                    <p class="muted small" style="margin-top:10px">
                        @if ($latest->status === 'reported')
                            Laporan sudah diterima dan menunggu verifikasi admin.
                        @elseif ($latest->status === 'in_progress')
                            Petugas sedang menangani laporan ini.
                        @else
                            Laporan sudah selesai ditangani.
                        @endif
                    </p>
                </div>
            </div>
        @endif

        <div class="card">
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
    </div>

    <div class="stack">
        <div class="card">
            <div class="card-head">
                <div>
                    <h3 class="card-title">Alur penanganan</h3>
                    <p class="card-sub">Tiga tahap yang dilalui setiap laporan.</p>
                </div>
            </div>
            <div class="card-body">
                <div class="timeline">
                    <div class="timeline-item is-warn">
                        <span class="timeline-dot"></span>
                        <div class="timeline-body">
                            <b>Dilaporkan</b>
                            <div class="timeline-meta">Laporan masuk dan menunggu verifikasi admin.</div>
                        </div>
                    </div>
                    <div class="timeline-item is-info">
                        <span class="timeline-dot"></span>
                        <div class="timeline-body">
                            <b>Diproses</b>
                            <div class="timeline-meta">Petugas menangani dan mencatat tindakannya.</div>
                        </div>
                    </div>
                    <div class="timeline-item is-success">
                        <span class="timeline-dot"></span>
                        <div class="timeline-body">
                            <b>Selesai</b>
                            <div class="timeline-meta">Masalah tuntas dan riwayat tersimpan.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-head"><h3 class="card-title">Agar cepat ditangani</h3></div>
            <div class="card-body">
                <ol class="finding-list">
                    <li class="finding">
                        <span class="finding-index">01</span>
                        <div><b>Lokasi tepat</b><p>Pilih gedung dan ruangan yang benar.</p></div>
                    </li>
                    <li class="finding">
                        <span class="finding-index">02</span>
                        <div><b>Deskripsi jelas</b><p>Sebutkan apa yang rusak dan sejak kapan.</p></div>
                    </li>
                    <li class="finding">
                        <span class="finding-index">03</span>
                        <div><b>Foto bukti</b><p>Membantu petugas menemukan masalah lebih cepat.</p></div>
                    </li>
                </ol>
            </div>
        </div>
    </div>
</div>
@endsection
