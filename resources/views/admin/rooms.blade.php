@extends('layouts.app')
@section('title', 'Ruangan')

@section('content')
<div class="page-head">
    <div>
        <h2 class="page-title">Ruangan</h2>
        <p class="page-sub">Ruangan terhubung ke gedung dan dipakai pada form laporan. Ruangan yang sudah dipakai tidak bisa dihapus.</p>
    </div>
</div>

<x-master-nav :counts="$navCounts">
    <x-button variant="ghost" type="button" data-bs-toggle="modal" data-bs-target="#dlg-filter-ruangan">
        <x-icon name="filter" :size="17" /> Filter
    </x-button>
    <x-button type="button" data-bs-toggle="modal" data-bs-target="#dlg-tambah-ruangan">
        <x-icon name="plus" :size="17" /> Tambah ruangan
    </x-button>
</x-master-nav>

<x-modal id="dlg-filter-ruangan" title="Filter ruangan">
    <form id="ruangan-filter-form" method="GET">
        <x-form.input name="q" label="Cari ruangan" :value="request('q')"
            placeholder="Contoh: Ruang 201" />
        <x-form.select name="building_id" label="Gedung"
            :options="['' => 'Semua gedung'] + $buildings->pluck('name', 'id')->toArray()" :value="$buildingId" />
        <x-form.select name="floor" label="Lantai"
            :options="['' => 'Semua lantai'] + $floors->mapWithKeys(fn ($f) => [$f => 'Lantai ' . $f])->toArray()"
            :value="$floor" />
    </form>
    <x-slot:footer>
        <x-button variant="ghost" tag="a" href="{{ route('admin.ruangan.index') }}">Reset</x-button>
        <x-button type="submit" form="ruangan-filter-form">Terapkan filter</x-button>
    </x-slot:footer>
</x-modal>

<x-modal id="dlg-tambah-ruangan" title="Tambah ruangan" :data-auto-open="$errors->any() ? '' : null">
    <form id="ruangan-create-form" method="POST" action="{{ route('admin.ruangan.store') }}">
        @csrf
        <x-form.select name="building_id" label="Gedung"
            :options="['' => 'Pilih gedung'] + $buildings->pluck('name', 'id')->toArray()"
            :value="$buildingId" required />
        <x-form.input name="name" label="Nama ruangan baru" required maxlength="100"
            placeholder="Contoh: Ruang 201" />
        <x-form.input name="floor" type="number" label="Lantai" min="1" max="20" required
            placeholder="2" />
    </form>
    <x-slot:footer>
        <x-button variant="ghost" type="button" data-bs-dismiss="modal">Batal</x-button>
        <x-button type="submit" form="ruangan-create-form">Simpan ruangan</x-button>
    </x-slot:footer>
</x-modal>
<button type="button" class="d-none" data-open-if-error data-bs-toggle="modal" data-bs-target="#dlg-tambah-ruangan"></button>

<x-card title="Daftar ruangan" sub="{{ $rooms->count() }} ruangan ditampilkan." class="mt-4">
        @if ($rooms->isEmpty())
            <x-empty-state title="Belum ada ruangan" text="Tambahkan gedung lalu isi ruangannya di halaman ini." icon="door" />
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Ruangan, lantai, dan gedung</th>
                            <th class="d-none d-md-table-cell">Laporan</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rooms as $room)
                            <tr>
                                <td>
                                    <form id="ruangan-update-{{ $room->id }}" method="POST" action="{{ route('admin.ruangan.update', $room) }}">
                                        @csrf
                                        @method('PUT')
                                        <div class="row g-2 align-items-center">
                                            <div class="col-12 col-md-5">
                                                <input type="text" name="name" value="{{ $room->name }}" required maxlength="100" class="form-control" aria-label="Nama ruangan">
                                            </div>
                                            <div class="col-12 col-md-3">
                                                <input type="number" name="floor" value="{{ $room->floor }}" min="1" max="20" required class="form-control" aria-label="Lantai">
                                            </div>
                                            <div class="col-12 col-md-4">
                                                <select name="building_id" class="form-select" aria-label="Gedung">
                                                    @foreach ($buildings as $building)
                                                        <option value="{{ $building->id }}" @selected($room->building_id === $building->id)>{{ $building->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </form>
                                </td>
                                <td class="d-none d-md-table-cell">{{ $room->reports_count }} laporan</td>
                                <td class="text-end">
                                    <div class="table-actions d-flex gap-2 justify-content-end">
                                        <x-button variant="ghost" size="sm" type="submit" form="ruangan-update-{{ $room->id }}">Simpan</x-button>
                                        <form method="POST" action="{{ route('admin.ruangan.destroy', $room) }}"
                                              data-confirm="Hapus ruangan {{ $room->label() }}?{{ $room->reports_count ? ' '.$room->reports_count.' laporan memakai ruangan ini, jadi ruangan ini tidak bisa dihapus.' : ' Ruangan akan dihapus permanen.' }}">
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