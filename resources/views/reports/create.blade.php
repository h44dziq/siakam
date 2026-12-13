@extends('layouts.app')
@section('title', 'Buat Laporan')

@section('content')
<div class="page-head">
    <div>
        <h2 class="page-title">Buat laporan fasilitas</h2>
        <p class="page-sub">Semakin jelas lokasi dan deskripsinya, semakin cepat petugas menemukan masalahnya.</p>
    </div>
    <div class="page-actions">
        <x-button variant="primary" tag="a" href="{{ route('mahasiswa.riwayat') }}">Riwayat laporan</x-button>
    </div>
</div>

<div class="row g-4">
    <div class="col-12 col-lg-8">
        <x-card title="Detail masalah" sub="Kolom bertanda wajib harus diisi.">
            <form method="POST" action="{{ route('mahasiswa.laporan.store') }}" enctype="multipart/form-data" id="laporan-create-form">
                @csrf
                <div class="row g-4">
                    <div class="col-12 col-md-6">
                        <x-form.select name="building_id" label="Gedung" id="building_id"
                            :options="['' => 'Pilih gedung'] + $buildings->pluck('name', 'id')->toArray()"
                            :value="old('building_id')" required data-building />
                    </div>
                    <div class="col-12 col-md-6">
                        <x-form.select name="room_id" label="Ruangan" id="room_id"
                            :options="['' => 'Pilih gedung dulu']"
                            :value="old('room_id')" required data-room
                            data-selected="{{ old('room_id') }}"
                            data-rooms="{{ json_encode($roomsByBuilding) }}" disabled />
                    </div>
                    <div class="col-12">
                        <x-form.select name="category_id" label="Jenis masalah"
                            :options="['' => 'Pilih jenis masalah'] + $categories->pluck('name', 'id')->toArray()"
                            :value="old('category_id')" required />
                    </div>
                    <div class="col-12">
                        <x-form.textarea name="description" label="Apa yang terjadi?" required minlength="10" maxlength="1000"
                            placeholder="Contoh: AC di barisan depan menyala sejak pagi padahal ruangan kosong."
                            :value="old('description')" />
                        <span class="form-text">Minimal 10 karakter. Sebutkan lokasi detail bila perlu.</span>
                    </div>
                    <div class="col-12">
                        <x-form.input name="photo" type="file" label="Foto bukti (opsional)"
                            accept="image/*" data-photo-input />
                        <span class="form-text">JPG atau PNG, maksimal 4 MB.</span>
                        <div class="photo-preview mt-2" data-photo-preview>
                            <span class="muted d-flex align-items-center gap-2"><x-icon name="camera" :size="22" /> Pratinjau foto akan muncul di sini.</span>
                        </div>
                    </div>
                </div>
            </form>
            <x-slot:footer>
                <div class="d-flex gap-2">
                    <x-button variant="ghost" tag="a" href="{{ route('mahasiswa.dashboard') }}">Batal</x-button>
                    <x-button type="submit" form="laporan-create-form">Kirim laporan</x-button>
                </div>
            </x-slot:footer>
        </x-card>
    </div>

    <div class="col-12 col-lg-4">
        <x-card title="Agar cepat ditangani">
                <div class="flow-steps">
                    <div class="flow-step">
                        <span class="flow-num is-accent">1</span>
                        <div><b>Pilih lokasi yang tepat</b><p>Gedung dan ruangan menentukan petugas yang datang.</p></div>
                    </div>
                    <div class="flow-step">
                        <span class="flow-num is-accent">2</span>
                        <div><b>Jelaskan masalahnya</b><p>Sebutkan objek yang rusak dan sejak kapan.</p></div>
                    </div>
                    <div class="flow-step">
                        <span class="flow-num is-accent">3</span>
                        <div><b>Lampirkan foto</b><p>Foto mempercepat verifikasi laporanmu.</p></div>
                    </div>
                </div>
        </x-card>

        <x-card title="Setelah dikirim" class="card-soft mt-4">
            <p class="muted small">Laporan masuk ke admin dengan status <b>Dilaporkan</b>. Kamu bisa memantau perubahan status dan catatan penanganan pada halaman detail laporan.</p>
        </x-card>
    </div>
</div>
@endsection