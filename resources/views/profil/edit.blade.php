@extends('layouts.app')
@section('title', 'Profil')

@section('content')
@php $u = auth()->user(); @endphp

<div class="page-head">
    <div>
        <h2 class="page-title">Profil pengguna</h2>
        <p class="page-sub">Kelola nama tampilan dan password akun Anda.</p>
    </div>
</div>

<div class="row g-4">
    <div class="col-12 col-lg-8">
        <form class="card" method="POST" action="{{ route('profil.update') }}">
            @csrf
            @method('PUT')
            <div class="card-head">
                <div>
                    <h3 class="card-title">Informasi akun</h3>
                    <p class="card-sub">Email tidak dapat diubah setelah akun dibuat.</p>
                </div>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-12">
                        <x-form.input name="name" label="Nama" required maxlength="100"
                            :value="old('name', $u->name)" />
                    </div>
                    <div class="col-12">
                        <x-form.input name="email" type="email" label="Email"
                            :value="$u->email" disabled />
                    </div>
                    <div class="col-12">
                        <h4 class="u-mt-4 u-mb-3">Ganti password</h4>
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
            </div>
            <div class="card-foot">
                <x-button type="submit">Simpan profil</x-button>
            </div>
        </form>
    </div>

    <div class="col-12 col-lg-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex gap-3">
                    <span class="avatar lg">{{ $u->initials() }}</span>
                    <div>
                        <div class="cell-title">{{ $u->name }}</div>
                        <div class="cell-sub">{{ $u->email }}</div>
                        <div class="mt-2"><span class="badge text-bg-info"><i class="dot"></i>{{ $u->roleLabel() }}</span></div>
                    </div>
                </div>
                <hr class="my-3">
                <dl class="row g-3">
                    @if ($u->nim)
                        <div class="col-4"><dt>NIM</dt></div>
                        <div class="col-8"><dd>{{ $u->nim }}</dd></div>
                    @endif
                    <div class="col-4"><dt>Status akun</dt></div>
                    <div class="col-8"><dd>{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}</dd></div>
                    <div class="col-4"><dt>Bergabung</dt></div>
                    <div class="col-8"><dd>{{ $u->created_at->locale('id')->translatedFormat('d F Y') }}</dd></div>
                </dl>
            </div>
        </div>

        <div class="card card-soft u-mt-4">
            <div class="card-head"><h3 class="card-title">Keamanan akun</h3></div>
            <div class="card-body">
                <p class="text-muted small">Gunakan password minimal 8 karakter dan jangan bagikan akun Anda. Perubahan password akan langsung berlaku pada sesi berikutnya.</p>
            </div>
        </div>
    </div>
</div>
@endsection