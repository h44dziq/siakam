# SIAKAM

Sistem Informasi Pelaporan Fasilitas Kampus (FIK UPN Veteran Jakarta).
Dibangun dengan Laravel + Blade, tanpa Breeze, Livewire, atau React.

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

## Deploy ke Vercel (TiDB Cloud)

Aplikasi berjalan sebagai PHP serverless function (`api/index.php`) dengan database
MySQL TiDB Cloud Serverless. Konfigurasi deploy ada di `vercel.json`.

1. Import repository di Vercel (**Add New → Project**, branch `main`). Framework
   biarkan **Other**; build dan output sudah diatur `vercel.json`.
2. Isi **Environment Variables**:

   ```env
   APP_NAME=SIAKAM
   APP_ENV=production
   APP_DEBUG=false
   APP_KEY=base64:...            # hasil `php artisan key:generate --show`
   APP_URL=https://domain-anda   # domain dari Vercel
   APP_LOCALE=id
   APP_TIMEZONE=Asia/Jakarta
   CAMPUS_EMAIL_DOMAIN=mahasiswa.upnvj.ac.id

   LOG_CHANNEL=stderr
   LOG_LEVEL=warning

   DB_CONNECTION=mysql
   DB_HOST=gateway01.ap-southeast-1.prod.aws.tidbcloud.com
   DB_PORT=4000
   DB_DATABASE=siakam
   DB_USERNAME=...
   DB_PASSWORD=...
   MYSQL_ATTR_SSL_CA=/etc/pki/tls/certs/ca-bundle.crt

   SESSION_DRIVER=database
   SESSION_LIFETIME=120
   CACHE_STORE=database
   QUEUE_CONNECTION=database

   # Foto bukti disimpan permanen di Cloudflare R2 (bucket privat).
   PHOTO_DISK=photos
   R2_ACCESS_KEY_ID=...
   R2_SECRET_ACCESS_KEY=...
   R2_BUCKET=siakam-photos
   R2_ENDPOINT=https://<account_id>.r2.cloudflarestorage.com
   R2_REGION=auto
   ```

3. Jalankan migrasi sekali dari lokal: arahkan `.env` ke TiDB, lalu
   `php artisan migrate --force` (tambahkan `php artisan db:seed --force` bila
   butuh data demo). Kembalikan `.env` ke database lokal setelah selesai.
4. Deploy. Setiap `git push` ke `main` otomatis menjalankan `npm run build` dan
   menerbitkan ulang function PHP.

Catatan Vercel:

- Runtime `vercel-php@0.8.0` memakai **PHP 8.4** (cocok dengan Laravel 13).
- `MYSQL_ATTR_SSL_CA` memakai CA bawaan Amazon Linux 2023
  (`/etc/pki/tls/certs/ca-bundle.crt`). Bila koneksi TiDB ditolak, coba
  `/etc/ssl/certs/ca-certificates.crt`.
- Filesystem Vercel read-only. `api/index.php` mengarahkan storage Laravel ke
  `/tmp`, jadi file lokal tidak bertahan antar cold start. Karena itu **foto bukti
  wajib memakai object storage** (`PHOTO_DISK=photos` → Cloudflare R2); disk
  default tetap lokal untuk cache, log, dan view.
- Batas body request Vercel ±4,5 MB. Validasi foto saat ini 4 MB; bila pengguna
  sering gagal upload, turunkan `max` di `ReportController::store` (mis. 3072)
  atau kompres foto di sisi browser.
- Ganti atau hapus akun demo (password semuanya `password`) sebelum dipakai publik.
- Jangan commit `.env`; seluruh konfigurasi produksi cukup lewat Environment
  Variables Vercel.

### Cloudflare R2 (foto permanen)

1. Di dashboard Cloudflare buka **R2** → **Create bucket** `siakam-photos`.
   Biarkan **public access** nonaktif — foto tidak boleh punya URL publik.
2. **Manage R2 API Tokens** → **Create API token**, izin **Object Read & Write**,
   scope hanya bucket tersebut.
3. Catat **Access Key ID**, **Secret Access Key**, dan endpoint
   `https://<account_id>.r2.cloudflarestorage.com`.
4. Isi Environment Variables `PHOTO_DISK=photos` dan `R2_*` di atas, lalu redeploy.

Cara kerjanya: upload ditulis ke bucket, foto dibaca lewat `/foto/{id}` yang
memeriksa peran pengguna lalu mengalirkan objek dari R2, dan menghapus laporan
atau foto juga menghapus objek di bucket. Untuk pengembangan lokal cukup
`PHOTO_DISK=local`; file tersimpan di `storage/app/private/reports`.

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
- Foto bukti disimpan di disk privat (`PHOTO_DISK`: `local` saat dev, `photos`
  atau Cloudflare R2 saat produksi) dan hanya dapat dibuka lewat `/foto/{id}`
  setelah login.
- Lokasi resmi: Gedung Dewi Sartika (Ruang 201–404) dan Gedung Ki Hajar Dewantara (FIKLAB 201–404).
- Filter gedung, lantai, dan ruangan tersedia di halaman admin dan pemimpin.
