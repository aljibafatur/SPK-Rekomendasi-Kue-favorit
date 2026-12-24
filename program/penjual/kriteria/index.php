<?php
require '../../config.php';
require '../../includes/auth.php';
require '../../includes/functions.php';
require_role('penjual');

$page_title = 'Data Kriteria';
$list = get_kriteria_normalisasi($conn); // sudah termasuk bobot_normalisasi (bobot preferensi)

require '../../includes/header.php';
?>

<h1 class="page-title">Data Kriteria & Bobot</h1>
<p class="page-subtitle">10 kriteria yang digunakan beserta bobot awal, tipe (cost/benefit), dan bobot preferensi (ternormalisasi).</p>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success"><?= safe($_GET['msg']) ?></div>
<?php endif; ?>

<div class="table-responsive">
<table>
    <thead>
        <tr>
            <th>Kode</th>
            <th class="text-left">Nama Kriteria</th>
            <th>Tipe</th>
            <th>Bobot Awal</th>
            <th>Bobot Preferensi (Wj)</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($list as $row): ?>
        <tr>
            <td><?= safe($row['kode']) ?></td>
            <td class="text-left"><?= safe($row['nama_kriteria']) ?></td>
            <td><span class="badge badge-<?= $row['tipe'] ?>"><?= ucfirst($row['tipe']) ?></span></td>
            <td><?= number_format($row['bobot_awal'], 0) ?></td>
            <td><?= number_format($row['bobot_normalisasi'], 4) ?></td>
            <td><a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
</div>

<p class="page-subtitle" style="margin-top:14px">
Rumus: <strong>Wj = Bobot Awal / &Sigma; Bobot Awal</strong>. Kriteria bertipe <em>Cost</em> disimpan sebagai bobot negatif, sehingga hasil normalisasinya otomatis negatif dan langsung dipakai sebagai pangkat saat menghitung Vektor S.
</p>

<?php require '../../includes/footer.php'; ?>
