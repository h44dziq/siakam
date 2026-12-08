<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Building;
use App\Models\Category;
use App\Models\Report;
use App\Models\Room;
use App\Support\ReportCsv;
use App\Support\ReportStats;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ReportController extends Controller
{
    private const FILTERS = ['q', 'status', 'sort', 'from', 'to', 'month', 'year', 'building_id', 'floor', 'room_id', 'category_id'];

    /** Satu halaman untuk ringkasan, pencarian, pengelolaan, dan rekap laporan. */
    public function index(Request $request)
    {
        $f = $request->only(self::FILTERS);

        // Ringkasan mengikuti semua filter kecuali status, agar jumlah per status konsisten.
        $summaryFilters = array_intersect_key($f, array_flip(
            ['q', 'sort', 'from', 'to', 'month', 'year', 'building_id', 'floor', 'room_id', 'category_id']
        ));
        $base = Report::query()->filter($summaryFilters);

        $stats = ReportStats::statuses($base);
        $completion = $stats['total'] ? (int) round($stats['resolved'] / $stats['total'] * 100) : 0;

        $reports = (clone $base)->filter(['status' => $f['status'] ?? null])
            ->when(($f['sort'] ?? 'latest') === 'oldest', fn ($q) => $q->oldest(), fn ($q) => $q->latest())
            ->with(['room.building', 'category', 'user'])
            ->paginate(15)->withQueryString();

        return view('admin.reports', $this->filterData() + compact(
            'reports', 'f', 'stats', 'completion', 'summaryFilters'
        ));
    }

    public function export(Request $request)
    {
        return ReportCsv::download(Report::query()->filter($request->only(self::FILTERS)));
    }

    public function updateStatus(Request $request, Report $report)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Report::LABELS))],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        $report->advance($request->user(), $data['status'], $data['note'] ?? null);

        return back()->with('ok', 'Status diperbarui menjadi '.$report->fresh()->label().'.');
    }

    /** Hapus foto bukti saja; laporan dan riwayat penanganannya tetap ada. */
    public function destroyPhoto(Report $report)
    {
        abort_unless($report->photo_path, 404);

        Storage::delete($report->photo_path);
        $report->update(['photo_path' => null]);

        return back()->with('ok', "Foto bukti laporan #{$report->id} dihapus.");
    }

    /** Data pendukung filter yang dipakai halaman laporan. */
    private function filterData(): array
    {
        return [
            'buildings' => Building::selectable()->orderBy('name')->get(),
            'floors' => Room::inOfficialBuildings()->whereNotNull('floor')->distinct()->orderBy('floor')->pluck('floor'),
            'rooms' => Room::inOfficialBuildings()->with('building')->whereNotNull('floor')->orderBy('name')->get(),
            'categories' => Category::orderBy('name')->get(),
        ];
    }
}
