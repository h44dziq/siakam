@php
    $u = auth()->user();
    $nav = match ($u->role) {
        'mahasiswa' => [
            ['mahasiswa.dashboard', 'Dashboard', 'dashboard', ['mahasiswa.dashboard']],
            ['mahasiswa.laporan.create', 'Buat Laporan', 'plus', ['mahasiswa.laporan.create']],
            ['mahasiswa.riwayat', 'Riwayat Laporan', 'list', ['mahasiswa.riwayat', 'laporan.show']],
            ['profil.edit', 'Profil', 'user', ['profil.*']],
        ],
        'pemimpin' => [
            ['pemimpin.dashboard', 'Dashboard', 'dashboard', ['pemimpin.dashboard']],
            ['pemimpin.prediksi', 'Prediksi', 'trend-up', ['pemimpin.prediksi']],
            ['pemimpin.rekapitulasi', 'Rekapitulasi', 'chart', ['pemimpin.rekapitulasi', 'laporan.show']],
            ['profil.edit', 'Profil', 'user', ['profil.*']],
        ],
        default => [
            ['admin.laporan.index', 'Laporan', 'inbox', ['admin.laporan.*', 'laporan.show']],
            ['admin.gedung.index', 'Data Fasilitas', 'building', ['admin.gedung.*', 'admin.ruangan.*', 'admin.kategori.*']],
            ['admin.users', 'Pengguna', 'users', ['admin.users*']],
            ['profil.edit', 'Profil', 'user', ['profil.*']],
        ],
    };
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
@include('layouts.head')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
<script>
    // Terapkan preferensi sidebar sebelum paint agar tidak berkedip.
    (function () {
        try {
            var saved = localStorage.getItem('siakam.sidebar');
            var compact = saved ? saved === 'compact' : window.matchMedia('(max-width: 1180px)').matches;
            if (compact) document.documentElement.classList.add('side-compact');
        } catch (e) {}
    })();
</script>
</head>
<body>
<a class="skip-link" href="#main">Lewati ke konten utama</a>
<div class="app" data-app>
    <div class="sidebar-scrim" data-nav-close></div>

    <aside class="sidebar" id="sidebar" aria-label="Navigasi utama">
        <div class="sidebar-head">
            <a class="brand" href="{{ route($u->homeRoute()) }}" aria-label="SIAKAM, FIK UPN Veteran Jakarta">
                <span class="brand-seal">
                    <img src="{{ asset('images/logo-upn.png') }}" alt="" width="40" height="40">
                </span>
                <span class="brand-text"><b>SIAKAM</b><small>FIK UPN Veteran Jakarta</small></span>
            </a>
            <button class="sidebar-close" type="button" data-nav-close aria-label="Tutup menu navigasi">
                <x-icon name="x" :size="18" />
            </button>
        </div>

        <nav class="side-nav">
            @foreach ($nav as [$route, $label, $icon, $patterns])
                <a class="side-link {{ request()->routeIs(...$patterns) ? 'on' : '' }}" href="{{ route($route) }}"
                   title="{{ $label }}"
                   @if (request()->routeIs(...$patterns)) aria-current="page" @endif>
                    <span class="side-icon"><x-icon :name="$icon" :size="18" /></span>
                    <span class="side-label">{{ $label }}</span>
                </a>
            @endforeach
        </nav>

        <div class="account" data-account>
            <button class="account-btn" type="button" data-account-toggle
                    aria-expanded="false" aria-haspopup="true" aria-controls="account-menu">
                <span class="avatar">{{ $u->initials() }}</span>
                <span class="account-meta">
                    <b>{{ $u->name }}</b>
                    <span>{{ $u->roleLabel() }}</span>
                </span>
                <span class="account-chevron"><x-icon name="chevron-down" :size="14" /></span>
            </button>
            <div class="account-menu" id="account-menu" hidden>
                <a class="account-item" href="{{ route('profil.edit') }}">
                    <x-icon name="user" :size="16" /> Profil
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="account-item" type="submit">
                        <x-icon name="logout" :size="16" /> Keluar
                    </button>
                </form>
            </div>
        </div>

        <button class="side-collapse" type="button" data-side-collapse aria-controls="sidebar"
                aria-expanded="true" aria-label="Ciutkan sidebar">
            <span class="side-collapse-arrow"><x-icon name="chevron-left" :size="15" /></span>
        </button>
    </aside>

    <div class="shell">
        <header class="topbar">
            <div class="topbar-inner">
                <button class="nav-toggle" type="button" data-nav-toggle aria-controls="sidebar" aria-expanded="false" aria-label="Buka menu navigasi">
                    <x-icon name="menu" :size="19" />
                </button>
                <span class="topbar-context"><x-icon name="map-pin" :size="13" /> FIK UPN Veteran Jakarta</span>
                <div class="topbar-meta">
                    <span class="topbar-date"><x-icon name="calendar" :size="13" />{{ now()->translatedFormat('d M Y') }}</span>
                </div>
            </div>
        </header>

        <div class="main">
            <main class="page" id="main">
                @if (session('ok'))
                    <div class="alert alert-ok" role="status">{{ session('ok') }}</div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-err" role="alert">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @yield('content')
            </main>

            <p class="app-foot">© {{ now()->year }} SIAKAM · FIK UPN “Veteran” Jakarta · Kampus Pondok Labu, Jakarta Selatan</p>
        </div>
    </div>
</div>
</body>
</html>