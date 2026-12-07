# SIAKAM

Sistem Informasi Pelaporan Fasilitas Kampus (FIK UPN Veteran Jakarta).
Dibangun dengan Laravel + Blade, tanpa Breeze, Livewire, atau React.

## Stack

- PHP 8.3+, Laravel 13, MySQL
- Vite untuk CSS/JS
- Blade components untuk tabel, badge, chart, dan form

## Pasang

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Atur koneksi database di `.env`, lalu:

```bash
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

Untuk pengembangan frontend, jalankan `npm run dev` di terminal terpisah.

## Peran dan halaman

- **Mahasiswa**: dashboard pribadi, buat laporan (gedung, ruangan, kategori, deskripsi, foto), riwayat, detail laporan.
- **Admin**: `/admin/laporan` untuk ringkasan, pencarian, filter, verifikasi, perubahan status, dan ekspor CSV; CRUD gedung, ruangan, kategori, serta manajemen pengguna.
- **Pemimpin**: `/pemimpin` (executive dashboard), `/pemimpin/rekapitulasi` (rincian dan ekspor), dan profil.

Semua peran memakai `/profil` untuk mengubah data akun dan password.

## Akun demo

Dibuat oleh `database/seeders/DatabaseSeeder.php`, hanya untuk pengembangan lokal.

| Peran | Email | Password |
|---|---|---|
| Pemimpin | pemimpin@siakam.test | password |
| Admin | admin@siakam.test | password |
| Mahasiswa | 2310512001@mahasiswa.upnvj.ac.id | password |
| Mahasiswa | 2310512002@mahasiswa.upnvj.ac.id | password |
| Mahasiswa | 2310512003@mahasiswa.upnvj.ac.id | password |

## Catatan teknis

- Status laporan hanya maju: Dilaporkan → Diproses → Selesai. Setiap perubahan dicatat di `report_status_histories`.
- Foto bukti disimpan di disk privat dan hanya dapat dibuka lewat `/foto/{id}` setelah login.
- Lokasi resmi: Gedung Dewi Sartika (Ruang 201–404) dan Gedung Ki Hajar Dewantara (FIKLAB 201–404).
- Filter gedung, lantai, dan ruangan tersedia di halaman admin dan pemimpin.
