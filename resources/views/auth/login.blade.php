@extends('layouts.guest')
@section('title', 'Masuk')

@section('content')
<span class="kicker">Portal SIAKAM</span>
<h2>Selamat datang kembali</h2>
<p>Masuk untuk memantau laporan fasilitas kampus.</p>

@if ($errors->any())
    <div class="alert alert-err" role="alert">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ route('login') }}">
    @csrf
    <div class="field">
        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
               autocomplete="username" placeholder="nama@mahasiswa.upnvj.ac.id">
    </div>
    <div class="field">
        <label for="password">Password</label>
        <div class="pw-field">
            <input id="password" type="password" name="password" required autocomplete="current-password" placeholder="••••••••">
            <button class="pw-toggle" type="button" data-password-hold="password"
                    aria-controls="password" aria-pressed="false" aria-label="Tahan untuk menampilkan password">
                <span class="pw-eye"><x-icon name="eye" :size="18" /></span>
                <span class="pw-eye-off"><x-icon name="eye-off" :size="18" /></span>
            </button>
        </div>
    </div>
    <label class="check"><input type="checkbox" name="remember" value="1"> Ingat saya di perangkat ini</label>
    <button class="btn btn-primary btn-block">Masuk</button>
</form>

<p class="auth-switch">Mahasiswa belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a></p>
@endsection
