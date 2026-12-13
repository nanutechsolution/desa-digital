# DesaDigital

> Administrasi desa: penduduk, surat, dan pengumuman

DesaDigital adalah aplikasi administrasi desa untuk mencatat penduduk per dusun, menerbitkan surat keterangan dengan nomor otomatis, dan mengumumkan informasi kepada warga.

## Latar belakang & tujuan

Perangkat desa umumnya melayani surat keterangan secara manual dengan buku register, sehingga nomor surat rawan ganda dan rekap penduduk per dusun memakan waktu. DesaDigital mendigitalkan register penduduk dan buku surat: nomor surat terbit berurutan otomatis per tahun, pencarian warga cukup dengan nama atau NIK, dan laporan per dusun siap cetak untuk rapat desa maupun kecamatan.

## Target pengguna

Perangkat desa (kepala desa, sekretaris desa, kaur umum, kepala dusun) dan operator layanan administrasi desa.

## Fitur utama

- Register penduduk lengkap: NIK, dusun, RT/RW, jenis kelamin, tanggal lahir, pekerjaan, dan status domisili.
- Pembuatan surat berurutan otomatis dengan format kode/jenis urut/DS/tahun (mis. 470/007/DS/2026) sehingga tidak ada nomor ganda dalam satu tahun.
- Pencarian penduduk berdasarkan nama atau NIK untuk verifikasi cepat di meja layanan.
- Arsip surat terbit dengan keperluan, tanggal, dan petugas penerbit.
- Pengumuman desa yang dapat diterbitkan/ditarik statusnya untuk informasi warga.
- Laporan administrasi: rekap penduduk per dusun (laki-laki/perempuan) dan layanan surat per jenis pada bulan berjalan, siap dicetak.
- Modul Dusun: tambah, tampil daftar, cari, ubah, hapus data dusun. Wilayah dusun/kejuron dalam desa.
- Modul Penduduk: tambah, tampil daftar, cari, ubah, hapus data penduduk. Warga terdaftar beserta domisili dan pekerjaannya.
- Modul Jenis Surat: tambah, tampil daftar, cari, ubah, hapus data jenis surat. Katalog jenis surat keterangan yang dilayani desa.
- Modul Surat Terbit: tambah, tampil daftar, cari, ubah, hapus data surat. Arsip surat keterangan yang telah diterbitkan.
- Modul Pengumuman: tambah, tampil daftar, cari, ubah, hapus data pengumuman. Informasi resmi desa untuk warga.
- Menu Buat Surat (`?r=custom&c=buat_surat`).
- Menu Cari Penduduk (`?r=custom&c=cari`).
- Laporan ringkasan semua data yang dapat dicetak dari browser (Ctrl+P).

## Teknologi

- PHP 8.4 (server aplikasi dan server bawaan `php -S`)
- PDO + SQLite (basis data lokal satu berkas, tanpa server basis data terpisah)
- HTML/CSS responsif (desktop & mobile), bahasa Indonesia.
- Pengujian otomatis: smoke test HTTP (`tests/smoke_test.py`) + screenshot browser asli (Playwright).

## Arsitektur

Aplikasi memakai pola MVC ringan: `public/index.php` adalah front controller/router, `modules/` berisi controller+view per domain (CRUD generik dan alur khusus), `core/` berisi layanan bersama (koneksi DB, keamanan, layout), dan data disimpan di SQLite melalui PDO. Pola ini sengaja dibuat tanpa dependensi eksternal agar instalasi sesederhana menjalankan `php -S`.

## Persyaratan sistem

- PHP 8.4+ dengan ekstensi PDO SQLite (`pdo_sqlite`) — atau Node.js 26+ untuk aplikasi Node.
- Browser modern (Chrome/Edge/Firefox). Tidak memerlukan server basis data terpisah dan tidak wajib memakai internet.

## Instalasi & menjalankan

```bash
php seed.php --force   # opsional: buat ulang database + data demo dari nol
php -S 127.0.0.1:8791 -t public
# buka http://127.0.0.1:8791
```
Database `database/app.sqlite` juga dibuat otomatis saat aplikasi pertama kali dibuka; `seed.php` dipakai bila ingin mengatur ulang ke data demo awal dari nol. Tidak ada `composer install` karena aplikasi tidak memakai dependensi eksternal.

## Akun demo awal

| Username | Kata sandi awal | Peran | Nama |
|---|---|---|---|
| `admin` | `admin123` | Kepala Desa / Admin | Kepala Desa |
| `staff` | `staff123` | Operator Desa | Siti Operator |

> Kata sandi di atas adalah kata sandi demo awal. Ganti sebelum dipakai dengan data nyata.

## Konfigurasi environment

Lihat `.env.example`. Aplikasi SQLite berjalan tanpa konfigurasi wajib; berkas `.env` tidak diperlukan untuk menjalankan demo. Jangan pernah meng-commit berkas `.env` atau kredensial nyata.

## Database setup

Skema dibuat otomatis saat pertama kali aplikasi dibuka (atau jalankan `php seed.php --force`). Struktur tabel:

Tabel `users`: `id`, `username` (unik), `password_hash`, `name`, `role`, `created_at`.
- `dusun` — Dusun: `id`, `nama` (text), `kepala_dusun` (text), `created_at`, `updated_at`.
- `penduduk` — Penduduk: `id`, `nama` (text), `nik` (text), `dusun_id` (ref), `rt` (text), `rw` (text), `jenis_kelamin` (options), `tanggal_lahir` (date), `pekerjaan` (text), `status` (options), `created_at`, `updated_at`.
- `jenis_surat` — Jenis Surat: `id`, `kode` (text), `nama` (text), `keterangan` (textarea), `created_at`, `updated_at`.
- `surat` — Surat Terbit: `id`, `nomor` (text), `penduduk_id` (ref), `jenis_surat_id` (ref), `keperluan` (text), `tanggal` (date), `petugas` (text), `created_at`, `updated_at`.
- `pengumuman` — Pengumuman: `id`, `judul` (text), `isi` (textarea), `tanggal` (date), `status` (options), `created_at`, `updated_at`.

Relasi antar tabel memakai foreign key logis pada field bertipe `ref` (mis. produk → kategori). Detail skema lengkap ada di `docs/Technical-Documentation.pdf`.

## Cara menggunakan (ringkas)

1. Buka aplikasi, masuk dengan akun demo di atas.
2. Mulai dari Dashboard untuk melihat ringkasan.
3. Kelola data lewat menu modul di sidebar; gunakan kotak pencarian untuk menyaring daftar.
4. Cetak laporan dari menu Laporan dengan tombol Cetak / Ctrl+P pada browser.

Panduan lengkap per fitur ada di `docs/User-Manual.pdf`.

## Testing

```bash
# terminal 1: jalankan server (sesuai bagian Instalasi)
# terminal 2:
python tests/smoke_test.py 8791
```

Smoke test memeriksa: akses tanpa login ditolak, kata sandi salah ditolak, login berhasil, dashboard tampil, tambah/ubah/hapus data pada modul utama, dan logout mengakhiri sesi. Hasil terakhir tersimpan di `tests/results.json`.

## Struktur direktori

```
public/index.php      front controller (router + halaman login)
public/assets/style.css  tema tampilan (warna utama per aplikasi)
core/db.php           koneksi PDO SQLite, skema, dan seed awal
core/config.php       konfigurasi aplikasi & definisi modul
core/helpers.php      escaping, CSRF, flash message, format Rupiah/tanggal
core/layout.php       sidebar, topbar, kartu statistik
modules/generic.php   CRUD generik (daftar/cari/tambah/ubah/hapus + laporan)
modules/dashboard.php dashboard khusus aplikasi ini
modules/custom.php    alur bisnis khusus aplikasi ini (bila ada)
seed.php              buat ulang database demo (CLI)
tests/                smoke_test.py + config.json + results.json
docs/screenshots/     screenshot aplikasi yang benar-benar berjalan
docs/*.pdf            user manual & dokumentasi teknis
spec.json             definisi produk (modul, field, pengguna demo)
database/             app.sqlite (dibuat otomatis, tidak di-commit)
```

## Screenshot

![01-login.png](docs/screenshots/01-login.png)
![02-dashboard.png](docs/screenshots/02-dashboard.png)
![03-dusun.png](docs/screenshots/03-dusun.png)
![04-penduduk.png](docs/screenshots/04-penduduk.png)
![05-jenis_surat.png](docs/screenshots/05-jenis_surat.png)
![06-surat.png](docs/screenshots/06-surat.png)
![07-pengumuman.png](docs/screenshots/07-pengumuman.png)
![08-buat_surat.png](docs/screenshots/08-buat_surat.png)
![09-cari.png](docs/screenshots/09-cari.png)
![10-form-tambah.png](docs/screenshots/10-form-tambah.png)
![11-laporan.png](docs/screenshots/11-laporan.png)
![99-mobile-dashboard.png](docs/screenshots/99-mobile-dashboard.png)

## Batasan yang diketahui

- N
- o
- m
- o
- r
-  
- s
- u
- r
- a
- t
-  
- m
- e
- m
- a
- k
- a
- i
-  
- u
- r
- u
- t
- a
- n
-  
- t
- a
- h
- u
- n
-  
- k
- a
- l
- e
- n
- d
- e
- r
-  
- b
- e
- r
- j
- a
- l
- a
- n
- .
-  
- A
- p
- l
- i
- k
- a
- s
- i
-  
- i
- n
- i
-  
- a
- d
- a
- l
- a
- h
-  
- a
- l
- a
- t
-  
- b
- a
- n
- t
- u
-  
- a
- d
- m
- i
- n
- i
- s
- t
- r
- a
- s
- i
-  
- i
- n
- t
- e
- r
- n
- a
- l
-  
- d
- e
- s
- a
- ;
-  
- k
- e
- a
- b
- s
- a
- h
- a
- n
-  
- s
- u
- r
- a
- t
-  
- t
- e
- t
- a
- p
-  
- m
- e
- n
- g
- i
- k
- u
- t
- i
-  
- k
- e
- t
- e
- n
- t
- u
- a
- n
-  
- d
- a
- n
-  
- t
- a
- n
- d
- a
-  
- t
- a
- n
- g
- a
- n
-  
- p
- e
- j
- a
- b
- a
- t
-  
- d
- e
- s
- a
-  
- s
- e
- t
- e
- m
- p
- a
- t
- .

## Status proyek

- Status: **berfungsi penuh untuk skala kecil-menengah** (MVP produksi ringan). Teruji dengan smoke test otomatis dan diverifikasi lewat screenshot aplikasi yang benar-benar berjalan.
- Dokumentasi: `docs/User-Manual.pdf` dan `docs/Technical-Documentation.pdf`.

## Lisensi

Penggunaan dan modifikasi bebas untuk keperluan internal dan pengembangan lanjutan. Sertakan atribusi bila didistribusikan ulang.
