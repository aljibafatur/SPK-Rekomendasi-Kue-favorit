<?php
require '../../config.php';
require '../../includes/auth.php';
require '../../includes/functions.php';
require_role('penjual');

$page_title = 'Normalisasi Bobot';
$list = get_kriteria_normalisasi($conn);
$totalBobot = array_sum(array_column($list, 'bobot_awal'));

require '../../includes/header.php';
?>

<h1 class="page-title">Normalisasi Bobot Kriteria</h1>
<p class="page-subtitle">Hasil normalisasi bobot kriteria: <strong>Wj = Bobot Awal / &Sigma; Bobot Awal</strong></p>

<div class="table-responsive">
<table>
    <thead>
        <tr>
            <th>Kode</th>
            <th class="text-left">Kriteria</th>
            <th>Tipe</th>
            <th>Bobot Awal</th>
            <th>Bobot Ternormalisasi (Wj)</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($list as $row): ?>
        <tr>
            <td><?= safe($row['kode']) ?></td>
            <td class="text-left"><?= safe($row['nama_kriteria']) ?></td>
            <td><span class="badge badge-<?= $row['tipe'] ?>"><?= ucfirst($row['tipe']) ?></span></td>
            <td><?= number_format($row['bobot_awal'], 0) ?></td>
            <td><strong><?= number_format($row['bobot_normalisasi'], 4) ?></strong></td>
        </tr>
        <?php endforeach; ?>
        <tr style="background:#f4e9e4">
            <td colspan="3"><strong>Total</strong></td>
            <td><strong><?= number_format($totalBobot, 0) ?></strong></td>
            <td><strong>1.0000</strong></td>
        </tr>
    </tbody>
</table>
</div>

<?php require '../../includes/footer.php'; ?>
