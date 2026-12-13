@props([
    'counts' => [],
    'title' => 'Akun aktif',
    'variant' => 'default',
])

@php
    $items = [
        ['label' => 'Mahasiswa', 'value' => (int) ($counts['mahasiswa'] ?? 0), 'color' => 'var(--primary)'],
        ['label' => 'Admin', 'value' => (int) ($counts['admin'] ?? 0), 'color' => 'var(--accent)'],
        ['label' => 'Pemimpin', 'value' => (int) ($counts['pemimpin'] ?? 0), 'color' => 'var(--info)'],
    ];
    $total = array_sum(array_column($items, 'value'));
@endphp

@if ($total > 0)
    @if ($variant === 'compact')
        <div {{ $attributes->merge(['class' => 'card account-panel']) }}>
            <div class="card-head">
                <h3 class="card-title">
                    <span class="card-title-icon"><x-icon name="users" :size="16" /></span>
                    {{ $title }}
                </h3>
            </div>
            <div class="card-body">
                <div class="account-total">{{ $total }}</div>
                <ul class="account-list">
                    @foreach ($items as $item)
                        <li>
                            <span>{{ $item['label'] }}</span>
                            <b>{{ $item['value'] }}</b>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    @else
        <div {{ $attributes->merge(['class' => 'card']) }}>
            <div class="card-head">
                <h3 class="card-title">{{ $title }}</h3>
                <span class="muted">{{ $total }} akun</span>
            </div>
            <div class="card-body">
                <div class="role-bar" role="img"
                     aria-label="{{ collect($items)->map(fn ($i) => $i['label'].' '.$i['value'])->implode(', ') }}">
                    @foreach ($items as $item)
                        @if ($item['value'] > 0)
                            <span style="flex: {{ $item['value'] }}; background: {{ $item['color'] }}"></span>
                        @endif
                    @endforeach
                </div>

                <ul class="role-list">
                    @foreach ($items as $item)
                        <li>
                            <i class="role-dot" style="background: {{ $item['color'] }}"></i>
                            <span class="role-name">{{ $item['label'] }}</span>
                            <b class="role-count">{{ $item['value'] }}</b>
                            <span class="role-pct">{{ round($item['value'] / $total * 100) }}%</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif
@endif
