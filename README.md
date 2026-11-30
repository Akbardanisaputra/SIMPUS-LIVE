# SIMPUS UPTD Puskesmas Cimanggung
**Sistem Informasi Puskesmas & Antrean Online**

Aplikasi web Sistem Informasi Puskesmas (SIMPUS) dan Antrean Online untuk **UPTD Puskesmas Cimanggung**, Dinas Kesehatan Kabupaten Sumedang, yang dikembangkan sebagai proyek tugas kelompok UTS mata kuliah **Pemrograman Web**.

---

## Identitas Kelompok

| Keterangan | Detail |
|---|---|
| **Anggota 1** | Akbar Dani Saputra (NIM `17241031`) |
| **Anggota 2** | Diki Erwin (NIM `17241033`) |
| **Kelas** | TI.5B |
| **Program Studi** | S1 Teknik Informatika |
| **Fakultas** | Fakultas Teknologi Informasi |
| **Institusi** | ARS University |
| **Dosen Pengampu** | Fitri Khoirunnisa, M.Kom |

---

## Profil Singkat Instansi

- **Nama Instansi:** UPTD Puskesmas Cimanggung (Dinas Kesehatan Kab. Sumedang)
- **Alamat:** Jl. Raya Parakanmuncang - Simpang No. 209, Desa Sindangpakuon, Kec. Cimanggung, Kab. Sumedang, Jawa Barat 45364

### 7 Unit Poli Layanan
| Kode | Nama Unit Poli |
|---|---|
| `UMM` | Poli Umum |
| `GIG` | Poli Gigi & Mulut |
| `KIA` | Poli KIA/KB & USG |
| `ANK` | Poli MTBS & Imunisasi Anak |
| `LAB` | Laboratorium Patologi |
| `GZI` | Poli Konsultasi Gizi & CKG |
| `UGD` | UGD & PONED 24 Jam |

### 12 Desa Binaan
1. Bunter
2. Cihanjuang
3. Cikahuripan
4. Cimanggung
5. Mangunarga
6. Pasirnanjung
7. Sindanggalih
8. Sindangpakuon
9. Sindangsari
10. Sukadana
11. Tegalmanggung
12. Sindulang

---

## Fitur Utama

- **Portal Publik:** Halaman beranda, informasi profil Puskesmas, alur layanan, pengumuman kegiatan/kesehatan, serta informasi kontak & 12 desa binaan.
- **Jadwal Dokter:** Daftar jadwal praktik dokter per unit poli dan hari layanan.
- **Antrean Online & Cetak Tiket PDF:** Pendaftaran antrean kunjungan pasien secara daring dan pengunduhan tiket antrean dalam format PDF.
- **Autentikasi & Google OAuth:** Login/Register akun pasien serta integrasi masuk dengan akun Google.
- **Dashboard Pasien:** Riwayat pendaftaran antrean dan informasi layanan bagi pasien terdaftar.
- **Panel Admin CRUD Berbasis Peran (RBAC):** Pengelolaan data poli, dokter, jadwal praktik, antrean, pengumuman, dan hak akses pengguna sesuai peran (`admin`, `petugas`, `pasien`).

---

## Teknologi yang Digunakan

- **Backend:** Laravel 13, PHP 8.3
- **Database:** MySQL (`db_simpus_cimanggung`, 21 tabel dengan 8 tabel inti)
- **Frontend:** Blade Template, Tailwind CSS v3, Alpine.js, Vite
- **Paket & Library:**
  - `spatie/laravel-permission` (RBAC / Manajemen Peran & Izin)
  - `laravel/socialite` (Google OAuth)
  - `barryvdh/laravel-dompdf` (Cetak Tiket Antrean PDF)
- **Pengujian:** PHPUnit

---

## Panduan Instalasi Lokal

Pastikan **PHP 8.3+**, **Composer**, **Node.js & npm**, serta **MySQL** (Laragon/XAMPP) sudah terpasang dan aktif.

1. **Clone repository dan masuk ke direktori proyek:**
   ```bash
   git clone https://github.com/Akbardanisaputra/SIMPUS-Puskesmas-Cimanggung.git
   cd SIMPUS-Puskesmas-Cimanggung
   ```

2. **Install dependency PHP dan Node.js, lalu build aset frontend:**
   ```bash
   composer install
   npm install && npm run build
   ```

3. **Salin file konfigurasi `.env` dan generate application key:**
   ```bash
   copy .env.example .env
   php artisan key:generate
   ```

4. **Buat database kosong di MySQL (via phpMyAdmin / HeidiSQL / MySQL CLI):**
   ```sql
   CREATE DATABASE db_simpus_cimanggung;
   ```
   *(Sesuaikan `DB_DATABASE=db_simpus_cimanggung`, `DB_USERNAME`, dan `DB_PASSWORD` pada file `.env` jika diperlukan.)*

5. **Jalankan migrasi dan seeder data awal:**
   ```bash
   php artisan migrate --seed
   ```

6. **Jalankan server pengembangan Laravel:**
   ```bash
   php artisan serve
   ```
   Buka aplikasi di browser pada `http://127.0.0.1:8000`.

### Akun Demo Hasil Seeder
*(Password default semua akun: `password`)*
- **Admin:** `admin@pkmcimanggung.go.id`
- **Petugas:** `petugas@pkmcimanggung.go.id`
- **Pasien:** `pasien@pkmcimanggung.go.id`

---

## Pembagian Tugas Kelompok (Bab VI)

| Anggota | NIM | Fokus Kontribusi |
|---|---|---|
| **Akbar Dani Saputra** | `17241031` | Setup awal Laravel 13, konfigurasi Tailwind/Vite & routing, database MySQL (21 tabel, migrasi 8 tabel inti, model Eloquent, seeder), controller, autentikasi & Google OAuth, Spatie RBAC, panel admin CRUD, cetak PDF backend, serta pengujian PHPUnit. |
| **Diki Erwin** | `17241033` | Desain UI/UX halaman publik (layout publik, beranda, styling Tailwind/JS), halaman jadwal dokter, alur layanan, pengumuman, kontak 12 desa binaan, formulir antrean online & tampilan tiket PDF, dashboard pasien, aset foto gedung Puskesmas, dan dokumentasi proyek (`README.md`). |