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
    // Grafik 24 bulan (dua tahun) diberi label tiap kuartal agar tidak bertumpuk.
    $labelStep = count($labels) > 12 ? (int) ceil(count($labels) / 8) : 1;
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
                    $color = $s['color'] ?? 'var(--primary)';
                    $dashed = (bool) ($s['dashed'] ?? false);
                    $dashedFrom = isset($s['dashed_from']) ? max(1, (int) $s['dashed_from']) : null;

                    $solidPoints = $points;
                    $dashedPoints = collect();
                    if ($partial !== null && $partial > 0) {
                        $solidPoints = $points->take($partial);
                        $dashedPoints = $points->slice($partial - 1, 2);
                    } elseif ($dashedFrom !== null && $dashedFrom < $points->count()) {
                        $solidPoints = $points->take($dashedFrom);
                        $dashedPoints = $points->slice($dashedFrom - 1);
                    }

                    $pathOf = fn ($collection) => collect($collection)->values()
                        ->map(fn ($point, $i) => ($i === 0 ? 'M' : 'L').round($point[0], 1).' '.round($point[1], 1))
                        ->implode(' ');

                    $areaPath = null;
                    if ($points->isNotEmpty()) {
                        $areaPath = $pathOf($points)
                            .' L'.round($points->last()[0], 1).' '.($padT + $innerH)
                            .' L'.round($points->first()[0], 1).' '.($padT + $innerH).' Z';
                    }
                @endphp
                @if ($area && $areaPath)
                    <path d="{{ $areaPath }}" fill="{{ $color }}" class="chart-area" />
                @endif
                <path d="{{ $pathOf($solidPoints) }}" fill="none" stroke="{{ $color }}" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" @if ($dashed) stroke-dasharray="6 5" @endif />
                @if ($dashedPoints->isNotEmpty())
                    <path d="{{ $pathOf($dashedPoints) }}" fill="none" stroke="{{ $color }}" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" stroke-dasharray="6 5" />
                @endif
                @if ($dots)
                    @foreach ($solidPoints as $p)
                        <circle cx="{{ $p[0] }}" cy="{{ $p[1] }}" r="3" fill="var(--surface)" stroke="{{ $color }}" stroke-width="2" />
                    @endforeach
                    @if ($dashedFrom !== null)
                        @foreach ($dashedPoints->slice(1) as $p)
                            <circle cx="{{ $p[0] }}" cy="{{ $p[1] }}" r="3" fill="var(--surface)" stroke="{{ $color }}" stroke-width="2" stroke-dasharray="2 2" />
                        @endforeach
                    @endif
                @endif
            @endforeach

            @php
                $lastLabelIndex = count($labels) - 1;
                $lastStepIndex = intdiv($lastLabelIndex, $labelStep) * $labelStep;
            @endphp
            @foreach ($labels as $i => $label)
                @if ($i % $labelStep === 0 || ($i === $lastLabelIndex && $lastLabelIndex - $lastStepIndex >= 2))
                    <text x="{{ $xAt($i) }}" y="{{ $h - 8 }}" class="chart-axis" text-anchor="middle">{{ $label }}</text>
                @endif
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
