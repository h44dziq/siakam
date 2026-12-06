<?php

namespace App\Support;

use App\Models\Building;
use App\Models\Report;
use App\Models\Room;

/**
 * Susunan lokasi resmi SIAKAM. Dipakai seeder dan migrasi data agar
 * penamaan gedung, lantai, dan ruangan tidak pernah berbeda antar jalur.
 */
class FacilityLayout
{
    public const BUILDINGS = [
        'Gedung Dewi Sartika' => [
            1 => ['Ruang Sekretariat BEM FIK', 'Playground', 'Toilet Pria', 'Toilet Wanita'],
            2 => ['Ruang 201', 'Ruang 202', 'Ruang 203', 'Ruang 204', 'Toilet Pria', 'Toilet Wanita'],
            3 => ['Ruang 301', 'Ruang 302', 'Ruang 303', 'Ruang 304', 'Toilet Pria', 'Toilet Wanita'],
            4 => ['Ruang 401', 'Ruang 402', 'Ruang 403', 'Ruang 404', 'Toilet Pria', 'Toilet Wanita'],
        ],
        'Gedung Ki Hajar Dewantara' => [
            1 => ['Selasar', 'Digi Lab', 'Masjid', 'Ruang TU', 'Ruang Dosen'],
            2 => ['FIKLAB 201', 'FIKLAB 202', 'FIKLAB 203', 'FIKLAB 204', 'Toilet Pria'],
            3 => ['FIKLAB 301', 'FIKLAB 302', 'FIKLAB 303', 'FIKLAB 304', 'Toilet Wanita'],
            4 => ['FIKLAB 401', 'FIKLAB 402', 'FIKLAB 403', 'FIKLAB 404', 'Toilet Pria', 'Ruang KSM Robotik'],
        ],
    ];

    /** Tambahkan gedung/ruangan resmi tanpa menghapus data lama. */
    public static function sync(): void
    {
        foreach (self::BUILDINGS as $buildingName => $floors) {
            $building = Building::firstOrCreate(['name' => $buildingName]);

            foreach ($floors as $floor => $roomNames) {
                foreach ($roomNames as $roomName) {
                    $room = $building->rooms()
                        ->where('name', $roomName)
                        ->where(fn ($query) => $query->where('floor', $floor)->orWhereNull('floor'))
                        ->first();

                    if ($room) {
                        if ((int) $room->floor !== $floor) {
                            $room->update(['floor' => $floor]);
                        }
                    } else {
                        $building->rooms()->create(['name' => $roomName, 'floor' => $floor]);
                    }
                }
            }
        }
    }

    /**
     * Hapus gedung/ruangan di luar susunan resmi beserta laporannya.
     * Hanya dipakai untuk membersihkan data dummy lama, bukan data produksi.
     *
     * @return array{buildings:int, rooms:int, reports:int}
     */
    public static function purgeLegacyData(): array
    {
        $counts = ['buildings' => 0, 'rooms' => 0, 'reports' => 0];

        foreach (Building::whereNotIn('name', array_keys(self::BUILDINGS))->get() as $building) {
            $roomIds = $building->rooms()->pluck('id');
            $counts['reports'] += Report::whereIn('room_id', $roomIds)->delete();
            $counts['rooms'] += Room::whereIn('id', $roomIds)->delete();
            $building->delete();
            $counts['buildings']++;
        }

        foreach (self::BUILDINGS as $name => $floors) {
            $building = Building::where('name', $name)->first();
            if (! $building) {
                continue;
            }

            $keep = [];
            foreach ($floors as $floor => $roomNames) {
                foreach ($roomNames as $roomName) {
                    $keep[] = $building->rooms()->where('name', $roomName)->where('floor', $floor)->value('id');
                }
            }

            if (! array_filter($keep)) {
                continue; // jangan hapus apa pun bila susunan resmi belum tersinkron
            }

            $extraIds = $building->rooms()->whereNotIn('id', array_filter($keep))->pluck('id');
            $counts['reports'] += Report::whereIn('room_id', $extraIds)->delete();
            $counts['rooms'] += Room::whereIn('id', $extraIds)->delete();
        }

        return $counts;
    }

    /**
     * VICLAB hanya boleh dikoreksi bila berada di Gedung Ki Hajar Dewantara.
     * Laporan yang menunjuk ruangan lama dipindahkan agar riwayat tetap utuh.
     */
    public static function normalizeLegacyViclab(): void
    {
        Building::where('name', 'like', '%Ki Hajar%')->get()->each(function (Building $building) {
            foreach ($building->rooms()->where('name', 'like', 'VICLAB %')->get() as $legacy) {
                $newName = preg_replace('/^VICLAB\b/', 'FIKLAB', $legacy->name);

                $target = $building->rooms()->where('name', $newName)->where('floor', $legacy->floor)->first()
                    ?? $building->rooms()->where('name', $newName)->first();

                if ($target) {
                    Report::where('room_id', $legacy->id)->update(['room_id' => $target->id]);
                    $legacy->delete();
                } else {
                    $legacy->update(['name' => $newName]);
                }
            }
        });
    }
}
