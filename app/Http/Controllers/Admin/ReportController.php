<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Building;
use App\Models\Category;
use App\Models\Report;
use App\Models\Room;
use App\Models\User;
use App\Support\PhotoDisk;
use App\Support\ReportCsv;
use App\Support\ReportStats;
use Illuminate\Http\Request;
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

        $userCounts = User::selectRaw('role, count(*) as total')
            ->where('is_active', true)
            ->groupBy('role')
            ->pluck('total', 'role');

        // Data dashboard untuk tab laporan
        $years = range(now()->year, now()->year - 3);
        $year = $request->integer('year');
        if (! in_array($year, $years, true)) {
            $year = now()->year;
        }
        $dashboardBase = ReportStats::period(null, $year);
        $dashboardStats = ReportStats::statuses($dashboardBase);
        $trend = ReportStats::trend($year);

        return view('admin.reports', $this->filterData() + compact(
            'reports', 'f', 'stats', 'summaryFilters', 'userCounts',
            'year', 'years', 'dashboardStats', 'trend'
        ));
    }

    /** Dashboard admin: redirect ke halaman laporan yang sudah berisi elemen dashboard. */
    public function dashboard(Request $request)
    {
        return redirect()->route('admin.laporan.index', $request->only('year'));
    }

    public function export(Request $request)
    {
        return ReportCsv::download(Report::query()->filter($request->only(self::FILTERS)));
    }

    /** Form edit isi laporan: lokasi, kategori, dan deskripsi. */
    public function edit(Report $report)
    {
        $report->load(['room.building', 'category', 'user']);

        $buildings = Building::with(['rooms' => fn ($query) => $query->orderBy('floor')->orderBy('name')])
            ->orderBy('name')->get();
        $roomsByBuilding = $buildings->mapWithKeys(fn (Building $building) => [
            $building->id => $building->rooms->map(fn (Room $room) => [
                'id' => $room->id,
                'name' => $room->name,
                'floor' => $room->floor,
            ])->values(),
        ]);

        return view('admin.report-edit', [
            'report' => $report,
            'buildings' => $buildings,
            'roomsByBuilding' => $roomsByBuilding,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    /** Simpan perubahan isi laporan dengan validasi yang sama seperti form mahasiswa. */
    public function update(Request $request, Report $report)
    {
        $data = $request->validate([
            'building_id' => ['required', 'exists:buildings,id'],
            'room_id' => ['required', Rule::exists('rooms', 'id')->where('building_id', $request->input('building_id'))],
            'category_id' => ['required', 'exists:categories,id'],
            'description' => ['required', 'string', 'min:10', 'max:1000'],
        ], [
            'room_id.exists' => 'Ruangan tidak sesuai dengan gedung yang dipilih.',
            'description.min' => 'Deskripsi minimal 10 karakter.',
        ]);

        $report->update([
            'room_id' => $data['room_id'],
            'category_id' => $data['category_id'],
            'description' => $data['description'],
        ]);

        return redirect()->route('laporan.show', $report)
            ->with('ok', "Laporan #{$report->id} diperbarui.");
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
        $path = $report->photo_path;

        abort_unless($path, 404);

        // Kosongkan referensi lebih dulu, baru hapus objek: bila penghapusan
        // objek gagal, data laporan tetap konsisten.
        $report->update(['photo_path' => null]);
        PhotoDisk::disk()->delete($path);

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
