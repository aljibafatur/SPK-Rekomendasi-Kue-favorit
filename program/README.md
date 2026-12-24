# SPK Rekomendasi Kue Favorit — Metode Weighted Product (WP)

Aplikasi web native PHP + MySQL untuk Sistem Pendukung Keputusan rekomendasi kue favorit,
dengan 2 aktor: **Pembeli** (lihat rekomendasi) dan **Penjual** (kelola seluruh data & perhitungan).

## Struktur Folder

```
kue_wp_app/
├── config.php                 # koneksi database
├── db_schema.sql              # skema + seed data (10 kriteria, 100 alternatif, 1000 rating)
├── setup_users.php            # jalankan 1x untuk membuat akun login
├── login.php / logout.php
├── includes/                  # auth, fungsi hitung WP, header/footer
├── assets/                    # css & js
├── pembeli/                   # halaman untuk aktor Pembeli (read-only)
└── penjual/                   # halaman untuk aktor Penjual (CRUD & perhitungan)
    ├── alternatif/    (CRUD 100 data kue)
    ├── kriteria/      (lihat & edit bobot 10 kriteria)
    ├── rating/        (CRUD rating kecocokan per alternatif)
    ├── normalisasi/   (lihat bobot ternormalisasi)
    ├── vektor_s/      (hitung, CRUD, preview & print)
    ├── vektor_v/      (hitung, CRUD, preview & print)
    ├── perangkingan/  (lihat hasil rangking, preview & print)
    └── top20/         (20 kue favorit terbaik, preview & print)
```

## Langkah Instalasi (Step by Step)

### 1. Install Web Server (XAMPP / Laragon)
- Download & install **XAMPP** (https://www.apachefriends.org) atau **Laragon** (https://laragon.org)
- Pastikan **Apache** dan **MySQL** bisa dijalankan (minimal PHP 7.4, disarankan PHP 8+)

### 2. Salin Folder Project
- Extract `kue_wp_app.zip`
- Salin folder `kue_wp_app` ke dalam folder web server:
  - XAMPP (Windows): `C:\xampp\htdocs\kue_wp_app`
  - Laragon: `C:\laragon\www\kue_wp_app`
  - XAMPP (Mac/Linux): `/Applications/XAMPP/htdocs/kue_wp_app` atau `/opt/lampp/htdocs/kue_wp_app`

### 3. Jalankan Apache & MySQL
- Buka XAMPP Control Panel / Laragon, klik **Start** pada Apache dan MySQL

### 4. Buat Database & Import Schema
- Buka browser, akses **phpMyAdmin**: `http://localhost/phpmyadmin`
- Klik **Import** → pilih file `db_schema.sql` dari folder project → klik **Go**
- Database `db_spk_kue` beserta 10 kriteria, 100 alternatif, dan 1000 rating akan otomatis terbuat

> Alternatif via terminal:
> ```
> mysql -u root -p < db_schema.sql
> ```

### 5. Cek Konfigurasi Database
Buka `config.php`, sesuaikan jika kredensial MySQL kamu berbeda dari default XAMPP:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'db_spk_kue');
```
Jika nama folder project bukan `kue_wp_app`, ubah juga:
```php
define('BASE_URL', '/kue_wp_app');
```

### 6. Buat Akun Login (Setup Users)
- Akses di browser: `http://localhost/kue_wp_app/setup_users.php`
- Ini akan otomatis membuat 2 akun dengan password ter-enkripsi (bcrypt):
  - **Penjual**: `penjual1` / `penjual123`
  - **Pembeli**: `pembeli1` / `pembeli123`
- **Setelah berhasil, hapus file `setup_users.php`** dari server (untuk keamanan)

### 7. Login & Gunakan Aplikasi
- Akses: `http://localhost/kue_wp_app/login.php`
- Login sebagai **penjual1** untuk mengelola data:
  1. Cek/lengkapi **Data Alternatif** & **Rating Kecocokan** (sudah terisi otomatis dari seed)
  2. Cek **Kriteria** & **Normalisasi Bobot**
  3. Klik **Hitung Ulang Semua Vektor S** di menu Vektor S
  4. Klik **Hitung Ulang Semua Vektor V** di menu Vektor V (harus setelah Vektor S dihitung)
  5. Lihat hasil di **Perangkingan** dan **Top 20 Kue Favorit**, bisa Preview & Print
- Login sebagai **pembeli1** untuk melihat hasil rekomendasi (read-only, Top 20)

## Alur Perhitungan (Metode Weighted Product)

1. **Normalisasi Bobot**: Wj = Bobot Awal Kriteria / Total Bobot Awal
2. **Vektor S**: Si = ∏ (rating_ij) ^ Wj  (pangkat negatif untuk kriteria bertipe *Cost*)
3. **Vektor V**: Vi = Si / Σ Si
4. **Perangkingan**: urutkan Vi dari terbesar ke terkecil
5. **Top 20**: 20 alternatif dengan Vi tertinggi

## Catatan Keamanan
- Selalu hapus `setup_users.php` setelah dipakai
- Ganti password default sebelum digunakan di lingkungan produksi
- Semua query menggunakan **prepared statement** untuk mencegah SQL Injection
- Password disimpan dengan `password_hash()` (bcrypt), bukan plaintext
