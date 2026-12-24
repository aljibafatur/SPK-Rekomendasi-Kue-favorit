<?php
require '../../config.php';
require '../../includes/auth.php';
require '../../includes/functions.php';
require_role('penjual');

$page_title = 'Edit Kriteria';
$id = (int)($_GET['id'] ?? 0);

$row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM kriteria WHERE id = $id"));
if (!$row) {
    header('Location: index.php?msg=' . urlencode('Data tidak ditemukan.'));
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama_kriteria']);
    $bobotInput = abs((float)$_POST['bobot_awal']); // user selalu masukkan angka positif
    $tipe = $_POST['tipe'] === 'cost' ? 'cost' : 'benefit';

    if ($nama === '' || $bobotInput <= 0) {
        $error = 'Nama kriteria dan bobot (harus lebih dari 0) wajib diisi dengan benar.';
    } else {
        // Tanda otomatis menyesuaikan tipe: Cost => negatif, Benefit => positif
        $bobotFinal = ($tipe === 'cost') ? -$bobotInput : $bobotInput;

        $stmt = mysqli_prepare($conn, "UPDATE kriteria SET nama_kriteria = ?, bobot_awal = ?, tipe = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, 'sdsi', $nama, $bobotFinal, $tipe, $id);
        mysqli_stmt_execute($stmt);
        header('Location: index.php?msg=' . urlencode('Kriteria berhasil diperbarui. Jangan lupa hitung ulang Vektor S & V.'));
        exit;
    }
}

$bobotTampil = abs($row['bobot_awal']);

require '../../includes/header.php';
?>

<h1 class="page-title">Edit Kriteria: <?= safe($row['kode']) ?></h1>

<?php if ($error): ?><div class="alert alert-danger"><?= safe($error) ?></div><?php endif; ?>

<div class="card" style="max-width:500px">
<form method="POST" action="">
    <div class="form-group">
        <label>Nama Kriteria</label>
        <input type="text" name="nama_kriteria" required value="<?= safe($_POST['nama_kriteria'] ?? $row['nama_kriteria']) ?>">
    </div>
    <div class="form-group">
        <label>Bobot (masukkan angka positif — tanda otomatis mengikuti Tipe di bawah)</label>
        <input type="number" step="0.01" min="0.01" name="bobot_awal" required value="<?= safe($_POST['bobot_awal'] ?? $bobotTampil) ?>">
    </div>
    <div class="form-group">
        <label>Tipe</label>
        <select name="tipe">
            <option value="benefit" <?= $row['tipe'] === 'benefit' ? 'selected' : '' ?>>Benefit (bobot akan bernilai positif)</option>
            <option value="cost" <?= $row['tipe'] === 'cost' ? 'selected' : '' ?>>Cost (bobot akan bernilai negatif)</option>
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
    <a href="index.php" class="btn btn-secondary">Batal</a>
</form>
</div>

<?php require '../../includes/footer.php'; ?>
