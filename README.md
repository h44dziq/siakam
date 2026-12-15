
<div align="center">

# SIAKAM
### SISTEM INFORMASI PELAPORAN FASILITAS KAMPUS

**Platform Digital Pelaporan dan Monitoring Fasilitas Kampus**

<p>
  <a href="https://siakamm.vercel.app/">
    <img src="https://img.shields.io/badge/LIVE%20DEMO-Visit%20Application-2563EB?style=for-the-badge&logo=vercel&logoColor=white" alt="Live Demo">
  </a>
  <a href="https://github.com/h44dziq/siakam">
    <img src="https://img.shields.io/badge/GITHUB-Source%20Code-181717?style=for-the-badge&logo=github&logoColor=white" alt="GitHub">
  </a>
</p>

<p>
  <img src="https://img.shields.io/badge/PHP-8.4%2B-777BB4?style=flat-square&logo=php&logoColor=white">
  <img src="https://img.shields.io/badge/Laravel-13-FF2D20?style=flat-square&logo=laravel&logoColor=white">
  <img src="https://img.shields.io/badge/Bootstrap-5-7952B3?style=flat-square&logo=bootstrap&logoColor=white">
  <img src="https://img.shields.io/badge/Vite-Build%20Tool-646CFF?style=flat-square&logo=vite&logoColor=white">
</p>

**Fakultas Ilmu Komputer**  
Universitas Pembangunan Nasional "Veteran" Jakarta  
2026

</div>

---

## Daftar Isi

- [Tentang Proyek](#tentang-proyek)
- [Latar Belakang](#latar-belakang)
- [Fitur Sistem](#fitur-sistem)
- [Alur Kerja Sistem](#alur-kerja-sistem)
- [Teknologi](#teknologi)
- [Instalasi dan Konfigurasi](#instalasi-dan-konfigurasi)
- [Struktur Proyek](#struktur-proyek)
- [Database](#database)
- [Pengujian](#pengujian)
- [Tim Pengembang](#tim-pengembang)
- [Informasi Akademik](#informasi-akademik)

---

## Tentang Proyek

**SIAKAM (Sistem Informasi Pelaporan Fasilitas Kampus)** merupakan aplikasi berbasis web yang dikembangkan untuk mendukung proses pelaporan, pengelolaan, dan pemantauan permasalahan fasilitas di lingkungan Fakultas Ilmu Komputer Universitas Pembangunan Nasional "Veteran" Jakarta.

SIAKAM menyediakan platform terintegrasi yang memungkinkan mahasiswa menyampaikan laporan permasalahan fasilitas kampus secara digital. Laporan tersebut selanjutnya dapat dikelola dan ditindaklanjuti oleh admin, sementara pemimpin dapat memantau perkembangan laporan melalui dashboard, statistik, rekapitulasi, dan fitur prediksi.

Melalui sistem ini, proses pelaporan diharapkan menjadi lebih terstruktur, transparan, dan mudah dipantau.

## Latar Belakang

Pengelolaan fasilitas kampus membutuhkan proses pelaporan dan pemantauan yang terorganisasi agar setiap permasalahan dapat ditindaklanjuti dengan baik.

Beberapa kebutuhan yang menjadi dasar pengembangan SIAKAM meliputi:

- **Pelaporan Terpusat** — Menyediakan media pelaporan fasilitas dalam satu platform.
- **Pengelolaan Laporan** — Mempermudah admin dalam memeriksa dan menindaklanjuti laporan.
- **Transparansi Status** — Memungkinkan mahasiswa mengetahui perkembangan laporan.
- **Monitoring Data** — Menyediakan informasi statistik dan rekapitulasi untuk mendukung pemantauan oleh pemimpin.

## Fitur Sistem

SIAKAM memiliki tiga kelompok hak akses pengguna dengan fungsi yang disesuaikan berdasarkan kebutuhan masing-masing.

### 01. Mahasiswa

Fasilitas bagi mahasiswa untuk menyampaikan dan memantau laporan permasalahan kampus.

- Registrasi dan autentikasi pengguna.
- Membuat laporan permasalahan fasilitas.
- Memilih gedung, ruangan, dan kategori laporan.
- Mengunggah foto bukti permasalahan.
- Melihat daftar dan detail laporan.
- Memantau status dan riwayat penanganan laporan.

### 02. Admin

Fasilitas pengelolaan laporan dan data pendukung operasional sistem.

- Dashboard ringkasan laporan.
- Melihat dan mengelola laporan masuk.
- Pencarian dan filter laporan.
- Memperbarui status penanganan.
- Pengelolaan data gedung dan ruangan.
- Pengelolaan kategori permasalahan.
- Pengelolaan akun admin.
- Ekspor data laporan sesuai fitur yang tersedia.

### 03. Pemimpin

Fasilitas monitoring dan analisis data untuk melihat perkembangan pelaporan fasilitas kampus.

- Dashboard monitoring laporan.
- Statistik dan visualisasi tren laporan.
- Rekapitulasi data laporan.
- Filter data berdasarkan kriteria yang tersedia.
- Ekspor data rekapitulasi.
- Prediksi jumlah laporan menggunakan metode Regresi Linear Sederhana.

## Alur Kerja Sistem

Proses pelaporan fasilitas pada SIAKAM berlangsung melalui tahapan berikut:

```mermaid
flowchart TD
    A([Mahasiswa Login]) --> B[Mengisi Formulir Laporan]
    B --> C[Menambahkan Informasi dan Foto]
    C --> D[(Data Laporan Tersimpan)]
    D --> E[Admin Memeriksa Laporan]
    E --> F[Proses Penanganan]
    F --> G[Admin Memperbarui Status]
    G --> H[Mahasiswa Memantau Laporan]
    G --> I[Dashboard Monitoring Pemimpin]
    I --> J[Statistik dan Rekapitulasi]
    J --> K[Prediksi Regresi Linear]
```

Status laporan digunakan untuk menggambarkan perkembangan penanganan, mulai dari laporan diterima hingga penyelesaian.

## Teknologi

SIAKAM dikembangkan menggunakan beberapa teknologi berikut:

| Komponen | Teknologi |
|---|---|
| Bahasa Backend | PHP |
| Framework Backend | Laravel 13 |
| Template Engine | Laravel Blade |
| Frontend | HTML, CSS, JavaScript |
| CSS Framework | Bootstrap 5 |
| Build Tool | Vite |
| JavaScript Runtime | Node.js |
| Package Manager | Composer dan npm |
| Database Lokal | SQLite |

## Instalasi dan Konfigurasi

Ikuti langkah berikut untuk menjalankan SIAKAM di lingkungan pengembangan lokal.

### 1. Persyaratan Sistem

Pastikan perangkat telah memiliki:

- PHP 8.4 atau lebih baru.
- Composer.
- Node.js dan npm.
- Ekstensi PHP yang dibutuhkan Laravel.
- Driver SQLite apabila menggunakan SQLite.

### 2. Clone Repository

```bash
git clone https://github.com/h44dziq/siakam.git
```

Masuk ke direktori proyek:

```bash
cd siakam
```

### 3. Instalasi Dependensi Backend

```bash
composer install
```

### 4. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`.

**Windows PowerShell:**

```powershell
Copy-Item .env.example .env
```

**Linux / macOS:**

```bash
cp .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

### 5. Persiapan Database

Untuk menjalankan konfigurasi lokal menggunakan SQLite, buat file database:

**Windows PowerShell:**

```powershell
New-Item -ItemType File -Path database/database.sqlite -Force
```

**Linux / macOS:**

```bash
touch database/database.sqlite
```

Pastikan konfigurasi database lokal pada `.env` menggunakan:

```env
DB_CONNECTION=sqlite
```

Jalankan migration dan seeder:

```bash
php artisan migrate --seed
```

### 6. Instalasi Dependensi Frontend

```bash
npm install
```

### 7. Build Aset Frontend

```bash
npm run build
```

### 8. Jalankan Aplikasi

```bash
php artisan serve
```

Aplikasi dapat diakses melalui:

```text
http://127.0.0.1:8000
```

Untuk menjalankan Vite dalam mode pengembangan, buka terminal terpisah:

```bash
npm run dev
```

## Struktur Proyek

Berikut merupakan gambaran struktur direktori utama SIAKAM:

```text
siakam/
│
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Middleware/
│   ├── Models/
│   └── Support/
│
├── bootstrap/
├── config/
│
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
│
├── public/
│
├── resources/
│   └── views/
│
├── routes/
│   └── web.php
│
├── tests/
│
├── artisan
├── composer.json
├── package.json
└── vite.config.js
```

## Database

Pengelolaan struktur database dilakukan menggunakan fitur migration dan seeder dari Laravel.

**Migration**

Digunakan untuk mendefinisikan dan mengelola struktur tabel database.

Lokasi:

```text
database/migrations/
```

**Seeder**

Digunakan untuk memasukkan data awal ke dalam database sesuai kebutuhan aplikasi.

Lokasi:

```text
database/seeders/
```

Untuk menjalankan migration dan seeder:

```bash
php artisan migrate --seed
```

## Pengujian

Pengujian dilakukan untuk memastikan fungsi aplikasi berjalan sesuai kebutuhan sistem.

Untuk menjalankan pengujian menggunakan Laravel:

```bash
php artisan test
```

## Tim Pengembang

SIAKAM dikembangkan secara kolaboratif oleh tiga mahasiswa Program Studi S1 Sistem Informasi, Fakultas Ilmu Komputer, Universitas Pembangunan Nasional "Veteran" Jakarta.

Seluruh anggota terlibat secara bersama-sama dalam proses pengembangan, mulai dari analisis kebutuhan, perancangan sistem, pembangunan database, pengembangan backend dan frontend, desain antarmuka, integrasi, pengujian, hingga penyusunan dokumentasi proyek.

| No. | Nama | NIM | Kontribusi |
|---|---|---|---|
| 1 | Moh Candra Ahnaf Fadhila | 2510512030 | Berpartisipasi dalam analisis kebutuhan, perancangan sistem, penyusunan database, pengembangan backend dan frontend, desain antarmuka, integrasi fitur, pengujian, serta penyusunan laporan dan presentasi bersama anggota kelompok. |
| 2 | Muhammad Hadziq | 2510512031 | Berpartisipasi dalam analisis kebutuhan, perancangan sistem, penyusunan database, pengembangan backend dan frontend, desain antarmuka, integrasi fitur, pengujian, serta penyusunan laporan dan presentasi bersama anggota kelompok. |
| 3 | Radhitya Fadlurrahman | 2510512022 | Berpartisipasi dalam analisis kebutuhan, perancangan sistem, penyusunan database, pengembangan backend dan frontend, desain antarmuka, integrasi fitur, pengujian, serta penyusunan laporan dan presentasi bersama anggota kelompok. |

## Informasi Akademik

| Keterangan | Informasi |
|---|---|
| Nama Proyek | SIAKAM |
| Mata Kuliah | Praktikum Pemrograman Web |
| Dosen Pengampu | Dr. Susanto, M.Kom |
| Program Studi | S1 Sistem Informasi |
| Fakultas | Ilmu Komputer |
| Universitas | UPN "Veteran" Jakarta |
| Tahun | 2026 |

---

<div align="center">

**SIAKAM — Sistem Informasi Pelaporan Fasilitas Kampus**

_Dikembangkan sebagai proyek akademik Praktikum Pemrograman Web._

Universitas Pembangunan Nasional "Veteran" Jakarta

</div>
