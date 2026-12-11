@extends('layouts.guest')
@section('title', 'Daftar')

@section('content')
<div class="text-center mb-4">
    <span class="kicker">Pendaftaran mahasiswa</span>
    <h2>Daftar sebagai mahasiswa</h2>
    <p class="text-muted">Gunakan email kampus. Email tidak bisa diubah setelah akun dibuat.</p>
</div>

@if ($errors->any())
    <x-alert type="danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    </x-alert>
@endif

<form method="POST" action="{{ route('register') }}" class="needs-validation" novalidate>
    @csrf
    <div class="row g-3">
        <div class="col-12">
            <x-form.input name="username" label="Username" required autofocus
                :value="old('username')" autocomplete="username" maxlength="50"
                placeholder="Nama tampilan Anda" />
        </div>
        <div class="col-12">
            <x-form.input name="email" type="email" label="Email kampus" required
                :value="old('email')" autocomplete="email"
                placeholder="{{ '2310512345@'.config('siakam.campus_email_domain') }}" />
            <span class="form-text">Gunakan email mahasiswa resmi UPN Veteran Jakarta.</span>
        </div>
        <div class="col-12">
            <x-form.input name="password" type="password" label="Password" required
                autocomplete="new-password" data-password-toggle />
            <span class="form-text">Minimal 8 karakter.</span>
        </div>
        <div class="col-12">
            <x-form.input name="password_confirmation" type="password" label="Ulangi password" required
                autocomplete="new-password" data-password-toggle />
        </div>
        <div class="col-12">
            <x-button type="submit" class="w-100">Buat akun</x-button>
        </div>
    </div>
</form>

<p class="text-center mt-3 auth-switch">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
@endsection