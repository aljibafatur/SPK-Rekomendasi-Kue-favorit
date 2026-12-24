<?php
require '../config.php';
require '../includes/auth.php';
require '../includes/functions.php';
require_role('penjual');

$page_title = 'Dashboard';

$totalAlt = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM alternatif"))['c'];
$totalKriteria = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM kriteria"))['c'];
$totalRating = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM rating"))['c'];
$totalS = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM vektor_s"))['c'];
$totalV = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM vektor_v"))['c'];
$expectedRating = $totalAlt * $totalKriteria;

require '../includes/header.php';
?>

<h1 class="page-title">Dashboard Penjual</h1>
<p class="page-subtitle">Selamat datang, <?= safe($_SESSION['nama_lengkap']) ?>. Kelola data SPK rekomendasi kue di sini.</p>

<div class="card-grid">
    <div class="stat-card">
        <h3><?= $totalAlt ?></h3>
        <p>Total Data Alternatif (Kue)</p>
    </div>
    <div class="stat-card">
        <h3><?= $totalKriteria ?></h3>
        <p>Total Kriteria</p>
    </div>
    <div class="stat-card">
        <h3><?= $totalRating ?> / <?= $expectedRating ?></h3>
        <p>Rating Kecocokan Terisi</p>
    </div>
    <div class="stat-card">
        <h3><?= $totalS ?></h3>
        <p>Data Vektor S Terhitung</p>
    </div>
    <div class="stat-card">
        <h3><?= $totalV ?></h3>
        <p>Data Vektor V Terhitung</p>
    </div>
</div>

<div class="card">
    <h3>Menu Cepat</h3>
    <div class="btn-group">
        <a href="alternatif/index.php" class="btn btn-primary">Kelola Data Alternatif</a>
        <a href="kriteria/index.php" class="btn btn-primary">Kelola Kriteria</a>
        <a href="rating/index.php" class="btn btn-primary">Kelola Rating Kecocokan</a>
        <a href="normalisasi/index.php" class="btn btn-secondary">Lihat Normalisasi</a>
        <a href="vektor_s/index.php" class="btn btn-secondary">Hitung Vektor S</a>
        <a href="vektor_v/index.php" class="btn btn-secondary">Hitung Vektor V</a>
        <a href="perangkingan/index.php" class="btn btn-secondary">Lihat Perangkingan</a>
        <a href="top20/index.php" class="btn btn-success">Top 20 Kue Favorit</a>
        <a href="laporan/index.php" class="btn btn-success">📄 Laporan Lengkap</a>
    </div>
    <?php if ($totalRating < $expectedRating): ?>
        <div class="alert alert-info">Rating kecocokan belum lengkap (<?= $totalRating ?> dari <?= $expectedRating ?>). Lengkapi dulu di menu Rating Kecocokan sebelum menghitung Vektor S.</div>
    <?php endif; ?>
</div>

<?php require '../includes/footer.php'; ?>
