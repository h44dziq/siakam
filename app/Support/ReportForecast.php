<?php

namespace App\Support;

use App\Models\Report;
use Illuminate\Support\Carbon;

/**
 * Prediksi jumlah laporan masuk per bulan dengan regresi linear sederhana.
 *
 * x = urutan bulan (1..12), y = jumlah laporan pada bulan tersebut.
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
     *     labels:array<int,string>,
     *     actual:array<int,int>,
     *     predicted:array<int,float>,
     *     rows:array<int,array<string,mixed>>,
     *     forecast:array<int,array{label:string,value:float}>,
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
        $counts = array_fill(1, 12, 0);

        foreach (Report::whereYear('created_at', $year)->pluck('created_at') as $date) {
            $counts[$date->month]++;
        }

        $n = count($counts);
        $sumX = 0;
        $sumY = 0;
        $sumXy = 0;
        $sumX2 = 0;

        foreach ($counts as $month => $value) {
            $sumX += $month;
            $sumY += $value;
            $sumXy += $month * $value;
            $sumX2 += $month * $month;
        }

        $denominator = $n * $sumX2 - $sumX ** 2;
        $slope = $denominator !== 0
            ? ($n * $sumXy - $sumX * $sumY) / $denominator
            : 0.0;
        $intercept = ($sumY - $slope * $sumX) / $n;

        $rows = [];
        $absoluteErrors = [];
        $apeValues = [];

        foreach ($counts as $month => $actual) {
            $predicted = $intercept + $slope * $month;
            $error = $actual - $predicted;
            $ape = $actual > 0 ? abs($error) / $actual * 100 : null;

            $rows[] = [
                'month' => $month,
                'label' => ReportStats::MONTHS[$month],
                'x' => $month,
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

        $forecast = [];
        for ($offset = 1; $offset <= self::FORECAST_MONTHS; $offset++) {
            $x = $n + $offset;
            $date = Carbon::create($year, 1, 1, 0, 0, 0, config('app.timezone'))
                ->addMonthsNoOverflow($x - 1);

            $forecast[] = [
                'label' => $date->translatedFormat('M Y'),
                'value' => max(0.0, round($intercept + $slope * $x, 2)),
            ];
        }

        $peakMonth = null;
        $peakValue = 0;
        foreach ($counts as $month => $value) {
            if ($value > $peakValue) {
                $peakMonth = $month;
                $peakValue = $value;
            }
        }

        return [
            'year' => $year,
            'labels' => array_values(ReportStats::MONTHS),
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
            'total' => $sumY,
            'average' => round($sumY / $n, 2),
            'peak' => $peakMonth === null ? null : [
                'label' => ReportStats::MONTHS[$peakMonth],
                'value' => $peakValue,
            ],
            'has_data' => $sumY > 0,
        ];
    }
}
