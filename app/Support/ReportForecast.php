<?php

namespace App\Support;

use App\Models\Report;
use Illuminate\Support\Carbon;

/**
 * Prediksi jumlah laporan masuk per bulan dengan regresi linear sederhana.
 *
 * Model memakai dua tahun data: tahun yang dipilih dan tahun sebelumnya
 * (24 titik bila tahun sebelumnya punya laporan). x = urutan bulan (1..24),
 * y = jumlah laporan pada bulan tersebut.
 * y' = a + b x
 * b  = (n Σxy - Σx Σy) / (n Σx² - (Σx)²)
 * a  = (Σy - b Σx) / n
 *
 * Ukuran galat yang dipakai: MAE (rata-rata selisih absolut) dan
 * MAPE (rata-rata persentase selisih absolut terhadap nilai aktual).
 */
class ReportForecast
{
    public const FORECAST_MONTHS = 3;

    /**
     * @return array{
     *     year:int,
     *     history_year:?int,
     *     labels:array<int,string>,
     *     actual:array<int,int>,
     *     predicted:array<int,float>,
     *     rows:array<int,array<string,mixed>>,
     *     forecast:array<int,array{label:string,label_short:string,value:float}>,
     *     mae:float,
     *     mape:?float,
     *     slope:float,
     *     intercept:float,
     *     sums:array{n:int,x:int,y:int,xy:int,x2:int,denominator:int},
     *     total:int,
     *     average:float,
     *     peak:?array{label:string,value:int},
     *     has_data:bool
     * }
     */
    public static function monthly(int $year): array
    {
        $timezone = config('app.timezone');
        $previousYear = $year - 1;

        $previous = array_fill(0, 12, 0);
        $current = array_fill(0, 12, 0);

        foreach (Report::whereYear('created_at', $previousYear)->pluck('created_at') as $date) {
            $previous[$date->month - 1]++;
        }
        foreach (Report::whereYear('created_at', $year)->pluck('created_at') as $date) {
            $current[$date->month - 1]++;
        }

        // Tahun sebelumnya hanya dipakai bila memang ada laporannya, agar tahun
        // tanpa data tidak menarik garis regresi ke angka nol.
        $hasHistory = array_sum($previous) > 0;
        $counts = $hasHistory ? array_merge($previous, $current) : $current;
        $firstYear = $hasHistory ? $previousYear : $year;

        $labels = [];
        foreach (array_keys($counts) as $index) {
            $date = Carbon::create($firstYear, 1, 1, 0, 0, 0, $timezone)
                ->addMonthsNoOverflow($index);
            $labels[] = $date->translatedFormat('M y');
        }

        $n = count($counts);
        $sumX = 0;
        $sumY = 0;
        $sumXy = 0;
        $sumX2 = 0;

        foreach ($counts as $index => $value) {
            $x = $index + 1;
            $sumX += $x;
            $sumY += $value;
            $sumXy += $x * $value;
            $sumX2 += $x * $x;
        }

        $denominator = $n * $sumX2 - $sumX ** 2;
        $slope = $denominator !== 0
            ? ($n * $sumXy - $sumX * $sumY) / $denominator
            : 0.0;
        $intercept = ($sumY - $slope * $sumX) / $n;

        $rows = [];
        $absoluteErrors = [];
        $apeValues = [];

        foreach ($counts as $index => $actual) {
            $x = $index + 1;
            $predicted = $intercept + $slope * $x;
            $error = $actual - $predicted;
            $ape = $actual > 0 ? abs($error) / $actual * 100 : null;

            $rows[] = [
                'month' => $index % 12 + 1,
                'label' => $labels[$index],
                'x' => $x,
                'actual' => $actual,
                'predicted' => round($predicted, 2),
                'error' => round($error, 2),
                'absolute_error' => round(abs($error), 2),
                'ape' => $ape === null ? null : round($ape, 2),
            ];

            $absoluteErrors[] = abs($error);

            if ($ape !== null) {
                $apeValues[] = $ape;
            }
        }

        $mae = array_sum($absoluteErrors) / $n;
        $mape = $apeValues === [] ? null : array_sum($apeValues) / count($apeValues);

        $forecastStart = Carbon::create($firstYear, 1, 1, 0, 0, 0, $timezone);
        $forecast = [];
        for ($offset = 1; $offset <= self::FORECAST_MONTHS; $offset++) {
            $x = $n + $offset;
            $date = $forecastStart->copy()->addMonthsNoOverflow($x - 1);

            $forecast[] = [
                'label' => $date->translatedFormat('M Y'),
                'label_short' => $date->translatedFormat('M y'),
                'value' => max(0.0, round($intercept + $slope * $x, 2)),
            ];
        }

        $total = array_sum($current);
        $peakMonth = null;
        $peakValue = 0;
        foreach ($current as $index => $value) {
            if ($value > $peakValue) {
                $peakMonth = $index + 1;
                $peakValue = $value;
            }
        }

        return [
            'year' => $year,
            'history_year' => $hasHistory ? $previousYear : null,
            'labels' => $labels,
            'actual' => array_values($counts),
            'predicted' => array_map(fn (array $row) => $row['predicted'], $rows),
            'rows' => $rows,
            'forecast' => $forecast,
            'mae' => round($mae, 2),
            'mape' => $mape === null ? null : round($mape, 2),
            'slope' => round($slope, 3),
            'intercept' => round($intercept, 3),
            'sums' => [
                'n' => $n,
                'x' => $sumX,
                'y' => $sumY,
                'xy' => $sumXy,
                'x2' => $sumX2,
                'denominator' => $denominator,
            ],
            'total' => $total,
            'average' => round($total / 12, 2),
            'peak' => $peakMonth === null ? null : [
                'label' => ReportStats::MONTHS[$peakMonth],
                'value' => $peakValue,
            ],
            'has_data' => $total > 0,
        ];
    }
}
