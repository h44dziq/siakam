@extends('layouts.app')
@section('title', 'Data Gedung')

@section('content')
<div class="page-head">
    <div>
        <h2 class="page-title">Data gedung</h2>
        <p class="page-sub">Gedung yang tersedia pada form laporan mahasiswa. Gedung yang sudah dipakai tidak bisa dihapus.</p>
    </div>
</div>

@include('partials.master-nav')

<div class="card">
    <div class="card-head">
        <div>
            <h3 class="card-title">Tambah gedung</h3>
        </div>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.gedung.store') }}" class="row g-3 align-items-end">
            @csrf
            <div class="col-12 col-md-8">
                <x-form.input name="name" label="Nama gedung baru" required maxlength="100"
                    placeholder="Contoh: Gedung D" />
            </div>
            <div class="col-12 col-md-4">
                <x-button type="submit"><x-icon name="plus" :size="16" /> Tambah gedung</x-button>
            </div>
        </form>
    </div>
</div>

<div class="card u-mt-4">
    <div class="card-head">
        <div>
            <h3 class="card-title">Daftar gedung</h3>
            <p class="card-sub">{{ $buildings->count() }} gedung terdaftar.</p>
        </div>
    </div>
    <div class="card-body">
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
                                              data-confirm="Hapus {{ $building->name }}?">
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
    </div>
</div>
@endsection