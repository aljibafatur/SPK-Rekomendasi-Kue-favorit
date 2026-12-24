<?php
require '../../config.php';
require '../../includes/auth.php';
require '../../includes/functions.php';
require_role('penjual');

$page_title = 'Perangkingan';
$data = get_perangkingan($conn);

require '../../includes/header.php';
?>

<h1 class="page-title">Hasil Perangkingan</h1>
<p class="page-subtitle">Seluruh alternatif diurutkan berdasarkan nilai Vektor V dari yang tertinggi.</p>

<div class="btn-group no-print">
    <a href="print.php" class="btn btn-secondary">Preview & Print</a>
</div>

<?php if (empty($data) || $data[0]['nilai_v'] === null): ?>
    <div class="alert alert-info">Perangkingan belum tersedia. Hitung Vektor S dan Vektor V terlebih dahulu.</div>
<?php else: ?>
<div class="table-responsive">
<table>
    <thead>
        <tr><th>Peringkat</th><th>Kode</th><th class="text-left">Nama Kue</th><th>Nilai S</th><th>Nilai V</th></tr>
    </thead>
    <tbody>
        <?php foreach ($data as $row): ?>
        <tr>
            <td>
                <?php if ($row['rank'] == 1): ?><span class="badge badge-rank1">#1</span>
                <?php elseif ($row['rank'] == 2): ?><span class="badge badge-rank2">#2</span>
                <?php elseif ($row['rank'] == 3): ?><span class="badge badge-rank3">#3</span>
                <?php else: ?>#<?= $row['rank'] ?><?php endif; ?>
            </td>
            <td><?= safe($row['kode']) ?></td>
            <td class="text-left"><?= safe($row['nama_kue']) ?></td>
            <td><?= number_format($row['nilai_s'], 4) ?></td>
            <td><strong><?= number_format($row['nilai_v'], 4) ?></strong></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php endif; ?>

<?php require '../../includes/footer.php'; ?>
