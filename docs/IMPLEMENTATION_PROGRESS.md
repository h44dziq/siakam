# IMPLEMENTATION_PROGRESS

Terakhir diperbarui: 6 Desember 2026

## Selesai

### Struktur informasi

- Admin: Manajemen Laporan + Rekapitulasi digabung menjadi satu halaman `/admin/laporan`.
- Pemimpin: Monitoring + Analytics + Rekapitulasi + Insight digabung menjadi `/pemimpin/monitoring` dengan tiga bab dan anchor nav.
- `/admin`, `/admin/rekapitulasi`, `/pemimpin`, `/pemimpin/analytics`, `/pemimpin/rekapitulasi`, `/pemimpin/insight` menjadi redirect; query string dipertahankan untuk pemimpin.
- `User::homeRoute()` mengarah ke halaman kanonik.
- Navigasi masthead per peran: mahasiswa (Beranda, Buat Laporan, Riwayat, Profil), admin (Laporan, Data Fasilitas, Pengguna, Profil), pemimpin (Monitoring, Profil).
- Subnav bersama Gedung/Ruangan/Kategori pada halaman data master.
- 4 controller dan 6 view lama dihapus.

### Master data lokasi

- Dua gedung resmi: **Gedung Dewi Sartika** (22 ruangan) dan **Gedung Ki Hajar Dewantara** (21 ruangan), masing-masing dengan lantai 1–4.
- Dewi Sartika memakai `Ruang 201`–`Ruang 404`; Ki Hajar memakai `FIKLAB 201`–`FIKLAB 404`. Tidak ada nama VICLAB.
- Kolom `floor` ditambahkan ke `rooms` agar nama yang sama di lantai berbeda (mis. Toilet Pria) tetap unik per baris.
- `App\Support\FacilityLayout` menjadi sumber tunggal susunan lokasi; seeder dan migrasi memanggilnya.
- Migrasi `2026_12_05_000002_purge_legacy_locations.php` menghapus Gedung A/B/C dan gedung dummy lain beserta ruangan serta laporan dummy yang menunjuk ke sana. Tidak ada laporan pada lokasi resmi yang dihapus.
- Seeder membuat ulang 120 laporan dummy di kedua gedung dengan 10 kategori, tiga status, dan sebaran tanggal 12 bulan; setiap ruangan mendapat minimal dua laporan.
- Laporan dummy ditandai `reports.is_demo`, sehingga seeder tidak menggandakan data dan laporan pengguna asli tidak memblokir seeding.
- Form laporan menampilkan ruangan sesuai gedung yang dipilih, lengkap dengan lantai (`Lantai 2 · FIKLAB 201`).
- Admin dapat mengisi lantai saat menambah/mengubah ruangan. Detail laporan, tabel admin/pemimpin, analitik, dan CSV menampilkan lantai.
- Admin dapat memfilter ruangan berdasarkan gedung, lantai, dan nama; halaman laporan admin/pemimpin dapat difilter berdasarkan gedung, lantai, dan ruangan.
- Halaman Data Gedung menampilkan jumlah ruangan dan laporan per gedung.

### Admin — Laporan

- Ringkasan editorial: total, baru, diproses, selesai, persentase penyelesaian, progres.
- Tab status dengan jumlah per status; ringkasan tidak terpengaruh filter status.
- Filter: pencarian pelapor, gedung, kategori, tanggal, urutan.
- Tabel: laporan, pelapor, lokasi, tanggal, usia, status, aksi.
- Ekspor CSV sesuai filter.
- Prompt "perlu verifikasi" yang menautkan ke tab terkait.

### Pemimpin — Monitoring

- Bab 01 Ringkasan: total, status, penyelesaian, pertumbuhan bulan ini vs bulan lalu, laporan perlu perhatian, aktivitas terakhir.
- Bab 02 Analisis: tren 12 bulan (masuk vs selesai), donut status, peringkat kategori/gedung/ruangan, lima temuan otomatis, rata-rata jam penanganan.
- Bab 03 Rekapitulasi: filter lengkap (pelapor, bulan, tahun, gedung, ruangan, kategori, status, urutan), tabel, ekspor CSV.
- Pemilih tahun untuk ringkasan + analisis.
- Anchor nav dengan scroll-spy.

### Mahasiswa

- Beranda personal: sapaan, ringkasan laporan sendiri, laporan terbaru dengan stepper status, enam aktivitas terakhir, panduan agar cepat ditangani.
- Riwayat dengan filter status dan kartu laporan.
- Form buat laporan dan halaman detail dipertahankan; tampilan disesuaikan dengan sistem desain baru.

### Footer institusi

- Footer bersama (`partials/footer.blade.php`) di semua halaman: lambang UPN, nama fakultas/universitas, alamat, email, WhatsApp, jam layanan, Instagram, YouTube, dan Google Maps.
- Informasi dikelompokkan tanpa garis per baris; jam layanan disusun per hari beserta waktu istirahatnya.
- Varian compact untuk halaman internal; varian penuh untuk halaman masuk/daftar.
- Berada di normal flow, menempel ke bawah viewport saat konten pendek, dan tidak menutupi konten.
- Footer mobile memakai dua kolom ringkas (tinggi ±471px pada 390px), bukan tumpukan satu kolom yang panjang.
- Lambang resmi disimpan di `public/images/logo-upn.png`.

### Desain dan frontend

- `resources/css/app.css` ditulis ulang untuk identitas institusional: palet batu kapur–navy–kuningan, masthead horizontal, section terbuka, garis selektif, tabel tanpa garis baris, footer terkelompok.
- Tipografi IBM Plex Sans dan IBM Plex Mono disimpan lokal di `resources/fonts/` dan di-bundle Vite; tidak ada permintaan font eksternal.
- Kartu tidak lagi menjadi wadah utama: `.card` tampil tanpa border, background, atau bayangan; informasi dipisahkan oleh whitespace dan hierarki.
- Interaksi: drawer mobile dengan `aria-expanded`, Escape, filter otomatis, dialog konfirmasi, pratinjau foto, scroll-spy, pencegahan klik ganda, hover baris.
- Perbaikan mobile: navigasi menjadi drawer di bawah 1160px, kolom sekunder tabel disembunyikan, tombol aksi tetap terlihat, footer dua kolom ringkas.

## Verifikasi

### Otomatis

```
php artisan test
→ 42 tes lulus, 365 assertion

npm run build
→ vite build sukses (CSS ±41.2 kB, JS ±3.0 kB, enam berkas font lokal)
```

Cakupan tes:

- Semua halaman utama per peran dapat dirender.
- Redirect halaman lama berfungsi.
- Admin dan pemimpin hanya bisa membuka area masing-masing.
- Mahasiswa tidak bisa membuka area admin/pemimpin.
- Halaman gabungan menampilkan ringkasan, analisis, dan rekap.
- Filter status dan tahun tidak error.
- Filter status tidak valid diabaikan (tidak menghasilkan 500).
- Ekspor CSV admin dan pemimpin mengembalikan `text/csv`; sel yang diawali karakter formula dinetralkan.
- Footer institusi tampil di halaman publik dan internal, lengkap dengan kontak, jam, tautan, dan lambang.
- Seeder membuat tepat 2 gedung dan 43 ruangan dengan lantai yang benar; dijalankan dua kali tidak menggandakan data.
- Seeder membuat 120 laporan dummy di kedua gedung, 10 kategori, ketiga status terisi, dan minimal dua laporan per ruangan.
- Nama Dewi Sartika tidak memakai FIKLAB; Ki Hajar memakai FIKLAB; tidak ada VICLAB.
- Dropdown lokasi hanya memuat ruangan milik gedung terpilih, dan ruangan beda gedung tidak bisa ditukar saat menyimpan laporan.
- Detail laporan menampilkan gedung, lantai, dan ruangan.
- Migrasi pembersihan menghapus gedung/ruangan lama beserta laporan dummy-nya, tetapi tidak menyentuh laporan pada lokasi resmi.
- Admin dapat menyimpan dan mengubah lantai ruangan.
- Filter gedung + lantai + ruangan menghasilkan jumlah laporan yang sama di halaman admin dan pemimpin.

### Browser

Diuji dengan Chromium headless pada aplikasi berjalan (`php artisan serve`), desktop 1440×900 dan mobile 390×844:

- Login, daftar, admin laporan, data gedung, pengguna, profil, detail laporan.
- Pemimpin monitoring (desktop), termasuk anchor nav dan scroll-spy.
- Mahasiswa beranda, riwayat, form buat laporan (desktop + mobile).
- Font Plex Sans dan Plex Mono benar-benar termuat (`document.fonts.check`).
- Tidak ada error console atau request gagal.
- Tidak ada overflow horizontal pada 1440px, 1200px, 1100px, dan 390px.
- Kontrol urutan benar-benar mengubah hasil (baris tertua tampil lebih dulu).
- Pencarian `Dimas` hanya menampilkan 15 laporan milik pelapor tersebut.
- Tab status `Diproses` hanya menampilkan badge Diproses.
- Dialog "Tambah admin" terbuka dan tertutup dengan benar.
- Dropdown ruangan baru aktif setelah gedung dipilih; Gedung Dewi Sartika menampilkan 22 ruangan tanpa awalan FIKLAB, Gedung Ki Hajar menampilkan 21 ruangan berawalan FIKLAB, semuanya dengan label lantai.
- Pemilih gedung admin/pemimpin hanya menampilkan dua gedung resmi; filter ruangan pemimpin menampilkan `Lantai N · nama ruangan`.
- Halaman data ruangan admin menampilkan input lantai dan filter gedung/lantai/nama; filter Gedung Dewi Sartika + Lantai 2 menampilkan 6 ruangan.
- Halaman data gedung menampilkan 22 ruangan/63 laporan (Dewi) dan 21 ruangan/57 laporan (Ki Hajar).
- Tidak ada teks Gedung A/B/C di form laporan, data gedung, laporan admin, maupun monitoring pemimpin.
- Filter lantai 2 di laporan admin menampilkan 31 laporan dan label lokasi berisi gedung + lantai.
- Footer terlihat di semua halaman yang diuji, lambang termuat, dan tautan mengarah ke alamat yang benar.
- Drawer navigasi mobile terbuka/tutup dengan benar dan `aria-expanded` berubah.

## Sisa pekerjaan / batasan yang diketahui

- Belum ada tes regresi visual otomatis; pemeriksaan tampilan masih manual lewat browser. Perubahan CSS berikutnya perlu dicek pada 1440px, 1200px, 1100px, dan 390px.
- Ekspor hanya CSV, belum Excel/PDF (sesuai implementasi lama).
- Status laporan tetap hanya maju, tanpa rollback (aturan bisnis lama).
- Nama route lama dipertahankan sebagai redirect; bisa dihapus setelah tidak ada bookmark/link eksternal.
- Data demo membuat "usia laporan" terus bertambah; itu perilaku data, bukan bug.
- Migrasi pembersihan bersifat destruktif untuk data di luar dua gedung resmi: laporan yang menunjuk Gedung A/B/C atau ruangan lama ikut terhapus. Ini disengaja karena seluruh data tersebut adalah data dummy; backup database tetap dibuat sebelum migrasi dijalankan.
- Tidak ada mode gelap; tidak diminta.
