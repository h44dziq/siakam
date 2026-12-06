<nav class="tabs" aria-label="Data fasilitas">
    <a class="tab {{ request()->routeIs('admin.gedung.*') ? 'on' : '' }}" href="{{ route('admin.gedung.index') }}">
        <x-icon name="building" :size="15" /> Gedung
    </a>
    <a class="tab {{ request()->routeIs('admin.ruangan.*') ? 'on' : '' }}" href="{{ route('admin.ruangan.index') }}">
        <x-icon name="door" :size="15" /> Ruangan
    </a>
    <a class="tab {{ request()->routeIs('admin.kategori.*') ? 'on' : '' }}" href="{{ route('admin.kategori.index') }}">
        <x-icon name="tag" :size="15" /> Kategori
    </a>
</nav>
