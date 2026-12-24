<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= isset($page_title) ? safe($page_title) . ' - ' : '' ?>SPK Rekomendasi Kue Favorit</title>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body class="<?= (is_login() && get_role() === 'penjual') ? 'has-sidebar' : '' ?>">

<?php if (is_login() && get_role() === 'penjual'): ?>
<!-- ==================== SIDEBAR (khusus Penjual) ==================== -->
<button class="sidebar-toggle no-print" id="sidebarToggle" aria-label="Buka menu">☰</button>

<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand"><img src="<?= BASE_URL ?>/assets/img/logo.jpg" alt="Ros Cake" class="brand-logo" width="38" height="38"> <span>SPK Kue Favorit</span></div>
    <nav class="sidebar-menu">
        <a href="<?= BASE_URL ?>/penjual/dashboard.php" class="<?= basename($_SERVER['PHP_SELF']) === 'dashboard.php' ? 'active' : '' ?>">
            <span class="icon">🏠</span><span class="label">Dashboard</span>
        </a>
        <a href="<?= BASE_URL ?>/penjual/alternatif/index.php" class="<?= strpos($_SERVER['REQUEST_URI'], '/alternatif/') !== false ? 'active' : '' ?>">
            <span class="icon">🍰</span><span class="label">Data Alternatif</span>
        </a>
        <a href="<?= BASE_URL ?>/penjual/kriteria/index.php" class="<?= strpos($_SERVER['REQUEST_URI'], '/kriteria/') !== false ? 'active' : '' ?>">
            <span class="icon">🎯</span><span class="label">Kriteria</span>
        </a>
        <a href="<?= BASE_URL ?>/penjual/rating/index.php" class="<?= strpos($_SERVER['REQUEST_URI'], '/rating/') !== false ? 'active' : '' ?>">
            <span class="icon">⭐</span><span class="label">Rating Kecocokan</span>
        </a>
        <a href="<?= BASE_URL ?>/penjual/normalisasi/index.php" class="<?= strpos($_SERVER['REQUEST_URI'], '/normalisasi/') !== false ? 'active' : '' ?>">
            <span class="icon">⚖️</span><span class="label">Normalisasi</span>
        </a>
        <a href="<?= BASE_URL ?>/penjual/vektor_s/index.php" class="<?= strpos($_SERVER['REQUEST_URI'], '/vektor_s/') !== false ? 'active' : '' ?>">
            <span class="icon">Σ</span><span class="label">Vektor S</span>
        </a>
        <a href="<?= BASE_URL ?>/penjual/vektor_v/index.php" class="<?= strpos($_SERVER['REQUEST_URI'], '/vektor_v/') !== false ? 'active' : '' ?>">
            <span class="icon">📈</span><span class="label">Vektor V</span>
        </a>
        <a href="<?= BASE_URL ?>/penjual/perangkingan/index.php" class="<?= strpos($_SERVER['REQUEST_URI'], '/perangkingan/') !== false ? 'active' : '' ?>">
            <span class="icon">🏅</span><span class="label">Perangkingan</span>
        </a>
        <a href="<?= BASE_URL ?>/penjual/top20/index.php" class="<?= strpos($_SERVER['REQUEST_URI'], '/top20/') !== false ? 'active' : '' ?>">
            <span class="icon">🏆</span><span class="label">Top 20</span>
        </a>
        <a href="<?= BASE_URL ?>/penjual/laporan/index.php" class="<?= strpos($_SERVER['REQUEST_URI'], '/laporan/') !== false ? 'active' : '' ?>">
            <span class="icon">📄</span><span class="label">Laporan Lengkap</span>
        </a>
    </nav>
    <div class="sidebar-footer">
        <div class="sidebar-user">👤 <span><?= safe($_SESSION['nama_lengkap']) ?></span></div>
        <a href="<?= BASE_URL ?>/logout.php" class="btn-logout-sidebar">🚪 Keluar</a>
    </div>
</aside>
<div class="sidebar-overlay no-print" id="sidebarOverlay"></div>

<main class="container container-with-sidebar">

<?php else: ?>
<!-- ==================== NAVBAR ATAS (Pembeli / belum login) ==================== -->
<header class="navbar">
    <div class="navbar-brand"><img src="<?= BASE_URL ?>/assets/img/logo.jpg" alt="Ros Cake" class="brand-logo" width="34" height="34"> SPK Kue Favorit</div>
    <nav class="navbar-menu">
        <?php if (is_login()): ?>
            <a href="<?= BASE_URL ?>/pembeli/index.php">Rekomendasi Kue</a>
            <span class="navbar-user">👤 <?= safe($_SESSION['nama_lengkap']) ?></span>
            <a href="<?= BASE_URL ?>/logout.php" class="btn-logout">Keluar</a>
        <?php endif; ?>
    </nav>
</header>
<main class="container">

<?php endif; ?>
