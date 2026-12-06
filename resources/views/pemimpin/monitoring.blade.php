@extends('layouts.app')
@section('title', 'Monitoring')

@section('content')
@php
    $monthLabel = now()->translatedFormat('F Y');
    $prevLabel = now()->copy()->subMonth()->translatedFormat('F');
    $topBuilding = $byBuilding[0] ?? null;
    $topCategory = $byCategory[0] ?? null;
    $topRoom = $topRooms[0] ?? null;
    $open = $stats['reported'] + $stats['in_progress'];
    $share = fn (?array $row) => $row && $stats['total'] ? (int) round($row['value'] / $stats['total'] * 100) : 0;
@endphp

<div class="page-head">
    <div>
        <span class="kicker">Pengawasan / Monitoring</span>
        <h2 class="page-title">Monitoring fasilitas</h2>
        <p class="page-sub">Kondisi, tren, dan rekapitulasi laporan dalam satu tampilan untuk pengambilan keputusan.</p>
    </div>
    <div class="page-actions">
        <form method="GET">
            <div class="field">
                <label for="year">Tahun analisis</label>
                <select id="year" name="year" data-auto>
                    @foreach ($years as $option)
                        <option value="{{ $option }}" @selected($year === $option)>{{ $option }}</option>
                    @endforeach
                </select>
            </div>
        </form>
        <a class="btn" href="{{ route('pemimpin.export', array_filter($f)) }}">
            <x-icon name="download" :size="15" /> Unduh CSV
        </a>
    </div>
</div>

<nav class="anchor-nav" aria-label="Bagian monitoring" data-spy>
    <a href="#ringkasan" class="on">01 — Ringkasan</a>
    <a href="#analisis">02 — Analisis</a>
    <a href="#rekapitulasi">03 — Rekapitulasi</a>
</nav>

{{-- ============ 01 · RINGKASAN ============ --}}
<section class="chapter" id="ringkasan">
    <div class="chapter-head">
        <span class="chapter-index">01</span>
        <h3 class="chapter-title">Ringkasan kondisi</h3>
        <span class="chapter-note">Tahun {{ $year }} · {{ $monthLabel }}</span>
    </div>

    <section class="brief" aria-label="Ringkasan kondisi SIAKAM">
        <div class="brief-copy">
            <div>
                <span class="kicker">Laporan tahun {{ $year }}</span>
                <h3 class="brief-title" style="margin-top:9px">
                    {{ $stats['total'] }} laporan masuk,
                    <em>{{ $completion }}%</em> sudah selesai.
                </h3>
                <p class="muted small" style="margin-top:9px">
                    {{ $open }} laporan masih terbuka.
                    Bulan ini {{ $currentCount }} laporan,
                    {{ $growth >= 0 ? 'naik' : 'turun' }} {{ abs($growth) }}% dari {{ $prevLabel }}.
                </p>
            </div>
            <div class="brief-meta">
                <div style="flex:1 1 170px">
                    <div class="meter-label"><span>Penyelesaian {{ $year }}</span><b>{{ $stats['resolved'] }}/{{ $stats['total'] }}</b></div>
                    <div class="progress accent"><i style="width: {{ $completion }}%"></i></div>
                </div>
                <span class="data-note"><i></i> Data aktual</span>
            </div>
        </div>
        <div class="brief-figures">
            <div class="brief-figure">
                <b>{{ $stats['total'] }}</b>
                <span>Total laporan</span>
                <small>Sepanjang {{ $year }}</small>
            </div>
            <div class="brief-figure">
                <b style="color: var(--amber)">{{ $stats['reported'] }}</b>
                <span>Belum ditangani</span>
                <small>Menunggu verifikasi</small>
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

    <div class="split" style="margin-top:16px">
        <div class="card">
            <div class="card-head">
                <div>
                    <h3 class="card-title">Perlu perhatian</h3>
                    <p class="card-sub">Laporan terlama yang belum selesai.</p>
                </div>
                <span class="count-pill">{{ $open }} terbuka</span>
            </div>
            <div class="card-body">
                @if ($attention->isEmpty())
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
            </div>
        </div>

        <div class="card">
            <div class="card-head">
                <div>
                    <h3 class="card-title">Aktivitas penanganan</h3>
                    <p class="card-sub">Perubahan status terakhir.</p>
                </div>
            </div>
            <div class="card-body">
                @if ($activity->isEmpty())
                    <x-empty-state title="Belum ada aktivitas" text="Riwayat penanganan akan tampil di sini." icon="activity" />
                @else
                    <div class="timeline">
                        @foreach ($activity as $item)
                            @php
                                $tone = match ($item->to_status) {
                                    'resolved' => 'is-success',
                                    'in_progress' => 'is-info',
                                    default => 'is-warn',
                                };
                            @endphp
                            <div class="timeline-item {{ $tone }}">
                                <span class="timeline-dot"></span>
                                <div class="timeline-body">
                                    <b>{{ \App\Models\Report::LABELS[$item->to_status] ?? $item->to_status }} · {{ $item->report->category->name }}</b>
                                    <div class="timeline-meta">{{ $item->author->name }} · {{ $item->created_at->diffForHumans() }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

{{-- ============ 02 · ANALISIS ============ --}}
<section class="chapter" id="analisis">
    <div class="chapter-head">
        <span class="chapter-index">02</span>
        <h3 class="chapter-title">Analisis &amp; temuan</h3>
        <span class="chapter-note">Tren 12 bulan · tahun {{ $year }}</span>
    </div>

    <div class="ledger" style="margin-bottom:16px">
        <div class="ledger-item">
            <span class="ledger-label">Total {{ $year }}</span>
            <span class="ledger-value">{{ $stats['total'] }}</span>
            <span class="ledger-note">Laporan masuk</span>
        </div>
        <div class="ledger-item {{ $completion >= 70 ? 'is-good' : '' }}">
            <span class="ledger-label">Penyelesaian</span>
            <span class="ledger-value">{{ $completion }}%</span>
            <span class="ledger-note">{{ $stats['resolved'] }} laporan selesai</span>
        </div>
        <div class="ledger-item">
            <span class="ledger-label">Rata-rata penanganan</span>
            <span class="ledger-value">{{ $avgHours === null ? '—' : $avgHours }}</span>
            <span class="ledger-note">{{ $avgHours === null ? 'Belum ada data selesai' : 'Jam sampai selesai' }}</span>
        </div>
        <div class="ledger-item {{ $open > 0 ? 'is-signal' : 'is-good' }}">
            <span class="ledger-label">Belum selesai</span>
            <span class="ledger-value">{{ $open }}</span>
            <span class="ledger-note">Dilaporkan + diproses</span>
        </div>
    </div>

    <div class="split-wide">
        <div class="card">
            <div class="card-head">
                <div>
                    <h3 class="card-title">Tren laporan {{ $year }}</h3>
                    <p class="card-sub">Laporan masuk dibandingkan laporan selesai per bulan.</p>
                </div>
                <span class="count-pill">12 bulan</span>
            </div>
            <div class="card-body">
                <x-chart-area :labels="$trend['labels']" :series="[
                    ['name' => 'Laporan masuk', 'color' => '#a87a22', 'data' => $trend['incoming']],
                    ['name' => 'Laporan selesai', 'color' => '#2c6a4a', 'data' => $trend['resolved']],
                ]" :height="250" />
            </div>
        </div>

        <div class="card">
            <div class="card-head">
                <div>
                    <h3 class="card-title">Distribusi status</h3>
                    <p class="card-sub">Komposisi laporan {{ $year }}.</p>
                </div>
            </div>
            <div class="card-body">
                <x-chart-donut :data="[
                    ['label' => 'Dilaporkan', 'value' => $stats['reported'], 'color' => '#b06a12'],
                    ['label' => 'Diproses', 'value' => $stats['in_progress'], 'color' => '#2b5c86'],
                    ['label' => 'Selesai', 'value' => $stats['resolved'], 'color' => '#2c6a4a'],
                ]" :center="$stats['total']" label="Laporan" />
            </div>
        </div>
    </div>

    <div class="grid grid-2" style="margin-top:16px">
        <div class="card">
            <div class="card-head">
                <div>
                    <h3 class="card-title">Kategori kerusakan</h3>
                    <p class="card-sub">Jenis masalah terbanyak.</p>
                </div>
            </div>
            <div class="card-body"><x-rank-list :items="$byCategory" color="#a87a22" /></div>
        </div>
        <div class="card">
            <div class="card-head">
                <div>
                    <h3 class="card-title">Laporan per gedung</h3>
                    <p class="card-sub">Sebaran lokasi laporan.</p>
                </div>
            </div>
            <div class="card-body"><x-rank-list :items="$byBuilding" color="#2b5c86" /></div>
        </div>
    </div>

    <div class="split" style="margin-top:16px">
        <div class="card">
            <div class="card-head">
                <div>
                    <h3 class="card-title">Ruangan paling sering dilaporkan</h3>
                    <p class="card-sub">Area yang membutuhkan perhatian pemeliharaan.</p>
                </div>
            </div>
            <div class="card-body"><x-rank-list :items="$topRooms" color="#2c6a4a" /></div>
        </div>

        <div class="card">
            <div class="card-head">
                <div>
                    <h3 class="card-title">Temuan data</h3>
                    <p class="card-sub">Ringkasan otomatis dari angka di atas.</p>
                </div>
            </div>
            <div class="card-body">
                <ol class="finding-list">
                    <li class="finding">
                        <span class="finding-index">A</span>
                        <div>
                            <b>Gedung paling sering dilaporkan</b>
                            <p>{{ $topBuilding ? $topBuilding['label'].' — '.$topBuilding['value'].' laporan ('.$share($topBuilding).'%).' : 'Belum ada laporan pada tahun ini.' }}</p>
                        </div>
                    </li>
                    <li class="finding">
                        <span class="finding-index">B</span>
                        <div>
                            <b>Kategori dominan</b>
                            <p>{{ $topCategory ? $topCategory['label'].' — '.$topCategory['value'].' laporan ('.$share($topCategory).'%).' : 'Belum ada laporan pada tahun ini.' }}</p>
                        </div>
                    </li>
                    <li class="finding">
                        <span class="finding-index">C</span>
                        <div>
                            <b>Ruangan paling bermasalah</b>
                            <p>{{ $topRoom ? $topRoom['label'].' di '.$topRoom['meta'].' — '.$topRoom['value'].' laporan.' : 'Belum ada laporan pada tahun ini.' }}</p>
                        </div>
                    </li>
                    <li class="finding">
                        <span class="finding-index">D</span>
                        <div>
                            <b>Tren bulan ini</b>
                            <p>{{ $currentCount }} laporan, {{ $growth >= 0 ? 'naik' : 'turun' }} {{ abs($growth) }}% dibanding {{ $prevLabel }} ({{ $previousCount }} laporan).</p>
                        </div>
                    </li>
                    <li class="finding">
                        <span class="finding-index">E</span>
                        <div>
                            <b>Beban penanganan</b>
                            <p>{{ $open }} laporan masih terbuka; rata-rata penanganan {{ $avgHours === null ? 'belum terukur' : $avgHours.' jam' }}.</p>
                        </div>
                    </li>
                </ol>
            </div>
        </div>
    </div>
</section>

{{-- ============ 03 · REKAPITULASI ============ --}}
<section class="chapter" id="rekapitulasi">
    <div class="chapter-head">
        <span class="chapter-index">03</span>
        <h3 class="chapter-title">Rekapitulasi laporan</h3>
        <span class="chapter-note">{{ $recapStats['total'] }} laporan sesuai filter</span>
    </div>

    <form class="filters" method="GET">
        <div class="filter-grid">
            <div class="field grow">
                <label for="q">Cari pelapor</label>
                <input id="q" type="text" name="q" value="{{ $f['q'] ?? '' }}" placeholder="Nama atau NIM">
            </div>
            <div class="field">
                <label for="month">Bulan</label>
                <select id="month" name="month">
                    <option value="">Semua bulan</option>
                    @foreach (\App\Support\ReportStats::MONTHS as $number => $name)
                        <option value="{{ $number }}" @selected(($f['month'] ?? '') == $number)>{{ $name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="filter-year">Tahun</label>
                <select id="filter-year" name="year">
                    <option value="">Semua tahun</option>
                    @foreach ($years as $option)
                        <option value="{{ $option }}" @selected(($f['year'] ?? '') == $option)>{{ $option }}</option>
                    @endforeach
                </select>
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
                <label for="status">Status</label>
                <select id="status" name="status">
                    <option value="">Semua status</option>
                    @foreach (\App\Models\Report::LABELS as $key => $label)
                        <option value="{{ $key }}" @selected(($f['status'] ?? '') === $key)>{{ $label }}</option>
                    @endforeach
                </select>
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
                    <a class="btn btn-ghost" href="{{ route('pemimpin.monitoring') }}">Reset</a>
                @endif
            </div>
        </div>
    </form>

    <div class="toolbar">
        <div class="toolbar-line">
            <strong style="font-size:13px">{{ $reports->total() }} laporan</strong>
            <span class="muted small">sesuai filter</span>
            <span class="badge badge-warn">{{ $recapStats['reported'] }} baru</span>
            <span class="badge badge-info">{{ $recapStats['in_progress'] }} diproses</span>
            <span class="badge badge-success">{{ $recapStats['resolved'] }} selesai</span>
        </div>
        <a class="btn btn-sm" href="{{ route('pemimpin.export', array_filter($f)) }}">
            <x-icon name="download" :size="14" /> Unduh CSV
        </a>
    </div>

    <div class="card" style="overflow:hidden">
        <x-report-table :reports="$reports" :show-age="true"
            empty-title="Belum ada laporan" empty-text="Coba longgarkan filter periode, lokasi, atau kategori." />
    </div>
</section>
@endsection
