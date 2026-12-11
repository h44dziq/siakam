@extends('layouts.app')
@section('title', 'Buat Laporan')

@section('content')
<div class="page-head">
    <div>
        <h2 class="page-title">Buat laporan fasilitas</h2>
        <p class="page-sub">Semakin jelas lokasi dan deskripsinya, semakin cepat petugas menemukan masalahnya.</p>
    </div>
    <div class="page-actions">
        <a class="btn" href="{{ route('mahasiswa.riwayat') }}">Riwayat laporan</a>
    </div>
</div>

<div class="row g-4">
    <div class="col-12 col-lg-8">
        <form class="card" method="POST" action="{{ route('mahasiswa.laporan.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="card-head">
                <div>
                    <h3 class="card-title">Detail masalah</h3>
                    <p class="card-sub">Kolom bertanda wajib harus diisi.</p>
                </div>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <x-form.select name="building_id" label="Gedung" id="building_id"
                            :options="['' => 'Pilih gedung'] + $buildings->pluck('name', 'id')->toArray()"
                            :selected="old('building_id')" required data-building />
                    </div>
                    <div class="col-12 col-md-6">
                        <x-form.select name="room_id" label="Ruangan" id="room_id"
                            :options="['' => 'Pilih gedung dulu']"
                            :selected="old('room_id')" required data-room
                            data-rooms="{{ json_encode($roomsByBuilding) }}" disabled />
                    </div>
                    <div class="col-12">
                        <x-form.select name="category_id" label="Jenis masalah"
                            :options="['' => 'Pilih jenis masalah'] + $categories->pluck('name', 'id')->toArray()"
                            :selected="old('category_id')" required />
                    </div>
                    <div class="col-12">
                        <x-form.textarea name="description" label="Apa yang terjadi?" required minlength="10" maxlength="1000"
                            placeholder="Contoh: AC di barisan depan menyala sejak pagi padahal ruangan kosong."
                            :value="old('description')" />
                        <span class="form-text">Minimal 10 karakter. Sebutkan lokasi detail bila perlu.</span>
                    </div>
                    <div class="col-12">
                        <x-form.input name="photo" type="file" label="Foto bukti <span class='text-muted'>(opsional)</span>"
                            accept="image/*" data-photo-input />
                        <span class="form-text">JPG atau PNG, maksimal 4 MB.</span>
                        <div class="photo-preview mt-2" data-photo-preview>
                            <span class="text-muted d-flex align-items-center gap-2"><x-icon name="camera" :size="22" /> Pratinjau foto akan muncul di sini.</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-foot">
                <div class="d-flex gap-2">
                    <a class="btn btn-ghost" href="{{ route('mahasiswa.dashboard') }}">Batal</a>
                    <x-button type="submit">Kirim laporan</x-button>
                </div>
            </div>
        </form>
    </div>

    <div class="col-12 col-lg-4">
        <div class="card">
            <div class="card-head"><h3 class="card-title">Agar cepat ditangani</h3></div>
            <div class="card-body">
                <div class="flow-steps">
                    <div class="flow-step d-flex gap-3 mb-3">
                        <span class="flow-num text-bg-primary flex-shrink-0 rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">1</span>
                        <div><b>Pilih lokasi yang tepat</b><p class="mb-0 small text-muted">Gedung dan ruangan menentukan petugas yang datang.</p></div>
                    </div>
                    <div class="flow-step d-flex gap-3 mb-3">
                        <span class="flow-num text-bg-primary flex-shrink-0 rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">2</span>
                        <div><b>Jelaskan masalahnya</b><p class="mb-0 small text-muted">Sebutkan objek yang rusak dan sejak kapan.</p></div>
                    </div>
                    <div class="flow-step d-flex gap-3">
                        <span class="flow-num text-bg-primary flex-shrink-0 rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">3</span>
                        <div><b>Lampirkan foto</b><p class="mb-0 small text-muted">Foto mempercepat verifikasi laporan Anda.</p></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card card-soft u-mt-4">
            <div class="card-head"><h3 class="card-title">Setelah dikirim</h3></div>
            <div class="card-body">
                <p class="text-muted small">Laporan masuk ke admin dengan status <b>Dilaporkan</b>. Anda dapat memantau perubahan status dan catatan penanganan pada halaman detail laporan.</p>
            </div>
        </div>
    </div>
</div>
@endsection