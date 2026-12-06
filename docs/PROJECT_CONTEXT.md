# PROJECT_CONTEXT

## Apa itu SIAKAM

SIAKAM adalah sistem pelaporan fasilitas kampus untuk Fakultas Ilmu Komputer UPN Veteran Jakarta. Mahasiswa melaporkan kerusakan atau pemborosan (mis. AC menyala tanpa penghuni), admin memverifikasi dan menangani, pemimpin memantau tren dan mengevaluasi.

Aplikasi ini adalah aplikasi Laravel + Blade biasa. Tidak ada Breeze, Livewire, React, atau Vue. Semua halaman dirender server-side; JavaScript hanya untuk interaksi kecil (navigasi mobile, dialog konfirmasi, pratinjau foto, filter otomatis, anchor aktif).

## Peran dan halaman utama

| Peran | Halaman kanonik | Isi |
|---|---|---|
| Mahasiswa | `/mahasiswa` | Ringkasan pribadi, laporan terbaru, alur penanganan |
| Mahasiswa | `/mahasiswa/riwayat` | Riwayat laporan + filter status |
| Mahasiswa | `/mahasiswa/laporan/buat` | Form laporan baru |
| Admin | `/admin/laporan` | Ringkasan + pencarian/filter + tabel pengelolaan + ekspor CSV |
| Admin | `/admin/gedung`, `/admin/ruangan`, `/admin/kategori` | Data master fasilitas (subnav bersama) |
| Admin | `/admin/pengguna` | Manajemen pengguna |
| Pemimpin | `/pemimpin/monitoring` | Ringkasan + analisis + rekapitulasi dalam satu halaman |

`/admin` dan `/pemimpin` hanya redirect ke halaman kanonik. URL lama tetap hidup sebagai redirect agar bookmark tidak rusak.

## Stack

- PHP 8.3+, Laravel 13
- Blade + Tailwind v4 melalui Vite (`resources/css/app.css` sebagai design system utama)
- Font IBM Plex Sans/Mono lokal di `resources/fonts/`, di-bundle Vite
- SQLite untuk pengembangan lokal (`DB_CONNECTION=sqlite`)
- Tanpa dependensi frontend tambahan

## Model data

- `users`: `name`, `email`, `password`, `nim`, `role` (`mahasiswa|admin|pemimpin`), `is_active`
- `buildings`: `name`
- `rooms`: `building_id`, `name`, `floor` (nullable untuk data lama)
- `categories`: `name`
- `reports`: `user_id`, `room_id`, `category_id`, `description`, `photo_path`, `status`, `is_demo`
- `report_status_histories`: `report_id`, `changed_by`, `from_status`, `to_status`, `note`

Status laporan hanya bergerak maju satu langkah: `reported` → `in_progress` → `resolved`. Tidak ada rollback. Setiap perubahan dicatat di histori melalui `Report::advance()`.

## Master data lokasi

Hanya dua gedung resmi: **Gedung Dewi Sartika** (22 ruangan) dan **Gedung Ki Hajar Dewantara** (21 ruangan). Susunan lengkap ada di `App\Support\FacilityLayout`, dipakai bersama oleh seeder dan migrasi data agar tidak pernah berbeda. Setiap ruangan menyimpan `floor`, sehingga nama yang sama di lantai berbeda (mis. Toilet Pria) tetap menjadi baris terpisah.

- Gedung Dewi Sartika memakai nama kelas `Ruang 201`–`Ruang 404` tanpa awalan FIKLAB/VICLAB.
- Gedung Ki Hajar Dewantara memakai `FIKLAB 201`–`FIKLAB 404`.
- Nama VICLAB tidak dipakai. Jika ada data VICLAB lama di Gedung Ki Hajar, migrasi mengganti namanya menjadi FIKLAB dan memindahkan laporan terkait.
- Migrasi `2026_12_05_000002_purge_legacy_locations.php` menghapus gedung/ruangan di luar susunan resmi beserta laporan dummy yang menunjuk ke sana. Seeder lalu membuat 120 laporan contoh yang tersebar di kedua gedung, minimal dua laporan per ruangan.
- `Building::selectable()` membatasi pilihan gedung ke susunan resmi, dan `Room::inOfficialBuildings()` membatasi dropdown ruangan ke gedung resmi.

## Aturan akses

- Middleware `auth` + `role:<peran>` melindungi tiap area.
- Mahasiswa hanya boleh membuka detail laporan miliknya sendiri; admin dan pemimpin boleh membuka semua.
- Foto bukti disimpan di disk privat dan hanya disajikan lewat `/foto/{report}` setelah login.

## Identitas institusi

Halaman internal memakai masthead navy dengan lambang UPN, nama SIAKAM, navigasi per peran, dan identitas pengguna. Semua halaman memakai footer bersama (`resources/views/partials/footer.blade.php`) berisi lambang UPN "Veteran" Jakarta, nama fakultas/universitas, alamat, email, WhatsApp, jam layanan, Instagram, YouTube, dan tautan Google Maps. Lambang resmi ada di `public/images/logo-upn.png`.

## Perintah kerja

```bash
php artisan migrate --seed
npm install
npm run dev        # atau npm run build
php artisan serve
php artisan test
```

## Akun demo

Akun demo dibuat oleh `database/seeders/DatabaseSeeder.php` dan hanya untuk pengembangan lokal. Daftar akun ada di `README.md`; jangan menampilkan kredensial di UI publik dan ganti sebelum produksi.
