@extends('layouts.guest')
@section('title', 'Masuk')

@section('content')
<div class="text-center mb-4">
    <span class="kicker">Portal SIAKAM</span>
    <h2>Selamat datang kembali</h2>
    <p class="text-muted">Masuk untuk memantau laporan fasilitas kampus.</p>
</div>

@if ($errors->any())
    <x-alert type="danger">{{ $errors->first() }}</x-alert>
@endif

<form method="POST" action="{{ route('login') }}" class="needs-validation" novalidate>
    @csrf
    <div class="row g-3">
        <div class="col-12">
            <x-form.input name="email" type="email" label="Email" required autofocus
                :value="old('email')" autocomplete="username"
                placeholder="nama@mahasiswa.upnvj.ac.id" />
        </div>
        <div class="col-12">
            <x-form.input name="password" type="password" label="Password" required
                autocomplete="current-password" placeholder="••••••••"
                data-password-toggle />
        </div>
        <div class="col-12">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" value="1" id="remember">
                <label class="form-check-label" for="remember">Ingat saya di perangkat ini</label>
            </div>
        </div>
        <div class="col-12">
            <x-button type="submit" class="w-100">Masuk</x-button>
        </div>
    </div>
</form>

<p class="text-center mt-3 auth-switch">Mahasiswa belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a></p>
@endsection