<?php
require '../../config.php';
require '../../includes/auth.php';
require '../../includes/functions.php';
require_role('penjual');


$q = mysqli_query($conn, "SELECT a.kode, a.nama_kue, s.nilai_s
                           FROM vektor_s s JOIN alternatif a ON a.id = s.alternatif_id
                           ORDER BY a.id ASC");
$data = [];
$totalS = 0;
while ($row = mysqli_fetch_assoc($q)) {
    $data[] = $row;
    $totalS += (float)$row['nilai_s'];
}
$report_title = 'Laporan Perhitungan Vektor S';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Cetak Vektor S - ROS CAKE</title>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body class="print-page-body">

<?php require '../../includes/print_header.php'; ?>

    <div class="stat-mini-grid">
        <div class="stat-mini-card">
            <div class="stat-label">Total Alternatif</div>
            <div class="stat-value"><?= count($data) ?></div>
        </div>
        <div class="stat-mini-card">
            <div class="stat-label">Total Nilai S (&Sigma; S)</div>
            <div class="stat-value"><?= number_format($totalS, 4) ?></div>
        </div>
        <div class="stat-mini-card">
            <div class="stat-label">Tanggal Cetak</div>
            <div class="stat-value" style="font-size:14px"><?= date('d-m-Y H:i') ?></div>
        </div>
    </div>

    <table>
        <thead>
            <tr><th>No</th><th>Kode</th><th class="text-left">Nama Kue</th><th>Nilai S</th></tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach ($data as $row): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= safe($row['kode']) ?></td>
                <td class="text-left"><?= safe($row['nama_kue']) ?></td>
                <td><?= number_format($row['nilai_s'], 4) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <p class="print-note">S<sub>i</sub> = &prod; (rating<sub>ij</sub>)<sup>Wj</sup> — dihitung dari data Rating Kecocokan &times; Bobot Ternormalisasi kriteria.</p>

<?php require '../../includes/print_footer.php'; ?>
</body>
</html>
