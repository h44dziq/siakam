@props([
    'title' => null,
    'sub' => null,
])

<div {{ $attributes->class(['card']) }}>
    @if ($title || isset($header))
        <div class="card-head">
            <div>
                @if ($title)
                    <h3 class="card-title">{{ $title }}</h3>
                @endif
                @if ($sub)
                    <p class="card-sub">{{ $sub }}</p>
                @endif
                {{ $header ?? '' }}
            </div>
            @isset($actions)
                <div>{{ $actions }}</div>
            @endisset
        </div>
    @endif

    <div class="card-body">
        {{ $slot }}
    </div>

    @isset($footer)
        <div class="card-foot">{{ $footer }}</div>
    @endisset
</div>
