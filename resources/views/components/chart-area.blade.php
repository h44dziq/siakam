@props([
    'labels' => [],
    'series' => [],
    'height' => 240,
    'ticks' => 4,
    'area' => true,
    'dots' => true,
    'partial' => null,
    'legend' => true,
])

@php
    $w = 760;
    $h = (int) $height;
    $padL = 44;
    $padR = 16;
    $padT = 18;
    $padB = 30;
    $innerW = $w - $padL - $padR;
    $innerH = $h - $padT - $padB;
    $values = collect($series)->flatMap(fn ($s) => $s['data'] ?? [])->all();
    $max = max(1, $values ? max($values) : 1);
    $count = max(count($labels), 2);
    $xAt = fn (int $i) => $padL + ($i * $innerW / max($count - 1, 1));
    $yAt = fn ($v) => $padT + $innerH - ((float) $v / $max * $innerH);
    $ticks = max(1, (int) $ticks);
    $partial = is_numeric($partial) ? max(0, min((int) $partial, count($labels) - 1)) : null;
@endphp

<div class="chart">
    <svg viewBox="0 0 {{ $w }} {{ $h }}" preserveAspectRatio="xMidYMid meet" role="img" aria-label="Grafik tren laporan">
        @for ($t = 0; $t <= $ticks; $t++)
            @php $gridY = $padT + $innerH - ($t / $ticks * $innerH); @endphp
            <line x1="{{ $padL }}" x2="{{ $w - $padR }}" y1="{{ $gridY }}" y2="{{ $gridY }}" class="chart-grid" />
            <text x="{{ $padL - 10 }}" y="{{ $gridY + 4 }}" class="chart-axis" text-anchor="end">{{ (int) round($max * $t / $ticks) }}</text>
        @endfor

        @if (count($labels))
            @foreach ($series as $s)
                @php
                    $points = collect($s['data'] ?? [])->map(fn ($v, $i) => [$xAt($i), $yAt($v)]);
                    $line = $points->map(fn ($p, $i) => ($i === 0 ? 'M' : 'L').round($p[0], 1).' '.round($p[1], 1))->implode(' ');
                    $areaPath = $line.' L'.round($xAt(count($labels) - 1), 1).' '.($padT + $innerH)
                        .' L'.round($xAt(0), 1).' '.($padT + $innerH).' Z';
                    $color = $s['color'] ?? 'var(--primary)';
                    $solidEnd = $partial !== null && $partial > 0 ? $partial - 1 : count($labels) - 1;
                    $solidLine = $points->take($solidEnd + 1)
                        ->map(fn ($p, $i) => ($i === 0 ? 'M' : 'L').round($p[0], 1).' '.round($p[1], 1))
                        ->implode(' ');
                    $last = $points->last();
                    $dashFrom = $partial !== null && $partial > 0 ? $points[$partial - 1] : null;
                    $dashTo = $partial !== null && $partial > 0 ? $points[$partial] : null;
                @endphp
                @if ($area)
                    <path d="{{ $areaPath }}" fill="{{ $color }}" class="chart-area" />
                @endif
                <path d="{{ $solidLine }}" fill="none" stroke="{{ $color }}" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
                @if ($dashFrom && $dashTo)
                    <line x1="{{ round($dashFrom[0], 1) }}" y1="{{ round($dashFrom[1], 1) }}"
                          x2="{{ round($dashTo[0], 1) }}" y2="{{ round($dashTo[1], 1) }}"
                          stroke="{{ $color }}" stroke-width="2.5" stroke-linecap="round" stroke-dasharray="5 5" />
                @endif
                @if ($dots)
                    @foreach ($points->take($solidEnd + 1) as $p)
                        <circle cx="{{ $p[0] }}" cy="{{ $p[1] }}" r="3" fill="var(--surface)" stroke="{{ $color }}" stroke-width="2" />
                    @endforeach
                    @if ($dashTo)
                        <circle cx="{{ $last[0] }}" cy="{{ $last[1] }}" r="3" fill="var(--surface)" stroke="{{ $color }}" stroke-width="2" stroke-dasharray="2 2" />
                    @endif
                @endif
            @endforeach

            @foreach ($labels as $i => $label)
                <text x="{{ $xAt($i) }}" y="{{ $h - 8 }}" class="chart-axis" text-anchor="middle">{{ $label }}</text>
            @endforeach
        @endif
    </svg>

    @if ($legend)
        <div class="chart-legend">
            @foreach ($series as $s)
                <span><i style="background: {{ $s['color'] ?? 'var(--primary)' }}"></i>{{ $s['name'] ?? '' }}</span>
            @endforeach
        </div>
    @endif
</div>
