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

<div class="row g-4">
    <div class="col-12 col-lg-8">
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
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <x-form.select name="building_id" label="Gedung" id="building_id"
                            :options="['' => 'Pilih gedung'] + $buildings->pluck('name', 'id')->toArray()"
                            :selected="old('building_id', $report->room->building_id)" required
                            data-building />
                    </div>
                    <div class="col-12 col-md-6">
                        <x-form.select name="room_id" label="Ruangan" id="room_id"
                            :options="['' => 'Pilih gedung dulu']"
                            :selected="old('room_id', $report->room_id)" required
                            data-room
                            data-rooms="{{ json_encode($roomsByBuilding) }}" />
                    </div>
                    <div class="col-12">
                        <x-form.select name="category_id" label="Jenis masalah"
                            :options="['' => 'Pilih jenis masalah'] + $categories->pluck('name', 'id')->toArray()"
                            :selected="old('category_id', $report->category_id)" required />
                    </div>
                    <div class="col-12">
                        <x-form.textarea name="description" label="Apa yang terjadi?" required minlength="10" maxlength="1000"
                            placeholder="Contoh: AC di barisan depan menyala sejak pagi padahal ruangan kosong."
                            :value="old('description', $report->description)" />
                        <span class="form-text">Minimal 10 karakter. Sebutkan lokasi detail bila perlu.</span>
                    </div>
                </div>
            </div>
            <div class="card-foot">
                <div class="d-flex gap-2">
                    <a class="btn btn-ghost" href="{{ route('laporan.show', $report) }}">Batal</a>
                    <x-button type="submit"><x-icon name="check" :size="16" /> Simpan perubahan</x-button>
                </div>
            </div>
        </form>
    </div>

    <div class="col-12 col-lg-4">
        <div class="card">
            <div class="card-head"><h3 class="card-title">Informasi laporan</h3></div>
            <div class="card-body">
                <dl class="row g-3">
                    <div class="col-4"><dt>Pelapor</dt></div>
                    <div class="col-8"><dd>{{ $report->user->name }}</dd></div>
                    <div class="col-4"><dt>Tanggal laporan</dt></div>
                    <div class="col-8"><dd>{{ $report->created_at->translatedFormat('d M Y, H:i') }}</dd></div>
                    <div class="col-4"><dt>Status</dt></div>
                    <div class="col-8"><dd>{{ $report->label() }}</dd></div>
                </dl>
            </div>
        </div>

        <div class="card card-soft u-mt-4">
            <div class="card-head"><h3 class="card-title">Catatan</h3></div>
            <div class="card-body">
                <p class="text-muted small">Status penanganan tidak berubah lewat form ini. Gunakan tombol pada halaman detail untuk memajukan status laporan.</p>
            </div>
        </div>
    </div>
</div>
@endsection