@extends('layouts.app')
@section('title', 'Gedung')

@section('content')
<div class="page-head">
    <div>
        <h2 class="page-title">Gedung</h2>
        <p class="page-sub">Gedung yang tersedia pada form laporan mahasiswa. Gedung yang sudah dipakai tidak bisa dihapus.</p>
    </div>
</div>

<x-master-nav :counts="$navCounts">
    <x-button type="button" data-bs-toggle="modal" data-bs-target="#dlg-tambah-gedung">
        <x-icon name="plus" :size="17" /> Tambah gedung
    </x-button>
</x-master-nav>

<x-modal id="dlg-tambah-gedung" title="Tambah gedung" :data-auto-open="$errors->any() ? '' : null">
    <form id="gedung-create-form" method="POST" action="{{ route('admin.gedung.store') }}">
        @csrf
        <x-form.input name="name" label="Nama gedung baru" required maxlength="100"
            placeholder="Contoh: Gedung D" />
    </form>
    <x-slot:footer>
        <x-button variant="ghost" type="button" data-bs-dismiss="modal">Batal</x-button>
        <x-button type="submit" form="gedung-create-form">Simpan gedung</x-button>
    </x-slot:footer>
</x-modal>
<button type="button" class="d-none" data-open-if-error data-bs-toggle="modal" data-bs-target="#dlg-tambah-gedung"></button>

<x-card title="Daftar gedung" sub="{{ $buildings->count() }} gedung terdaftar." class="mt-4">
        @if ($buildings->isEmpty())
            <x-empty-state title="Belum ada gedung" text="Tambahkan gedung pertama, lalu isi ruangannya." icon="building" />
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Nama gedung</th>
                            <th class="d-none d-md-table-cell">Ruangan</th>
                            <th class="d-none d-md-table-cell">Laporan</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($buildings as $building)
                            <tr>
                                <td>
                                    <form id="gedung-update-{{ $building->id }}" method="POST" action="{{ route('admin.gedung.update', $building) }}">
                                        @csrf
                                        @method('PUT')
                                        <input type="text" name="name" value="{{ $building->name }}" required maxlength="100" class="form-control" aria-label="Nama gedung">
                                    </form>
                                </td>
                                <td class="d-none d-md-table-cell">
                                    <a href="{{ route('admin.ruangan.index', ['building_id' => $building->id]) }}">
                                        {{ $building->rooms_count }} ruangan
                                    </a>
                                </td>
                                <td class="d-none d-md-table-cell">
                                    <a href="{{ route('admin.laporan.index', ['building_id' => $building->id]) }}">
                                        {{ $building->reports_count }} laporan
                                    </a>
                                </td>
                                <td class="text-end">
                                    <div class="table-actions d-flex gap-2 justify-content-end">
                                        <x-button variant="ghost" size="sm" type="submit" form="gedung-update-{{ $building->id }}">Simpan</x-button>
                                        <form method="POST" action="{{ route('admin.gedung.destroy', $building) }}"
                                              data-confirm="Hapus {{ $building->name }}?{{ $building->rooms_count || $building->reports_count ? ' '.$building->rooms_count.' ruangan dan '.$building->reports_count.' laporan terkait, jadi gedung ini tidak bisa dihapus.' : ' Gedung akan dihapus permanen.' }}">
                                            @csrf
                                            @method('DELETE')
                                            <x-button variant="danger" size="sm" type="submit">Hapus</x-button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
</x-card>
@endsection