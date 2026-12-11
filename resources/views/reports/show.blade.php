@extends('layouts.app')
@section('title', 'Laporan #'.$report->id)

@section('content')
@php
    $u = auth()->user();
    $back = match ($u->role) {
        'mahasiswa' => route('mahasiswa.riwayat'),
        'pemimpin' => route('pemimpin.rekapitulasi'),
        default => route('admin.laporan.index'),
    };
    $next = $report->nextStatus();
    $canHandle = $u->role === 'admin' && $next;
    $canDelete = $u->role === 'admin'
        || ($u->role === 'mahasiswa' && $report->user_id === $u->id && $report->status === 'reported');
@endphp

<div class="page-head">
    <div>
        <a class="link" href="{{ $back }}">← Kembali ke daftar</a>
        <span class="kicker kicker-block">Laporan / #{{ $report->id }}</span>
        <h2 class="page-title u-mt-4">{{ $report->category->name }}</h2>
        <p class="page-sub">
            Laporan <span class="badge text-bg-secondary">#{{ $report->id }}</span> · dikirim {{ $report->created_at->translatedFormat('d F Y, H:i') }}
        </p>
    </div>
    <div class="page-actions">
        <div class="action-group">
            <x-status-badge :status="$report->status" />
        </div>
        <div class="action-group">
            @if ($u->role === 'admin')
                <a class="btn" href="{{ route('admin.laporan.edit', $report) }}">Edit laporan</a>
            @endif
            @if ($canDelete)
                <form method="POST" action="{{ route('laporan.destroy', $report) }}"
                      data-confirm="Hapus laporan #{{ $report->id }}? Foto bukti dan riwayat penanganannya ikut terhapus.">
                    @csrf
                    @method('DELETE')
                    <x-button variant="danger" type="submit">Hapus laporan</x-button>
                </form>
            @endif
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-12 col-lg-8">
        <div class="card">
            <div class="card-head">
                <div>
                    <h3 class="card-title">Informasi laporan</h3>
                    <p class="card-sub">Detail lokasi, pelapor, dan deskripsi masalah.</p>
                </div>
            </div>
            <div class="card-body">
                <dl class="row g-3">
                    <div class="col-4"><dt>Gedung</dt></div>
                    <div class="col-8"><dd>{{ $report->room->building->name }}</dd></div>
                    <div class="col-4"><dt>Ruangan</dt></div>
                    <div class="col-8"><dd>{{ $report->room->label() }}</dd></div>
                    <div class="col-4">
                        <dt>Pelapor</dt>
                    </div>
                    <div class="col-8">
                        <dd>{{ $report->user->name }}@if ($report->user->nim) <span class="text-muted small">({{ $report->user->nim }})</span>@endif</dd>
                    </div>
                    <div class="col-4"><dt>Jenis masalah</dt></div>
                    <div class="col-8"><dd>{{ $report->category->name }}</dd></div>
                    <div class="col-4"><dt>Tanggal laporan</dt></div>
                    <div class="col-8"><dd>{{ $report->created_at->translatedFormat('d M Y, H:i') }}</dd></div>
                    <div class="col-4"><dt>Usia laporan</dt></div>
                    <div class="col-8"><dd>{{ $report->daysOpen() }} hari</dd></div>
                </dl>

                <div class="desc mt-3 p-3 bg-body-tertiary rounded">{{ $report->description }}</div>

                @if ($report->photo_path)
                    <div class="photo-wrap mt-3 position-relative">
                        <img class="photo img-fluid rounded" src="{{ route('foto.show', $report) }}" alt="Foto bukti laporan #{{ $report->id }}">
                        @if ($u->role === 'admin')
                            <form method="POST" action="{{ route('admin.laporan.foto.destroy', $report) }}"
                                  data-confirm="Hapus foto bukti laporan #{{ $report->id }}? Laporan dan riwayat penanganannya tetap tersimpan."
                                  class="position-absolute top-0 end-0 m-2">
                                @csrf
                                @method('DELETE')
                                <x-button variant="ghost" size="sm" type="submit" class="p-1" aria-label="Hapus foto">
                                    <x-icon name="trash" :size="14" />
                                </x-button>
                            </form>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        @if ($canHandle)
            <form class="card u-mt-4" method="POST" action="{{ route('admin.laporan.status', $report) }}">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="{{ $next }}">
                <div class="card-head">
                    <div>
                        <h3 class="card-title">{{ $next === 'in_progress' ? 'Mulai tangani laporan' : 'Tandai laporan selesai' }}</h3>
                        <p class="card-sub">Status hanya bisa maju satu tahap dan tidak bisa dikembalikan.</p>
                    </div>
                    <span class="badge text-bg-{{ $next === 'in_progress' ? 'info' : 'success' }}">{{ \App\Models\Report::LABELS[$next] }}</span>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <x-form.textarea name="note" label="Catatan penanganan <span class='text-muted'>(opsional)</span>"
                                maxlength="500"
                                placeholder="{{ $next === 'in_progress' ? 'Contoh: petugas menuju lokasi sekarang.' : 'Contoh: kabel dipasang ulang, proyektor sudah menyala.' }}" />
                        </div>
                    </div>
                </div>
                <div class="card-foot">
                    <x-button type="submit">
                        <x-icon name="check" :size="16" />
                        {{ $next === 'in_progress' ? 'Ubah ke Diproses' : 'Ubah ke Selesai' }}
                    </x-button>
                </div>
            </form>
        @elseif ($u->role === 'pemimpin')
            <div class="card u-mt-4">
                <div class="card-body">
                    <div class="alert alert-info">
                        Mode pengawasan: Pemimpin dapat melihat seluruh riwayat penanganan, tetapi tidak dapat mengubah status laporan.
                    </div>
                </div>
            </div>
        @endif
    </div>

    <div class="col-12 col-lg-4">
        <div class="card">
            <div class="card-head"><h3 class="card-title">Progres penanganan</h3></div>
            <div class="card-body">
                <div class="stepper d-flex gap-2">
                    @foreach (\App\Models\Report::LABELS as $key => $label)
                        @php $step = $loop->iteration; @endphp
                        <div class="step flex-fill text-center {{ $step < $report->step() ? 'is-done' : ($step === $report->step() ? 'is-current' : '') }}">
                            {{ $label }}
                        </div>
                    @endforeach
                </div>
                <div class="mt-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted small">Langkah selesai</span>
                        <b>{{ $report->step() }} / 3</b>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar" style="width: {{ (int) round($report->step() / 3 * 100) }}%"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card u-mt-4">
            <div class="card-head">
                <div>
                    <h3 class="card-title">Riwayat penanganan</h3>
                    <p class="card-sub">Semua perubahan status tercatat permanen.</p>
                </div>
            </div>
            <div class="card-body">
                <div class="timeline">
                    @foreach ($report->histories->reverse() as $history)
                        @php
                            $tone = match ($history->to_status) {
                                'resolved' => 'is-success',
                                'in_progress' => 'is-info',
                                default => 'is-warn',
                            };
                        @endphp
                        <div class="timeline-item {{ $tone }}">
                            <span class="timeline-dot"></span>
                            <div class="timeline-body">
                                <b>{{ \App\Models\Report::LABELS[$history->to_status] ?? $history->to_status }}</b>
                                <div class="timeline-meta">
                                    {{ $history->author->name }} · {{ $history->created_at->translatedFormat('d M Y, H:i') }}
                                </div>
                                @if ($history->note)
                                    <div class="timeline-note small text-muted">{{ $history->note }}</div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection