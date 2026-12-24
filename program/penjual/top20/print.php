<?php
require '../../config.php';
require '../../includes/auth.php';
require '../../includes/functions.php';
require_role('penjual');


$data = get_perangkingan($conn, 20);
$report_title = 'Laporan Top 20 Kue Favorit';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Cetak Top 20 Kue Favorit - ROS CAKE</title>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body class="print-page-body">

<?php require '../../includes/print_header.php'; ?>

    <div class="stat-mini-grid">
        <div class="stat-mini-card">
            <div class="stat-label">Jumlah Ditampilkan</div>
            <div class="stat-value"><?= count($data) ?></div>
        </div>
        <div class="stat-mini-card">
            <div class="stat-label">Kue Favorit #1</div>
            <div class="stat-value" style="font-size:15px"><?= !empty($data) ? safe($data[0]['nama_kue']) : '-' ?></div>
        </div>
        <div class="stat-mini-card">
            <div class="stat-label">Tanggal Cetak</div>
            <div class="stat-value" style="font-size:14px"><?= date('d-m-Y H:i') ?></div>
        </div>
    </div>

    <table>
        <thead>
            <tr><th>Peringkat</th><th>Kode</th><th class="text-left">Nama Kue</th><th>Nilai S</th><th>Nilai V</th></tr>
        </thead>
        <tbody>
            <?php foreach ($data as $row): ?>
            <tr>
                <td><?= $row['rank'] ?></td>
                <td><?= safe($row['kode']) ?></td>
                <td class="text-left"><?= safe($row['nama_kue']) ?></td>
                <td><?= number_format($row['nilai_s'], 4) ?></td>
                <td><?= number_format($row['nilai_v'], 4) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <p class="print-note">20 alternatif kue dengan nilai preferensi (Vektor V) tertinggi, berdasarkan Metode Weighted Product.</p>

<?php require '../../includes/print_footer.php'; ?>
</body>
</html>
