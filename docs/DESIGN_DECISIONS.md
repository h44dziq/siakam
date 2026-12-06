# DESIGN_DECISIONS

## Arah visual

Identitas yang dipilih: **risalah operasional institusi** — halaman terasa seperti catatan resmi fakultas yang disusun rapi, bukan dashboard SaaS generik.

- Latar batu kapur hangat, masthead navy, aksen kuningan.
- Informasi dibuka sebagai section; kartu tidak lagi menjadi wadah utama.
- Garis hanya dipakai untuk batas yang punya fungsi: kepala halaman, awal section, kepala tabel, dan pemisah copyright.
- Tanpa gradien dekoratif, tanpa bayangan melayang, tanpa sudut besar.
- Komposisi tiap peran mengikuti pekerjaannya: mahasiswa personal dan berurutan, admin padat dan berorientasi aksi, pemimpin analitis dan berorientasi evaluasi.

## Kenapa bukan pola umum

Pola yang sengaja dihindari: sidebar gelap template, grid kartu seragam, garis pada setiap baris, border pada setiap elemen kecil, ikon dekoratif di setiap judul, badge berwarna-warni tanpa alasan, dan simetri kaku. Pola itu membuat halaman terasa sama dan menambah lapisan visual tanpa menambah pemahaman.

## Struktur halaman

- **Masthead horizontal** dengan lambang UPN, nama SIAKAM, navigasi per peran, identitas pengguna, dan tombol keluar. Navigasi tidak lagi memakai sidebar dashboard.
- **Halaman gabungan** memakai penanda bab bernomor (`01 — Ringkasan`, `02 — Analisis`, `03 — Rekapitulasi`) dan anchor nav yang mengikuti posisi scroll.
- **Ringkasan pembuka** (`brief`) menggabungkan satu pernyataan kondisi dengan empat angka; satu garis di atasnya menjadi batas, bukan kotak.
- **Tabel terbuka**: hanya kepala tabel yang bergaris, baris dipisahkan oleh ruang dan hover, bukan garis di setiap baris.
- **Filter** menyatu dengan halaman di bawah satu garis; bukan panel berbingkai.
- Halaman admin dan pemimpin berbeda penekanan: admin berorientasi tindakan (tab status, tombol tangani), pemimpin berorientasi evaluasi (tren, temuan, peringkat).
- Halaman data master memakai subnav Gedung/Ruangan/Kategori yang sama.

## Tipografi

- **IBM Plex Sans** (400, 500, 600, 700) untuk teks dan judul; **IBM Plex Mono** (400, 500) untuk angka, label teknis, tanggal, dan data.
- Font disimpan lokal di `resources/fonts/` dan di-bundle Vite, sehingga tidak ada permintaan ke Google Fonts dan tidak ada risiko gagal muat.
- Judul halaman 30–40px dengan tracking rapat; judul bab 25px; judul section 21px; teks 14,5px; label 10–10,5px.
- Serif tidak dipakai. Serif sebelumnya cenderung menjadi hiasan di setiap judul; karakter institusi sekarang dibawa oleh Plex Sans, skala, berat, dan spasi.
- Angka besar memakai Plex Mono dengan angka tabular agar kolom data sejajar.

## Warna

| Token | Nilai | Pemakaian |
|---|---|---|
| `--paper` | `#f3f1eb` | latar halaman |
| `--surface` | `#fbfaf5` | bidang input / panel kecil |
| `--navy` | `#172536` | masthead, footer, panel auth |
| `--ink` | `#191d24` | teks utama |
| `--muted` | `#69707a` | teks sekunder |
| `--accent` | `#7d5312` | aksi utama, penanda aktif |
| `--accent-bright` | `#d7a445` | aksen di atas navy |
| `--green` | `#2c6a4a` | selesai / baik |
| `--amber` | `#b06a12` | menunggu verifikasi |
| `--blue` | `#2b5c86` | sedang diproses |
| `--red` | `#a33226` | kesalahan / bahaya |

Navy dan kuningan mengacu pada identitas institusi UPN Veteran Jakarta. Warna status selalu disertai teks, tidak hanya warna. Aksen tidak dipakai untuk semua elemen sekaligus.

## Garis dan permukaan

- Tidak ada border pada card; `.card` sekarang hanya pembungkus semantik tanpa kotak.
- Tidak ada garis antar baris tabel; hover memberi penanda aksen tipis di tepi kiri.
- Tidak ada garis pada setiap item footer atau setiap baris jam layanan.
- Garis yang tersisa: kepala halaman, awal section ringkasan, kepala tabel, batas chapter, pemisah copyright, dan progress track.
- Permukaan berwarna hanya dipakai pada input, alert, dan elemen yang memang perlu dibedakan.

## Interaksi

- Nav aktif ditandai garis kuningan dan warna terang; hover memberi umpan balik halus.
- Masthead menjadi drawer di bawah 1160px; overlay dan Escape menutupnya; `aria-expanded` mengikuti status.
- Filter dengan `data-auto` langsung mengirim form saat nilai berubah.
- Anchor nav memakai scroll-spy sederhana; pengguna tetap bisa mengklik.
- Dialog memakai `<dialog>` native.
- Tombol nonaktif sementara setelah form dikirim untuk mencegah klik ganda.
- Pratinjau foto sebelum unggah.
- Hover baris tabel dan kartu laporan memberi penanda tanpa garis permanen.
- Semua transisi dimatikan saat `prefers-reduced-motion`.

## Responsif

- ≥1160px: masthead horizontal penuh, grid dua/tiga kolom, ringkasan dua kolom.
- 1180–1160px: grid empat menjadi dua kolom.
- <1160px: navigasi menjadi drawer, konten satu kolom.
- <720px: filter menumpuk penuh, kolom tabel sekunder disembunyikan (`hide-sm`), tombol aksi tetap terlihat.
- <460px: angka ringkasan menjadi satu kolom, footer memakai dua kolom ringkas.

## Footer institusi

Footer adalah penutup dokumen, bukan tabel tambahan. Satu bidang navy dengan lima kelompok informasi: identitas fakultas + lambang UPN, alamat + petunjuk arah, email + WhatsApp, jam layanan, serta Instagram + YouTube.

- Tidak ada garis pemisah antar baris; pengelompokan memakai jarak dan hierarki teks.
- Jam layanan dikelompokkan per hari: Senin–Kamis dengan istirahatnya, lalu Jumat dengan istirahatnya.
- Lambang resmi UPN "Veteran" Jakarta ada di `public/images/logo-upn.png`, ditempatkan pada bidang putih agar tetap terbaca.
- Halaman internal memakai varian `is-compact`: padding lebih rapat dan catatan singkat disembunyikan, tetapi semua informasi tetap ada.
- Footer berada di normal document flow. Pada halaman internal, `margin-top: auto` menempelkannya ke bawah viewport bila konten pendek; ia tidak pernah fixed atau menutupi konten.
- Di bawah 720px, footer menjadi dua kolom; identitas melebar penuh.
- Tautan eksternal memakai `target="_blank"` + `rel="noopener"`.

## Aksesibilitas

- Skip link ke konten utama.
- `aria-current="page"` pada nav aktif.
- Fokus terlihat (`:focus-visible`).
- Status memakai teks + warna.
- Tabel tetap dapat digulir horizontal, tetapi aksi utama tidak ikut hilang di ponsel.
