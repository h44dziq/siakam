@extends('layouts.app')
@section('title', 'Manajemen Pengguna')

@section('content')
@php
    $me = auth()->id();
    $titles = ['mahasiswa' => 'Mahasiswa', 'admin' => 'Admin'];
@endphp
<div class="page-head">
    <div>
        <h2 class="page-title">Manajemen pengguna</h2>
        <p class="page-sub">Akun tidak dihapus, hanya dinonaktifkan, agar riwayat laporan tetap utuh.</p>
    </div>
    @if ($tab === 'admin')
        <div class="page-actions">
            <x-button type="button" data-bs-toggle="modal" data-bs-target="#dlg-create">
                <x-icon name="plus" :size="16" /> Tambah admin
            </x-button>
        </div>
    @endif
</div>
<nav class="tabs" aria-label="Jenis akun">
    <a class="tab {{ $tab === 'mahasiswa' ? 'on' : '' }}" href="{{ route('admin.users', 'mahasiswa') }}">
        Mahasiswa <span class="count-pill">{{ $counts['mahasiswa'] ?? 0 }}</span>
    </a>
    <a class="tab {{ $tab === 'admin' ? 'on' : '' }}" href="{{ route('admin.users', 'admin') }}">
        Admin <span class="count-pill">{{ $counts['admin'] ?? 0 }}</span>
    </a>
</nav>

<form class="filters" method="GET">
    <div class="row g-2 align-items-end">
        <div class="col-12 col-md-7">
            <x-form.input name="q" label="Cari akun" :value="request('q')"
                placeholder="Nama, email{{ $tab === 'mahasiswa' ? ', atau NIM' : '' }}" />
        </div>
        <div class="col-12 col-md-5 mb-3 d-flex align-items-center justify-content-start justify-content-md-end gap-2">
            <x-button variant="soft" type="submit"><x-icon name="search" :size="15" /> Cari</x-button>
            @if (request('q'))
                <a class="btn btn-ghost" href="{{ route('admin.users', $tab) }}">Reset</a>
            @endif
        </div>
    </div>
</form>
<x-card :title="'Akun '.strtolower($titles[$tab])" :sub="$users->total().' akun terdaftar.'">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th class="d-none d-md-table-cell">Email</th>
                    @if ($tab === 'mahasiswa')<th class="d-none d-md-table-cell">NIM</th>@endif
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td>
                            <span class="cell-title">{{ $user->name }}</span>
                            @if ($user->id === $me)<span class="cell-sub">Akun Anda</span>@endif
                        </td>
                        <td class="d-none d-md-table-cell">{{ $user->email }}</td>
                        @if ($tab === 'mahasiswa')<td class="d-none d-md-table-cell">{{ $user->nim ?: '—' }}</td>@endif
                        <td>
                            <x-badge :variant="$user->is_active ? 'success' : 'neutral'">
                                <i class="dot"></i>{{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                            </x-badge>
                        </td>
                        <td>
                            <div class="table-actions">
                                @if ($user->id !== $me)
                                    @if ($tab === 'admin')
                                        <x-button variant="ghost" size="sm" type="button" data-edit
                                            data-bs-toggle="modal" data-bs-target="#dlg-edit"
                                            data-id="{{ $user->id }}"
                                            data-action="{{ route('admin.users.update', $user) }}"
                                            data-name="{{ $user->name }}"
                                            data-email="{{ $user->email }}"
                                            data-active="{{ $user->is_active ? 1 : 0 }}">Ubah</x-button>
                                    @endif
                                    <form method="POST" action="{{ route('admin.users.toggle', $user) }}">
                                        @csrf
                                        @method('PATCH')
                                        <x-button :variant="$user->is_active ? 'danger' : 'soft'" size="sm">
                                            {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </x-button>
                                    </form>
                                @else
                                    <a class="btn btn-sm btn-ghost" href="{{ route('profil.edit') }}">Profil</a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ $tab === 'mahasiswa' ? 5 : 4 }}" class="p-0">
                            <x-empty-state
                                :title="request('q') ? 'Tidak ada akun yang cocok' : 'Belum ada akun '.strtolower($titles[$tab])"
                                :text="request('q') ? 'Coba kata kunci lain atau reset pencarian.' : ($tab === 'mahasiswa' ? 'Mahasiswa muncul otomatis setelah mendaftar.' : 'Tambahkan admin lewat tombol di atas.')"
                                icon="users" />
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if (! $users->isEmpty())
        <div class="mt-3">{{ $users->links() }}</div>
    @endif
</x-card>

@if ($tab === 'admin')
    <x-modal id="dlg-create" title="Tambah akun admin"
        :data-auto-open="$errors->any() && old('role') === 'admin' ? '' : null">
        <form id="user-create-form" method="POST" action="{{ route('admin.users.store') }}">
            @csrf
            <input type="hidden" name="role" value="admin">
            <x-form.input name="name" label="Nama lengkap" required maxlength="100" />
            <x-form.input name="email" label="Email" type="email" required />
            <x-form.input name="password" label="Password" type="password" required minlength="8" autocomplete="new-password" />
            <x-form.input name="password_confirmation" label="Ulangi password" type="password" required minlength="8" autocomplete="new-password" />
        </form>
        <x-slot:footer>
            <button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Batal</button>
            <x-button type="submit" form="user-create-form">Simpan akun</x-button>
        </x-slot:footer>
    </x-modal>

    <x-modal id="dlg-edit" title="Ubah akun admin"
        :data-auto-open="$errors->any() && old('user_id') ? '' : null">
        <form id="user-edit-form" method="POST"
            action="{{ old('user_id') ? route('admin.users.update', old('user_id')) : '' }}">
            @csrf
            @method('PUT')
            <input type="hidden" name="user_id" value="{{ old('user_id') }}">
            <x-form.input name="name" label="Nama lengkap" required maxlength="100" />
            <x-form.input name="email" label="Email" type="email" required />
            <x-form.input name="password" label="Reset password" type="password" minlength="8"
                autocomplete="new-password" hint="Kosongkan jika tidak diganti." />
            <x-form.input name="password_confirmation" label="Ulangi password baru" type="password"
                minlength="8" autocomplete="new-password" />
            <x-form.select name="is_active" label="Status akun" :options="[1 => 'Aktif', 0 => 'Nonaktif']" />
        </form>
        <x-slot:footer>
            <button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Batal</button>
            <x-button type="submit" form="user-edit-form">Simpan perubahan</x-button>
        </x-slot:footer>
    </x-modal>

    <button type="button" class="d-none" data-open-if-error data-bs-toggle="modal"
        data-bs-target="#dlg-create" tabindex="-1" aria-hidden="true"></button>
    <button type="button" class="d-none" data-open-if-error data-bs-toggle="modal"
        data-bs-target="#dlg-edit" tabindex="-1" aria-hidden="true"></button>
@endif
@endsection

@push('scripts')
    @vite('resources/js/modal.js')
@endpush
