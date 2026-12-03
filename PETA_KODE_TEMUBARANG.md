# Peta Kode Fitur dan Tampilan TemuBarang

Dokumen ini memetakan setiap fitur dan tampilan aplikasi **TemuBarang** ke lokasi kode di proyek.

Format referensi: `file:baris`. Nomor baris dapat bergeser jika file diedit.

Verifikasi terakhir: 2 Desember 2026. Seluruh rentang baris sudah dicocokkan ulang dengan file aktual.

---

## 0. Peta Alur Kode

| Bagian | Lokasi |
|---|---|
| Definisi route | `routes/web.php:13-43` |
| Controller auth | `app/Http/Controllers/AuthController.php` |
| Controller beranda | `app/Http/Controllers/BerandaController.php` |
| Controller laporan | `app/Http/Controllers/LaporanController.php` |
| Controller admin | `app/Http/Controllers/Admin/DashboardController.php` |
| Validasi form laporan | `app/Http/Requests/SimpanLaporanRequest.php` |
| Middleware admin | `app/Http/Middleware/HanyaAdmin.php` |
| Model laporan | `app/Models/LaporanBarang.php`, `LaporanHilang.php`, `LaporanDitemukan.php` |
| Model pengguna | `app/Models/Pengguna.php`, `Admin.php`, `Mahasiswa.php` |
| Tampilan | `resources/views/` |
| Komponen tampilan | `resources/views/components/` |
| JavaScript | `public/js/app.js` |
| CSS | `public/css/app.css` |
| Struktur database | `database/migrations/` |
| Data awal kategori/admin | `database/seeders/` |

Alurnya: **route → controller → model/validasi → Blade view → CSS/JS**.

---

## 1. Halaman Masuk

| Bagian | Lokasi kode |
|---|---|
| Route GET `/masuk` | `routes/web.php:14` |
| Route POST `/masuk` | `routes/web.php:15` |
| Method form login | `AuthController.php:19-22` |
| Proses login | `AuthController.php:24-43` |
| Validasi email & password | `AuthController.php:26-29` |
| Cek kredensial | `AuthController.php:31-35` |
| Regenerasi session | `AuthController.php:37` |
| Redirect setelah login | `AuthController.php:42` |
| Tampilan form login | `resources/views/auth/login.blade.php:4-33` |
| Layout dua kolom auth | `resources/views/layouts/auth.blade.php:10-33` |
| Panel kiri biru | `layouts/auth.blade.php:11-25` |
| Tombol tampilkan sandi | `auth/login.blade.php:21-24` + `public/js/app.js:21-33` |
| Checkbox "Ingat saya" | `auth/login.blade.php:28-30` |
| CSS halaman auth | `public/css/app.css:324-334` |
| Responsif auth | `public/css/app.css:358-362` |

Login memakai `redirect()->intended(...)` di `AuthController.php:42`, sehingga URL yang semula dituju bisa didahulukan sebelum halaman utama sesuai peran.

Redirect setelah login memakai `getHalamanUtama()`:

- Mahasiswa → `home` di `app/Models/Pengguna.php:86-89`
- Admin → `admin.dashboard` di `app/Models/Admin.php:29-32`

---

## 2. Halaman Daftar

| Bagian | Lokasi kode |
|---|---|
| Route GET `/daftar` | `routes/web.php:16` |
| Route POST `/daftar` | `routes/web.php:17` |
| Method form registrasi | `AuthController.php:45-48` |
| Proses registrasi | `AuthController.php:50-70` |
| Validasi nama, NIM, email, HP, password | `AuthController.php:52-58` |
| Akun dibuat sebagai Mahasiswa | `AuthController.php:60-66` |
| Simpan akun | `AuthController.php:67` |
| Tampilan form daftar | `resources/views/auth/register.blade.php:4-57` |
| Field nama | `auth/register.blade.php:12-16` |
| Field NIM & nomor HP | `auth/register.blade.php:18-31` |
| Field email | `auth/register.blade.php:33-38` |
| Password & konfirmasi | `auth/register.blade.php:40-54` |
| Setter validasi nama/NIM/email/HP | `app/Models/Pengguna.php:99-167` |
| Setter password | `Pengguna.php:170-179` |
| Hash password otomatis | `Pengguna.php:34` |
| Role awal Mahasiswa | `Pengguna.php:21-25`, `app/Models/Mahasiswa.php:12` |

---

## 3. Beranda Mahasiswa

| Bagian | Lokasi kode |
|---|---|
| Route `/` | `routes/web.php:24` |
| Controller beranda | `BerandaController.php:14-31` |
| Admin dialihkan ke dashboard | `BerandaController.php:16-18` |
| Hitung jumlah status | `BerandaController.php:20-27` |
| Ambil 6 laporan terbaru | `BerandaController.php:29` |
| Tampilan beranda | `resources/views/beranda.blade.php:4-107` |
| Hero & pencarian | `beranda.blade.php:6-24` |
| Chip kategori | `beranda.blade.php:18-21` |
| Kartu ringkasan jumlah | `beranda.blade.php:26-38` |
| Dua tombol aksi hilang/temuan | `beranda.blade.php:41-55` |
| Laporan terbaru | `beranda.blade.php:59-79` |
| Empty state beranda | `beranda.blade.php:65-71` |
| Bagian "Cara kerja" | `beranda.blade.php:82-105` |
| CSS hero | `public/css/app.css:247-268` |
| CSS kartu ringkasan | `public/css/app.css:257-268` |
| CSS dua aksi | `public/css/app.css:271-278` |
| CSS langkah | `public/css/app.css:280-283` |
| Data kategori | `database/seeders/KategoriSeeder.php:12-21` |

---

## 4. Halaman Semua Laporan

| Bagian | Lokasi kode |
|---|---|
| Route `/laporan` | `routes/web.php:26` |
| Controller daftar laporan | `LaporanController.php:27-40` |
| Admin dialihkan | `LaporanController.php:29-31` |
| Ambil parameter filter | `LaporanController.php:33` |
| Pagination 9 laporan | `LaporanController.php:36` |
| Tampilan halaman | `resources/views/laporan/index.blade.php:4-35` |
| Judul & tombol buat | `laporan/index.blade.php:5-11` |
| Include filter | `laporan/index.blade.php:13` |
| Jumlah hasil | `laporan/index.blade.php:15-19` |
| Empty state | `laporan/index.blade.php:20-26` |
| Grid kartu | `laporan/index.blade.php:28-32` |
| Pagination | `laporan/index.blade.php:33` |
| Komponen kartu laporan | `resources/views/components/kartu-laporan.blade.php:1-24` |
| Komponen status | `resources/views/components/lencana-status.blade.php:1-2` |
| CSS grid kartu | `public/css/app.css:176-190` |
| CSS pagination | `public/css/app.css:205-209` |
| View pagination kustom | `resources/views/vendor/pagination/temubarang.blade.php:1-31` |

### Pencarian dan Filter

| Fitur | Lokasi kode |
|---|---|
| Form filter | `resources/views/laporan/_filter.blade.php:5-60` |
| Filter nama/deskripsi | `_filter.blade.php:8-11` |
| Filter jenis | `_filter.blade.php:13-19` |
| Filter kategori | `_filter.blade.php:21-27` |
| Filter lanjutan (details) | `_filter.blade.php:30-54` |
| Filter lokasi | `_filter.blade.php:34-36` |
| Filter status | `_filter.blade.php:38-46` |
| Filter tanggal dari/sampai | `_filter.blade.php:47-55` |
| Tombol terapkan/reset | `_filter.blade.php:57-60` |
| Logika pencarian | `app/Models/LaporanBarang.php:124-140` |
| Pencarian nama/deskripsi | `LaporanBarang.php:128-134` |
| Filter jenis/kategori/status | `LaporanBarang.php:135-137` |
| Filter lokasi | `LaporanBarang.php:138` |
| Filter rentang tanggal | `LaporanBarang.php:139` |
| Urut terbaru | `LaporanBarang.php:140` |
| CSS filter | `public/css/app.css:197-201` |

---

## 5. Halaman Buat Laporan

| Bagian | Lokasi kode |
|---|---|
| Route form buat | `routes/web.php:27` |
| Route simpan laporan | `routes/web.php:28` |
| Controller form buat | `LaporanController.php:42-51` |
| Pilih kelas sesuai jenis | `LaporanController.php:44` |
| Controller simpan | `LaporanController.php:53-71` |
| Buat objek laporan | `LaporanController.php:57-60` |
| Simpan foto | `LaporanController.php:62-64` |
| Simpan laporan | `LaporanController.php:66` |
| Redirect ke detail | `LaporanController.php:68-70` |
| Tampilan halaman buat | `resources/views/laporan/create.blade.php:4-21` |
| Form bersama | `resources/views/laporan/_form.blade.php:7-99` |
| Pilihan jenis laporan | `_form.blade.php:13-25` |
| Nama barang | `_form.blade.php:29-33` |
| Kategori | `_form.blade.php:35-44` |
| Deskripsi | `_form.blade.php:46-52` |
| Lokasi & tanggal | `_form.blade.php:54-67` |
| Kontak WhatsApp | `_form.blade.php:70-77` |
| Upload foto | `_form.blade.php:79-94` |
| Tombol kirim/batal | `_form.blade.php:96-99` |
| Validasi form | `app/Http/Requests/SimpanLaporanRequest.php:22-41` |
| Validasi jenis hanya saat POST | `SimpanLaporanRequest.php:35-38` |
| Pesan validasi Indonesia | `app/Support/PesanValidasi.php:12-54` |
| Constructor laporan | `app/Models/LaporanBarang.php:49-57` |
| Pemilih kelas laporan | `LaporanBarang.php:63-68` |
| Label dinamis per jenis | `LaporanBarang.php:85-101` |
| JS label dinamis | `public/js/app.js:109-127` |
| JS pratinjau foto | `public/js/app.js:73-95` |
| Batas foto 3 MB di JS | `public/js/app.js:82` |
| CSS upload | `public/css/app.css:297-301` |

---

## 6. Halaman Detail Laporan

| Bagian | Lokasi kode |
|---|---|
| Route detail | `routes/web.php:31` |
| Controller detail | `LaporanController.php:73-78` |
| Load relasi kategori & pelapor | `LaporanController.php:75` |
| Tampilan detail | `resources/views/laporan/show.blade.php:4-95` |
| Tombol kembali sesuai peran | `laporan/show.blade.php:5-9` |
| Foto atau placeholder | `laporan/show.blade.php:11-21` |
| Label jenis & status | `laporan/show.blade.php:23-27` |
| Deskripsi polimorfik | `laporan/show.blade.php:29-30` |
| Info kategori/lokasi/tanggal | `laporan/show.blade.php:32-37` |
| Kartu kontak | `laporan/show.blade.php:39-55` |
| Tombol WhatsApp | `laporan/show.blade.php:47-52` |
| Pesan sudah selesai | `laporan/show.blade.php:44-45` |
| Bagian kelola laporan | `laporan/show.blade.php:57-89` |
| Cek hak mengelola | `laporan/show.blade.php:57` |
| Tombol ubah | `laporan/show.blade.php:61` |
| Tombol buka kembali | `laporan/show.blade.php:63-68` |
| Tombol barang ditemukan | `laporan/show.blade.php:70-75` |
| Tombol tandai selesai | `laporan/show.blade.php:77-82` |
| Tombol hapus | `laporan/show.blade.php:85-89` |
| CSS detail | `public/css/app.css:304-321` |

### Isi Detail dari Model

| Method | Lokasi |
|---|---|
| `getDeskripsi()` laporan hilang | `app/Models/LaporanHilang.php:51-63` |
| `getDeskripsi()` laporan ditemukan | `app/Models/LaporanDitemukan.php:57-69` |
| `getLabelJenis()` | `LaporanHilang.php:14-17`, `LaporanDitemukan.php:20-23` |
| `getLabelLokasi()` | `LaporanHilang.php:19-22`, `LaporanDitemukan.php:25-28` |
| `getLabelTanggal()` | `LaporanHilang.php:24-27`, `LaporanDitemukan.php:30-33` |
| `getLabelPelapor()` | `LaporanHilang.php:29-32`, `LaporanDitemukan.php:35-38` |
| `getTeksHubungi()` | `LaporanHilang.php:34-37`, `LaporanDitemukan.php:40-43` |
| `getPetunjuk()` | `LaporanHilang.php:44-48`, `LaporanDitemukan.php:50-54` |
| Format nomor WhatsApp | `app/Models/LaporanBarang.php:207-224` |
| URL foto | `LaporanBarang.php:196-199` |

---

## 7. Halaman Ubah Laporan

| Bagian | Lokasi kode |
|---|---|
| Route form ubah | `routes/web.php:32` |
| Route update | `routes/web.php:33` |
| Controller form ubah | `LaporanController.php:92-100` |
| Cek hak akses | `LaporanController.php:94` |
| Controller update | `LaporanController.php:102-120` |
| Isi data baru | `LaporanController.php:106` |
| Ganti foto | `LaporanController.php:108-110` |
| Hapus foto | `LaporanController.php:111-113` |
| Simpan perubahan | `LaporanController.php:115` |
| Tampilan halaman ubah | `resources/views/laporan/edit.blade.php:4-20` |
| Keterangan jenis tidak bisa diubah | `laporan/edit.blade.php:8-11` |
| Form bersama | `laporan/_form.blade.php:7-99` |
| Checkbox hapus foto | `_form.blade.php:88-90` |
| Validasi update | `SimpanLaporanRequest.php:22-33` |

---

## 8. Halaman Laporan Saya

| Bagian | Lokasi kode |
|---|---|
| Route `/laporan-saya` | `routes/web.php:29` |
| Controller | `LaporanController.php:81-90` |
| Ambil laporan milik user | `LaporanController.php:83-87` |
| Relasi user → laporan | `app/Models/Pengguna.php:190-193` |
| Tampilan halaman | `resources/views/laporan/saya.blade.php:4-65` |
| Judul & jumlah laporan | `laporan/saya.blade.php:5-11` |
| Empty state | `laporan/saya.blade.php:13-19` |
| Tabel laporan | `laporan/saya.blade.php:21-63` |
| Thumbnail/ikon | `laporan/saya.blade.php:29-35` |
| Jenis & status | `laporan/saya.blade.php:37-38` |
| Tanggal | `laporan/saya.blade.php:39` |
| Aksi lihat/ubah | `laporan/saya.blade.php:41-43` |
| Aksi selesai | `laporan/saya.blade.php:44-50` |
| Aksi hapus | `laporan/saya.blade.php:52-57` |
| CSS tabel | `public/css/app.css:212-228` |
| Tabel responsif jadi kartu | `public/css/app.css:376-385` |

---

## 9. Fitur Status Laporan

| Bagian | Lokasi kode |
|---|---|
| Route ubah status | `routes/web.php:34` |
| Controller ubah status | `LaporanController.php:122-133` |
| Validasi status | `LaporanController.php:126-128` |
| Simpan status | `LaporanController.php:130` |
| Method `ubahStatus()` | `app/Models/LaporanBarang.php:149-157` |
| Method `tandaiSelesai()` | `LaporanBarang.php:160-163` |
| Method `sudahSelesai()` | `LaporanBarang.php:165-168` |
| Label status | `LaporanBarang.php:170-177` |
| Status yang boleh dipilih | `LaporanBarang.php:144-147` |
| Status laporan temuan | `app/Models/LaporanDitemukan.php:15-18` |
| Tombol "Barang sudah ditemukan" | `resources/views/laporan/show.blade.php:70-75` |
| Tombol "Buka kembali" | `laporan/show.blade.php:63-68` |
| Tombol "Tandai selesai" | `laporan/show.blade.php:77-82` |
| Dropdown status admin | `resources/views/admin/dashboard.blade.php:50-58` |
| JS auto-submit status | `public/js/app.js:98-101` |
| CSS status dropdown | `public/css/app.css:225-228` |

---

## 10. Fitur Hapus Laporan

| Bagian | Lokasi kode |
|---|---|
| Route hapus | `routes/web.php:35` |
| Controller hapus | `LaporanController.php:135-145` |
| Cek hak akses | `LaporanController.php:137` |
| Hapus laporan | `LaporanController.php:139` |
| Redirect sesuai peran | `LaporanController.php:141-144` |
| `hapusLaporan()` | `app/Models/LaporanBarang.php:181-186` |
| `hapusFoto()` | `LaporanBarang.php:188-193` |
| Tombol hapus di detail | `resources/views/laporan/show.blade.php:85-89` |
| Tombol hapus di laporan saya | `resources/views/laporan/saya.blade.php:52-57` |
| Tombol hapus di admin | `resources/views/admin/dashboard.blade.php:66-71` |
| Dialog konfirmasi | `resources/views/layouts/_dialog.blade.php:1-11` |
| JS dialog konfirmasi | `public/js/app.js:35-61` |
| CSS dialog | `public/css/app.css:167-172` |

---

## 11. Dashboard Admin

| Bagian | Lokasi kode |
|---|---|
| Route admin | `routes/web.php:38-43` |
| Middleware admin | `routes/web.php:38`, `app/Http/Middleware/HanyaAdmin.php:16-20` |
| Controller dashboard | `app/Http/Controllers/Admin/DashboardController.php:14-32` |
| Filter laporan | `DashboardController.php:16` |
| Pagination 10 laporan | `DashboardController.php:23` |
| Statistik status | `DashboardController.php:18-20, 26-28` |
| Jumlah mahasiswa | `DashboardController.php:29` |
| Tampilan dashboard | `resources/views/admin/dashboard.blade.php:4-80` |
| Lima kartu statistik | `admin/dashboard.blade.php:12-18` |
| Filter | `admin/dashboard.blade.php:20` |
| Empty state | `admin/dashboard.blade.php:24-29` |
| Tabel laporan | `admin/dashboard.blade.php:31-78` |
| Kolom pelapor | `admin/dashboard.blade.php:47` |
| Dropdown status | `admin/dashboard.blade.php:50-58` |
| Aksi lihat/ubah/hapus | `admin/dashboard.blade.php:62-72` |
| CSS statistik | `public/css/app.css:231-238` |
| CSS tabel | `public/css/app.css:212-228` |
| Cek admin lewat `isAdmin()` | `app/Models/Admin.php:18-21` |

---

## 12. Halaman Error

| Halaman | Lokasi kode |
|---|---|
| 403 | `resources/views/errors/403.blade.php:1` |
| 404 | `resources/views/errors/404.blade.php:1` |
| 419 | `resources/views/errors/419.blade.php:1` |
| Layout error | `resources/views/errors/pesan.blade.php:1-17` |
| Kode/status error | `errors/pesan.blade.php:10-15` |
| Pemicu 403 | `LaporanController.php:147-150`, `HanyaAdmin.php:16-20` |
| CSS error | `public/css/app.css:337-341` |

---

## 13. Autentikasi, Peran, dan Hak Akses

| Fitur | Lokasi kode |
|---|---|
| Group route tamu | `routes/web.php:13-18` |
| Group route login | `routes/web.php:21-35` |
| Group route admin | `routes/web.php:38-43` |
| Logout | `routes/web.php:22`, `AuthController.php:72-79` |
| Regenerasi session | `AuthController.php:37` |
| Invalidasi session logout | `AuthController.php:76-77` |
| Konstanta peran | `app/Models/Pengguna.php:21-25` |
| `getPeran()` mahasiswa | `Pengguna.php:69-72` |
| `getPeran()` admin | `app/Models/Admin.php:13-16` |
| `isAdmin()` mahasiswa | `Pengguna.php:74-77` |
| `isAdmin()` admin | `Admin.php:18-21` |
| `bolehMengelola()` mahasiswa | `Pengguna.php:80-83` |
| `bolehMengelola()` admin | `Admin.php:24-27` |
| `getHalamanUtama()` mahasiswa | `Pengguna.php:86-89` |
| `getHalamanUtama()` admin | `Admin.php:29-32` |
| Objek dibuat sesuai role dari DB | `Pengguna.php:51-67` |
| Navbar berbeda per peran | `resources/views/layouts/app.blade.php:27-34` |
| Logo mengarah sesuai peran | `layouts/app.blade.php:16` |
| Avatar & nama peran | `layouts/app.blade.php:41-46` |
| Inisial avatar | `Pengguna.php:181-188` |
| Tombol keluar | `layouts/app.blade.php:47-52` |

---

## 14. Komponen Tampilan dan Layout

| Komponen | Lokasi kode |
|---|---|
| Layout utama | `resources/views/layouts/app.blade.php:1-73` |
| Navbar sticky | `layouts/app.blade.php:13-55`, CSS `public/css/app.css:80-100` |
| Menu mobile | `layouts/app.blade.php:21-23`, JS `public/js/app.js:8-19`, CSS `app.css:352-356` |
| Footer | `layouts/app.blade.php:63-67`, CSS `app.css:240-242` |
| Flash message | `resources/views/layouts/_pesan.blade.php:1-14` |
| Auto-hide pesan | `public/js/app.js:64-70` |
| Dialog konfirmasi | `resources/views/layouts/_dialog.blade.php:1-11` |
| Kartu laporan | `resources/views/components/kartu-laporan.blade.php:1-24` |
| Lencana status | `resources/views/components/lencana-status.blade.php:1-2` |
| Ikon SVG | `resources/views/components/icon.blade.php:1-30` |
| Pagination | `resources/views/vendor/pagination/temubarang.blade.php:1-31` |
| Skip link aksesibilitas | `layouts/app.blade.php:11` |
| Font & CSS | `resources/views/layouts/_head.blade.php:1-5` |
| Favicon | `_head.blade.php:5` |
| Warna & token desain | `public/css/app.css:7-35` |
| Font judul/isi | `public/css/app.css:28-29` |
| Tombol | `public/css/app.css:103-121` |
| Badge status | `public/css/app.css:123-130` |
| Pesan sukses/error | `public/css/app.css:133-138` |
| Form | `public/css/app.css:141-164` |
| Upload foto | `public/css/app.css:297-301` |
| Responsif 980px | `public/css/app.css:343-350` |
| Responsif 820px | `public/css/app.css:352-362` |
| Responsif 640px | `public/css/app.css:364-385` |
| Reduced motion | `public/css/app.css:387-389` |

---

## 15. Fitur JavaScript

| Fungsi | Lokasi |
|---|---|
| Menu mobile | `public/js/app.js:8-19` |
| Tampilkan/sembunyikan sandi | `app.js:21-33` |
| Dialog konfirmasi | `app.js:35-61` |
| Tutup/auto-hide pesan | `app.js:64-70` |
| Pratinjau foto | `app.js:73-95` |
| Cek ukuran foto 3 MB | `app.js:82-87` |
| Auto-submit status | `app.js:98-101` |
| Label form dinamis | `app.js:109-127` |
| Inisialisasi semua fungsi | `app.js:129-137` |

---

## 16. Database dan Data Awal

| Bagian | Lokasi kode |
|---|---|
| Tabel users | `database/migrations/0001_01_01_000000_create_users_table.php:11-21` |
| Kolom role | `0001_01_01_000000_create_users_table.php:18` |
| Tabel kategori | `database/migrations/2026_01_01_000001_create_kategori_table.php:11-17` |
| Tabel laporan | `database/migrations/2026_01_01_000002_create_laporan_barang_table.php:11-31` |
| Relasi user_id | `2026_01_01_000002_create_laporan_barang_table.php:13` |
| Relasi kategori_id | `2026_01_01_000002_create_laporan_barang_table.php:14` |
| Kolom jenis/status | `2026_01_01_000002_create_laporan_barang_table.php:16-17` |
| Kolom foto | `2026_01_01_000002_create_laporan_barang_table.php:23` |
| Lokasi opsional | `database/migrations/2026_01_01_000003_jadikan_lokasi_laporan_opsional.php:15-18` |
| Seeder kategori | `database/seeders/KategoriSeeder.php:11-31` |
| Daftar kategori awal | `database/seeders/KategoriSeeder.php:13-21` (8 kategori) |
| Seeder admin | `database/seeders/DatabaseSeeder.php:14-17` (admin@temubarang.co.id) |
| Penyimpanan foto publik | `config/filesystems.php` bagian disk `public` |

Kategori awal: Dompet & Uang, Kartu (KTM/ATM), Ponsel & Elektronik, Kunci, Tas & Aksesori, Buku & Alat Tulis, Pakaian & Jaket, dan Lainnya.

---

**Catatan verifikasi:** route, controller, model, view, CSS/JS, migration, dan seeder sudah dicocokkan dengan kode aktual. Rentang baris yang sebelumnya melewati akhir file sudah diperbaiki. Fitur yang belum ada tetap tidak dicantumkan.

Dokumen ini disusun dari kode yang ada di proyek. Tidak ada perubahan pada kode aplikasi; file ini hanya berisi dokumentasi pemetaan.
