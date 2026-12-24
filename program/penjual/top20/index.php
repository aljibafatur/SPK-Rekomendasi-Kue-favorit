<?php
require '../../config.php';
require '../../includes/auth.php';
require '../../includes/functions.php';
require_role('penjual');

$page_title = 'Top 20 Kue Favorit';
$data = get_perangkingan($conn, 20);

require '../../includes/header.php';
?>

<h1 class="page-title">🏆 Top 20 Kue Favorit</h1>
<p class="page-subtitle">20 alternatif kue dengan nilai preferensi (Vektor V) tertinggi.</p>

<div class="btn-group no-print">
    <a href="print.php" class="btn btn-secondary">Preview & Print</a>
</div>

<?php if (empty($data) || $data[0]['nilai_v'] === null): ?>
    <div class="alert alert-info">Data belum tersedia. Hitung Vektor S dan Vektor V terlebih dahulu.</div>
<?php else: ?>
<div class="kue-list">
    <?php foreach ($data as $item): ?>
        <div class="kue-card">
            <span class="rank-badge">#<?= $item['rank'] ?></span>
            <div class="kode"><?= safe($item['kode']) ?></div>
            <h4><?= safe($item['nama_kue']) ?></h4>
            <div class="score">Nilai S: <?= number_format($item['nilai_s'], 4) ?> | Nilai V: <strong><?= number_format($item['nilai_v'], 4) ?></strong></div>
        </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<?php require '../../includes/footer.php'; ?>
