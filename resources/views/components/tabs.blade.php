@props([
    'tabs' => [],
    'active' => null,
    'variant' => 'default', // default, status
])

@php
    $activeTab = $active ?? ($tabs[0]['key'] ?? null);
    $isStatus = $variant === 'status';
@endphp

<nav {{ $attributes->class(['tabs', 'status-tabs' => $isStatus]) }} aria-label="{{ $attributes->get('aria-label', 'Tab navigasi') }}">
    @foreach ($tabs as $tab)
        @php
            $isActive = $tab['key'] === $activeTab;
            $tabClass = ($isStatus ? 'status-tab' : 'tab')
                . ($isActive ? ' on' : '')
                . (! empty($tab['tone']) ? ' tone-'.$tab['tone'] : '');
        @endphp
        <a class="{{ $tabClass }}" href="{{ $tab['href'] }}" @if ($isActive) aria-current="page" @endif>
            {{ $tab['label'] }}
            @if (isset($tab['count']))
                <span class="{{ $isStatus ? 'tab-count' : 'count-pill' }}">{{ $tab['count'] }}</span>
            @endif
        </a>
    @endforeach
</nav>
