@extends('layouts.app')
@section('title', 'Profil')

@section('content')
@php $u = auth()->user(); @endphp

<div class="page-head">
    <div>
        <h2 class="page-title">Profil pengguna</h2>
        <p class="page-sub">Kelola nama tampilan dan password akunmu.</p>
    </div>
</div>

<div class="row g-4">
    <div class="col-12 col-lg-8">
        <x-card title="Informasi akun" sub="Email tidak dapat diubah setelah akun dibuat.">
            <form id="profil-form" method="POST" action="{{ route('profil.update') }}">
                @csrf
                @method('PUT')
                <div class="row g-4">
                    <div class="col-12">
                        <x-form.input name="name" label="Nama" required maxlength="100"
                            :value="old('name', $u->name)" />
                    </div>
                    <div class="col-12">
                        <x-form.input name="email" type="email" label="Email"
                            :value="$u->email" disabled />
                    </div>
                    <div class="col-12">
                        <h4 class="mt-4 mb-3">Ganti password</h4>
                        <p class="form-text">Kosongkan jika tidak ingin mengganti password.</p>
                    </div>
                    <div class="col-12 col-md-4">
                        <x-form.input name="current_password" type="password" label="Password saat ini"
                            autocomplete="current-password" />
                    </div>
                    <div class="col-12 col-md-4">
                        <x-form.input name="password" type="password" label="Password baru"
                            autocomplete="new-password" />
                    </div>
                    <div class="col-12 col-md-4">
                        <x-form.input name="password_confirmation" type="password" label="Ulangi password baru"
                            autocomplete="new-password" />
                    </div>
                </div>
                <x-slot:footer>
                    <x-button type="submit" form="profil-form">Simpan profil</x-button>
                </x-slot:footer>
            </form>
        </x-card>
    </div>

    <div class="col-12 col-lg-4">
        <x-card class="profile-summary">
            <div class="d-flex gap-3">
                <span class="avatar lg">{{ $u->initials() }}</span>
                <div>
                    <div class="cell-title">{{ $u->name }}</div>
                    <div class="cell-sub">{{ $u->email }}</div>
                    <div class="mt-2"><x-badge variant="info"><i class="dot"></i>{{ $u->roleLabel() }}</x-badge></div>
                </div>
            </div>
            <div class="divider"></div>
            <dl class="row g-4">
                @if ($u->nim)
                    <div class="col-4"><dt>NIM</dt></div>
                    <div class="col-8"><dd>{{ $u->nim }}</dd></div>
                @endif
                <div class="col-4"><dt>Status akun</dt></div>
                <div class="col-8"><dd>{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}</dd></div>
                <div class="col-4"><dt>Bergabung</dt></div>
                <div class="col-8"><dd>{{ $u->created_at->locale('id')->translatedFormat('d F Y') }}</dd></div>
            </dl>
        </x-card>

        <x-card title="Keamanan akun" class="card-soft mt-4">
            <p class="muted small">Gunakan password minimal 8 karakter dan jangan bagikan akunmu. Perubahan password berlaku pada sesi berikutnya.</p>
        </x-card>
    </div>
</div>
@endsection