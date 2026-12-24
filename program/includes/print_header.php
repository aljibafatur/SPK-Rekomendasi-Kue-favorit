<?php
// =====================================================
// Header laporan cetak (letterhead) - dipakai di semua halaman print.php
// Variabel yang harus disiapkan sebelum include file ini:
//   $report_title  -> judul laporan, contoh: "LAPORAN DATA VEKTOR S"
// =====================================================
?>
<div class="print-toolbar no-print">
    <a href="index.php" class="btn-kembali">&larr; Kembali</a>
    <button onclick="window.print()" class="btn-cetak-pdf">Cetak / Simpan PDF</button>
</div>

<div class="print-paper">
    <div class="print-letterhead">
        <img src="<?= BASE_URL ?>/assets/img/logo.jpg" alt="Ros Cake" class="print-logo" width="58" height="58">
        <div class="print-company">
            <h1>ROS CAKE</h1>
            <p>Sistem Pendukung Keputusan Rekomendasi Kue Favorit &mdash; Metode Weighted Product</p>
            <p>Jalan Paditraktor 3 RT.005 RW.013 Blok C9 No.18, Kode Pos 16452</p>
        </div>
    </div>
    <hr class="print-hr">
    <h2 class="print-report-title"><?= safe($report_title) ?></h2>
