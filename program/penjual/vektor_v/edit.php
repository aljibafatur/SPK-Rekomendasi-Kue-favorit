<?php
require '../../config.php';
require '../../includes/auth.php';
require '../../includes/functions.php';
require_role('penjual');

$page_title = 'Edit Vektor V';
$id = (int)($_GET['id'] ?? 0);

$row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT v.*, a.kode, a.nama_kue FROM vektor_v v JOIN alternatif a ON a.id = v.alternatif_id WHERE v.id = $id"));
if (!$row) {
    header('Location: index.php?msg=' . urlencode('Data tidak ditemukan.'));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nilai = (float)$_POST['nilai_v'];
    $stmt = mysqli_prepare($conn, "UPDATE vektor_v SET nilai_v = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'di', $nilai, $id);
    mysqli_stmt_execute($stmt);
    header('Location: index.php?msg=' . urlencode('Nilai V berhasil diperbarui secara manual.'));
    exit;
}

require '../../includes/header.php';
?>

<h1 class="page-title">Edit Vektor V: <?= safe($row['kode']) ?></h1>
<p class="page-subtitle"><?= safe($row['nama_kue']) ?></p>

<div class="card" style="max-width:400px">
<form method="POST" action="">
    <div class="form-group">
        <label>Nilai V</label>
        <input type="number" step="0.000001" name="nilai_v" required value="<?= safe($row['nilai_v']) ?>">
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
    <a href="index.php" class="btn btn-secondary">Batal</a>
</form>
</div>

<?php require '../../includes/footer.php'; ?>
