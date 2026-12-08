@extends('layouts.app')
@section('title', 'Edit Laporan #'.$report->id)

@section('content')
<div class="page-head">
    <div>
        <a class="link" href="{{ route('laporan.show', $report) }}">← Kembali ke detail</a>
        <span class="kicker kicker-block">Laporan / #{{ $report->id }}</span>
        <h2 class="page-title u-mt-4">Edit laporan</h2>
        <p class="page-sub">Perbaiki lokasi, jenis masalah, atau deskripsi tanpa mengubah status penanganan.</p>
    </div>
    <div class="page-actions">
        <x-status-badge :status="$report->status" />
    </div>
</div>

<div class="split split-side">
    <form class="card" method="POST" action="{{ route('admin.laporan.update', $report) }}">
        @csrf
        @method('PUT')
        <div class="card-head">
            <div>
                <h3 class="card-title">Detail masalah</h3>
                <p class="card-sub">Perubahan langsung tercermin pada dashboard, rekap, dan laporan.</p>
            </div>
        </div>
        <div class="card-body">
            <div class="form-grid">
                <div class="field">
                    <label for="building_id">Gedung</label>
                    <select id="building_id" name="building_id" data-building required>
                        <option value="">Pilih gedung</option>
                        @foreach ($buildings as $building)
                            <option value="{{ $building->id }}" @selected(old('building_id', $report->room->building_id) == $building->id)>{{ $building->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="room_id">Ruangan</label>
                    <select id="room_id" name="room_id" data-room required
                            data-rooms="{{ json_encode($roomsByBuilding) }}"
                            data-selected="{{ old('room_id', $report->room_id) }}">
                        <option value="">Pilih gedung dulu</option>
                    </select>
                </div>
                <div class="field full">
                    <label for="category_id">Jenis masalah</label>
                    <select id="category_id" name="category_id" required>
                        <option value="">Pilih jenis masalah</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id', $report->category_id) == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field full">
                    <label for="description">Apa yang terjadi?</label>
                    <textarea id="description" name="description" required minlength="10" maxlength="1000"
                              placeholder="Contoh: AC di barisan depan menyala sejak pagi padahal ruangan kosong.">{{ old('description', $report->description) }}</textarea>
                    <span class="field-hint">Minimal 10 karakter. Sebutkan lokasi detail bila perlu.</span>
                </div>
            </div>
        </div>
        <div class="card-foot">
            <div class="page-actions">
                <a class="btn btn-ghost" href="{{ route('laporan.show', $report) }}">Batal</a>
                <button class="btn btn-primary"><x-icon name="check" :size="16" /> Simpan perubahan</button>
                
            </div>
        </div>
    </form>

    <div class="stack">
        <div class="card">
            <div class="card-head"><h3 class="card-title">Informasi laporan</h3></div>
            <div class="card-body">
                <dl class="facts">
                    <div><dt>Pelapor</dt><dd>{{ $report->user->name }}</dd></div>
                    <div><dt>Tanggal laporan</dt><dd>{{ $report->created_at->translatedFormat('d M Y, H:i') }}</dd></div>
                    <div><dt>Status</dt><dd>{{ $report->label() }}</dd></div>
                </dl>
            </div>
        </div>

        <div class="card card-soft">
            <div class="card-head"><h3 class="card-title">Catatan</h3></div>
            <div class="card-body">
                <p class="muted small">Status penanganan tidak berubah lewat form ini. Gunakan tombol pada halaman detail untuk memajukan status laporan.</p>
            </div>
        </div>
    </div>
</div>
@endsection
