<!DOCTYPE html>
<html lang="id">
<head>
@include('layouts.head')
</head>
<body>
<div class="auth">
    <section class="auth-visual">
        <a class="auth-brand" href="{{ route('login') }}">
            <span class="brand-seal">
                <img src="{{ asset('images/logo-upn.png') }}" alt="" width="36" height="36">
            </span>
            <span class="brand-text"><b>SIAKAM</b><small>FIK UPN Veteran Jakarta</small></span>
        </a>

        <div class="auth-copy">
            <h1>Pelaporan sarana kampus, terpantau jelas hingga tuntas.</h1>
            <p>Laporkan kendala fasilitas kampus  dalam satu alur yang jelas.</p>

           
        </div>
    </section>

    <section class="auth-form">
        <div class="auth-card">
            @yield('content')
        </div>
    </section>
</div>
</body>
</html>
