<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Building;
use App\Models\Category;
use App\Models\Room;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class MasterDataController extends Controller
{
    public function buildings()
    {
        return view('admin.buildings', [
            'buildings' => Building::withCount(['rooms', 'reports'])->orderBy('name')->get(),
            'navCounts' => $this->navCounts(),
        ]);
    }

    public function rooms(Request $request)
    {
        $f = $request->only(['building_id', 'floor', 'q']);

        return view('admin.rooms', [
            'buildings' => Building::orderBy('name')->get(),
            'floors' => Room::whereNotNull('floor')->distinct()->orderBy('floor')->pluck('floor'),
            'rooms' => Room::with('building')->withCount('reports')
                ->when($f['building_id'] ?? null, fn ($q, $v) => $q->where('building_id', $v))
                ->when($f['floor'] ?? null, fn ($q, $v) => $q->where('floor', $v))
                ->when($f['q'] ?? null, fn ($q, $v) => $q->where('name', 'like', "%{$v}%"))
                ->orderBy('building_id')->orderBy('floor')->orderBy('name')->get(),
            'buildingId' => $f['building_id'] ?? null,
            'floor' => $f['floor'] ?? null,
            'q' => $f['q'] ?? null,
            'navCounts' => $this->navCounts(),
        ]);
    }

    public function categories()
    {
        return view('admin.categories', [
            'categories' => Category::withCount('reports')->orderBy('name')->get(),
            'navCounts' => $this->navCounts(),
        ]);
    }

    /** Jumlah tiap tab Data Fasilitas, dipakai sebagai pil angka di navigasi. */
    private function navCounts(): array
    {
        return [
            'gedung' => Building::count(),
            'ruangan' => Room::count(),
            'kategori' => Category::count(),
        ];
    }

    public function storeBuilding(Request $request)
    {
        Building::create($request->validate(['name' => ['required', 'string', 'max:100']]));

        return back()->with('ok', 'Gedung ditambahkan.');
    }

    public function updateBuilding(Request $request, Building $building)
    {
        $building->update($request->validate(['name' => ['required', 'string', 'max:100']]));

        return back()->with('ok', 'Gedung diperbarui.');
    }

    public function destroyBuilding(Building $building)
    {
        return $this->safeDelete($building, 'Gedung masih punya ruangan atau laporan, jadi tidak bisa dihapus.', 'Gedung dihapus.');
    }

    public function storeRoom(Request $request)
    {
        $data = $request->validate([
            'building_id' => ['required', 'exists:buildings,id'],
            'name' => ['required', 'string', 'max:100'],
            'floor' => ['required', 'integer', 'between:1,20'],
        ]);

        Room::create($data);

        return back()->with('ok', 'Ruangan ditambahkan.');
    }

    public function updateRoom(Request $request, Room $room)
    {
        $room->update($request->validate([
            'building_id' => ['required', 'exists:buildings,id'],
            'name' => ['required', 'string', 'max:100'],
            'floor' => ['required', 'integer', 'between:1,20'],
        ]));

        return back()->with('ok', 'Ruangan diperbarui.');
    }

    public function destroyRoom(Room $room)
    {
        return $this->safeDelete($room, 'Ruangan sudah dipakai di laporan, jadi tidak bisa dihapus.', 'Ruangan dihapus.');
    }

    public function storeCategory(Request $request)
    {
        Category::create($request->validate(['name' => ['required', 'string', 'max:100']]));

        return back()->with('ok', 'Kategori ditambahkan.');
    }

    public function updateCategory(Request $request, Category $category)
    {
        $category->update($request->validate(['name' => ['required', 'string', 'max:100']]));

        return back()->with('ok', 'Kategori diperbarui.');
    }

    public function destroyCategory(Category $category)
    {
        return $this->safeDelete($category, 'Kategori sudah dipakai di laporan, jadi tidak bisa dihapus.', 'Kategori dihapus.');
    }

    /** Foreign key restrict menjaga laporan lama tetap konsisten. */
    private function safeDelete($model, string $blockedMessage, string $successMessage)
    {
        try {
            $model->delete();
        } catch (QueryException $e) {
            return back()->withErrors(['delete' => $blockedMessage]);
        }

        return back()->with('ok', $successMessage);
    }
}
