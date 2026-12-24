<?php
require '../../config.php';
require '../../includes/auth.php';
require '../../includes/functions.php';
require_role('penjual');

$page_title = 'Edit Alternatif';
$id = (int)($_GET['id'] ?? 0);

$row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM alternatif WHERE id = $id"));
if (!$row) {
    header('Location: index.php?msg=' . urlencode('Data tidak ditemukan.'));
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode = trim($_POST['kode']);
    $nama = trim($_POST['nama_kue']);

    if ($kode === '' || $nama === '') {
        $error = 'Kode dan nama kue wajib diisi.';
    } else {
        $stmt = mysqli_prepare($conn, "UPDATE alternatif SET kode = ?, nama_kue = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, 'ssi', $kode, $nama, $id);
        if (mysqli_stmt_execute($stmt)) {
            header('Location: index.php?msg=' . urlencode('Data alternatif berhasil diperbarui.'));
            exit;
        } else {
            $error = 'Gagal menyimpan: kode mungkin sudah dipakai.';
        }
    }
}

require '../../includes/header.php';
?>

<h1 class="page-title">Edit Alternatif</h1>

<?php if ($error): ?><div class="alert alert-danger"><?= safe($error) ?></div><?php endif; ?>

<div class="card" style="max-width:500px">
<form method="POST" action="">
    <div class="form-group">
        <label>Kode Alternatif</label>
        <input type="text" name="kode" required value="<?= safe($_POST['kode'] ?? $row['kode']) ?>">
    </div>
    <div class="form-group">
        <label>Nama Kue</label>
        <input type="text" name="nama_kue" required value="<?= safe($_POST['nama_kue'] ?? $row['nama_kue']) ?>">
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
    <a href="index.php" class="btn btn-secondary">Batal</a>
</form>
</div>

<?php require '../../includes/footer.php'; ?>
