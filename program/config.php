<?php
// =====================================================
// KONFIGURASI DATABASE
// Sesuaikan jika kredensial MySQL kamu berbeda
// =====================================================

// Set timezone server supaya tanggal/jam (misal di laporan cetak) sesuai WIB
date_default_timezone_set('Asia/Jakarta');

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'db_spk_kue');

$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$conn) {
    die('Koneksi database gagal: ' . mysqli_connect_error());
}

mysqli_set_charset($conn, 'utf8mb4');

// Base URL project (ubah jika nama folder project berbeda)
define('BASE_URL', '/kue_wp_app');

// Kode akses rahasia untuk registrasi mandiri akun Penjual.
// Bagikan hanya ke orang yang berwenang jadi admin/penjual. Ganti sesuka hati.
define('KODE_REGISTRASI_PENJUAL', 'PENJUAL-KUE-2026');
