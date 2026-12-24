<?php
require '../../config.php';
require '../../includes/auth.php';
require '../../includes/functions.php';
require_role('penjual');


$q = mysqli_query($conn, "SELECT a.kode, a.nama_kue, v.nilai_v
                           FROM vektor_v v JOIN alternatif a ON a.id = v.alternatif_id
                           ORDER BY a.id ASC");
$data = [];
$totalV = 0;
while ($row = mysqli_fetch_assoc($q)) {
    $data[] = $row;
    $totalV += (float)$row['nilai_v'];
}
$report_title = 'Laporan Perhitungan Vektor V';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Cetak Vektor V - ROS CAKE</title>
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
            <div class="stat-label">Total Nilai V (&Sigma; V)</div>
            <div class="stat-value"><?= number_format($totalV, 4) ?></div>
        </div>
        <div class="stat-mini-card">
            <div class="stat-label">Tanggal Cetak</div>
            <div class="stat-value" style="font-size:14px"><?= date('d-m-Y H:i') ?></div>
        </div>
    </div>

    <table>
        <thead>
            <tr><th>No</th><th>Kode</th><th class="text-left">Nama Kue</th><th>Nilai V</th></tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach ($data as $row): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= safe($row['kode']) ?></td>
                <td class="text-left"><?= safe($row['nama_kue']) ?></td>
                <td><?= number_format($row['nilai_v'], 4) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <p class="print-note">V<sub>i</sub> = S<sub>i</sub> / &Sigma; S — nilai preferensi setiap alternatif terhadap total keseluruhan nilai S.</p>

<?php require '../../includes/print_footer.php'; ?>
</body>
</html>
