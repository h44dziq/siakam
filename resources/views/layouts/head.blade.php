<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'SIAKAM') · SIAKAM</title>
<meta name="description" content="SIAKAM — Sistem Informasi Pelaporan Fasilitas Kampus.">
<link rel="icon" type="image/png" sizes="150x150" href="{{ asset('images/logo-upn1.png') }}">
<link rel="apple-touch-icon" href="{{ asset('images/logo-upn.png') }}">
<link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
@vite(['resources/scss/app.scss', 'resources/js/app.js'])
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
