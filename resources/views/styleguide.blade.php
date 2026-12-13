@extends('layouts.app')
@section('title', 'Styleguide')

@section('content')
<x-page-header title="Styleguide" sub="Satu tempat verifikasi visual semua component dan state-nya. Halaman ini hanya ada di environment local." />

<div class="row g-4">
    <div class="col-12 col-lg-6">
        <x-card title="Tombol" sub="Empat varian × dua ukuran, satu radius dan tinggi per ukuran.">
            <div class="d-flex flex-wrap gap-2 align-items-center">
                <x-button>Primary</x-button>
                <x-button variant="soft">Soft</x-button>
                <x-button variant="danger">Danger</x-button>
                <x-button variant="ghost">Ghost</x-button>
                <x-button size="sm">Primary sm</x-button>
                <x-button variant="soft" size="sm">Soft sm</x-button>
                <x-button variant="danger" size="sm">Danger sm</x-button>
                <x-button variant="ghost" size="sm">Ghost sm</x-button>
                <x-button disabled>Disabled</x-button>
                <x-button tag="a" href="#">Sebagai tautan</x-button>
            </div>
            <p class="form-text mt-3">Fokus keyboard terlihat lewat outline; tombol aksi tabel memakai ukuran sm.</p>
        </x-card>
    </div>

    <div class="col-12 col-lg-6">
        <x-card title="Badge" sub="Satu pemetaan varian; semua pasangan teks/latar memenuhi kontras WCAG AA.">
            <div class="d-flex flex-wrap gap-2 align-items-center">
                <x-badge variant="warn">Dilaporkan</x-badge>
                <x-badge variant="info">Diproses</x-badge>
                <x-badge variant="success">Selesai</x-badge>
                <x-badge variant="neutral">Netral</x-badge>
                <x-badge variant="danger">Bahaya</x-badge>
                <x-badge variant="admin">Admin</x-badge>
                <x-badge variant="mahasiswa">Mahasiswa</x-badge>
                <x-badge variant="pemimpin">Pemimpin</x-badge>
                <x-status-badge status="reported" />
                <x-status-badge status="in_progress" />
                <x-status-badge status="resolved" />
                <x-badge variant="warn" tag="a" href="#">Badge tautan</x-badge>
            </div>
            <p class="form-text mt-3">Teks badge yang sangat panjang tetap dalam satu baris dan tidak membungkus: <x-badge variant="info">Teks badge yang sengaja dibuat sangat panjang untuk menguji perilaku overflow</x-badge></p>
        </x-card>
    </div>

    <div class="col-12 col-lg-6">
        <x-card title="Form" sub="Label, hint, dan tinggi kontrol yang sama untuk input, select, dan textarea.">
            <x-form.input name="sg_name" label="Nama" placeholder="Nama lengkap" :value="'Contoh nama'" />
            <x-form.input name="sg_disabled" label="Input nonaktif" :value="'Tidak bisa diubah'" disabled />
            <x-form.select name="sg_select" label="Pilihan" :options="['' => 'Pilih salah satu', 'a' => 'Pilihan A', 'b' => 'Pilihan B']" :selected="'b'" />
            <x-form.textarea name="sg_desc" label="Deskripsi" :value="'Isi awal textarea.'" hint="Hint di bawah kontrol." />
            <x-form.search name="q" label="Cari" placeholder="Cari laporan…" :value="''" />
        </x-card>
    </div>

    <div class="col-12 col-lg-6">
        <x-card title="Alert & tab" sub="State ok, error, info, dan warning; tab dengan jumlah.">
            <x-alert type="ok">Berhasil disimpan.</x-alert>
            <x-alert type="danger">Terjadi kesalahan, coba lagi.</x-alert>
            <x-alert type="info">Informasi untuk pengguna.</x-alert>
            <x-tabs :tabs="[
                ['key' => 'a', 'label' => 'Semua', 'href' => '#', 'count' => 12],
                ['key' => 'b', 'label' => 'Aktif', 'href' => '#', 'count' => 3],
            ]" :active="'a'" />
            <div class="mt-3">
                <x-tabs variant="status" :tabs="[
                    ['key' => 'all', 'label' => 'Semua', 'href' => '#', 'count' => 12, 'tone' => 'warn'],
                    ['key' => 'done', 'label' => 'Selesai', 'href' => '#', 'count' => 9, 'tone' => 'success'],
                ]" :active="'all'" />
            </div>
        </x-card>
    </div>

    <div class="col-12 col-lg-6">
        <x-card title="Kartu soft" sub="Varian soft untuk info dan keamanan." class="card-soft">
            <p class="text-muted small mb-0">Isi kartu soft memakai padding yang sama dengan kartu biasa (satu nilai $card-padding).</p>
        </x-card>
        <x-card title="State kosong" sub="Tampilan saat tidak ada data." class="u-mt-4">
            <x-empty-state title="Belum ada laporan" text="Belum ada laporan dengan status ini." icon="inbox">
                <x-button variant="soft" size="sm" tag="a" href="#">Buat laporan</x-button>
            </x-empty-state>
        </x-card>
    </div>

    <div class="col-12 col-lg-6">
        <x-card title="Statistik & tabel" sub="Stat card dan tabel dengan state kosong.">
            <div class="row g-3">
                <div class="col-6">
                    <div class="stat-card"><span>Total laporan</span><b>128</b></div>
                </div>
                <div class="col-6">
                    <div class="stat-card"><span>Selesai</span><b class="text-success">97</b><</div>
                </div>
            </div>
            <div class="table-responsive mt-3">
                <table class="table table-hover align-middle">
                    <thead><tr><th>Laporan</th><th class="text-end">Aksi</th></tr></thead>
                    <tbody>
                        <tr><td><span class="cell-title">AC tidak dingin</span><span class="cell-sub">Gedung Dewi Sartika</span></td><td class="text-end"><x-button variant="ghost" size="sm" tag="a" href="#">Detail</x-button></td></tr>
                        <tr><td><span class="cell-title">Proyektor mati total dan kabelnya terkelupas cukup panjang</span><span class="cell-sub">Gedung Ki Hajar Dewantara</span></td><td class="text-end"><x-button variant="ghost" size="sm" tag="a" href="#">Detail</x-button></td></tr>
                    </tbody>
                </table>
            </div>
        </x-card>
    </div>

    <div class="col-12">
        <x-card title="Modal" sub="Dialog konfirmasi memakai Bootstrap modal.">
            <x-button type="button" data-bs-toggle="modal" data-bs-target="#dlg-styleguide">Buka modal contoh</x-button>
        </x-card>
    </div>
</div>

<x-modal id="dlg-styleguide" title="Modal contoh">
    <p class="mb-0">Ini contoh dialog. Fokus keyboard dan tombol tutup sudah mengikuti pola Bootstrap.</p>
    <x-slot:footer>
        <x-button variant="ghost" type="button" data-bs-dismiss="modal">Batal</x-button>
        <x-button type="button" data-bs-dismiss="modal">OK</x-button>
    </x-slot:footer>
</x-modal>
@endsection
