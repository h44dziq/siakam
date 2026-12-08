# SIAKAM

Sistem Informasi Pelaporan Fasilitas Kampus (FIK UPN Veteran Jakarta).
Dibangun dengan Laravel + Blade, tanpa Breeze, Livewire, atau React.

**Live:** https://siakam.up.railway.app

## Stack

- PHP 8.4+, Laravel 13, MySQL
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

> **Catatan**: Aplikasi memerlukan **PHP 8.4.1+** karena dependency `symfony/http-foundation` v8.1.11.

Untuk pengembangan frontend, jalankan `npm run dev` di terminal terpisah.

`.env.example` memakai SQLite. Untuk MySQL, ubah `DB_CONNECTION=mysql` beserta
`DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD`.

## Deploy ke Railway (MySQL)

Repository sudah menyertakan `Dockerfile`, `docker/`, dan `railway.json`, sehingga
Railway dapat membangun image produksi (Nginx + PHP-FPM + aset Vite) tanpa
konfigurasi tambahan.

1. Push repository ke GitHub, lalu di Railway pilih **New Project → Deploy from
   GitHub repo** dan pilih repository ini (branch `main`).
2. Di project yang sama, pilih **New → Database → MySQL**.
3. Buka service aplikasi → **Variables → Raw Editor**, lalu isi:

   ```env
   APP_NAME=SIAKAM
   APP_ENV=production
   APP_DEBUG=false
   APP_KEY=base64:...            # hasil `php artisan key:generate --show`
   APP_URL=https://domain-anda   # isi setelah domain dibuat
   APP_LOCALE=id
   APP_TIMEZONE=Asia/Jakarta
   CAMPUS_EMAIL_DOMAIN=mahasiswa.upnvj.ac.id

   LOG_CHANNEL=stderr
   LOG_LEVEL=warning

   DB_CONNECTION=mysql
   DB_HOST=${{MySQL.MYSQLHOST}}
   DB_PORT=${{MySQL.MYSQLPORT}}
   DB_DATABASE=${{MySQL.MYSQLDATABASE}}
   DB_USERNAME=${{MySQL.MYSQLUSER}}
   DB_PASSWORD=${{MySQL.MYSQLPASSWORD}}

   SESSION_DRIVER=database
   SESSION_LIFETIME=120
   CACHE_STORE=database
   QUEUE_CONNECTION=database
   FILESYSTEM_DISK=local

   SEED_DEMO_DATA=true
   ```

   Sesuaikan `MySQL` dengan nama service database bila berbeda.

4. **Volume** (penting): tambahkan volume pada service aplikasi dengan mount path
   `/var/www/html/storage/app`. Tanpa volume, foto bukti hilang setiap redeploy.
5. **Networking → Generate Domain**, lalu salin URL `https://...up.railway.app`
   ke variabel `APP_URL` dan redeploy.
6. Deploy pertama akan menjalankan migrasi dan mengisi data demo. Setelah berhasil,
   ubah `SEED_DEMO_DATA` menjadi `false` agar seeder tidak dijalankan lagi.

Untuk update berikutnya dari terminal: `railway up --service app` (setelah
`railway login` dan `railway link`).

Container otomatis menjalankan `php artisan migrate --force`, `storage:link`,
`config:cache`, dan `view:cache` setiap start. Log aplikasi muncul di
**Deploy Logs** karena `LOG_CHANNEL=stderr`. Healthcheck memakai `/up`.

Catatan produksi:

- Ganti atau hapus akun demo (password semuanya `password`) sebelum dipakai publik.
- Jangan commit `.env`; seluruh konfigurasi produksi cukup lewat Variables Railway.
- Untuk memindahkan data lokal, ekspor dengan `mysqldump` lalu impor ke MySQL
  Railway melalui `railway connect MySQL` atau public network database.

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
| Mahasiswa | 2510512022@mahasiswa.upnvj.ac.id | password |
| Mahasiswa | 2510512030@mahasiswa.upnvj.ac.id | password |
| Mahasiswa | 2510512031@mahasiswa.upnvj.ac.id | password |

## Catatan teknis

- Status laporan hanya maju: Dilaporkan → Diproses → Selesai. Setiap perubahan dicatat di `report_status_histories`.
- Foto bukti disimpan di disk privat dan hanya dapat dibuka lewat `/foto/{id}` setelah login.
- Lokasi resmi: Gedung Dewi Sartika (Ruang 201–404) dan Gedung Ki Hajar Dewantara (FIKLAB 201–404).
- Filter gedung, lantai, dan ruangan tersedia di halaman admin dan pemimpin.
