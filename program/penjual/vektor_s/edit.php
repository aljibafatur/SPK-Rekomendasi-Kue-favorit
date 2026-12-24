<?php
require '../../config.php';
require '../../includes/auth.php';
require '../../includes/functions.php';
require_role('penjual');

$page_title = 'Edit Vektor S';
$id = (int)($_GET['id'] ?? 0);

$row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT s.*, a.kode, a.nama_kue FROM vektor_s s JOIN alternatif a ON a.id = s.alternatif_id WHERE s.id = $id"));
if (!$row) {
    header('Location: index.php?msg=' . urlencode('Data tidak ditemukan.'));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nilai = (float)$_POST['nilai_s'];
    $stmt = mysqli_prepare($conn, "UPDATE vektor_s SET nilai_s = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'di', $nilai, $id);
    mysqli_stmt_execute($stmt);
    header('Location: index.php?msg=' . urlencode('Nilai S berhasil diperbarui secara manual. Jangan lupa hitung ulang Vektor V.'));
    exit;
}

require '../../includes/header.php';
?>

<h1 class="page-title">Edit Vektor S: <?= safe($row['kode']) ?></h1>
<p class="page-subtitle"><?= safe($row['nama_kue']) ?></p>

<div class="card" style="max-width:400px">
<form method="POST" action="">
    <div class="form-group">
        <label>Nilai S</label>
        <input type="number" step="0.000001" name="nilai_s" required value="<?= safe($row['nilai_s']) ?>">
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
    <a href="index.php" class="btn btn-secondary">Batal</a>
</form>
</div>

<?php require '../../includes/footer.php'; ?>
