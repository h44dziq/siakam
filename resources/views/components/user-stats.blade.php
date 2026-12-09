@props([
    'counts' => [],
    'title' => 'Pengguna aktif',
    'sub' => 'Jumlah akun aktif per peran pada sistem.',
])

@php
    $mahasiswa = (int) ($counts['mahasiswa'] ?? 0);
    $admin = (int) ($counts['admin'] ?? 0);
    $pemimpin = (int) ($counts['pemimpin'] ?? 0);
    $total = $mahasiswa + $admin + $pemimpin;

    $items = [
        ['label' => 'Mahasiswa', 'hint' => 'Pelapor', 'value' => $mahasiswa, 'tone' => 'info', 'icon' => 'users'],
        ['label' => 'Admin', 'hint' => 'Petugas & verifikator', 'value' => $admin, 'tone' => 'warn', 'icon' => 'shield'],
        ['label' => 'Pemimpin', 'hint' => 'Pengawas', 'value' => $pemimpin, 'tone' => 'success', 'icon' => 'chart'],
    ];
@endphp

@if ($total > 0)
    <div {{ $attributes->merge(['class' => 'card']) }}>
        <div class="card-head">
            <div>
                <h3 class="card-title">{{ $title }}</h3>
                <p class="card-sub">{{ $sub }}</p>
            </div>
            <span class="count-pill">{{ $total }} total</span>
        </div>
        <div class="card-body">
            <div class="user-stats">
                @foreach ($items as $item)
                    <div class="user-stat tone-{{ $item['tone'] }}">
                        <span class="user-stat-icon"><x-icon :name="$item['icon']" :size="18" /></span>
                        <span class="user-stat-body">
                            <span class="user-stat-label">{{ $item['label'] }}</span>
                            <span class="user-stat-hint">{{ $item['hint'] }}</span>
                        </span>
                        <b class="user-stat-value">{{ $item['value'] }}</b>
                    </div>
                @endforeach

                <div class="user-stat is-total">
                    <span class="user-stat-icon"><x-icon name="activity" :size="18" /></span>
                    <span class="user-stat-body">
                        <span class="user-stat-label">Total</span>
                        <span class="user-stat-hint">Seluruh pengguna</span>
                    </span>
                    <b class="user-stat-value">{{ $total }}</b>
                </div>
            </div>
        </div>
    </div>
@endif
