@extends('layouts.app')
@section('title', 'Kategori Fasilitas')

@section('content')
<div class="page-head">
    <div>
        <h2 class="page-title">Kategori fasilitas</h2>
        <p class="page-sub">Jenis masalah yang bisa dipilih mahasiswa saat membuat laporan.</p>
    </div>
</div>

@include('partials.master-nav')

<div class="card">
    <div class="card-head">
        <div>
            <h3 class="card-title">Tambah kategori</h3>
        </div>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.kategori.store') }}" class="row g-3 align-items-end">
            @csrf
            <div class="col-12 col-md-8">
                <x-form.input name="name" label="Nama kategori baru" required maxlength="100"
                    placeholder="Contoh: Kebocoran atap" />
            </div>
            <div class="col-12 col-md-4">
                <x-button type="submit"><x-icon name="plus" :size="16" /> Tambah kategori</x-button>
            </div>
        </form>
    </div>
</div>

<div class="card u-mt-4">
    <div class="card-head">
        <div>
            <h3 class="card-title">Daftar kategori</h3>
            <p class="card-sub">{{ $categories->count() }} kategori terdaftar.</p>
        </div>
    </div>
    <div class="card-body">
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
                                              data-confirm="Hapus kategori {{ $category->name }}?">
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