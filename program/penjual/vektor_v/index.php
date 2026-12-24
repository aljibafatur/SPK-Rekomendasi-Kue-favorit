<?php
require '../../config.php';
require '../../includes/auth.php';
require '../../includes/functions.php';
require_role('penjual');

$page_title = 'Vektor V';

$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 20;
$offset = ($page - 1) * $perPage;

$totalRow = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM vektor_v"));
$total = $totalRow['c'];
$totalPages = max(1, ceil($total / $perPage));

$q = mysqli_query($conn, "SELECT a.kode, a.nama_kue, v.id as v_id, v.nilai_v
                           FROM vektor_v v JOIN alternatif a ON a.id = v.alternatif_id
                           ORDER BY a.id ASC LIMIT $perPage OFFSET $offset");

require '../../includes/header.php';
?>

<h1 class="page-title">Vektor V</h1>
<p class="page-subtitle">V<sub>i</sub> = S<sub>i</sub> / &Sigma; S — nilai preferensi setiap alternatif, dihitung dari Vektor S.</p>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success"><?= safe($_GET['msg']) ?></div>
<?php endif; ?>

<div class="btn-group no-print">
    <a href="hitung.php" class="btn btn-primary btn-confirm-delete" data-msg="Hitung ulang seluruh Vektor V dari data Vektor S terbaru?">Hitung Ulang Semua Vektor V</a>
    <a href="print.php" class="btn btn-secondary">Preview & Print</a>
</div>

<?php if ($total == 0): ?>
    <div class="alert alert-info">Vektor V belum dihitung. Pastikan Vektor S sudah dihitung terlebih dahulu, lalu klik "Hitung Ulang Semua Vektor V".</div>
<?php else: ?>
<div class="table-responsive">
<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Kode</th>
            <th class="text-left">Nama Kue</th>
            <th>Nilai V</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = $offset + 1; while ($row = mysqli_fetch_assoc($q)): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= safe($row['kode']) ?></td>
            <td class="text-left"><?= safe($row['nama_kue']) ?></td>
            <td><?= number_format($row['nilai_v'], 4) ?></td>
            <td>
                <a href="edit.php?id=<?= $row['v_id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                <a href="hapus.php?id=<?= $row['v_id'] ?>" class="btn btn-sm btn-danger btn-confirm-delete" data-msg="Hapus nilai V untuk <?= safe($row['kode']) ?>?">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>
</div>

<div class="pagination">
    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <a href="?page=<?= $i ?>" class="<?= $i == $page ? 'active' : '' ?>"><?= $i ?></a>
    <?php endfor; ?>
</div>
<?php endif; ?>

<?php require '../../includes/footer.php'; ?>
