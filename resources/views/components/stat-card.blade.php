@props(['label', 'value', 'hint' => null, 'tone' => null, 'icon' => null])

<div {{ $attributes->class(['stat-card', 'tone-'.$tone => $tone, 'has-icon' => $icon]) }}>
    <span>
        @if ($icon)
            <x-icon :name="$icon" :size="17" />
        @endif
        {{ $label }}
    </span>
    <b>{{ $value }}</b>
    @if ($hint)<small>{{ $hint }}</small>@endif
</div>
