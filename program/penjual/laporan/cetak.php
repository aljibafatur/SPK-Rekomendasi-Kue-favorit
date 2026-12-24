<?php
require '../../config.php';
require '../../includes/auth.php';
require '../../includes/functions.php';
require_role('penjual');

$kriteriaList = get_kriteria_normalisasi($conn);
$totalBobot = array_sum(array_column($kriteriaList, 'bobot_awal'));

$perangkingan = get_perangkingan($conn);
$totalAlt = count($perangkingan);
$totalS = array_sum(array_column($perangkingan, 'nilai_s'));
$totalV = array_sum(array_column($perangkingan, 'nilai_v'));

$report_title = 'Laporan Lengkap Sistem Pendukung Keputusan';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan Lengkap - ROS CAKE</title>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body class="print-page-body">

<?php require '../../includes/print_header.php'; ?>

    <div class="stat-mini-grid">
        <div class="stat-mini-card">
            <div class="stat-label">Total Kriteria</div>
            <div class="stat-value"><?= count($kriteriaList) ?></div>
        </div>
        <div class="stat-mini-card">
            <div class="stat-label">Total Alternatif</div>
            <div class="stat-value"><?= $totalAlt ?></div>
        </div>
        <div class="stat-mini-card">
            <div class="stat-label">Tanggal Cetak</div>
            <div class="stat-value" style="font-size:14px"><?= date('d-m-Y H:i') ?></div>
        </div>
    </div>

    <h3 style="margin-top:26px;">1. Data Kriteria & Bobot Ternormalisasi</h3>
    <table>
        <thead>
            <tr><th>Kode</th><th class="text-left">Nama Kriteria</th><th>Tipe</th><th>Bobot Awal</th><th>Wj</th></tr>
        </thead>
        <tbody>
            <?php foreach ($kriteriaList as $k): ?>
            <tr>
                <td><?= safe($k['kode']) ?></td>
                <td class="text-left"><?= safe($k['nama_kriteria']) ?></td>
                <td><?= ucfirst($k['tipe']) ?></td>
                <td><?= number_format($k['bobot_awal'], 0) ?></td>
                <td><?= number_format($k['bobot_normalisasi'], 4) ?></td>
            </tr>
            <?php endforeach; ?>
            <tr style="background:#f4f4f4">
                <td colspan="3"><strong>Total</strong></td>
                <td><strong><?= number_format($totalBobot, 0) ?></strong></td>
                <td><strong>1.0000</strong></td>
            </tr>
        </tbody>
    </table>

    <h3 style="margin-top:26px;">2. Hasil Perhitungan Vektor S, Vektor V & Perangkingan</h3>
    <table>
        <thead>
            <tr><th>Peringkat</th><th>Kode</th><th class="text-left">Nama Kue</th><th>Nilai S</th><th>Nilai V</th></tr>
        </thead>
        <tbody>
            <?php foreach ($perangkingan as $row): ?>
            <tr>
                <td><?= $row['rank'] ?></td>
                <td><?= safe($row['kode']) ?></td>
                <td class="text-left"><?= safe($row['nama_kue']) ?></td>
                <td><?= number_format($row['nilai_s'], 4) ?></td>
                <td><?= number_format($row['nilai_v'], 4) ?></td>
            </tr>
            <?php endforeach; ?>
            <tr style="background:#f4f4f4">
                <td colspan="3"><strong>Total</strong></td>
                <td><strong><?= number_format($totalS, 4) ?></strong></td>
                <td><strong><?= number_format($totalV, 4) ?></strong></td>
            </tr>
        </tbody>
    </table>

    <p class="print-note">
        Wj = Bobot Awal / &Sigma; Bobot Awal &nbsp;|&nbsp;
        S<sub>i</sub> = &prod; (rating<sub>ij</sub>)<sup>Wj</sup> &nbsp;|&nbsp;
        V<sub>i</sub> = S<sub>i</sub> / &Sigma; S
    </p>

<?php require '../../includes/print_footer.php'; ?>
</body>
</html>
