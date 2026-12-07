<!DOCTYPE html>
<html lang="id">
<head>
@include('layouts.head')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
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
            <span class="auth-kicker"><x-icon name="spark" :size="13" /> Fakultas Ilmu Komputer</span>
            <h1>Fasilitas kampus yang bermasalah, kini terlacak sampai tuntas.</h1>
            <p>Laporkan kerusakan dan pemborosan listrik dalam satu alur yang jelas — dari laporan mahasiswa, penanganan admin, hingga evaluasi pimpinan.</p>

            <ol class="auth-flow">
                <li>
                    <span class="num">1</span>
                    <div><b>Laporkan</b><span>Pilih gedung, ruangan, kategori, dan lampirkan foto bukti.</span></div>
                </li>
                <li>
                    <span class="num">2</span>
                    <div><b>Ditangani</b><span>Admin memverifikasi dan mencatat setiap tindakan penanganan.</span></div>
                </li>
                <li>
                    <span class="num">3</span>
                    <div><b>Dievaluasi</b><span>Pimpinan memantau tren, kinerja, dan area yang perlu perhatian.</span></div>
                </li>
            </ol>
        </div>
    </section>

    <section class="auth-form">
        <div class="auth-card">
            @yield('content')
        </div>
    </section>
</div>
