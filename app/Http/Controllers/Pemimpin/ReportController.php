<?php

namespace App\Http\Controllers\Pemimpin;

use App\Http\Controllers\Controller;
use App\Models\Building;
use App\Models\Category;
use App\Models\Report;
use App\Models\Room;
use App\Models\User;
use App\Support\ReportCsv;
use App\Support\ReportForecast;
use App\Support\ReportStats;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    private const FILTERS = ['q', 'status', 'sort', 'from', 'to', 'month', 'year', 'building_id', 'floor', 'room_id', 'category_id'];

    /** Dashboard eksekutif: ringkasan singkat kondisi fasilitas tahun terpilih. */
    public function dashboard(Request $request)
    {
        $year = $request->integer('year') ?: now()->year;
        $base = ReportStats::period(null, $year);
        $stats = ReportStats::statuses($base);

        $now = now();
        $prev = $now->copy()->subMonth();
        $currentCount = Report::whereYear('created_at', $now->year)->whereMonth('created_at', $now->month)->count();
        $previousCount = Report::whereYear('created_at', $prev->year)->whereMonth('created_at', $prev->month)->count();
        $growth = $previousCount
            ? (int) round(($currentCount - $previousCount) / $previousCount * 100)
            : ($currentCount ? 100 : 0);

        $userCounts = User::selectRaw('role, count(*) as total')
            ->where('is_active', true)
            ->groupBy('role')
            ->pluck('total', 'role');

        return view('pemimpin.dashboard', [
            'stats' => $stats,
            'completion' => $stats['total'] ? (int) round($stats['resolved'] / $stats['total'] * 100) : 0,
            'avgHours' => ReportStats::avgResolutionHours($base),
            'trend' => ReportStats::trend($year),
            'attention' => ReportStats::attention($base, 5),
            'currentCount' => $currentCount,
            'previousCount' => $previousCount,
            'growth' => $growth,
            'year' => $year,
            'years' => range(now()->year, now()->year - 3),
            'userCounts' => $userCounts,
        ]);
    }

    /** Rekapitulasi rinci: filter, ringkasan, sebaran, dan tabel laporan. */
    public function rekapitulasi(Request $request)
    {
        $f = $request->only(self::FILTERS);
        $recapBase = Report::query()->filter(array_intersect_key($f, array_flip(
            ['q', 'from', 'to', 'month', 'year', 'building_id', 'floor', 'room_id', 'category_id']
        )));

        return view('pemimpin.rekapitulasi', [
            'reports' => (clone $recapBase)->filter(['status' => $f['status'] ?? null])
                ->when(($f['sort'] ?? 'latest') === 'oldest', fn ($q) => $q->oldest(), fn ($q) => $q->latest())
                ->with(['room.building', 'category', 'user'])
                ->paginate(12)->withQueryString(),
            'recapStats' => ReportStats::statuses($recapBase),
            'avgHours' => ReportStats::avgResolutionHours($recapBase),
            'byCategory' => ReportStats::byCategory($recapBase, 8),
            'byBuilding' => ReportStats::byBuilding($recapBase, 8),
            'topRooms' => ReportStats::topRooms($recapBase, 8),
            'f' => $f,
            'years' => range(now()->year, now()->year - 3),
            'buildings' => Building::selectable()->orderBy('name')->get(),
            'floors' => Room::inOfficialBuildings()->whereNotNull('floor')->distinct()->orderBy('floor')->pluck('floor'),
            'rooms' => Room::inOfficialBuildings()->with('building')->whereNotNull('floor')->orderBy('name')->get(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    /** Prediksi jumlah laporan masuk per bulan memakai regresi linear sederhana. */
    public function forecast(Request $request)
    {
        $years = range(now()->year, now()->year - 3);
        $year = $request->integer('year');
        if (! in_array($year, $years, true)) {
            $year = now()->year;
        }

        return view('pemimpin.prediksi', [
            'year' => $year,
            'years' => $years,
            'forecast' => ReportForecast::monthly($year),
        ]);
    }

    public function export(Request $request)
    {
        return ReportCsv::download(Report::query()->filter($request->only(self::FILTERS)));
    }
}
