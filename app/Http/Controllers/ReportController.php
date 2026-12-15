<?php

namespace App\Http\Controllers;

use App\Models\Building;
use App\Models\Category;
use App\Models\Report;
use App\Support\PhotoDisk;
use App\Support\ReportStats;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ReportController extends Controller
{
    /** Dashboard mahasiswa: ringkasan laporan milik sendiri. */
    public function index(Request $request)
    {
        $mine = Report::where('user_id', $request->user()->id);
        $stats = ReportStats::statuses($mine);

        $reports = (clone $mine)->with(['room.building', 'category'])
            ->latest()->limit(6)->get();

        return view('mahasiswa.dashboard', compact('stats', 'reports'));
    }

    public function history(Request $request)
    {
        $status = in_array($request->status, array_keys(Report::LABELS), true) ? $request->status : null;
        $q = trim((string) $request->query('q', ''));

        // Jumlah tab dihitung dari seluruh laporan pengguna (tanpa filter status
        // maupun pencarian) agar angkanya tetap saat pengguna berpindah tab/mengetik.
        $mine = Report::where('user_id', $request->user()->id);
        $stats = ReportStats::statuses($mine);

        $reports = (clone $mine)
            ->with(['room.building', 'category'])
            ->when($status, fn ($query, $v) => $query->where('status', $v))
            // Pencarian server-side: judul (kategori), deskripsi, ruang, gedung, dan nomor.
            ->when($q !== '', function ($query) use ($q) {
                $term = '%'.$q.'%';
                $id = ltrim($q, '#');

                $query->where(function ($w) use ($term, $id) {
                    $w->where('description', 'like', $term)
                        ->orWhereHas('category', fn ($c) => $c->where('name', 'like', $term))
                        ->orWhereHas('room', fn ($r) => $r
                            ->where('name', 'like', $term)
                            ->orWhereHas('building', fn ($b) => $b->where('name', 'like', $term)));

                    if (ctype_digit($id)) {
                        $w->orWhere('id', (int) $id);
                    }
                });
            })
            ->latest()->paginate(10)->withQueryString();

        return view('mahasiswa.riwayat', [
            'reports' => $reports,
            'status' => $status,
            'stats' => $stats,
            'q' => $q,
        ]);
    }

    public function create()
    {
        $buildings = Building::selectable()
            ->with(['rooms' => fn ($query) => $query->whereNotNull('floor')])
            ->orderBy('name')->get();
        $roomsByBuilding = $buildings->mapWithKeys(fn ($b) => [
            $b->id => $b->rooms->map(fn ($r) => ['id' => $r->id, 'name' => $r->name, 'floor' => $r->floor])->values(),
        ]);

        return view('reports.create', [
            'buildings' => $buildings,
            'roomsByBuilding' => $roomsByBuilding,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'building_id' => ['required', 'exists:buildings,id'],
            // ruangan harus milik gedung yang dipilih (validasi server-side)
            'room_id' => ['required', Rule::exists('rooms', 'id')->where('building_id', $request->input('building_id'))],
            'category_id' => ['required', 'exists:categories,id'],
            'description' => ['required', 'string', 'min:10', 'max:1000'],
            'photo' => ['nullable', 'image', 'max:3072'],
        ], [
            'room_id.exists' => 'Ruangan tidak sesuai dengan gedung yang dipilih.',
            'description.min' => 'Deskripsi minimal 10 karakter.',
            'photo.image' => 'File harus berupa gambar.',
            'photo.max' => 'Ukuran foto maksimal 3 MB.',
        ]);

        $photoPath = null;

        try {
            $photoPath = $request->file('photo')?->store('reports', PhotoDisk::name());
        } catch (\Throwable $e) {
            report($e);

            return back()->withInput()->withErrors([
                'photo' => 'Foto gagal diunggah. Silakan coba lagi.',
            ]);
        }

        try {
            $report = DB::transaction(function () use ($request, $data, $photoPath) {
                $report = Report::create([
                    'user_id' => $request->user()->id,
                    'room_id' => $data['room_id'],
                    'category_id' => $data['category_id'],
                    'description' => $data['description'],
                    'photo_path' => $photoPath,
                    'status' => 'reported',
                ]);
                $report->histories()->create([
                    'changed_by' => $request->user()->id,
                    'from_status' => null,
                    'to_status' => 'reported',
                ]);

                return $report;
            });
        } catch (\Throwable $e) {
            // Jangan tinggalkan file yatim bila penyimpanan laporan gagal.
            if ($photoPath) {
                PhotoDisk::disk()->delete($photoPath);
            }

            throw $e;
        }

        return redirect()->route('laporan.show', $report)->with('ok', 'Laporan terkirim. Petugas akan segera menanganinya.');
    }

    /** Detail laporan, dipakai semua role. */
    public function show(Request $request, Report $report)
    {
        $user = $request->user();
        abort_if($user->role === 'mahasiswa' && $report->user_id !== $user->id, 403);

        $report->load(['room.building', 'category', 'user', 'histories.author']);

        return view('reports.show', compact('report'));
    }

    /** Foto bukti: hanya lewat controller, tidak ada URL publik. */
    public function photo(Request $request, Report $report)
    {
        $user = $request->user();
        abort_if($user->role === 'mahasiswa' && $report->user_id !== $user->id, 403);

        $disk = PhotoDisk::disk();
        abort_unless($report->photo_path && $disk->exists($report->photo_path), 404);

        return $disk->response($report->photo_path);
    }

    /** Hapus laporan. Admin bebas, mahasiswa hanya laporan miliknya yang belum diproses. */
    public function destroy(Request $request, Report $report)
    {
        $user = $request->user();

        abort_if($user->role === 'pemimpin', 403);
        abort_if($user->role === 'mahasiswa' && $report->user_id !== $user->id, 403);
        abort_if($user->role === 'mahasiswa' && $report->status !== 'reported', 403);

        $id = $report->id;
        $photoPath = $report->photo_path;

        DB::transaction(function () use ($report) {
            // Riwayat status ikut terhapus lewat foreign key cascade.
            $report->delete();
        });

        // Hapus objek setelah transaksi sukses agar tidak ada referensi rusak
        // bila penghapusan laporan dibatalkan.
        if ($photoPath) {
            PhotoDisk::disk()->delete($photoPath);
        }

        $to = $user->role === 'mahasiswa'
            ? route('mahasiswa.riwayat')
            : route('admin.laporan.index');

        return redirect($to)->with('ok', "Laporan #{$id} dihapus.");
    }
}
