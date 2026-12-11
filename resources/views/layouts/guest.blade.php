<!DOCTYPE html>
<html lang="id">
<head>
@include('layouts.head')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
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
