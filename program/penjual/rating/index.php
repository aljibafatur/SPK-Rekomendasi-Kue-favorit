<?php
require '../../config.php';
require '../../includes/auth.php';
require '../../includes/functions.php';
require_role('penjual');

$page_title = 'Rating Kecocokan';

$search = trim($_GET['q'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 15;
$offset = ($page - 1) * $perPage;

$totalKriteria = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM kriteria"))['c'];

$where = '';
if ($search !== '') {
    $s = mysqli_real_escape_string($conn, $search);
    $where = "WHERE kode LIKE '%$s%' OR nama_kue LIKE '%$s%'";
}

$totalRow = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM alternatif $where"));
$total = $totalRow['c'];
$totalPages = max(1, ceil($total / $perPage));

$q = mysqli_query($conn, "SELECT * FROM alternatif $where ORDER BY id ASC LIMIT $perPage OFFSET $offset");

require '../../includes/header.php';
?>

<h1 class="page-title">Rating Kecocokan</h1>
<p class="page-subtitle">Kelola nilai rating kecocokan (1-5) setiap alternatif untuk 10 kriteria.</p>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success"><?= safe($_GET['msg']) ?></div>
<?php endif; ?>

<div class="btn-group">
    <form method="GET" action="" class="form-inline">
        <input type="text" name="q" placeholder="Cari kode / nama kue..." value="<?= safe($search) ?>">
        <button type="submit" class="btn btn-secondary">Cari</button>
    </form>
</div>

<div class="table-responsive">
<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Kode</th>
            <th class="text-left">Nama Kue</th>
            <th>Status Rating</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = $offset + 1; while ($row = mysqli_fetch_assoc($q)):
            $cnt = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM rating WHERE alternatif_id = {$row['id']}"))['c'];
        ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= safe($row['kode']) ?></td>
            <td class="text-left"><?= safe($row['nama_kue']) ?></td>
            <td>
                <?php if ($cnt == $totalKriteria): ?>
                    <span class="badge badge-benefit">Lengkap (<?= $cnt ?>/<?= $totalKriteria ?>)</span>
                <?php else: ?>
                    <span class="badge badge-cost">Belum (<?= $cnt ?>/<?= $totalKriteria ?>)</span>
                <?php endif; ?>
            </td>
            <td>
                <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Kelola Rating</a>
                <?php if ($cnt > 0): ?>
                <a href="hapus.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger btn-confirm-delete" data-msg="Hapus semua rating untuk <?= safe($row['kode']) ?>?">Hapus</a>
                <?php endif; ?>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>
</div>

<div class="pagination">
    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <a href="?page=<?= $i ?>&q=<?= urlencode($search) ?>" class="<?= $i == $page ? 'active' : '' ?>"><?= $i ?></a>
    <?php endfor; ?>
</div>

<?php require '../../includes/footer.php'; ?>
