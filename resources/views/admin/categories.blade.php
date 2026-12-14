@extends('layouts.app')
@section('title', 'Kategori Fasilitas')

@section('content')
<div class="page-head">
    <div>
        <h2 class="page-title">Kategori fasilitas</h2>
        <p class="page-sub">Jenis masalah yang bisa dipilih mahasiswa saat membuat laporan.</p>
    </div>
</div>

<x-master-nav :counts="$navCounts">
    <x-button type="button" data-bs-toggle="modal" data-bs-target="#dlg-tambah-kategori">
        <x-icon name="plus" :size="17" /> Tambah kategori
    </x-button>
</x-master-nav>

<x-modal id="dlg-tambah-kategori" title="Tambah kategori" :data-auto-open="$errors->any() ? '' : null">
    <form id="kategori-create-form" method="POST" action="{{ route('admin.kategori.store') }}">
        @csrf
        <x-form.input name="name" label="Nama kategori baru" required maxlength="100"
            placeholder="Contoh: Kebocoran atap" />
    </form>
    <x-slot:footer>
        <x-button variant="ghost" type="button" data-bs-dismiss="modal">Batal</x-button>
        <x-button type="submit" form="kategori-create-form">Simpan kategori</x-button>
    </x-slot:footer>
</x-modal>
<button type="button" class="d-none" data-open-if-error data-bs-toggle="modal" data-bs-target="#dlg-tambah-kategori"></button>

<x-card title="Daftar kategori" sub="{{ $categories->count() }} kategori terdaftar." class="mt-4">
        @if ($categories->isEmpty())
            <x-empty-state title="Belum ada kategori" text="Tambahkan jenis masalah agar mahasiswa bisa melapor." icon="tag" />
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Nama kategori</th>
                            <th class="d-none d-md-table-cell">Dipakai</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($categories as $category)
                            <tr>
                                <td>
                                    <form id="kategori-update-{{ $category->id }}" method="POST" action="{{ route('admin.kategori.update', $category) }}">
                                        @csrf
                                        @method('PUT')
                                        <input type="text" name="name" value="{{ $category->name }}" required maxlength="100" class="form-control" aria-label="Nama kategori">
                                    </form>
                                </td>
                                <td class="d-none d-md-table-cell">{{ $category->reports_count }} laporan</td>
                                <td class="text-end">
                                    <div class="table-actions d-flex gap-2 justify-content-end">
                                        <x-button variant="ghost" size="sm" type="submit" form="kategori-update-{{ $category->id }}">Simpan</x-button>
                                        <form method="POST" action="{{ route('admin.kategori.destroy', $category) }}"
                                              data-confirm="Hapus kategori {{ $category->name }}?{{ $category->reports_count ? ' '.$category->reports_count.' laporan memakai kategori ini, jadi kategori ini tidak bisa dihapus.' : ' Kategori akan dihapus permanen.' }}">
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