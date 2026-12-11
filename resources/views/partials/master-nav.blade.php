<nav class="tabs" aria-label="Data fasilitas">
    <a class="tab {{ request()->routeIs('admin.gedung.*') ? 'on' : '' }}" href="{{ route('admin.gedung.index') }}">
        Gedung
    </a>
    <a class="tab {{ request()->routeIs('admin.ruangan.*') ? 'on' : '' }}" href="{{ route('admin.ruangan.index') }}">
    Ruangan
    </a>
    <a class="tab {{ request()->routeIs('admin.kategori.*') ? 'on' : '' }}" href="{{ route('admin.kategori.index') }}">
        Kategori
    </a>
</nav>
