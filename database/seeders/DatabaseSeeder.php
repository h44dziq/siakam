<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Report;
use App\Models\Room;
use App\Models\User;
use App\Support\FacilityLayout;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /** Akun demo (password: password). Laporan dari akun ini ditandai is_demo. */
    public const DEMO_EMAILS = [
        '2310512001@mahasiswa.upnvj.ac.id',
        '2310512002@mahasiswa.upnvj.ac.id',
        '2310512003@mahasiswa.upnvj.ac.id',
    ];

    public function run(): void
    {
        // Ganti akun demo sebelum dipakai sungguhan.
        User::updateOrCreate(['email' => 'pemimpin@siakam.test'], [
            'name' => 'Charles', 'username' => 'charles', 'password' => 'password',
            'role' => 'pemimpin', 'is_active' => true,
        ]);
        $admin = User::updateOrCreate(['email' => 'admin@siakam.test'], [
            'name' => 'Putri Sarpras', 'username' => 'admin', 'password' => 'password',
            'role' => 'admin', 'is_active' => true,
        ]);
        $mhs = User::updateOrCreate(['email' => self::DEMO_EMAILS[0]], [
            'name' => 'Candra Ahnaf', 'username' => 'candra', 'password' => 'password',
            'role' => 'mahasiswa', 'nim' => '2310512001', 'is_active' => true,
        ]);
        $mhs2 = User::updateOrCreate(['email' => self::DEMO_EMAILS[1]], [
            'name' => 'Muhammad Hadziq', 'username' => 'hadziq', 'password' => 'password',
            'role' => 'mahasiswa', 'nim' => '2310512002', 'is_active' => true,
        ]);
        $mhs3 = User::updateOrCreate(['email' => self::DEMO_EMAILS[2]], [
            'name' => 'Radhitya Fadlurahman', 'username' => 'radhitya', 'password' => 'password',
            'role' => 'mahasiswa', 'nim' => '2310512003', 'is_active' => true,
        ]);

        FacilityLayout::sync();

        $descriptions = [
            'AC menyala tanpa penghuni' => [
                'AC masih menyala padahal ruangan kosong sejak siang.',
                'AC di ruang ini dingin terus padahal tidak ada kelas.',
            ],
            'Lampu mati' => [
                'Dua lampu di barisan belakang mati sejak kemarin.',
                'Lampu koridor berkedip lalu padam.',
            ],
            'Pemborosan listrik' => [
                'Semua monitor dibiarkan menyala setelah kelas selesai.',
                'Proyektor dan lampu tidak dimatikan setelah presentasi.',
            ],
            'Kerusakan hardware' => [
                'Keyboard di meja 4 tidak terbaca, beberapa tombol lepas.',
                'CPU tidak mau menyala saat tombol daya ditekan.',
            ],
            'Kebocoran air' => [
                'Keran wastafel menetes terus, lantai jadi basah.',
                'Pipa di langit-langit bocor saat hujan.',
            ],
            'Kerusakan fasilitas toilet' => [
                'Klok toilet tidak bisa menutup sehingga air terus mengalir.',
                'Pintu bilik toilet tidak bisa dikunci.',
            ],
            'Kerusakan meja atau kursi' => [
                'Kursi di baris tengah patah dan berbahaya jika dipakai.',
                'Meja dosen goyang dan permukaannya terkelupas.',
            ],
            'Permasalahan fasilitas umum' => [
                'Proyektor tidak menampilkan gambar, kabel HDMI longgar.',
                'Papan tulis sudah tidak bisa dibersihkan.',
            ],
            'Permasalahan fasilitas laboratorium' => [
                'Satu unit komputer lab tidak terhubung ke jaringan.',
                'Headset di lab bahasa tidak mengeluarkan suara.',
            ],
            'Lainnya' => [
                'Fasilitas ini perlu dicek karena kondisinya sudah tidak nyaman.',
                'Ada kerusakan kecil yang belum ditangani sejak lama.',
            ],
        ];

        $categories = collect(array_keys($descriptions))
            ->map(fn ($name) => Category::firstOrCreate(['name' => $name]))
            ->values();

        // Hanya identitas demo yang dicek, sehingga laporan pengguna asli tidak
        // memblokir seeding dan data demo tidak pernah digandakan.
        // shortcut: demo tidak diisi ulang jika sebagian dihapus; reset database untuk demo lengkap.
        if (Report::where('is_demo', true)->exists()) {
            return;
        }

        $rooms = Room::inOfficialBuildings()->orderBy('id')->get();

        if ($rooms->isEmpty()) {
            return;
        }

        // Dua laporan per ruangan, lalu 34 tambahan agar totalnya 120.
        $queue = [];
        foreach ($rooms as $room) {
            $queue[] = $room;
            $queue[] = $room;
        }
        for ($i = 0; count($queue) < 120; $i++) {
            $queue[] = $rooms[$i % $rooms->count()];
        }
        shuffle($queue);

        $chain = ['reported', 'in_progress', 'resolved'];
        $statuses = ['reported', 'in_progress', 'resolved', 'reported', 'resolved', 'in_progress', 'resolved'];
        $reporterIds = [$mhs->id, $mhs2->id, $mhs3->id];

        DB::transaction(function () use ($queue, $categories, $descriptions, $statuses, $chain, $reporterIds, $admin) {
            foreach ($queue as $i => $room) {
                $category = $categories[$i % $categories->count()];
                $options = $descriptions[$category->name];
                $status = $statuses[$i % count($statuses)];
                $created = now()->subDays(($i * 37) % 330 + 3)->setTime(8 + ($i % 12), ($i * 7) % 60);
                $reporter = $reporterIds[$i % count($reporterIds)];

                $report = Report::create([
                    'user_id' => $reporter,
                    'room_id' => $room->id,
                    'category_id' => $category->id,
                    'description' => $options[$i % count($options)],
                    'status' => $status,
                    'is_demo' => true,
                    'created_at' => $created,
                    'updated_at' => $created,
                ]);

                $upTo = array_search($status, $chain);
                $prev = null;
                $at = $created->copy();
                for ($s = 0; $s <= $upTo; $s++) {
                    if ($s > 0) {
                        $at = (clone $at)->addHours(2 + (($i + $s) % 19));
                    }
                    $report->histories()->create([
                        'changed_by' => $s === 0 ? $reporter : $admin->id,
                        'from_status' => $prev,
                        'to_status' => $chain[$s],
                        'note' => $s === 2 ? 'Sudah dicek dan diperbaiki oleh petugas.' : ($s === 1 ? 'Petugas menuju lokasi.' : null),
                        'created_at' => $at,
                        'updated_at' => $at,
                    ]);
                    $prev = $chain[$s];
                }
            }
        });
    }
}
