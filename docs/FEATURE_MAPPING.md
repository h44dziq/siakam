# FEATURE_MAPPING

## Peta halaman lama → baru

| Sebelum | Sesudah |
|---|---|
| Admin/Dashboard (ringkasan, top ruangan, per kategori, filter bulan/tahun) | `/admin/laporan` bagian ringkasan |
| Admin/Rekapitulasi (semua laporan, filter, ekspor) | `/admin/laporan` bagian tabel + filter + ekspor |
| Pemimpin/Dashboard (ringkasan, top 3 ruangan, per kategori) | `/pemimpin/monitoring` bab 01 Ringkasan |
| Pemimpin/Analytics (tren, grafik) | `/pemimpin/monitoring` bab 02 Analisis |
| Pemimpin/Insight (temuan otomatis) | `/pemimpin/monitoring` bab 02, daftar Temuan data |
| Pemimpin/Rekapitulasi (filter, tabel, ekspor) | `/pemimpin/monitoring` bab 03 Rekapitulasi |
| `admin.dashboard` | redirect ke `admin.laporan.index` |
| `admin.rekapitulasi` | redirect ke `admin.laporan.index` |
| `pemimpin.dashboard` | redirect ke `pemimpin.monitoring` |
| `pemimpin.analytics` | redirect ke `pemimpin.monitoring` (query dipertahankan) |
| `pemimpin.rekapitulasi` | redirect ke `pemimpin.monitoring` (query dipertahankan) |
| `pemimpin.insight` | redirect ke `pemimpin.monitoring` (query dipertahankan) |

## Route kanonik

### Admin

| Method | URL | Nama | Fungsi |
|---|---|---|---|
| GET | `/admin/laporan` | `admin.laporan.index` | Ringkasan + filter + tabel |
| GET | `/admin/laporan/export` | `admin.laporan.export` | Unduh CSV sesuai filter |
| PATCH | `/admin/laporan/{report}/status` | `admin.laporan.status` | Majukan status + catatan |
| GET | `/admin/gedung` | `admin.gedung.*` | CRUD gedung |
| GET | `/admin/ruangan` | `admin.ruangan.*` | CRUD ruangan + lantai |
| GET | `/admin/kategori` | `admin.kategori.*` | CRUD kategori |
| GET | `/admin/pengguna/{tab?}` | `admin.users*` | Manajemen pengguna |

### Pemimpin

| Method | URL | Nama | Fungsi |
|---|---|---|---|
| GET | `/pemimpin/monitoring` | `pemimpin.monitoring` | Ringkasan + analisis + rekap |
| GET | `/pemimpin/monitoring/export` | `pemimpin.export` | Unduh CSV sesuai filter |
| GET | `/pemimpin/rekapitulasi/export` | `pemimpin.rekapitulasi.export` | Alias lama, controller sama |

### Mahasiswa

| Method | URL | Nama | Fungsi |
|---|---|---|---|
| GET | `/mahasiswa` | `mahasiswa.dashboard` | Beranda pribadi |
| GET | `/mahasiswa/riwayat` | `mahasiswa.riwayat` | Riwayat + filter status |
| GET | `/mahasiswa/laporan/buat` | `mahasiswa.laporan.create` | Form laporan |
| POST | `/mahasiswa/laporan` | `mahasiswa.laporan.store` | Simpan laporan |

### Bersama

| Method | URL | Nama | Fungsi |
|---|---|---|---|
| GET | `/laporan/{report}` | `laporan.show` | Detail + histori + aksi admin |
| GET | `/foto/{report}` | `foto.show` | Foto bukti (privat) |
| GET/PUT | `/profil` | `profil.*` | Nama + password |

## Master data lokasi

Susunan resmi ada di `App\Support\FacilityLayout::BUILDINGS` dan dipakai oleh seeder serta migrasi.

- **Gedung Dewi Sartika** (22 ruangan): Lantai 1 `Ruang Sekretariat BEM FIK`, `Playground`, `Toilet Pria`, `Toilet Wanita`; Lantai 2 `Ruang 201`–`204` + toilet pria/wanita; Lantai 3–4 `Ruang 301`–`404` + toilet pria/wanita.
- **Gedung Ki Hajar Dewantara** (21 ruangan): Lantai 1 `Selasar`, `Digi Lab`, `Masjid`, `Ruang TU`, `Ruang Dosen`; Lantai 2 `FIKLAB 201`–`204` + `Toilet Pria`; Lantai 3 `FIKLAB 301`–`304` + `Toilet Wanita`; Lantai 4 `FIKLAB 401`–`404` + `Toilet Pria` + `Ruang KSM Robotik`.
- Dropdown lokasi memfilter ruangan berdasarkan gedung yang dipilih dan menampilkan lantai, mis. `Lantai 2 · FIKLAB 201`.
- Gedung/ruangan lama di luar susunan resmi dihapus oleh migrasi, termasuk laporan dummy yang menunjuk ke sana.

## Filter per halaman

### `/admin/laporan`

`q` (nama/NIM pelapor), `status` (lewat tab: semua/dilaporkan/diproses/selesai), `building_id`, `floor`, `room_id`, `category_id`, `from`, `to`, `sort` (`latest|oldest`).

- Ringkasan mengikuti semua filter **kecuali** `status`, sehingga angka tiap status tetap konsisten saat tab dipilih.
- Tabel mengikuti `status` juga.
- Pagination 15 baris, query string dipertahankan.
- Controller juga menerima `month`, `year`, `room_id` lewat URL (dipakai ekspor/bookmark), walau kontrol UI admin hanya menampilkan sebagian.

### `/pemimpin/monitoring`

- Pemilih tahun di kepala halaman mengatur ringkasan + analisis (`year`).
- Filter rekap: `q`, `month`, `year`, `building_id`, `floor`, `room_id`, `category_id`, `status`, `sort`.
- Ringkasan dan analisis selalu untuk tahun terpilih; rekap memakai filter sendiri (default semua tahun).
- Ekspor CSV memakai filter rekap yang sedang aktif.

## Data dan perhitungan

Semua angka berasal dari database melalui `App\Support\ReportStats`:

- `statuses()` — total + jumlah per status
- `trend($year)` — 12 bulan laporan masuk dan selesai
- `byCategory()`, `byBuilding()`, `topRooms()` — peringkat
- `avgResolutionHours()` — rata-rata jam sampai selesai
- `attention()` — laporan terbuka terlama
- `period()` — basis query per tahun

Ekspor CSV memakai `App\Support\ReportCsv` dan mengikuti filter yang sama dengan halaman.

## Komponen Blade

| Komponen | Dipakai di |
|---|---|
| `report-table` | Rekap pemimpin |
| `chart-area`, `chart-bars`, `chart-donut` | Analisis pemimpin |
| `rank-list` | Peringkat kategori/gedung/ruangan |
| `status-badge` | Semua daftar laporan |
| `empty-state` | Semua daftar kosong |
| `icon` | Navigasi dan aksi |
| `partials.pagination` | Pagination global |
| `partials.master-nav` | Subnav Gedung/Ruangan/Kategori |

## File yang dihapus

Controller: `Admin/DashboardController`, `Pemimpin/DashboardController`, `Pemimpin/AnalyticsController`, `Pemimpin/InsightController`.

View: `admin/dashboard`, `admin/rekapitulasi`, `pemimpin/dashboard`, `pemimpin/analytics`, `pemimpin/rekapitulasi`, `pemimpin/insight`.

Tidak ada route yang mengarah ke file-file tersebut; nama route lamanya dipertahankan sebagai redirect.
