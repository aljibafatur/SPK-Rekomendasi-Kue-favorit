<?php
require '../../config.php';
require '../../includes/auth.php';
require '../../includes/functions.php';
require_role('penjual');

$page_title = 'Laporan Lengkap';

require '../../includes/header.php';
?>

<h1 class="page-title">📄 Laporan Lengkap</h1>
<p class="page-subtitle">Satu dokumen laporan gabungan: Kriteria & Bobot, Normalisasi, Vektor S, Vektor V, dan Perangkingan.</p>

<div class="card">
    <p>Klik tombol di bawah untuk membuka <strong>file laporan lengkap</strong> (terpisah dari halaman ini) yang berisi seluruh tahapan perhitungan Metode Weighted Product dalam satu dokumen siap cetak/simpan PDF, lengkap dengan kop surat ROS CAKE dan kolom tanda tangan.</p>
    <div class="btn-group">
        <a href="cetak.php" class="btn btn-primary">📄 Buka Laporan Lengkap</a>
    </div>
</div>

<?php require '../../includes/footer.php'; ?>
