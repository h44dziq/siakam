<?php

namespace App\Http\Controllers\Pemimpin;

use App\Http\Controllers\Controller;
use App\Models\Building;
use App\Models\Category;
use App\Models\Report;
use App\Models\ReportStatusHistory;
use App\Models\Room;
use App\Support\ReportCsv;
use App\Support\ReportStats;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    private const FILTERS = ['q', 'status', 'sort', 'from', 'to', 'month', 'year', 'building_id', 'floor', 'room_id', 'category_id'];

    /**
     * Satu halaman Monitoring: kondisi terkini, analisis tren, dan rekapitulasi.
     * Semua angka dihitung dari database; tidak ada data contoh.
     */
    public function monitoring(Request $request)
    {
        $year = $request->integer('year') ?: now()->year;
        $base = ReportStats::period(null, $year);
        $stats = ReportStats::statuses($base);
        $completion = $stats['total'] ? (int) round($stats['resolved'] / $stats['total'] * 100) : 0;

        // Perbandingan bulan berjalan dengan bulan sebelumnya.
        $now = now();
        $prev = $now->copy()->subMonth();
        $currentCount = Report::whereYear('created_at', $now->year)->whereMonth('created_at', $now->month)->count();
        $previousCount = Report::whereYear('created_at', $prev->year)->whereMonth('created_at', $prev->month)->count();
        $growth = $previousCount
            ? (int) round(($currentCount - $previousCount) / $previousCount * 100)
            : ($currentCount ? 100 : 0);

        // Rekapitulasi memakai filter sendiri agar analisis tahunan tidak ikut berubah.
        $f = $request->only(self::FILTERS);
        $recapBase = Report::query()->filter(array_intersect_key($f, array_flip(
            ['q', 'from', 'to', 'month', 'year', 'building_id', 'floor', 'room_id', 'category_id']
        )));

        return view('pemimpin.monitoring', [
            'reports' => (clone $recapBase)->filter(['status' => $f['status'] ?? null])
                ->when(($f['sort'] ?? 'latest') === 'oldest', fn ($q) => $q->oldest(), fn ($q) => $q->latest())
                ->with(['room.building', 'category', 'user'])
                ->paginate(12)->withQueryString(),
            'recapStats' => ReportStats::statuses($recapBase),
            'stats' => $stats,
            'completion' => $completion,
            'avgHours' => ReportStats::avgResolutionHours($base),
            'trend' => ReportStats::trend($year),
            'byCategory' => ReportStats::byCategory($base, 8),
            'byBuilding' => ReportStats::byBuilding($base, 8),
            'topRooms' => ReportStats::topRooms($base, 8),
            'attention' => ReportStats::attention($base, 5),
            'activity' => ReportStatusHistory::with(['author', 'report.category'])->latest()->limit(5)->get(),
            'currentCount' => $currentCount,
            'previousCount' => $previousCount,
            'growth' => $growth,
            'f' => $f,
            'year' => $year,
            'years' => range(now()->year, now()->year - 3),
            'buildings' => Building::selectable()->orderBy('name')->get(),
            'floors' => Room::inOfficialBuildings()->whereNotNull('floor')->distinct()->orderBy('floor')->pluck('floor'),
            'rooms' => Room::inOfficialBuildings()->with('building')->whereNotNull('floor')->orderBy('name')->get(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function export(Request $request)
    {
        return ReportCsv::download(Report::query()->filter($request->only(self::FILTERS)));
    }
}
