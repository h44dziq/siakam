<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Report;
use App\Models\Room;
use App\Models\User;
use App\Support\FacilityLayout;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /** Akun mahasiswa demo (password: password). Laporan dari akun ini ditandai is_demo. */
    public const DEMO_EMAILS = [
        '2510512022@mahasiswa.upnvj.ac.id',
        '2510512030@mahasiswa.upnvj.ac.id',
        '2510512031@mahasiswa.upnvj.ac.id',
    ];

    public const DEMO_STUDENTS = [
        '2510512022@mahasiswa.upnvj.ac.id' => 'Radhitya Fadlurrahman',
        '2510512030@mahasiswa.upnvj.ac.id' => 'Moh Candra Ahnaf Fadhila',
        '2510512031@mahasiswa.upnvj.ac.id' => 'Muhammad Hadziq',
    ];

    /** Akun demo lama yang diadopsi agar tidak menyisakan akun duplikat. */
    private const LEGACY_DEMO_EMAILS = [
        '2310512001@mahasiswa.upnvj.ac.id',
        '2310512002@mahasiswa.upnvj.ac.id',
        '2310512003@mahasiswa.upnvj.ac.id',
    ];

    public function run(): void
    {
        // Akun non-demo yang sudah ada tidak ditimpa.
        User::firstOrCreate(['email' => 'pemimpin@siakam.test'], [
            'name' => 'Charles', 'username' => 'charles', 'password' => 'password',
            'role' => 'pemimpin', 'is_active' => true,
        ]);
        $admin = User::firstOrCreate(['email' => 'admin@siakam.test'], [
            'name' => 'Putri Sarpras', 'username' => 'admin', 'password' => 'password',
            'role' => 'admin', 'is_active' => true,
        ]);

        $students = $this->ensureDemoStudents();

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
            $this->distributeDemoReports($students);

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
        $reporterIds = $students->pluck('id')->all();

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

        $this->distributeDemoReports($students);
    }

    /** Buat/perbarui tiga akun mahasiswa demo tanpa menyisakan akun demo lama. */
    private function ensureDemoStudents(): Collection
    {
        return DB::transaction(function () {
            $legacy = User::whereIn('email', self::LEGACY_DEMO_EMAILS)
                ->where('role', 'mahasiswa')
                ->orderBy('id')
                ->get();

            return collect(self::DEMO_STUDENTS)->map(function (string $name, string $email) use ($legacy) {
                $user = User::where('email', $email)->first()
                    ?? $legacy->shift()
                    ?? new User();

                $user->fill([
                    'name' => $name,
                    'username' => strstr($email, '@', true),
                    'email' => $email,
                    'password' => 'password',
                    'role' => 'mahasiswa',
                    'nim' => strstr($email, '@', true),
                    'is_active' => true,
                ])->save();

                return $user;
            })->values();
        });
    }

    /** Bagi laporan demo secara merata; laporan asli tidak disentuh. */
    private function distributeDemoReports(Collection $students): void
    {
        $reporterIds = $students->pluck('id')->all();

        if ($reporterIds === []) {
            return;
        }

        DB::transaction(function () use ($reporterIds) {
            $reportIds = DB::table('reports')
                ->where('is_demo', true)
                ->orderBy('id')
                ->pluck('id');

            foreach ($reportIds as $index => $reportId) {
                $userId = $reporterIds[$index % count($reporterIds)];

                DB::table('reports')
                    ->where('id', $reportId)
                    ->update(['user_id' => $userId]);

                DB::table('report_status_histories')
                    ->where('report_id', $reportId)
                    ->whereNull('from_status')
                    ->update(['changed_by' => $userId]);
            }
        });
    }
}
