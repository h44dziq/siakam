@extends('layouts.app')
@section('title', 'Laporan')

@section('content')
@php
    $tabBase = array_filter($summaryFilters);
    $activeStatus = $f['status'] ?? '';
    $period = ($f['from'] ?? null) || ($f['to'] ?? null)
        ? trim(($f['from'] ?? 'awal') . ' – ' . ($f['to'] ?? 'kini'))
        : 'seluruh periode';
@endphp

<div class="page-head">
    <div>
        <span class="kicker">Operasional / Laporan</span>
        <h2 class="page-title">Laporan fasilitas</h2>
        <p class="page-sub">Satu tempat untuk memantau kondisi, memverifikasi, dan menangani seluruh laporan mahasiswa.</p>
    </div>
    <div class="page-actions">
        <a class="btn" href="{{ route('admin.laporan.export', array_filter($f)) }}">
            <x-icon name="download" :size="15" /> Unduh CSV
        </a>
    </div>
</div>

<section class="brief" aria-label="Ringkasan laporan">
    <div class="brief-copy">
        <div>
            <span class="kicker">Kondisi saat ini</span>
            <h3 class="brief-title" style="margin-top:9px">
                {{ $stats['total'] }} laporan tercatat,
                <em>{{ $completion }}%</em> sudah tuntas.
            </h3>
            <p class="muted small" style="margin-top:9px">
                {{ $stats['reported'] }} laporan baru menunggu verifikasi.
                Ringkasan mengikuti filter aktif, {{ $period }}.
            </p>
        </div>
        <div class="brief-meta">
            <div style="flex:1 1 170px">
                <div class="meter-label"><span>Penyelesaian</span><b>{{ $stats['resolved'] }}/{{ $stats['total'] }}</b></div>
                <div class="progress accent"><i style="width: {{ $completion }}%"></i></div>
            </div>
            <span class="data-note"><i></i> Data aktual</span>
        </div>
    </div>
    <div class="brief-figures">
        <div class="brief-figure">
            <b>{{ $stats['total'] }}</b>
            <span>Total laporan</span>
            <small>Sesuai filter berjalan</small>
        </div>
        <div class="brief-figure">
            <b style="color: var(--amber)">{{ $stats['reported'] }}</b>
            <span>Baru / belum ditangani</span>
            <small>Perlu diverifikasi</small>
        </div>
        <div class="brief-figure">
            <b style="color: var(--blue)">{{ $stats['in_progress'] }}</b>
            <span>Sedang diproses</span>
            <small>Dalam penanganan</small>
        </div>
        <div class="brief-figure">
            <b style="color: var(--green)">{{ $stats['resolved'] }}</b>
            <span>Selesai</span>
            <small>Sudah tuntas</small>
        </div>
    </div>
</section>

<div class="status-tabs" role="navigation" aria-label="Filter status laporan" style="margin-top:20px">
    <a class="status-tab {{ $activeStatus === '' ? 'on' : '' }}"
       href="{{ route('admin.laporan.index', $tabBase) }}">
        Semua <span>{{ $stats['total'] }}</span>
    </a>
    @foreach (\App\Models\Report::LABELS as $key => $label)
        <a class="status-tab tone-{{ $key === 'reported' ? 'warn' : ($key === 'in_progress' ? 'info' : 'success') }} {{ $activeStatus === $key ? 'on' : '' }}"
           href="{{ route('admin.laporan.index', array_merge($tabBase, ['status' => $key])) }}">
            {{ $label }} <span>{{ $stats[$key] }}</span>
        </a>
    @endforeach
</div>

<form class="filters" method="GET">
    @if ($activeStatus)
        <input type="hidden" name="status" value="{{ $activeStatus }}">
    @endif
    <div class="filter-grid">
        <div class="field grow">
            <label for="q">Cari pelapor</label>
            <input id="q" type="text" name="q" value="{{ $f['q'] ?? '' }}" placeholder="Nama atau NIM mahasiswa">
        </div>
        <div class="field">
            <label for="building_id">Gedung</label>
            <select id="building_id" name="building_id">
                <option value="">Semua gedung</option>
                @foreach ($buildings as $building)
                    <option value="{{ $building->id }}" @selected(($f['building_id'] ?? '') == $building->id)>{{ $building->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="floor">Lantai</label>
            <select id="floor" name="floor">
                <option value="">Semua lantai</option>
                @foreach ($floors as $option)
                    <option value="{{ $option }}" @selected(($f['floor'] ?? '') == $option)>Lantai {{ $option }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="room_id">Ruangan</label>
            <select id="room_id" name="room_id">
                <option value="">Semua ruangan</option>
                @foreach ($rooms as $room)
                    <option value="{{ $room->id }}" @selected(($f['room_id'] ?? '') == $room->id)>{{ $room->label() }} — {{ $room->building->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="category_id">Kategori</label>
            <select id="category_id" name="category_id">
                <option value="">Semua kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(($f['category_id'] ?? '') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="from">Dari tanggal</label>
            <input id="from" type="date" name="from" value="{{ $f['from'] ?? '' }}">
        </div>
        <div class="field">
            <label for="to">Sampai tanggal</label>
            <input id="to" type="date" name="to" value="{{ $f['to'] ?? '' }}">
        </div>
        <div class="field">
            <label for="sort">Urutkan</label>
            <select id="sort" name="sort">
                <option value="latest" @selected(($f['sort'] ?? 'latest') === 'latest')>Terbaru</option>
                <option value="oldest" @selected(($f['sort'] ?? '') === 'oldest')>Terlama</option>
            </select>
        </div>
        <div class="filter-actions">
            <button class="btn btn-primary">Terapkan</button>
            @if (array_filter($f))
                <a class="btn btn-ghost" href="{{ route('admin.laporan.index') }}">Reset</a>
            @endif
        </div>
    </div>
</form>

<div class="toolbar">
    <div class="toolbar-line">
        <strong style="font-size:13px">{{ $reports->total() }} laporan</strong>
        <span class="muted small">ditampilkan</span>
        @if ($stats['reported'] > 0)
            <a class="badge badge-warn" href="{{ route('admin.laporan.index', array_merge($tabBase, ['status' => 'reported'])) }}">
                <i class="dot"></i> {{ $stats['reported'] }} perlu verifikasi
            </a>
        @endif
    </div>
    <span class="data-note"><i></i> Diperbarui {{ now()->translatedFormat('d M Y, H:i') }}</span>
</div>

<div class="card" style="overflow:hidden">
    @if ($reports->isEmpty())
        <x-empty-state title="Tidak ada laporan yang cocok"
            text="Ubah kata kunci, status, atau rentang tanggalnya untuk melihat laporan lain." icon="inbox" />
    @else
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Laporan</th>
                        <th class="hide-sm">Pelapor</th>
                        <th>Lokasi</th>
                        <th class="hide-sm">Tanggal</th>
                        <th class="hide-sm">Usia</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($reports as $report)
                        <tr>
                            <td>
                                <span class="cell-title">{{ $report->category->name }}</span>
                                <span class="cell-sub"><span class="id-pill">#{{ $report->id }}</span></span>
                            </td>
                            <td class="hide-sm">
                                <span class="cell-title">{{ $report->user->name }}</span>
                                <span class="cell-sub">{{ $report->user->nim ?: $report->user->email }}</span>
                            </td>
                            <td>
                                <span class="cell-title">{{ $report->room->name }}</span>
                                <span class="cell-sub">{{ $report->room->building->name }}@if ($report->room->floor) · Lantai {{ $report->room->floor }}@endif</span>
                            </td>
                            <td class="hide-sm nowrap">{{ $report->created_at->translatedFormat('d M Y') }}</td>
                            <td class="hide-sm nowrap {{ $report->daysOpen() > 3 && $report->status !== 'resolved' ? 'muted' : '' }}">{{ $report->daysOpen() }} hari</td>
                            <td><x-status-badge :status="$report->status" /></td>
                            <td class="num">
                                <a class="btn btn-sm" href="{{ route('laporan.show', $report) }}">
                                    {{ $report->status === 'resolved' ? 'Lihat' : 'Tangani' }}
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $reports->links() }}
    @endif
</div>
@endsection
