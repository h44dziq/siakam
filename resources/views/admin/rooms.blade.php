@extends('layouts.app')
@section('title', 'Data Ruangan')

@section('content')
<div class="page-head">
    <div>
        <h2 class="page-title">Data ruangan</h2>
        <p class="page-sub">Ruangan terhubung ke gedung dan dipakai pada form laporan. Ruangan yang sudah dipakai tidak bisa dihapus.</p>
    </div>
</div>

@include('partials.master-nav')

<div class="card">
    <div class="card-head">
        <div>
            <h3 class="card-title">Filter</h3>
        </div>
    </div>
    <div class="card-body">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-12 col-md-4">
                <x-form.input name="q" label="Cari ruangan" :value="request('q')"
                    placeholder="Contoh: Ruang 201" />
            </div>
            <div class="col-12 col-md-4">
                <x-form.select name="building_id" label="Filter gedung" :options="['' => 'Semua gedung'] + $buildings->pluck('name', 'id')->toArray()"
                    :selected="$buildingId" />
            </div>
            <div class="col-12 col-md-4">
                <x-form.select name="floor" label="Filter lantai" :options="['' => 'Semua lantai'] + $floors->mapWithKeys(fn($f) => [$f => 'Lantai ' . $f])->toArray()"
                    :selected="$floor" />
            </div>
            <div class="col-12">
                <div class="d-flex gap-2">
                    <x-button type="submit"><x-icon name="search" :size="15" /> Terapkan</x-button>
                    @if ($buildingId || $floor || request('q'))
                        <a class="btn btn-ghost" href="{{ route('admin.ruangan.index') }}">Reset</a>
                    @endif
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card u-mt-4">
    <div class="card-head">
        <div>
            <h3 class="card-title">Tambah ruangan</h3>
        </div>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.ruangan.store') }}" class="row g-3 align-items-end">
            @csrf
            <div class="col-12 col-md-4">
                <x-form.select name="building_id" label="Gedung" :options="['' => 'Pilih gedung'] + $buildings->pluck('name', 'id')->toArray()"
                    :selected="$buildingId" required />
            </div>
            <div class="col-12 col-md-4">
                <x-form.input name="name" label="Nama ruangan baru" required maxlength="100"
                    placeholder="Contoh: Ruang 201" />
            </div>
            <div class="col-12 col-md-2">
                <x-form.input name="floor" type="number" label="Lantai" min="1" max="20" required
                    placeholder="2" />
            </div>
            <div class="col-12 col-md-2">
                <x-button type="submit"><x-icon name="plus" :size="16" /> Tambah ruangan</x-button>
            </div>
        </form>
    </div>
</div>

<div class="card u-mt-4">
    <div class="card-head">
        <div>
            <h3 class="card-title">Daftar ruangan</h3>
            <p class="card-sub">{{ $rooms->count() }} ruangan ditampilkan.</p>
        </div>
    </div>
    <div class="card-body">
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
                                              data-confirm="Hapus ruangan {{ $room->label() }}?">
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
            {{ $rooms->links() }}
        @endif
    </div>
</div>
@endsection