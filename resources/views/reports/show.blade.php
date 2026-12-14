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
        <div class="d-flex flex-wrap align-items-center gap-2">
            <h2 class="page-title">{{ $report->category->name }}</h2>
            <x-status-badge :status="$report->status" />
        </div>
        <p class="page-sub">
            Laporan <span class="badge badge-neutral">#{{ $report->id }}</span> · dikirim {{ $report->created_at->translatedFormat('d F Y, H:i') }}
        </p>
    </div>
    <div class="page-actions">
        <div class="action-group">
            @if ($u->role === 'admin')
                <x-button variant="primary" tag="a" href="{{ route('admin.laporan.edit', $report) }}">Ubah laporan</x-button>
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
        <x-card title="Informasi laporan" sub="Detail lokasi, pelapor, dan deskripsi masalah.">
                <dl class="row g-4">
                    <div class="col-4"><dt>Gedung</dt></div>
                    <div class="col-8"><dd>{{ $report->room->building->name }}</dd></div>
                    <div class="col-4"><dt>Ruangan</dt></div>
                    <div class="col-8"><dd>{{ $report->room->label() }}</dd></div>
                    <div class="col-4">
                        <dt>Pelapor</dt>
                    </div>
                    <div class="col-8">
                        <dd>{{ $report->user->name }}@if ($report->user->nim) <span class="muted small">({{ $report->user->nim }})</span>@endif</dd>
                    </div>
                    <div class="col-4"><dt>Jenis masalah</dt></div>
                    <div class="col-8"><dd>{{ $report->category->name }}</dd></div>
                    <div class="col-4"><dt>Tanggal laporan</dt></div>
                    <div class="col-8"><dd>{{ $report->created_at->translatedFormat('d M Y, H:i') }}</dd></div>
                    <div class="col-4"><dt>Usia laporan</dt></div>
                    <div class="col-8"><dd>{{ $report->daysOpen() }} hari</dd></div>
                </dl>

                <div class="desc">{{ $report->description }}</div>

                @if ($report->photo_path)
                    <div class="photo-wrap">
                        <img class="photo" src="{{ route('foto.show', $report) }}" alt="Foto bukti laporan #{{ $report->id }}">
                        @if ($u->role === 'admin')
                            <form method="POST" action="{{ route('admin.laporan.foto.destroy', $report) }}"
                                  data-confirm="Hapus foto bukti laporan #{{ $report->id }}? Laporan dan riwayat penanganannya tetap tersimpan.">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="photo-delete-btn" aria-label="Hapus foto">
                                    <x-icon name="trash" :size="14" />
                                </button>
                            </form>
                        @endif
                    </div>
                @endif
        </x-card>

        @if ($canHandle)
            <x-card :title="$next === 'in_progress' ? 'Mulai tangani laporan' : 'Tandai laporan selesai'" sub="Status hanya bisa maju satu tahap dan tidak bisa dikembalikan." class="mt-4">
                <x-slot:header>
                    <x-status-badge :status="$next" />
                </x-slot:header>
                <form method="POST" action="{{ route('admin.laporan.status', $report) }}" id="laporan-status-form">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="{{ $next }}">
                    <div class="row g-4">
                        <div class="col-12">
                            <x-form.textarea name="note" label="Catatan penanganan (opsional)"
                                maxlength="500"
                                placeholder="{{ $next === 'in_progress' ? 'Contoh: petugas menuju lokasi sekarang.' : 'Contoh: kabel dipasang ulang, proyektor sudah menyala.' }}" />
                        </div>
                    </div>
                    <x-slot:footer>
                        <x-button type="submit" form="laporan-status-form">
                            <x-icon name="check" :size="17" />
                            {{ $next === 'in_progress' ? 'Ubah ke Diproses' : 'Ubah ke Selesai' }}
                        </x-button>
                    </x-slot:footer>
                </form>
            </x-card>
        @elseif ($u->role === 'pemimpin')
            <x-card class="mt-4">
                <div class="alert alert-info">
                    Mode pengawasan: Pemimpin dapat melihat seluruh riwayat penanganan, tetapi tidak dapat mengubah status laporan.
                </div>
            </x-card>
        @endif
    </div>

    <div class="col-12 col-lg-4">
        <x-card title="Progres penanganan">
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
                    <span class="muted small">Langkah selesai</span>
                    <b>{{ $report->step() }} / 3</b>
                </div>
                <div class="progress">
                    <div class="progress-bar" style="width: {{ (int) round($report->step() / 3 * 100) }}%"></div>
                </div>
            </div>
        </x-card>

        <x-card title="Riwayat penanganan" sub="Semua perubahan status tercatat permanen." class="mt-4">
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
                                <div class="timeline-note small muted">{{ $history->note }}</div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </x-card>
    </div>
</div>
@endsection