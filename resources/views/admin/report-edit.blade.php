@extends('layouts.app')
@section('title', 'Ubah Laporan #'.$report->id)

@section('content')
<div class="page-head">
    <div>
        <a class="link" href="{{ route('laporan.show', $report) }}">← Kembali ke detail</a>
        <span class="kicker kicker-block">Laporan / #{{ $report->id }}</span>
        <div class="d-flex flex-wrap align-items-center gap-2">
            <h2 class="page-title">Ubah laporan</h2>
            <x-status-badge :status="$report->status" />
        </div>
        <p class="page-sub">Perbaiki lokasi, jenis masalah, atau deskripsi tanpa mengubah status penanganan.</p>
    </div>
</div>

<div class="row g-4">
    <div class="col-12 col-lg-8">
        <x-card title="Detail masalah" sub="Perubahan langsung tercermin pada dashboard, rekap, dan laporan.">
            <form method="POST" action="{{ route('admin.laporan.update', $report) }}" id="laporan-edit-form">
                @csrf
                @method('PUT')
                <div class="row g-4">
                    <div class="col-12 col-md-6">
                        <x-form.select name="building_id" label="Gedung" id="building_id"
                            :options="['' => 'Pilih gedung'] + $buildings->pluck('name', 'id')->toArray()"
                            :value="old('building_id', $report->room->building_id)" required
                            data-building />
                    </div>
                    <div class="col-12 col-md-6">
                        <x-form.select name="room_id" label="Ruangan" id="room_id"
                            :options="['' => 'Pilih gedung dulu']"
                            :value="old('room_id', $report->room_id)" required
                            data-selected="{{ old('room_id', $report->room_id) }}"
                            data-room
                            data-rooms="{{ json_encode($roomsByBuilding) }}" />
                    </div>
                    <div class="col-12">
                        <x-form.select name="category_id" label="Jenis masalah"
                            :options="['' => 'Pilih jenis masalah'] + $categories->pluck('name', 'id')->toArray()"
                            :value="old('category_id', $report->category_id)" required />
                    </div>
                    <div class="col-12">
                        <x-form.textarea name="description" label="Apa yang terjadi?" required minlength="10" maxlength="1000"
                            placeholder="Contoh: AC di barisan depan menyala sejak pagi padahal ruangan kosong."
                            :value="old('description', $report->description)" />
                        <span class="form-text">Minimal 10 karakter. Sebutkan lokasi detail bila perlu.</span>
                    </div>
                </div>
            <x-slot:footer>
                <div class="d-flex gap-2">
                    <x-button variant="ghost" tag="a" href="{{ route('laporan.show', $report) }}">Batal</x-button>
                    <x-button type="submit" form="laporan-edit-form"><x-icon name="check" :size="16" /> Simpan perubahan</x-button>
                </div>
            </x-slot:footer>
        </form>
        </x-card>
    </div>

    <div class="col-12 col-lg-4">
        <x-card title="Informasi laporan">
                <dl class="row g-4">
                    <div class="col-4"><dt>Pelapor</dt></div>
                    <div class="col-8"><dd>{{ $report->user->name }}</dd></div>
                    <div class="col-4"><dt>Tanggal laporan</dt></div>
                    <div class="col-8"><dd>{{ $report->created_at->translatedFormat('d M Y, H:i') }}</dd></div>
                    <div class="col-4"><dt>Status</dt></div>
                    <div class="col-8"><dd>{{ $report->label() }}</dd></div>
                </dl>
        </x-card>

        <x-card title="Catatan" class="card-soft mt-4">
            <p class="muted small">Status penanganan tidak berubah lewat form ini. Gunakan tombol pada halaman detail untuk memajukan status laporan.</p>
        </x-card>
    </div>
</div>
@endsection